<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Copyright 2011 Facebook, Inc.
 *
 * Licensed under the Apache License, Version 2.0 (the "License"); you may
 * not use this file except in compliance with the License. You may obtain
 * a copy of the License at
 *
 *     http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS, WITHOUT
 * WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied. See the
 * License for the specific language governing permissions and limitations
 * under the License.
 */

require_once "base_facebook.php";

/**
 * Extends the BaseFacebook class with the intent of using
 * PHP sessions to store user ids and access tokens.
 */
class Facebook extends BaseFacebook
{
  /**
   * Identical to the parent constructor, except that
   * we start a PHP session to store the user ID and
   * access token if during the course of execution
   * we discover them.
   *
   * @param Array $config the application configuration.
   * @see BaseFacebook::__construct in facebook.php
   */
  public function __construct($config = null) {
    $this->ci = &get_instance();
    if( is_null($config) )
      $config = config_item('facebook');
    if (!session_id()) {
      session_start();
    }
    parent::__construct($config);
    $user = $this->getUser();
    $profile = null;
    if($user or $this->ci->auth_user->isConnected('facebook'))
    {
        try {
            // Proceed knowing you have a logged in user who's authenticated.
          if( $this->ci->auth_user->isConnected('facebook') )
            $profile = $this->api('/me?fields=id,first_name,last_name,email', array('access_token'=>$this->ci->auth_user->token('facebook')->token));
          else
            $profile = $this->api('/me?fields=id,first_name,last_name,email');
        } catch (FacebookApiException $e) {
            error_log($e);
            $user = null;
        }
    }
    $fb_data = array(
      'me' => $profile,
      'uid' => $user,
      'loginUrl' => $this->getLoginUrl(array('scope'=>'email,publish_stream,offline_access')),
      'logoutUrl' => $this->getLogoutUrl(),
    );

    $this->ci->session->set_userdata('fb_data', $fb_data);
  }
  
  protected static $kSupportedKeys =
    array('state', 'code', 'access_token', 'user_id');

  /**
   * Provides the implementations of the inherited abstract
   * methods.  The implementation uses PHP sessions to maintain
   * a store for authorization codes, user ids, CSRF states, and
   * access tokens.
   */
  protected function setPersistentData($key, $value) {
    if (!in_array($key, self::$kSupportedKeys)) {
      self::errorLog('Unsupported key passed to setPersistentData.');
      return;
    }

    $session_var_name = $this->constructSessionVariableName($key);
    $this->ci->session->set_userdata($session_var_name, $value);
  }

  protected function getPersistentData($key, $default = false) {
    if (!in_array($key, self::$kSupportedKeys)) {
      self::errorLog('Unsupported key passed to getPersistentData.');
      return $default;
    }

    $session_var_name = $this->constructSessionVariableName($key);
    return $this->ci->session->userdata($session_var_name) ?
      $this->ci->session->userdata($session_var_name) : $default;
  }

  protected function clearPersistentData($key) {
    if (!in_array($key, self::$kSupportedKeys)) {
      self::errorLog('Unsupported key passed to clearPersistentData.');
      return;
    }

    $session_var_name = $this->constructSessionVariableName($key);
    $this->ci->session->unset_userdata( $session_var_name );
  }

  protected function clearAllPersistentData() {
    foreach (self::$kSupportedKeys as $key) {
      $this->clearPersistentData($key);
    }
  }

  protected function constructSessionVariableName($key) {
    return implode('_', array('fb',
                              $this->getAppId(),
                              $key));
  }
  
  public function logged_in()
  {
    $fb_data = $this->ci->session->userdata('fb_data');
    return $fb_data and !empty( $fb_data['me'] );
  }
  
  public function login_url()
  {
    $fb_data = $this->ci->session->userdata('fb_data');
    return $fb_data['loginUrl'];
  }

  public function logout_url()
  {
    $fb_data = $this->ci->session->userdata('fb_data');
    return $fb_data['logoutUrl'];
  }

  public function name()
  {
    $fb_data = $this->ci->session->userdata('fb_data');
    return $fb_data['me']['first_name'].' '.$fb_data['me']['last_name']; 
  }

  public function picture()
  {
    $fb_data = $this->ci->session->userdata('fb_data');
    return "https://graph.facebook.com/".$fb_data['me']['id']."/picture";
  }

  public function postNewsFeed($action, $method, $message)
  {
    try
    {
      $this->api($action, $method, $message);
    }
    catch(Exception $e)
    {
      return false;
    }
    return true;
  }
}

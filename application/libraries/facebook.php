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
    parent::__construct($config);
  }

  protected static $kSupportedKeys =
    array('state', 'code', 'access_token', 'user_id');

  /**
   * Provides the implementations of the inherited abstract
   * methods.  The implementation uses PHP sessions to maintain
   * a store for authorization codes, user ids, CSRF states, and
   * access tokens.
   */
  protected function setPersistentData($key, $value)
  {
    if (!in_array($key, self::$kSupportedKeys))
    {
      self::errorLog('Unsupported key passed to setPersistentData.');
      return;
    }

    $session_var_name = $this->constructSessionVariableName($key);
    $this->ci->session->set_userdata($session_var_name, $value);
  }

  protected function getPersistentData($key, $default = false)
  {
    if (!in_array($key, self::$kSupportedKeys))
    {
      self::errorLog('Unsupported key passed to getPersistentData.');
      return $default;
    }

    $session_var_name = $this->constructSessionVariableName($key);
    return $this->ci->session->userdata($session_var_name) ?
      $this->ci->session->userdata($session_var_name) : $default;
  }

  protected function clearPersistentData($key)
  {
    if (!in_array($key, self::$kSupportedKeys))
    {
      self::errorLog('Unsupported key passed to clearPersistentData.');
      return;
    }

    $session_var_name = $this->constructSessionVariableName($key);
    $this->ci->session->unset_userdata( $session_var_name );
  }

  protected function clearAllPersistentData()
  {
    foreach (self::$kSupportedKeys as $key) {
      $this->clearPersistentData($key);
    }
  }

  protected function constructSessionVariableName($key)
  {
    return implode('_', array('fb', $this->getAppId(), $key));
  }

  // checks if we have valid user
  public function logged_in($token = null)
  {
    $profile = null;
    try
    {
      if( !empty($token) )
      {
        $this->setAccessToken($token);
        $profile = $this->api( '/me?fields=id,first_name,last_name,email,username,location', array('access_token'=>$token) );
      }
      elseif( $this->getUser() )
        $profile = $this->api( '/me?fields=id,first_name,last_name,email,username,location', array('access_token'=>$this->getAccessToken()) );
      else
        return false;
    }
    catch (FacebookApiException $e)
    {
      error_log($e);
      return false;
    }
    // if we successfully connect to facebook, stick the user info
    $fb_data = array(
      'me' => $profile,
    );

    $this->ci->session->set_userdata('fb_data', $fb_data);
    return true;
  }

  public function hasPermissions($token, $perms = 'email,publish_stream,offline_access')
  {
    $this->setAccessToken($token);
    try
    {
      $current_perms = $this->api( '/me/permissions');
      $current_perms = $current_perms['data'][0];
      $perms = explode(',', $perms);
      foreach( $perms as $perm )
      {
        if( !array_key_exists($perm, $current_perms) )
          return false;
      }
      return true;
    }
    catch (FacebookApiException $e)
    {
      return false;
    }
  }

  public function login_url( $redirect = null )
  {
    return $this->getLoginUrl(array('scope'=>'email,publish_stream,offline_access'), $redirect);
  }

  public function logout_url()
  {
    return $this->getLogoutUrl();
  }

  public function name()
  {
    $fb_data = $this->ci->session->userdata('fb_data');
    return $fb_data['me']['first_name'].' '.$fb_data['me']['last_name'];
  }

  public function email()
  {
    $fb_data = $this->ci->session->userdata('fb_data');
    return $fb_data['me']['email'];
  }

  public function picture()
  {
    $fb_data = $this->ci->session->userdata('fb_data');
    return "https://graph.facebook.com/".$fb_data['me']['id']."/picture";
  }

  public function id()
  {
    $fb_data = $this->ci->session->userdata('fb_data');
    return $fb_data['me']['id'];
  }

  public function publish($info)
  {
    try
    {
      $this->api('/me/feed', 'POST', array('link'=>$info['link'], 'message'=>$info['message'], 'picture'=>$info['picture'], 'description'=>$info['og_description']) );
    }
    catch(Exception $e)
    {
      error_log($e);
      return false;
    }
    return true;
  }

  public function fql( $url, $access_token = null )
  {
    if( !empty($access_token) )
      $url = self::$DOMAIN_MAP['graph'].'fql?q='.urlencode( $url ).'&access_token='.$this->getAccessToken();
    else
      $url = self::$DOMAIN_MAP['graph'].'fql?q='.urlencode( $url );
    return json_decode( file_get_contents( $url ) );
  }
}

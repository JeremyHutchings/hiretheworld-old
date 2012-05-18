<?php

require_once 'tmhOAuth.php';
require_once "tmhUtilities.php";

Class Twitter extends tmhUtilities
{
  static $_USER_INFO = null;

  public function __construct( $config = array() )
	{
    $this->ci = & get_instance();
    $this->ci->load->config('tweet');
    $this->oAuth = new tmhOauth( $config );
	}

  /**
  * @param: $token: array which contains key and secret
  */
  public function isConnected( $token = null, $secret = null )
  {
    $response = null;
    if( $token != null )
    {
      $this->set_tokens( array('user_token' => $token, 'user_secret' => $secret) );
    }
    $code = $this->oAuth->request(
      'GET',
      $this->oAuth->url('1/account/verify_credentials')
    );
    if ($code == 200)
    {
      return true;
    }
    return false;
  }
  /**
  * Returns the authorization url
  * for twitter
  */
  public function login_url()
  {
    $oauth_tokens = $this->request_token();
    $this->ci->session->set_userdata('tw_oauth', $oauth_tokens);
    return $this->oAuth->url("oauth/authorize", '') .  "?oauth_token={$oauth_tokens['oauth_token']}";
  }

  /**
  * This function returns the request
  * token required for authentication
  */
  private function request_token()
  {
    $consumer = config_item('tweet_htw_consumer_key');
    $secret = config_item('tweet_htw_consumer_secret');
    $this->set_tokens( array('consumer_key'=>$consumer, 'consumer_secret'=>$secret) );
    $code = $this->oAuth->request(
      'POST',
      $this->oAuth->url('oauth/request_token', ''),
      array(
        'oauth_callback' => self::php_self()
      )
    );
    if ($code == 200)
    {
      return $this->oAuth->extract_params($this->oAuth->response['response']);
    }
    else
    {
      return false;
    }
  }

  /**
  * Return access tokens for an authorized user
  */
  public function access_token()
  {
    $oauth_tokens = $this->ci->session->userdata('tw_oauth');
    $this->set_tokens(array('user_token'=>$oauth_tokens['oauth_token'], 'user_secret'=>$oauth_tokens['oauth_token_secret']) );

    $code = $this->oAuth->request(
      'POST',
      $this->oAuth->url('oauth/access_token', ''),
      array(
        'oauth_verifier' => $_REQUEST['oauth_verifier']
      )
    );

    if ($code == 200)
    {
      $this->ci->session->unset_userdata('tw_oauth');
      return $this->oAuth->extract_params($this->oAuth->response['response']);
    }
    else
    {
      return false;
    }
  }

  /**
  * Set tokens for the library
  */
  public function set_tokens( $tokens )
  {
    if( array_key_exists('consumer_key', $tokens) )
    {
      $this->oAuth->config['consumer_key'] = $tokens['consumer_key'];
    }
    if( array_key_exists('consumer_secret', $tokens) )
    {
      $this->oAuth->config['consumer_secret'] = $tokens['consumer_secret'];
    }
    if( array_key_exists('user_token', $tokens) )
    {
      $this->oAuth->config['user_token'] = $tokens['user_token'];
    }
    if( array_key_exists('user_secret', $tokens) )
    {
      $this->oAuth->config['user_secret'] = $tokens['user_secret'];
    }
  }

  /**
  * Returns the url to the picture of
  * the logged in user
  */
  public function picture( $user = null )
  {
    $this->set_info( $user );
    if( !empty(self::$_USER_INFO) )
      return self::$_USER_INFO->profile_image_url_https;

  }

  /**
  * Returns user's name on twitter
  */
  public function name( $user = null )
  {
    $this->set_info( $user );
    if( !empty(self::$_USER_INFO) )
      return self::$_USER_INFO->name;
  }

  /**
  * Publishes to the current logged in users
  * twitter account
  */
  public function tweet($info)
  {
    $status = $info['message'].': '.$info['link'];
    $code = $this->oAuth->request( 'POST', $this->oAuth->url('1/statuses/update'), array('status'=>$status) );
    return $code == 200;
  }

  /**
  * This function makes a call to twitter
  * And gets the basic information for a
  * user
  */
  private function set_info( $user = null )
  {
    if( is_null(self::$_USER_INFO) )
    {
      if( empty($user) )
        $user = $this->ci->auth_user;
      $code = $this->oAuth->request( 'GET', $this->oAuth->url('1/users/show'), array('user_id'=>$user->tw_id) );
      if( $code == 200 )
      {
        self::$_USER_INFO = json_decode($this->oAuth->response['response']);
      }
      else
        self::$_USER_INFO = false;
    }
  }
}
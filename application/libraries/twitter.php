<?php

require_once "tweet.php";

Class Twitter extends Tweet
{
	public function __contruct()
	{
		parent::__contruct();
	}

  /**
  * @param: $token: array which contains key and secret
  */
  public function isConnected($token=null, $secret=null)
  {
    $response = null;
    if( $token != null ){
      $this->set_tokens( array('oauth_token' => $token, 'oauth_token_secret' => $secret) );

    }
    else
      $this->set_tokens( $this->get_tokens() );
    
    $response = $this->call('get', 'account/verify_credentials');
    return ($response !== false);
  }
}
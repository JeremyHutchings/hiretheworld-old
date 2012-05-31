<?php if( ! defined('BASEPATH')) exit('No direct script access allowed');

require_once "OAuth.php";

class LinkedIn
{
  var $consumer;
  var $token;
  var $method;
  var $http_status;
  var $last_api_call;
  var $callback;

  static $_USER_INFO = null;

  function __construct($data = null)
  {
    $this->initialize( $data );
  }

  function initialize( $data )
  {
    if( !isset( $data['consumer_key']) or !isset( $data['consumer_secret'] ) )
    {
      $data['consumer_key'] = config_item('linkedin_key');
      $data['consumer_secret'] = config_item('linkedin_secret');
    }
    if( isset( $data['callback_url'] ) )
      $this->callback = $data['callback_url'];
    else
      $this->callback = site_url('users/addLinkedIn');
    $this->method = new OAuthSignatureMethod_HMAC_SHA1();
    $this->consumer = new OAuthConsumer($data['consumer_key'], $data['consumer_secret']);
    if(!empty($data['oauth_token']) && !empty($data['oauth_token_secret']) && !empty($this->callback)) {
        $this->token = new OAuthConsumer($data['oauth_token'],$data['oauth_token_secret']);
    }
    else {
        $this->token = NULL;
    }
  }

  function get_request_token()
  {
    $args = array();
    $request = OAuthRequest::from_consumer_and_token($this->consumer, $this->token, 'GET',"https://api.linkedin.com/uas/oauth/requestToken", $args);
    $request->set_parameter("oauth_callback", $this->callback);
    $request->sign_request($this->method, $this->consumer,$this->token);
    $request = $this->http($request->to_url());
    parse_str($request,$token);
    $this->token = new OAuthConsumer($token['oauth_token'],$token['oauth_token_secret'],$this->callback);
    return $token;
  }

  function get_access_token($oauth_verifier)
  {
    $args = array();
    $request = OAuthRequest::from_consumer_and_token($this->consumer, $this->token, 'GET', "https://api.linkedin.com/uas/oauth/accessToken",$args);
    $request->set_parameter("oauth_verifier", $oauth_verifier);
    $request->sign_request($this->method, $this->consumer,$this->token);
    $request = $this->http($request->to_url());
    parse_str($request,$token);
    $this->token = new OAuthConsumer($token['oauth_token'],
    $token['oauth_token_secret'],1);
      return $token;
  }

  function parse_request($string)
  {
    $args = explode("&", $string);
    $args[] = explode("=", $args['0']);
    $args[] = explode("=", $args['1']);
    $token[$args['2']['0']] = $args['2']['1'];
    $token[$args['3']['0']] = $args['3']['1'];
    return $token;
  }

  function parse_access($string)
  {
    $r = array();
    foreach(explode('&', $string) as $param)
    {
        $pair = explode('=', $param, 2);
        if(count($pair) != 2) continue;
        $r[urldecode($pair[0])] = urldecode($pair[1]);
    }
    return $r;
  }

  function get_authorize_URL($token) {
      if(is_array($token)) $token = $token['oauth_token'];
      return "https://api.linkedin.com/uas/oauth/authorize?oauth_token=" . $token;
  }

  function http($url, $post_data = null)
  {
    $ch = curl_init();

    if(defined("CURL_CA_BUNDLE_PATH"))
    curl_setopt($ch, CURLOPT_CAINFO, CURL_CA_BUNDLE_PATH);
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 30);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);

    if(isset($post_data)) {
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
    }

    $response = curl_exec($ch);
    $this->http_status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $this->last_api_call = $url;
    curl_close($ch);

    return $response;
  }

  function getProfile($access_token = null, $fields = null)
  {
    if( empty($access_token) )
      $access_token = $this->token;
    if( empty($fields) )
      $fields = 'id,headline,educations,specialties,positions,summary,interests,skills,picture-url';
    if( is_null(self::$_USER_INFO) )
    {
      $profile_url = "http://api.linkedin.com/v1/people/~:(".$fields.")?format=json";
      $request = OAuthRequest::from_consumer_and_token($this->consumer, $access_token, "GET", $profile_url);
      $request->sign_request($this->method, $this->consumer, $access_token);
      $auth_header = $request->to_header("https://api.linkedin.com");
      self::$_USER_INFO = json_decode( $this->httpRequest($profile_url, $auth_header, "GET") );
      // In case our token didn't work
      if( empty( self::$_USER_INFO ) || property_exists(self::$_USER_INFO, 'status') )
        self::$_USER_INFO = false;
    }
    return self::$_USER_INFO;
  }

  function httpRequest($url, $auth_header, $method, $body = NULL)
  {
    if (!$method) {
        $method = "GET";
    };
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_HEADER, 0);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($curl, CURLOPT_HTTPHEADER, array($auth_header)); // Set the headers.
    if ($body) {
        curl_setopt($curl, CURLOPT_POST, 1);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $body);
        curl_setopt($curl, CURLOPT_CUSTOMREQUEST, $method);
        curl_setopt($curl, CURLOPT_HTTPHEADER, array($auth_header, "Content-Type: text/xml;charset=utf-8"));
    }
    $data = curl_exec($curl);
    curl_close($curl);
    return $data;
  }
  public function shares($url)
  {
    $linkedin_req = 'http://www.linkedin.com/cws/share-count?url='.$url;
    $linkedin_jsonp = file_get_contents($linkedin_req);
    $linkedin_jsonp = preg_replace('/.+?({.+}).+/','$1',$linkedin_jsonp);
    $linkedin_jsonp = strstr($linkedin_jsonp, '{');
    $linkedin_shares = json_decode($linkedin_jsonp)->count;
    return $linkedin_shares;
  }

  /**
  * Return user's picture on linkedin
  */
  public function picture()
  {
    if( $this->getProfile() !== false && property_exists(self::$_USER_INFO, 'pictureUrl') )
      return self::$_USER_INFO->pictureUrl;
  }

  /**
  * Return user's first and last name
  * appended together
  */
  public function name()
  {
    if( $this->getProfile() !== false && property_exists(self::$_USER_INFO, 'firstName') && property_exists(self::$_USER_INFO, 'lastName') )
      return self::$_USER_INFO->firstName.' '.self::$_USER_INFO->lastName;
  }

  /**
  * Publishes a new status
  * to the user's linkedin wall
  */
  public function publish($info)
  {
    $url = "http://api.linkedin.com/v1/people/~/current-status";
    $message = '<?xml version="1.0" encoding="UTF-8"?><current-status>'.$info['message'].': '.$info['link'].'</current-status>';
    $request = OAuthRequest::from_consumer_and_token($this->consumer, $this->token, "PUT", $url);
    $request->sign_request($this->method, $this->consumer, $this->token);
    $auth_header = $request->to_header("https://api.linkedin.com");
    return $this->httpRequest($url, $auth_header, "PUT", $message);
  }
}
?>
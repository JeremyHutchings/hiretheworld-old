<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * IP address <--> physical address validation library
 *
 * This class validates ip addresses with physical addresses.
 *
 * Given an IP address, connect to an IP geolocation service to get a
 * physical address for that IP address.  Match the physical address
 * against physical addresses stored in the database.
 *
 * Report a confidence value that indicates how likely the ip address
 * matches one of the locations associated with the user.
 *
 * @package application
 * @subpackage libraries
 */

class ip_validation
{
  // user id that we'll be matching for
  protected $user_id;

  // ip address to check (internally stored as an int)
  protected $ip_addr;

  // ip geolocated values
  protected $ipgeo_city;
  protected $ipgeo_region;  // state/province code
  protected $ipgeo_country;  // country code
  protected $ipgeo_lat;
  protected $ipgeo_long;

  /**
   * resets internal state (to null)
   *
   * This method does not need to be tested.
   */
  public function reset()
  {
    $vars = get_object_vars($this);
    foreach ($vars as $key => $value)
    {
      $this->$key = null;
    }

  }

  /**
   * set user_id and ip_addr
   *
   * $user_id, $ip_addr are passed through to methods user_id and
   * ip_addr
   *
   * @param int
   * @param string
   */
  public function init($user_id = null, $ip_addr = null)
  {
    $this->user_id($user_id);
    $this->ip_addr($ip_addr);
  }

  /**
   * set user id
   *
   * If $user_id is null, use the currently logged in user id.  If
   * $user_id is not a positive numeric, do not set user_id.  To get the
   * currently set user id without setting, call with e.g. '0'.
   *
   * Return user_id.
   *
   * @param int
   * @return int
   */
  public function user_id($user_id = null)
  {
    if (is_null($user_id))
    {
      $ci =& get_instance();
      if ($ci->auth_user->loggedIn())
      {
        $this->user_id = $ci->auth_user->id;
      }

    }
    elseif (is_numeric($user_id) && ($user_id > 0))
    {
      $this->user_id = (int)$user_id;
    }

    return $this->user_id;
  }

  /**
   * set ip address
   *
   * Set internal ip address if $ip_addr is a valid ip address.  If it
   * is not a valid ip address, return the currently stored ip address
   * as a string.
   *
   * $ip_addr is normally a string, but may also be an int as returned
   * by ip2long.
   *
   * @param mixed
   * @return string
   */
  public function ip_addr($ip_addr = null)
  {
    if (is_numeric($ip_addr))
    {
      // ip address as ip2long result
      $this->ip_addr = $ip_addr;
    }
    else
    {
      // ip address as string
      $ip_addr = ip2long($ip_addr);
      if ($ip_addr !== false)
      {
        $this->ip_addr = $ip_addr;
      }

    }

    return long2ip($this->ip_addr);
  }

  /**
   * call ip geolocation provider
   *
   * This is a wrapper function that calls a specific ip geolocation
   * provider.
   *
   * $ip_addr is passed through to method ip_addr.  Return true if
   * ip geolocation succeeded.
   *
   * @param mixed
   * @return bool
   */
  public function ip_geolocate($ip_addr = null)
  {
    $this->ip_addr($ip_addr);
    return $this->ip_geolocate_geoplugin('json');
  }

  /**
   * ip geolocation provider: http://www.geoplugin.net/
   *
   * Available $service options are php, json, xml.  Only php and json
   * are supported in this function.
   *
   * @param string
   */
  protected function ip_geolocate_geoplugin($service = 'php')
  {
    $url = "http://www.geoplugin.net/{$service}.gp?ip=" . long2ip($this->ip_addr);
    $reply = $this->curl($url);
    if ($reply !== false)
    {
      switch ($service)
      {
        case 'php' :
          $data = unserialize($reply);
          break;
        case 'json' :
          $reply = preg_replace('/^geoPlugin\((.*?)\)$/s', '$1', $reply);
          $data = json_decode($reply, true);
          break;
      }

      $this->ipgeo_city = $data['geoplugin_city'];
      $this->ipgeo_region = $data['geoplugin_regionCode'];
      $this->ipgeo_country = $data['geoplugin_countryCode'];
      $this->ipgeo_lat = $data['geoplugin_latitude'];
      $this->ipgeo_long = $data['geoplugin_longitude'];
    }

  }

  /**
   * curl wrapper
   *
   * CURL wrapper to make a request to $url, and return the result as a
   * string.  If $post is an array, then include post fields in CURL
   * request.
   *
   * @param string
   * @param array
   * @return string
   */
  protected function curl($url, $post = null)
  {
    $ch = curl_init($url);

    curl_setopt($ch, CURLOPT_HEADER, 0);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);

    if (is_array($post))
    {
      curl_setopt($ch, CURLOPT_POST, 1);
      curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
    }

    $reply=curl_exec($ch);
    curl_close($ch);

    return $reply;
  }

}
/* End of file ip_validation.php */
/* Location: ./application/libraries/ip_validation.php */
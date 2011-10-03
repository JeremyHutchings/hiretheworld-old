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
   * @param string
   * @return string
   */
  public function ip_addr($ip_addr = null)
  {
    $ip_addr = ip2long($ip_addr);
    if ($ip_addr !== false)
    {
      $this->ip_addr = $ip_addr;
    }

    return long2ip($this->ip_addr);
  }

}
/* End of file ip_validation.php */
/* Location: ./application/libraries/ip_validation.php */
<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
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
 * IP Address is stored internally as an integer.  Use method ip_addr to
 * convert back to a dotted quad string.  Latitude and longitude
 * coordinates are stored as decimal degrees and are returned in that
 * format too.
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

  // values to geocode for
  protected $geocode_city;  // city
  protected $geocode_pc;    // postal code
  protected $geocode_st;    // state (or province)
  protected $geocode_cc;    // two letter (iso-2) country code

  // geocoded values
  protected $geocode_lat;
  protected $geocode_long;
  protected $geocode_distance;

  // last confidence value
  protected $confidence;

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
      $ci = &get_instance();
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
      $ip_addr = ip2long_u32($ip_addr);
      if ($ip_addr !== false)
      {
        $this->ip_addr = $ip_addr;
      }

    }

    return long2ip($this->ip_addr);
  }

  /**
   * set ipgeo lat, long
   *
   * Used to get distance information from a direct call to geocode.  If
   * either $lat or $long are null, set both ipgeo_lat and ipgeo_long to
   * null.
   *
   * $lat and $long are in degrees.
   *
   * @param float
   * @param float
   */
  public function set_ipgeo($lat = null, $long = null)
  {
    if (is_null($lat) || is_null($long))
    {
      $this->ipgeo_lat = null;
      $this->ipgeo_long = null;
    }

    $lat = ($lat > 90) ? 90 : $lat;
    $lat = ($lat <= -90) ? -90 : $lat;

    $long = (($long < -360) || ($long > 360)) ? ($long % 360) : $long;
    $long = ($long > 180) ? ($long - 360) : $long;
    $long = ($long < -180) ? ($long + 360) : $long;

    $this->ipgeo_lat = $lat;
    $this->ipgeo_long = $long;
  }

  /**
   * get ip geolocated data object
   *
   * city, region, country, lat, long is from ip geolocation data (from
   * the last ip geolocation call).
   *
   * @return object
   */
  public function data_ipgeo()
  {
    return (object)array(
      'city' => $this->ipgeo_city,
      'region' => $this->ipgeo_region,
      'country' => $this->ipgeo_country,
      'lat' => $this->ipgeo_lat,
      'long' => $this->ipgeo_long,
    );
  }

  /**
   * get geocoded data object
   *
   * lat, long, distance is from geocoding data (from the last geocoding
   * call).
   *
   * @return object
   */
  public function data_geocode()
  {
    return (object)array(
      'lat' => $this->geocode_lat,
      'long' => $this->geocode_long,
      'distance' => $this->geocode_distance,
    );
  }

  /**
   * get confidence data
   *
   * Combination of data useful for logging: ip address used for ip
   * geolocation, ip geolocated lat/long and geocoded lat/long used to
   * calculate confidence.  Data comes from the last call to method
   * 'confidence'.
   *
   * IP address is in string format.
   *
   * @return object
   */
  public function data_confidence()
  {
    return (object)array(
      'ip_addr' => $this->ip_addr(),
      'ip_lat' => is_numeric($this->ipgeo_lat) ? $this->ipgeo_lat : null,
      'ip_long' => is_numeric($this->ipgeo_long) ? $this->ipgeo_long : null,
      'confidence' => is_numeric($this->confidence) ? $this->confidence : null,
      'geo_lat' => is_numeric($this->geocode_lat) ? $this->geocode_lat : null,
      'geo_long' => is_numeric($this->geocode_long) ? $this->geocode_long : null,
    );
  }

  /**
   * get confidence score of ip address geolocated to physical address
   *
   * If the ip_addr is null or is the same as the stored ip address, do
   * not reset or do ip geolocation.  Use the stored ip geolocation
   * results instead to calculate confidence.
   *
   * If both city and postal code are null, the call to geocode will not
   * change the internal state of the object, so the confidence
   * calculation will be done on stored geocoding data.
   *
   * @param mixed
   * @param string
   * @param string
   * @param string
   * @return float
   */
  public function confidence($ip_addr = null, $city = null, $postalcode = null, $state = null, $country = null)
  {
    $old_ip_addr = $this->ip_addr;
    $this->ip_addr($ip_addr);
    if ($old_ip_addr != $this->ip_addr)
    {
      $this->reset();
      $this->ip_geolocate($ip_addr);
    }

    $this->geocode($city, $postalcode, $state, $country);

    return $this->calculate_confidence();
  }

  /**
   * get confidence score of an ip address compared to known coordinates
   *
   * If $ip_addr is the same or null, don't do another ip geolocation
   * lookup.
   *
   * Sets geocode_lat and geocode_long to $lat and $long.  This allows
   * data_confidence to return a populated data set.  If $lat or $long
   * is null, don't set geocode_lat or geocode_long and use the existing
   * values in the object instead.
   *
   * @param mixed
   * @param float
   * @param float
   * @return float
   */
  public function confidence_coordinates($ip_addr, $lat = null, $long = null)
  {
    $old_ip_addr = $this->ip_addr;
    $this->ip_addr($ip_addr);
    if ($old_ip_addr != $this->ip_addr)
    {
      $this->reset();
      $this->ip_geolocate($ip_addr);
    }

    $this->geocode_lat = (is_null($lat)) ? $this->geocode_lat : $lat;
    $this->geocode_long = (is_null($long)) ? $this->geocode_long : $long;

    $this->geocode_distance = $this->distance($this->ipgeo_lat, $this->ipgeo_long, $this->geocode_lat, $this->geocode_long);

    return $this->calculate_confidence();
  }

  /**
   * internal confidence method
   *
   * Used to calculate confidence assuming that the required fields have
   * already been populated.  So far the only required field is
   * 'geocode_distance'.
   *
   * The confidence score is currently:
   * - 1.0 - if ip and physical distance <= 50km
   * - subtract 0.001 for every km greater than 50km
   *
   * Confidence is 0 if distance is null.
   *
   * @return float
   */
  protected function calculate_confidence()
  {
    if ((!is_numeric($this->geocode_distance)) && empty($this->geocode_distance))
    {
      $this->confidence = 0;
      return $this->confidence;
    }

    // distance in km
    $distance = $this->geocode_distance / 1000;

    if ($distance <= 50)
    {
      $this->confidence = 1.0;
      return $this->confidence;
    }

    $distance -= 50;
    $score = 1.0 - ($distance / 1000);

    $this->confidence = ($score < 0) ? 0 : $score;
    return $this->confidence;
  }

  /**
   * check for a private ip address
   *
   * Return true if internal ip address is null or belongs to a private
   * block.
   *
   * see: http://www.iana.org/assignments/ipv4-address-space/ipv4-address-space.xml
   *
   * @return bool
   */
  public function is_private_ip_addr()
  {
    $ip_addr = $this->ip_addr;

    if (
        is_null($ip_addr) ||
        (($ip_addr >= ip2long_u32('0.0.0.0')) && ($ip_addr <= ip2long_u32('0.255.255.255'))) ||
        (($ip_addr >= ip2long_u32('10.0.0.0')) && ($ip_addr <= ip2long_u32('10.255.255.255'))) ||
        (($ip_addr >= ip2long_u32('127.0.0.0')) && ($ip_addr <= ip2long_u32('127.255.255.255'))) ||
        (($ip_addr >= ip2long_u32('169.254.0.0')) && ($ip_addr <= ip2long_u32('169.254.255.255'))) ||
        (($ip_addr >= ip2long_u32('172.16.0.0')) && ($ip_addr <= ip2long_u32('172.31.255.255'))) ||
        (($ip_addr >= ip2long_u32('192.0.0.0')) && ($ip_addr <= ip2long_u32('192.0.0.255'))) ||
        (($ip_addr >= ip2long_u32('192.0.2.0')) && ($ip_addr <= ip2long_u32('192.0.2.255'))) ||
        (($ip_addr >= ip2long_u32('192.88.99.0')) && ($ip_addr <= ip2long_u32('192.88.99.255'))) ||
        (($ip_addr >= ip2long_u32('192.168.0.0')) && ($ip_addr <= ip2long_u32('192.168.255.255'))) ||
        (($ip_addr >= ip2long_u32('198.18.0.0')) && ($ip_addr <= ip2long_u32('198.19.255.255'))) ||
        (($ip_addr >= ip2long_u32('198.51.100.0')) && ($ip_addr <= ip2long_u32('198.51.100.255'))) ||
        (($ip_addr >= ip2long_u32('203.0.113.0')) && ($ip_addr <= ip2long_u32('203.0.113.255'))) ||
        (($ip_addr >= ip2long_u32('224.0.0.0')) && ($ip_addr <= ip2long_u32('255.255.255.255')))
       )
    {
      return true;
    }

    return false;
  }

  /**
   * call ip geolocation provider
   *
   * This is a wrapper function that calls a specific ip geolocation
   * provider.
   *
   * $ip_addr is passed through to method ip_addr.  Return true if
   * ip geolocation succeeded.  Immediately return true if the ip
   * address provided is the same as the ip address used in the last
   * call to this function.
   *
   * Calling this function with a private ip address will set the
   * ip_geo* member variables to null.
   *
   * ip geolocation data is normalized to all uppercase.
   *
   * @param mixed
   * @return bool
   */
  public function ip_geolocate($ip_addr = null, $provider = "htw")
  {
    // called with the last ip address?
    $old_ip_addr = $this->ip_addr;
    $this->ip_addr($ip_addr);
    if ($old_ip_addr == $this->ip_addr)
    {
      return true;
    }

    // check for private ip addresses
    if ($this->is_private_ip_addr())
    {
      $this->ipgeo_city = null;
      $this->ipgeo_region = null;
      $this->ipgeo_country = null;
      $this->ipgeo_lat = null;
      $this->ipgeo_long = null;

      return true;
    }

    // query ip geolocation provider
    $method = "ip_geolocate_$provider";
    switch ($provider)
    {
      case 'geoplugin' :
        $status = $this->{$method}('json');
        break;
      case 'geoio' :
      case 'htw' :
      case 'maxmind' :
      case 'quova' :
        $status = $this->{$method}();
        break;
    }

    if ($status)
    {
      $this->ipgeo_normalize();
    }

    return $status;
  }

  /**
   * ip geolocation provider: http://www.geoio.com/
   */
  protected function ip_geolocate_geoio()
  {
    $url = "http://api.geoio.com/q.php?key=9HyYjylYPBVKBAM9&qt=geoip&d=pipe&q=" . long2ip($this->ip_addr);
    $reply = $this->curl($url);
    if ($reply !== false)
    {
      $data = explode('|', $reply);

      $this->ipgeo_city = $data[0];
      $this->ipgeo_region = $data[1];
      $this->ipgeo_country = $data[6];
      $this->ipgeo_lat = $data[4];
      $this->ipgeo_long = $data[5];

      return true;
    }

    return false;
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
          $data = json_decode($reply);
          break;
      }

      $this->ipgeo_city = $data->geoplugin_city;
      $this->ipgeo_region = $data->geoplugin_regionCode;
      $this->ipgeo_country = $data->geoplugin_countryCode;
      $this->ipgeo_lat = $data->geoplugin_latitude;
      $this->ipgeo_long = $data->geoplugin_longitude;

      return true;
    }

    return false;
  }

  /**
   * ip geolocation provider: http://geocode.hiretheworld.com/
   */
  protected function ip_geolocate_htw()
  {
    $auth_secret = 'htw geocoding service';
    $auth_algol = 'md5';

    $query = array();
    $query[] = 'ip=' . long2ip($this->ip_addr);
    $query = implode('&', $query);

    $auth = hash_hmac($auth_algol, $query, $auth_secret);
    $url = "http://geocode.hiretheworld.com/$auth/ipgeo?$query";
    $reply = $this->curl($url);
    if (!empty($reply))
    {
      $data = json_decode($reply);

      if ( !empty( $data ) and property_exists($data, 'response') and $data->response > 0)
      {
        $this->ipgeo_city = $data->city;
        $this->ipgeo_region = $data->region;
        $this->ipgeo_country = $data->country;
        $this->ipgeo_lat = $data->lat;
        $this->ipgeo_long = $data->long;

        return true;
      }

    }

    return false;
  }

  /**
   * ip geolocation provider: http://www.maxmind.com/
   */
  protected function ip_geolocate_maxmind()
  {
    $license_key = 'h9BwBlh3qdp2';

    $url = "http://geoip3.maxmind.com/b?l=" . $license_key . "&i=" . long2ip($this->ip_addr);
    $reply = $this->curl($url);
    if ($reply !== false)
    {
      $lines = explode("\n", $reply);
      $data = $lines[count($lines) - 1];
      $data = explode(",",$data);

      $this->ipgeo_city = $data[2];
      $this->ipgeo_region = $data[1];
      $this->ipgeo_country = $data[0];
      $this->ipgeo_lat = $data[3];
      $this->ipgeo_long = $data[4];

      return true;
    }

    return false;
  }

  /**
   * ip geolocation provider: http://developer.quova.com/
   */
  protected function ip_geolocate_quova()
  {
    // set options
    $ipin = long2ip($this->ip_addr);
    $ver = 'v1/';
    $method = 'ipinfo/';
    $apikey = '100.un6fzc7z39g5bxp8n2hf';
    $secret = 'm78mUyW4';
    $timestamp = gmdate('U');
    $sig = md5($apikey . $secret . $timestamp);
    $service = 'http://api.quova.com/';

    $url = $service . $ver . $method . $ipin . '?apikey=' . $apikey . '&sig=' . $sig . '&format=json';
    $reply = $this->curl($url, null, true);
    if ($reply !== false)
    {
      $data = json_decode($reply);

      $this->ipgeo_city = $data->ipinfo->Location->CityData->city;
      $this->ipgeo_region = $data->ipinfo->Location->StateData->state_code;
      $this->ipgeo_country = $data->ipinfo->Location->CountryData->country_code;
      $this->ipgeo_lat = $data->ipinfo->Location->latitude;
      $this->ipgeo_long = $data->ipinfo->Location->longitude;

      return true;
    }

    return false;
  }

  /**
   * normalize ipgeo_* member variables to uppercase
   */
  protected function ipgeo_normalize()
  {
    $vars = get_object_vars($this);
    foreach ($vars as $key => $value)
    {
      if (preg_match('/^ipgeo_/', $key))
      {
        $this->$key = strtoupper($value);
      }

    }

  }

  /**
   * geocoding
   *
   * This is a wrapper function that calls a specific geocoding
   * provider.
   *
   * Pass city, country, and postal code to geocoding method.  This
   * method does not enforce values except that one of city and postal
   * code must be non-null.  Country should ideally be non-null.
   *
   * Geocoding providers should use the ipgeo_lat and ipgeo_long if they
   * are not nul.
   *
   * Return true on success.
   *
   * @param string
   * @param string
   * @param string
   * @param string
   * @return bool
   */
  public function geocode($city = null, $postalcode = null, $state = null, $country = null, $provider = "htw")
  {
    if (is_null($city) && is_null($postalcode))
    {
      return false;
    }

    $this->geocode_city = $city;
    $this->geocode_pc = $postalcode;
    $this->geocode_st = $state;
    $this->geocode_cc = $country;

    $method = "geocode_$provider";
    switch ($provider)
    {
      case 'htw' :
        $status = $this->{$method}();
        break;
    }

    return $status;
  }

  /**
   * geocoding provider: http://geocode.hiretheworld.com/
   */
  protected function geocode_htw()
  {
    $auth_secret = 'htw geocoding service';
    $auth_algol = 'md5';

    $query = array();
    foreach (array('city', 'pc', 'st', 'cc') as $field)
    {
      $varname = "geocode_$field";
      $var = $this->$varname;
      if (!is_null($var))
      {
        $query[] = $field . '=' . rawurlencode($var);
      }

    }

    if ((!is_null($this->ipgeo_lat)) && (!is_null($this->ipgeo_long)))
    {
      $query[] = 'lat=' . $this->ipgeo_lat;
      $query[] = 'lon=' . $this->ipgeo_long;
    }

    $query = implode('&', $query);

    $auth = hash_hmac($auth_algol, $query, $auth_secret);
    $url = "http://geocode.hiretheworld.com/$auth/location?$query";
    $reply = $this->curl($url);
    if (!empty($reply))
    {
      $data = json_decode($reply);

      if ( !empty( $data ) and property_exists($data, 'response') and $data->response > 0)
      {
        $this->geocode_lat = $data->data[0]->latitude;
        $this->geocode_long = $data->data[0]->longitude;

        if (property_exists($data->data[0], 'distance'))
        {
          $this->geocode_distance = $data->data[0]->distance;
        }

        return true;
      }

    }

    return false;
  }

  /**
   * calculate distance between two points
   *
   * use the distance provider at http://geocode.hiretheworld.com
   *
   * @param float
   * @param float
   * @param float
   * @param float
   * @return float
   */
  public function distance($latA, $longA, $latB, $longB)
  {
    $auth_secret = 'htw geocoding service';
    $auth_algol = 'md5';

    $query = array();
    foreach (array('latA', 'longA', 'latB', 'longB') as $field)
    {
      if (!is_numeric(${$field}))
      {
        // invalid parameters into geocode will always result in a 404
        return false;
      }

      $query[] = $field . '=' . floatval(${$field});
    }

    $query = implode('&', $query);

    $auth = hash_hmac($auth_algol, $query, $auth_secret);
    $url = "http://geocode.hiretheworld.com/$auth/distance?$query";
    $reply = $this->curl($url);
    if ($reply !== false)
    {
      $data = json_decode($reply);
      if ((!is_null($data)) && property_exists($data, 'response') && ($data->response > 0))
      {
        return $data->distance;
      }

    }

    return false;
  }

  /**
   * curl wrapper
   *
   * CURL wrapper to make a request to $url, and return the result as a
   * string.  If $post is an array, then include post fields in CURL
   * request.
   *
   * Use ssl if $ssl is true
   *
   * @param string
   * @param array
   * @param bool
   * @return string
   */
  protected function curl($url, $post = null, $ssl = false)
  {
    $ch = curl_init($url);

    curl_setopt($ch, CURLOPT_HEADER, 0);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);

    if (is_array($post))
    {
      curl_setopt($ch, CURLOPT_POST, 1);
      curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
    }

    if ($ssl)
    {
      curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_ANY);
      curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    }

    $reply=curl_exec($ch);
    curl_close($ch);

    return $reply;
  }

}
/* End of file ip_validation.php */
/* Location: ./application/libraries/ip_validation.php */
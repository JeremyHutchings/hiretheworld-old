<?php
  /**
   * IP geolocation cache service
   *
   * Acts as an ip geolocation data source, but is really a caching
   * proxy to an external ip geolocation provider.
   *
   * parameters:
   * - ip: ip address in decimal OR dotted quad form
   *
   * Return data includes:
   * - modified (time)
   * - city
   * - region
   * - country
   * - lat (latitude)
   * - long (longitude)
   */

  class IpgeoService extends BaseService
  {
    // ip address to check (internally stored as an int)
    protected $ip_addr;

    // modified time
    protected $modified;

    // ip geolocated values
    protected $ipgeo_city;
    protected $ipgeo_region;  // state/province code
    protected $ipgeo_country;  // country code
    protected $ipgeo_lat;
    protected $ipgeo_long;

    protected $ipgeo_raw;  // raw data from provider
    protected $ipgeo_provider;  // id of geolocation provider

    /**
     * Process service request.
     */
    public function process()
    {
      $vars = array('ip');

      // check input
      if (!$this->input->want($vars, false))
      {
        $this->setError(404, 'invalid arguments');
        return false;
      }

      // store ip address internally
      $this->ip_addr($this->input->ip);
      if (empty($this->ip_addr))
      {
        $this->setError(404, 'invalid arguments');
        return false;
      }

      // if this is an internal ip, don't do a lookup, and don't store
      // it; just return a bunch of nulls
      if ($this->is_private_ip_addr())
      {
        $this->ipgeo_city = null;
        $this->ipgeo_region = null;
        $this->ipgeo_country = null;
        $this->ipgeo_lat = null;
        $this->ipgeo_long = null;

        $this->obj->modified = time();
        $this->obj->private = 1;
        $this->obj->response = 1;
      }
      elseif ($this->in_cache())
      {
        // look up cached responses
        $this->obj->modified = $this->modified;
        $this->obj->private = 0;
        $this->obj->response = 1;
      }
      elseif ($this->ip_geolocate())
      {
        // make call to external ip geolocation provider
        $this->modified = time();

        // cache external response
        $this->cache_response();

        // populate for return
        $this->obj->modified = $this->modified;
        $this->obj->private = 0;
        $this->obj->response = 1;
      }

      // populate if data is available
      if ($this->obj->response)
      {
        // patch data before it gets returned
        $this->patch_obj();

        $this->obj->city = $this->ipgeo_city;
        $this->obj->region = $this->ipgeo_region;
        $this->obj->country = $this->ipgeo_country;
        $this->obj->lat = $this->ipgeo_lat;
        $this->obj->long = $this->ipgeo_long;

        return true;
      }

      // lookup failure
      $this->setError(404, 'external provider not found');
      return false;
    } // function

    /**
     * look up cache
     *
     * Return true if the stored ip address exists in the cache.  Loads
     * values into member variables on cache hit.
     *
     * @return bool
     */
    protected function in_cache()
    {
      $modified_limit = date('Y-m-d H:i:s', time() - (24 * 60 * 60));

      $stmt = $this->dbh->prepare("SELECT * FROM `ipgeo_cache` WHERE `ip_addr` = :ip_addr AND `modified` > :modified ORDER BY `modified` DESC LIMIT 1");
      $stmt->bindParam(':ip_addr', $this->ip_addr);
      $stmt->bindParam(':modified', $modified_limit);

      if (!$stmt->execute())
      {
        return false;
      }

      $row = $stmt->fetch(PDO::FETCH_ASSOC);
      if ($row === false)
      {
        return false;
      }

      $stmt->closeCursor();

      $this->modified = strtotime($row['modified']);

      $this->ipgeo_city = $row['city'];
      $this->ipgeo_region = $row['region'];
      $this->ipgeo_country = $row['country'];
      $this->ipgeo_lat = $row['lat'];
      $this->ipgeo_long = $row['long'];

      return true;
    }

    /**
     * store response in table
     */
    protected function cache_response()
    {
      $modified = date('Y-m-d H:i:s', $this->modified);

      $stmt = $this->dbh->prepare("INSERT INTO `ipgeo_cache` (`ip_addr`, `modified`, `city`, `region`, `country`, `lat`, `long`, `raw`, `provider`) VALUES (:ip_addr, :modified, :city, :region, :country, :lat, :long, :raw, :provider)");

      $stmt->bindParam(':ip_addr', $this->ip_addr);
      $stmt->bindParam(':modified', $modified);

      $stmt->bindParam(':city', $this->ipgeo_city);
      $stmt->bindParam(':region', $this->ipgeo_region);
      $stmt->bindParam(':country', $this->ipgeo_country);
      $stmt->bindParam(':lat', $this->ipgeo_lat);
      $stmt->bindParam(':long', $this->ipgeo_long);

      $stmt->bindParam(':raw', $this->ipgeo_raw);
      $stmt->bindParam(':provider', $this->ipgeo_provider);

      $stmt->execute();
    }

    /**
     * patch $this->obj before it gets returned
     *
     * Return false if a database lookup failed.  This does not mean
     * that there is an error, but only that a patch was not performed.
     * Return true if a patch was successful or not necessary.
     *
     * @return bool
     */
    protected function patch_obj()
    {
      // CA and US needs to map region strings to codes
      switch ($this->ipgeo_country)
      {
        case 'CA' :
        case 'US' :
          $stmt = $this->dbh->prepare("SELECT `code` FROM `htw_regions` WHERE `cc` = :cc AND `region` = :region LIMIT 1");
          $stmt->bindParam(':cc', $this->ipgeo_country);
          $stmt->bindParam(':region', $this->ipgeo_region);

          if (!$stmt->execute())
          {
            return false;
          }

          $row = $stmt->fetch(PDO::FETCH_ASSOC);
          if ($row === false)
          {
            return false;
          }

          $stmt->closeCursor();

          $this->ipgeo_region = $row['code'];

          break;
      }

      return true;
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
     * check for a private ip address
     *
     * Return true if internal ip address is null or belongs to a private
     * block.
     *
     * see: http://www.iana.org/assignments/ipv4-address-space/ipv4-address-space.xml
     *
     * @return bool
     */
    protected function is_private_ip_addr()
    {
      $ip_addr = $this->ip_addr;

      if (
          is_null($ip_addr) ||
          (($ip_addr >= ip2long('0.0.0.0')) && ($ip_addr <= ip2long('0.255.255.255'))) ||
          (($ip_addr >= ip2long('10.0.0.0')) && ($ip_addr <= ip2long('10.255.255.255'))) ||
          (($ip_addr >= ip2long('127.0.0.0')) && ($ip_addr <= ip2long('127.255.255.255'))) ||
          (($ip_addr >= ip2long('169.254.0.0')) && ($ip_addr <= ip2long('169.254.255.255'))) ||
          (($ip_addr >= ip2long('172.16.0.0')) && ($ip_addr <= ip2long('172.31.255.255'))) ||
          (($ip_addr >= ip2long('192.0.0.0')) && ($ip_addr <= ip2long('192.0.0.255'))) ||
          (($ip_addr >= ip2long('192.0.2.0')) && ($ip_addr <= ip2long('192.0.2.255'))) ||
          (($ip_addr >= ip2long('192.88.99.0')) && ($ip_addr <= ip2long('192.88.99.255'))) ||
          (($ip_addr >= ip2long('192.168.0.0')) && ($ip_addr <= ip2long('192.168.255.255'))) ||
          (($ip_addr >= ip2long('198.18.0.0')) && ($ip_addr <= ip2long('198.19.255.255'))) ||
          (($ip_addr >= ip2long('198.51.100.0')) && ($ip_addr <= ip2long('198.51.100.255'))) ||
          (($ip_addr >= ip2long('203.0.113.0')) && ($ip_addr <= ip2long('203.0.113.255'))) ||
          (($ip_addr >= ip2long('224.0.0.0')) && ($ip_addr <= ip2long('255.255.255.255')))
         )
      {
        return true;
      }

      return false;
    } // function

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
    protected function ip_geolocate($ip_addr = null, $provider = "geoio")
    {
      $this->ip_addr($ip_addr);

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
    } // function

    /**
     * ip geolocation provider: http://www.geoio.com/
     */
    protected function ip_geolocate_geoio()
    {
      $url = "http://api.geoio.com/q.php?key=9HyYjylYPBVKBAM9&qt=geoip&d=pipe&q=" . long2ip($this->ip_addr);
      $reply = $this->curl($url);

      if ($reply !== false)
      {
        $this->ipgeo_raw = $reply;
        $this->ipgeo_provider = 100;

        $data = explode('|', $reply);
        if (($data[0] == 'ACCESS DENIED') || (count($data) <= 6))
        {
          return false;
        }

        $this->ipgeo_city = $data[0];
        $this->ipgeo_region = $data[1];
        $this->ipgeo_country = $data[6];
        $this->ipgeo_lat = $data[4];
        $this->ipgeo_long = $data[5];

        if
        (
          ($this->ipgeo_lat == '') ||
          ($this->ipgeo_long == '')
        )
        {
          return false;
        }

        return true;
      }

      return false;
    } // function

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
        $this->ipgeo_raw = $reply;

        switch ($service)
        {
          case 'php' :
            $data = unserialize($reply);
            $this->ipgeo_provider = 200;
            break;
          case 'json' :
            $reply = preg_replace('/^geoPlugin\((.*?)\)$/s', '$1', $reply);
            $data = json_decode($reply);
            $this->ipgeo_provider = 201;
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
    } // function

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
        $this->ipgeo_raw = $reply;
        $this->ipgeo_provider = 300;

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
    } // function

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
        $this->ipgeo_raw = $reply;
        $this->ipgeo_provider = 400;

        $data = json_decode($reply);

        $this->ipgeo_city = $data->ipinfo->Location->CityData->city;
        $this->ipgeo_region = $data->ipinfo->Location->StateData->state_code;
        $this->ipgeo_country = $data->ipinfo->Location->CountryData->country_code;
        $this->ipgeo_lat = $data->ipinfo->Location->latitude;
        $this->ipgeo_long = $data->ipinfo->Location->longitude;

        return true;
      }

      return false;
    } // function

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

    } // function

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

      $reply = curl_exec($ch);
      curl_close($ch);

      return $reply;
    } // function

  } // class
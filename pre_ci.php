<?
  // Support functions for interfacing with code igniter before code
  // igniter is loaded.
  //
  // Most of these functions are copied from the code igniter libraries
  // and may be simplified.
  //
  // This file is meant to be included inside index_mkt.php.
  // More specifically, it should be included inside a function within
  // index_mkt.php which is why $ci_config_path.php and
  // $ci_dbconfig_path are global.

  global $ci_config_path;
  global $ci_dbconfig_path;

  $ci_config_path = "$application_folder/config/config.php";
  $ci_dbconfig_path = "$application_folder/config/database.php";

  /**
   * Load config array
   *
   * Loading it inside a function to prevent the $config array from
   * spilling out to the general global scope.
   *
   * @access  public (pre-ci)
   * @return  array
   */
  function pre_ci_load_config()
  {
    global $ci_config_path;
    require $ci_config_path;

    return $config;
  }

  /**
   * Load db config array
   *
   * Loading it inside a function to prevent the $config array from
   * spilling out to the general global scope.
   *
   * @access  public (pre-ci)
   * @return  array
   */
  function pre_ci_load_dbconfig()
  {
    global $ci_dbconfig_path;
    global $active_group;
    require $ci_dbconfig_path;

    return $db[$active_group];
  }

  /**
   * Removes permuted noise from the IV + encrypted data, reversing
   * _add_cipher_noise()
   *
   * Function description
   *
   * @access  public
   * @param type
   * @return  type
   */
  function pre_ci_remove_cipher_noise($data, $key)
  {
    $keyhash = sha1($key);
    $keylen = strlen($keyhash);
    $str = '';

    for ($i = 0, $j = 0, $len = strlen($data); $i < $len; ++$i, ++$j)
    {
      if ($j >= $keylen)
      {
        $j = 0;
      }

      $temp = ord($data[$i]) - ord($keyhash[$j]);

      if ($temp < 0)
      {
        $temp = $temp + 256;
      }

      $str .= chr($temp);
    }

    return $str;
  }

  /**
   * Decrypt using Mcrypt
   *
   * @access  public
   * @param string
   * @param string
   * @return  string
   */
  function pre_ci_mcrypt_decode($data, $key)
  {
    $cipher = MCRYPT_RIJNDAEL_256;
    $mode = MCRYPT_MODE_CBC;

    $data = pre_ci_remove_cipher_noise($data, $key);
    $init_size = mcrypt_get_iv_size($cipher, $mode);

    if ($init_size > strlen($data))
    {
      return FALSE;
    }

    $init_vect = substr($data, 0, $init_size);
    $data = substr($data, $init_size);
    return rtrim(mcrypt_decrypt($cipher, $key, $data, $mode, $init_vect), "\0");
  }

  /**
   * Decode
   *
   * Reverses the above process
   *
   * @access  public
   * @param string
   * @param string
   * @return  string
   */
  function pre_ci_decode($string, $key)
  {
    $key = md5($key);

    if (preg_match('/[^a-zA-Z0-9\/\+=]/', $string))
    {
      return FALSE;
    }

    $dec = base64_decode($string);
    if (($dec = pre_ci_mcrypt_decode($dec, $key)) === FALSE)
    {
      return FALSE;
    }

    return $dec;
  }

  /**
   * Unserialize
   *
   * This function unserializes a data string, then converts any
   * temporary slash markers back to actual slashes
   *
   * @access  private
   * @param array
   * @return  string
   */
  function pre_ci_unserialize($data)
  {
    $data = @unserialize(stripslashes($data));

    if (is_array($data))
    {
      foreach ($data as $key => $val)
      {
        if (is_string($val))
        {
          $data[$key] = str_replace('{{slash}}', '\\', $val);
        }
      }

      return $data;
    }

    return (is_string($data)) ? str_replace('{{slash}}', '\\', $data) : $data;
  }

  /**
   * Read cookie from browser
   *
   * Read cookie from browser and run it through the code igniter
   * decoding sequence.  Return an array of cookie values.
   *
   * Return empty array if cookie is not available.
   *
   * @access  public (pre-ci)
   * @param object (std object of config data)
   * @return  array
   */
  function pre_ci_load_cookie($config)
  {
    // Fetch the cookie
    if ( ! isset($_COOKIE[$config->sess_cookie_name]) )
    {
      // no cookie
      return array();
    }

    $session = $_COOKIE[$config->sess_cookie_name];

    // Decrypt the cookie data
    if ($config->sess_encrypt_cookie == TRUE)
    {
      $session = pre_ci_decode($session, $config->encryption_key);
    }
    else
    {
      // encryption was not used, so we need to check the md5 hash
      $hash  = substr($session, strlen($session)-32); // get last 32 chars
      $session = substr($session, 0, strlen($session)-32);

      // Does the md5 hash match?  This is to prevent manipulation of session data in userspace
      if ($hash !==  md5($session.$config->encryption_key))
      {
        return array();
      }
    }

    // Unserialize the session array
    $session = pre_ci_unserialize($session);
    return $session;
  }

  /**
   * Read session user_data values from database
   *
   * Given a session id, load the session user_data values from the
   * database.  The query also searches the old_session_id field.
   *
   * Return empty array if user_data is not available.
   *
   * @access  public (pre-ci)
   * @param object (std object of config data)
   * @param object (std object of config data)
   * @param string
   * @return  array
   */
  function pre_ci_load_session_userdata($config, $dbconfig, $session_id)
  {
    $data = array();

    $link = mysql_connect($dbconfig->hostname, $dbconfig->username, $dbconfig->password);
    if ($link)
    {
      if (mysql_select_db($dbconfig->database, $link))
      {
        $session_id = mysql_real_escape_string($session_id);
        $sql = "SELECT * FROM $config->sess_table_name WHERE session_id = '$session_id' OR old_session_id = '$session_id'";

        $result = mysql_query($sql);
        if ($result)
        {
          $row = mysql_fetch_array($result, MYSQL_ASSOC);
          if ($row)
          {
            $data = pre_ci_unserialize($row['user_data']);
          }

          mysql_free_result($result);
        }

      }

      mysql_close($link);
    }

    return $data;
  }

  /**
   * Get dynamic route
   *
   * Get dynamic route from the database.  {$request_uri, $app_name} is
   * a unique index.
   *
   * Return an array (controller, method) if found, or empty array
   *
   * @access  public (pre-ci)
   * @param string
   * @param string
   * @return  array
   */
  function pre_ci_get_dynamic_route($dbconfig, $request_uri)
  {
    $data = array();

    $link = mysql_connect($dbconfig->hostname, $dbconfig->username, $dbconfig->password);
    if ($link)
    {
      if (mysql_select_db($dbconfig->database, $link))
      {
        $request_uri = preg_replace('/^\/?(.+?)\/?$/', '$1', $request_uri);
        $request_uri = mysql_real_escape_string($request_uri);
        $sql = "SELECT controller, method FROM dynamic_routes WHERE uri = '$request_uri' LIMIT 1";

        $result = mysql_query($sql);
        if ($result)
        {
          $row = mysql_fetch_array($result, MYSQL_ASSOC);
          if ($row)
          {
            $data = array($row['controller'], $row['method']);
          }

          mysql_free_result($result);
        }

      }

      mysql_close($link);
    }

    return $data;
  }

  /**
   * Simple data encryption using mcrypt
   *
   * Return false on error.
   *
   * @access  public
   * @param string
   * @return  string
   */
  function pre_ci_encrypt_data($data, $key)
  {
    $cipher = MCRYPT_RIJNDAEL_256;
    $mode = MCRYPT_MODE_CBC;

    $init_size = mcrypt_get_iv_size($cipher, $mode);
    if ($init_size > strlen($data))
    {
      return FALSE;
    }

    $init_vect = mcrypt_create_iv($init_size, MCRYPT_RAND);
    $crypttext = mcrypt_encrypt($cipher, $key, $data, $mode, $init_vect);

    return $init_vect . $crypttext;
  }

  /**
   * Simple data decryption using mcrypt
   *
   * Return false on error.
   *
   * @access  public
   * @param string
   * @return  string
   */
  function pre_ci_decrypt_data($data, $key)
  {
    $cipher = MCRYPT_RIJNDAEL_256;
    $mode = MCRYPT_MODE_CBC;

    $init_size = mcrypt_get_iv_size($cipher, $mode);
    if ($init_size > strlen($data))
    {
      return FALSE;
    }

    $init_vect = substr($data, 0, $init_size);
    $data = substr($data, $init_size);

    return rtrim(mcrypt_decrypt($cipher, $key, $data, $mode, $init_vect), "\0");
  }

  /**
   * Encode a campaign cookie
   *
   * Campaign cookies are encrypted, base64 encoded, and protected with
   * an md5 HMAC.
   *
   * Campaign cookies are JSON encoded with at least the following
   * fields:
   * - hmac: hash hmac of the entire JSON encoded object (minus the hmac
   *         field)
   * - id: id of the campaign cookie
   *
   * This function will SET hmac in $data.
   *
   * Return false on error.
   *
   * @access  public
   * @param object
   * @return  string
   */
  function pre_ci_encode_campaign_cookie($data)
  {
    // convert $data into an object if it is not already an object
    if ( ! is_object($data) )
    {
      if (is_array($data))
      {
        $data = (object)$data;
      }
      else
      {
        $data = (object)array('id' => $data);
      }

    }

    // we're only interested in the encryption key
    $config = (object)pre_ci_load_config();
    $key = $config->encryption_key;

    // unset the hmac field before json encode so that we don't take
    // the hash of that field
    unset($data->hmac);
    $hmac = hash_hmac('md5', json_encode($data), $key, true);
    $data->hmac = base64_encode($hmac);

    // JSON encode $data before encryption
    $data = json_encode($data);

    // encrypt
    $data = pre_ci_encrypt_data($data, $key);
    if ($data)
    {
      return base64_encode($data);
    }

    return FALSE;
  }

  /**
   * Decode a campaign cookie
   *
   * Campaign cookies are encrypted, base64 encoded, and protected with
   * an md5 HMAC.
   *
   * Campaign cookies are JSON encoded with at least the following
   * fields:
   * - hmac: hash hmac of the entire JSON encoded object (minus the hmac
   *         field)
   * - id: id of the campaign cookie
   *
   * This function will UNSET hmac in $data.
   *
   * Return false on error.
   *
   * @access  public
   * @param string
   * @return  object
   */
  function pre_ci_decode_campaign_cookie($data)
  {
    $config = (object)pre_ci_load_config();
    $key = $config->encryption_key;

    $data = base64_decode($data);
    $data = pre_ci_decrypt_data($data, $key);
    if ($data)
    {
      $data = json_decode($data);
      if ($data)
      {
        // unset the hmac field before json encode so that we don't take
        // the hash of that field
        $hmac = $data->hmac;
        unset($data->hmac);

        if (base64_encode(hash_hmac('md5', json_encode($data), $key, true)) === $hmac)
        {
          return $data;
        }

      }

    }

    return FALSE;
  }
?>
<?php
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

    global $root_path;
    $root_path = (isset($root_path)) ? $root_path : dirname(realpath(__FILE__));

    require $root_path . '/' . $ci_config_path;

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

    global $root_path;
    $root_path = (isset($root_path)) ? $root_path : dirname(realpath(__FILE__));

    require $root_path . '/' . $ci_dbconfig_path;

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

    $dec = pre_ci_base64url_decode($string);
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
    else
    {
      // error handler to log to error log because I'm not sure why this is failing...
      global $active_group;
      error_log("could not log into database server with db config ($active_group): " . json_encode($dbconfig) . json_encode($_SERVER));
    }

    return $data;
  }

  /**
   * Look up encryption settings based on requested $strength
   *
   * $strength can be:
   *               cipher, mode, iv, hmac
   *             ------------------------
   * - [W]eak    : AES128  CBC    0  CRC32
   * - [D]efault : AES128  CBC   16  CRC32
   * - [M]edium  : AES128  CBC   16  MD5
   * - [S]trong  : AES256  CBC   32  SHA1
   *
   * $generate_iv generates an appropriate iv for the encryption
   * settings chosen by $strength
   *
   * Return an object with parameters for use with mcrypt:
   * - strength: strength code
   * - cipher: mcrypt cipher
   * - mode: mcrypt mode
   * - hmac type: hmac algorithm
   * - init_used: how much of the iv is used?
   * - init_size: actual size of the iv
   * - init_vect: iv data (available if $generate_iv is true)
   *
   * @access  public
   * @param string
   * @param bool
   * @return  object
   */
  function pre_ci_crypt_params($strength = null, $generate_iv = false)
  {
    switch ($strength)
    {
      case 'W' :
      {
        $cipher = MCRYPT_RIJNDAEL_128;
        $mode = MCRYPT_MODE_CBC;
        $init_used = 0;
        $hmac = 'crc32';
      }; break;
      case 'M' :
      {
        $cipher = MCRYPT_RIJNDAEL_128;
        $mode = MCRYPT_MODE_CBC;
        $hmac = 'md5';
      }; break;
      case 'S' :
      {
        $cipher = MCRYPT_RIJNDAEL_256;
        $mode = MCRYPT_MODE_CBC;
        $hmac = 'sha1';
      }; break;
      default :
      {
        $strength = 'D';
        $cipher = MCRYPT_RIJNDAEL_128;
        $mode = MCRYPT_MODE_CBC;
        $hmac = 'crc32';
      }
    }

    $init_size = mcrypt_get_iv_size($cipher, $mode);
    $init_used = (isset($init_used)) ? $init_used : $init_size;
    $init_vect = '';
    if ($generate_iv)
    {
      if ($init_used > 0)
      {
        $init_vect = mcrypt_create_iv($init_used, MCRYPT_RAND);
      }
      $init_vect = str_pad($init_vect, $init_size, "\0");
    }

    return (object)array('strength' => $strength, 'cipher' => $cipher, 'mode' => $mode, 'hmac' => $hmac, 'init_used' => $init_used, 'init_size' => $init_size, 'init_vect' => $init_vect);
  }

  /**
   * Simple data encryption using mcrypt
   *
   * $strength is passed through to pre_ci_crypt_params
   *
   * Return false on error.
   *
   * @access  public
   * @param string
   * @param string
   * @param string
   * @return  string
   */
  function pre_ci_encrypt_data($data, $key, $strength = NULL)
  {
    $crypt_params = pre_ci_crypt_params($strength, true);
    if ($crypt_params->init_size > strlen($data))
    {
      return FALSE;
    }

    $crypttext = mcrypt_encrypt($crypt_params->cipher, $key, $data, $crypt_params->mode, $crypt_params->init_vect);

    // only prepend init_used characters of the init_vect
    return substr($crypt_params->init_vect, 0, $crypt_params->init_used) . $crypttext;
  }

  /**
   * Simple data decryption using mcrypt
   *
   * $strength is passed through to pre_ci_crypt_params
   *
   * Return false on error.
   *
   * @access  public
   * @param string
   * @param string
   * @param string
   * @return  string
   */
  function pre_ci_decrypt_data($data, $key, $strength = NULL)
  {
    $crypt_params = pre_ci_crypt_params($strength);
    if ($crypt_params->init_size > strlen($data))
    {
      return FALSE;
    }

    // init_vect may be less than init_size.  If it is, we need to pad
    // with nulls, the same way that pre_ci_crypt_params does it.
    $init_vect = substr($data, 0, $crypt_params->init_used);
    $init_vect = str_pad($init_vect, $crypt_params->init_size, "\0");

    $data = substr($data, $crypt_params->init_used);

    return rtrim(mcrypt_decrypt($crypt_params->cipher, $key, $data, $crypt_params->mode, $init_vect), "\0");
  }

  /**
   * Encode and encrypt an object
   *
   * These objects will be encrypted, base64 encoded, and protected with
   * an md5 HMAC.  The object must have at least one field.
   *
   * This function will UNSET the hmac field in $data.
   *
   * If $data is an array, it will be converted into an object.  If it
   * is a simple value (e.g. int, string), an object will be generated
   * with $data in the 'id' field.
   *
   * $strength is passed through to pre_ci_crypt_params.  This character
   * is prepended to the beginning of the returned data.
   *
   * Return false on error.
   *
   * @access  public
   * @param string
   * @param string
   * @return  string
   */
  function pre_ci_encode_encrypt_object($data, $strength = null)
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
    $key = md5($config->encryption_key);
    $crypt_params = pre_ci_crypt_params($strength);

    // unset the hmac field before json encode so that we don't take
    // the hash of that field
    unset($data->hmac);
    $hmac = hash_hmac($crypt_params->hmac, json_encode($data), $key, true);
    $data->hmac = pre_ci_base64url_encode($hmac);

    // JSON encode $data before encryption
    $data = json_encode($data);

    // encrypt
    $data = pre_ci_encrypt_data($data, $key, $crypt_params->strength);
    if ($data)
    {
      // add the 'strength' marker to the beginning of the string to
      // return
      return $crypt_params->strength . pre_ci_base64url_encode($data);
    }

    return FALSE;
  }

  /**
   * Decode and decrypt an encoded encrypted object
   *
   * These objects are encrypted, base64 encoded, and protected with
   * an md5 HMAC.  The object must have at least one field.
   *
   * This function will UNSET the hmac field in $data.
   *
   * This is a universal decode function that infers the strength of
   * the encryption characteristics from the first character of $data.
   *
   * Return false on error.
   *
   * @access  public
   * @param string
   * @return  object
   */
  function pre_ci_decode_decrypt_object($data)
  {
    // 5 characters is the bare minimum of the data we can accept.  The
    // actual minimum will be more than this.
    if (strlen($data) < 5)
    {
      return FALSE;
    }

    // remove the 'strength' marker from $data before we begin
    $strength = substr($data, 0, 1);
    $data = substr($data, 1);
    $crypt_params = pre_ci_crypt_params($strength);

    $config = (object)pre_ci_load_config();
    $key = md5($config->encryption_key);

    $data = pre_ci_base64url_decode($data);
    $data = pre_ci_decrypt_data($data, $key, $crypt_params->strength);
    if ($data)
    {
      $data = json_decode($data);
      if ($data)
      {
        // unset the hmac field before json encode so that we don't take
        // the hash of that field
        $hmac = $data->hmac;
        unset($data->hmac);

        if (pre_ci_base64url_encode(hash_hmac($crypt_params->hmac, json_encode($data), $key, true)) === $hmac)
        {
          return $data;
        }

      }

    }

    return FALSE;
  }

  /**
   * Base64 encode (URL variant)
   *
   * This is a standard base64 encoding that substitues "-_" for "+/"
   * and removes trailing padding.
   *
   * @access  public
   * @param string
   * @return  string
   */
  function pre_ci_base64url_encode($str)
  {
    return strtr(rtrim(base64_encode($str), '='), '+/', '-_');
  }

  /**
   * Base64 decode (URL variant)
   *
   * This is a standard base64 decoding that substitues "-_" for "+/"
   * and removes trailing padding.  This is backward compatible with
   * standard base64 encoding.
   *
   * @access  public
   * @param string
   * @return  string
   */
  function pre_ci_base64url_decode($str)
  {
    return base64_decode(strtr($str, '-_', '+/'));
  }

?>
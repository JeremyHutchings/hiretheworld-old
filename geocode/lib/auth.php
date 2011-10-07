<?php
  /**
   * handle authentication
   * - should be require'd from index.php
   */

  class AuthLib
  {
    // Demo hmac string that will always authenticate.  If we don't want
    // demo to always authenticate, set it to an invalid string (e.g.
    // the empty string).
    protected static $demo_hmac = 'demo';

    /**
     * See authencation description in index.php header comment
     *
     * Authenticates hmac embedded within uri.  Exit with error if
     * authentication fails.
     *
     * Uses global $auth_secret and $auth_algol.
     *
     * Optional parameter is request uri.  If that is not given, get the
     * request uri from the $_SERVER superglobal.
     *
     * @param string
     */
    public static function http($uri = null)
    {
      global $auth_secret;
      global $auth_algol;

      $uri = (is_null($uri)) ? $_SERVER['REQUEST_URI'] : $uri;
      if (preg_match('/^\/?(\w+)/', $uri, $uri_matches) &&
          preg_match('/\?(.+)$/', $uri, $query_matches))
      {
        $http_hmac = $uri_matches[1];
        $http_query = $query_matches[1];
        $query_hmac = hash_hmac($auth_algol, $http_query, $auth_secret);

        // allow 'demo' to authenticate
        if ($http_hmac == self::$demo_hmac)
        {
          return;
        }
        elseif ($http_hmac != $query_hmac)
        {
          echo "auth failed";
          header("HTTP/1.1 403 Forbidden");
          exit();
        }

      }
      else
      {
        echo "auth required";
        header("HTTP/1.1 403 Forbidden");
        exit();
      }

    } // function

    /**
     * Connect to mysql database using the $creds array.
     * Return connection link or exit on failure.
     *
     * @param array
     * @return resource
     */
    public static function db($creds)
    {
      try
      {
        $dbh = new PDO("mysql:host={$creds['hostname']};dbname={$creds['database']};charset=UTF-8", $creds['username'], $creds['password'], array(PDO::ATTR_PERSISTENT => true));
      }
      catch (PDOException $e)
      {
        echo "db error";
        header("HTTP/1.1 503 Service Unavailable");
        exit();
      }

      return $dbh;
    } // function

  } // class

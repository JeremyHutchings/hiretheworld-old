<?php
  /**
   * This is the router for the geocode server.
   *
   * All requests are authenticated by an md5 hmac with a shared secret.
   * The hmac is calculated on the entire query string (and only on the
   * query string part: i.e. does not include the '?' prefix).  The
   * hmac is sent as the first segment of the url and is the hex output
   * of the md5 hash_hmac.
   *
   * Service handlers are determined by parsing the request URI and
   * stripping off the query string.  Service access files are
   * encapsulated in classes and are autoloaded by php.
   *
   * Database access is provided by this file and is always accessible.
   */

  ////////////////////////////////////////////////////////
  // configuration                                      //
  ////////////////////////////////////////////////////////

  // auth_secret
  $auth_secret = 'htw geocoding service';
  $auth_algol = 'md5';

  // mysql credentials
  // - these only need to be for a read-only user
  $db_creds['hostname'] = 'b403f1da2b939a1942cdc9d6e333d4ec7051309b.rackspaceclouddb.com';
  $db_creds['username'] = 'geocode';
  $db_creds['password'] = 'geocode';
  $db_creds['database'] = 'geocode';

  // paths
  // - includes trailing slash
  define('ROOT', dirname(realpath($_SERVER['SCRIPT_FILENAME'])) . '/');

  ////////////////////////////////////////////////////////
  // autoloading support                                //
  ////////////////////////////////////////////////////////

  /**
   * autoloads from the search directories (defined in $search)
   * - format of each $name is Name$Type
   *   - loads from the $Type directory
   *   - $Type is an element in the $search array
   * - throws 404 if not found
   *
   * @param string
   */
  function autoloader($name)
  {
    // go through $search array for valid types
    $search = array('lib', 'service');
    foreach ($search as $type)
    {
      $Type = ucfirst($type);
      $regex = "/^(.+?)$Type\$/";
      if (preg_match($regex, $name, $matches))
      {
        $filename = ROOT . $type . '/' . strtolower($matches[1]) . '.php';
        if (file_exists($filename))
        {
          require_once($filename);
          return;
        }

      }

    }

    // throw a 404 because a required class is not found
    HeaderLib::generic_404("$name not found");
    exit();
  }

  spl_autoload_register('autoloader');

  ////////////////////////////////////////////////////////
  // authentication                                     //
  ////////////////////////////////////////////////////////

  // authenticate request
  AuthLib::http($_SERVER['REQUEST_URI']);

  // connect to db
  $dbh = AuthLib::db($db_creds);

  ////////////////////////////////////////////////////////
  // routing and service                                //
  ////////////////////////////////////////////////////////

  // determine routing from request uri
  $http_uri = $_SERVER['REQUEST_URI'];
  if (!preg_match('/^\/?\w+\/(\w+)/', $http_uri, $matches))
  {
    HeaderLib::generic_404('no service');
    exit();
  }

  // class names begin with an uppercase character
  // - services are suffixed with 'Service'
  $service = ucfirst($matches[1]);
  $service .= 'Service';

  // creating a class of $service will try to autoload the correct class
  // in 'lib'.  If the class does not exist, the autoloader will output
  // a 404 header.
  $serviceObj = new $service;

  // call method service in $serviceObj
  if ($serviceObj->service())
  {
    // output json encoded object
    echo json_encode($serviceObj->obj);
  }
  elseif (property_exists($serviceObj->obj, 'rcode'))
  {
    HeaderLib::generic($serviceObj->obj->rcode, $serviceObj->obj->reason);
  }

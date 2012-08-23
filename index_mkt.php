<?php
  // This is a wedge that we insert into index.php right before we
  // define the APPPATH constant.  We can't insert it after because
  // we can't redefine a constant.
  //
  // If the request does not go to a known application path, we will
  // divert to the marketing wrapper.
  //
  // There are two options to divert to the marketing wrapper: static
  // pages, and code igniter pages.  Static pages take precedence and
  // are located in the trunk/mkt/static directory.  Code igniter pages
  // are located somewhere else inside trunk/mkt.
  //
  // We also do security checks for any files that are directly included
  // to make sure that they are not trying to access a path at a higher
  // level than the path we are currently on.

  // Get $request_uri (also used later) and correct it if necessary
  // - correct backslashes into forward slashes
  // - collapse duplicated slashes
  $raw_request_uri = $_SERVER['REQUEST_URI'];
  $request_uri = $raw_request_uri;
  $request_uri = preg_replace('/\\\/', '/', $request_uri);
  $request_uri = preg_replace('/\/+/', '/', $request_uri);

  // Redirect to a proper url if we get a malformed url.
  if ($raw_request_uri != $request_uri)
  {
    header("Location: $request_uri", true, 301);
    exit();
  }

  // Define marketing locations:
  //
  // Marketing home (static) page: this is the page we serve if a
  // request comes in for the domain root.  Remember to include leading
  // forward slash!
  //
  // If this page does not exist in mkt/static, we will divert to the
  // marketing application's handler for the root page.
  $mkt_home_page = '/mkthome';

  // paths for the marketing wrapper
  $mkt_path = 'mkt';
  $mkt_path_static = 'mkt/static';
  $mkt_path_app = 'mkt/application';
  $mkt_path_view = $mkt_path_app . '/views';

  // read in list of application paths (directly into array $appdirs)
  require_once('app_paths.php');

  /**
   * handle campaign cookies
   *
   * Look for the campaign 'get' code and turn it into a cookie (to be
   * sent out to the user's browser immediately).
   * Otherwise, if you find a cookie named campaign, add that value to
   * the value array.
   */
  function index_mkt_handle_campaign()
  {

    $campaign_get_trigger = 'c';
    $campaign_cookie_name = 'campaign';
    $campaign_cookie_expire = 5 * 365 * 24 * 60 * 60;

    /**
     * If the campaign trigger is set in the URL, see if there's a
     * cookie already.  If so, check if the cookie is old-style (string)
     * or new-style (array).  Convert old-style to new, and append the
     * campaign code to the list.  If not, create a cookie and add the
     * value.
     */
    if (isset($_GET[$campaign_get_trigger]))
    {
      $data = trim($_GET[$campaign_get_trigger]);
      if (!empty($data))
      {
        if (isset($_COOKIE[$campaign_cookie_name]))
        {
          $campaign = pre_ci_decode_decrypt_object($_COOKIE['campaign']);
          $code = isset($campaign->code);
          $codearray = isset($campaign->codearray);

          // If using old style of campaign cookie (string), convert to new style (array).
          if ($code)
          {
            $campaign->codearray = array($campaign->code);
            $campaign->code = '';
          }

          // If using new style, just add the new data as long as it isn't already in the array.
          if ($codearray && !in_array($data, $campaign->codearray))
          {
            $campaign->codearray[] = $data;
          }

          // Re-encrypt the cookie and set it.
          $cookie = pre_ci_encode_encrypt_object($campaign);
          setcookie($campaign_cookie_name, $cookie, time() + $campaign_cookie_expire, '/');
        }

        else
        {
          // If there isn't a campaign cookie set, create the cookie using the data given.
          $campaign->codearray = array($data);
          $cookie = pre_ci_encode_encrypt_object($campaign);
          setcookie($campaign_cookie_name, $cookie, time() + $campaign_cookie_expire, '/');
        }

      }

    }

  }

  /**
   * handle promo codes in url
   *
   * Look for the promo codes in the url and set a cookie to hold that
   * promo code for use in any upcoming project or contest.
   */
  function index_mkt_handle_promocodes()
  {
    $coupon_get_trigger = 'coupon';
    $coupon_cookie_name = 'coupon';
    $coupon_cookie_expire = 60 * 60;

    // if there is data in the get, then conditionally set the coupon
    // cookie.
    if (isset($_GET[$coupon_get_trigger]))
    {
      $data = trim($_GET[$coupon_get_trigger]);
      if (!empty($data))
      {
        setcookie($coupon_cookie_name, $data, time() + $coupon_cookie_expire, '/');

        // This variable will be used inside the auth hook function
        // checkCouponCode() to display a success message.
        global $coupon_check;
        $coupon_check = true;
      }

    }

  }

  /**
   * handle root document
   *
   * Return the name of the root file ($mkt_root) or the empty string if
   * we are currently logged in.  If we return the empty string, the
   * request should be handled by the application.
   *
   * @param   string
   * @return  string
   */
  function index_mkt_handle_root($mkt_root)
  {
    $config = (object)pre_ci_load_config();
    $dbconfig = (object)pre_ci_load_dbconfig();

    $cookie = pre_ci_load_cookie($config);
    if (count($cookie) && isset($cookie['session_id']))
    {
      $session_id = $cookie['session_id'];
      $user_data = pre_ci_load_session_userdata($config, $dbconfig, $session_id);

      if (isset($user_data['auth_user_id']))
      {
        // auth_user_id is available, which means that we're logged in
        return '';
      }

    }

    return $mkt_root;
  }

  /**
   * export session data into the global variable space
   *
   * Create a new member: 'logged_in' as boolean.  Return object
   * containing session data or null if session does not exist.
   *
   * @return object
   */
  function index_mkt_session_data()
  {
    static $cached_data = null;
    if (is_object($cached_data))
    {
      return $cached_data;
    }

    $config = (object)pre_ci_load_config();
    $dbconfig = (object)pre_ci_load_dbconfig();

    $cookie = pre_ci_load_cookie($config);
    if (count($cookie) && isset($cookie['session_id']))
    {
      $session_id = $cookie['session_id'];
      $user_data = pre_ci_load_session_userdata($config, $dbconfig, $session_id);

      $user_data['auth_user_id'] = (empty($user_data['auth_user_id'])) ? null : $user_data['auth_user_id'];
      $user_data['auth_user_name'] = (empty($user_data['auth_user_name'])) ? 'not available': $user_data['auth_user_name'];
      $user_data['logged_in'] = (!empty($user_data['auth_user_id']));

      $cached_data = (object)$user_data;
      return $cached_data;
    }

    return null;
  }

  /**
   * scan database routes
   *
   * Return the result of pre_ci_run_db_routing.
   *
   * @param   string
   * @return  integer|false
   */
  function index_mkt_run_db_routing($request_uri)
  {
    $dbconfig = (object)pre_ci_load_dbconfig();
    return pre_ci_run_db_routing($dbconfig, $request_uri);
  }

  /**
   * send cache control headers
   *
   * Scoped in this file so that the function is available everywhere.
   *
   * $data is the data stream to calculate an e-tag for - the e-tag is
   *   the md5 of $data
   * $max_age is the cache age in seconds (default at 86400 seconds)
   *
   * If we can can send a 304 header, exit immediately since we won't
   * have to do any more processing.
   *
   * @param   string
   * @param   string (date)
   * @param   integer
   */
  function index_mkt_cache_headers($data = NULL, $last_modified = NULL, $max_age = NULL)
  {
    $HTTPDateFormat = 'D, d M Y H:i:s';

    $request_headers = apache_request_headers();

    $max_age = is_null($max_age) ? 86400 : $max_age;
    header("Cache-Control: max-age=$max_age");

    $expires = gmdate($HTTPDateFormat, time() + $max_age);
    header("Expires: $expires GMT");

    // Check last modified first so that we can skip the md5 later on if
    // we can 304.
    if ($last_modified)
    {
      $last_modified = gmdate($HTTPDateFormat, $last_modified);
      if ((isset($request_headers['If-Modified-Since'])) && ($request_headers['If-Modified-Since'] === "$last_modified GMT"))
      {
        header('Not Modified', true, 304);
        exit();
      }

      header("Last-Modified: $last_modified GMT");
    }

    // Generate e-tag with md5.  Not the fastest function, but it works.
    if ($data)
    {
      $etag = md5($data);
      if ((isset($request_headers['If-None-Match'])) && ($request_headers['If-None-Match'] === "\"$etag\""))
      {
        header('Not Modified', true, 304);
        exit();
      }

      header("ETag: \"$etag\"");
    }

  }

  /**
   * send cache invalidation headers
   *
   * Scoped in this file so that the function is available everywhere.
   *
   * Send cache invalidation headers to make sure that this page is not
   * cached.
   */
  function index_mkt_cache_invalidation_headers()
  {
    header("Cache-Control: no-cache, no-store, max-age=0, must-revalidate");
    header("Expires: Thu, 01 Jan 1970 00:00:00 GMT");
    header("Pragma: no-cache");
  }

  /**
   * handle static files
   *
   * Exit on success or fall through.
   */
  function index_mkt_handle_static($root_path, $request_uri)
  {
    global $mkt_path;
    global $mkt_path_app;
    global $mkt_path_static;

    $full_mkt_path = $root_path . '/' . $mkt_path;
    $full_mkt_path_app = $root_path . '/' . $mkt_path_app;
    $full_mkt_path_static = $root_path . '/' . $mkt_path_static;

    // Get user data from session
    $user_data = index_mkt_session_data();

    ////////////////////////////////////////////////////////
    // handle statics                                     //
    ////////////////////////////////////////////////////////

    // mime: detect mime type and send headers
    // cache: send cache headers
    // direct: send file out directly without running through php
    $static_ext_elements = array(
      '' => (object)array(
        'mime' => true,
        'cache' => true,
        'direct' => true,
      ),
      'php' => (object)array(
        'mime' => false,
        'cache' => false,
        'direct' => false,
      ),
      'html' => (object)array(
        'mime' => false,
        'cache' => true,
        'direct' => true,
      ),
    );

    // decode $request_uri because e.g. a space in a filename is valid
    $request_uri = urldecode($request_uri);

    // strip off trailing slash from request uri
    $request_uri = preg_replace('/\/$/', '', $request_uri);

    // strip off query string
    // - this is correct even for multiple '?' because regx is greedy
    $request_file = preg_replace('/\/?\?.*$/', '', $request_uri);

    // just to be safe, restrict file names to the following regx and
    // also limit the length
    if (preg_match('/[^a-zA-Z0-9\.\-_\/]/', $request_file) || (strlen($request_file) > 255))
    {
      header('HTTP/1.0 400 Bad Request', true);
      include($full_mkt_path_app . '/errors/error_404.php');
      exit();
    }

    // Check if the file exists in static - first without an additional
    // extension, then going through the predefined list of extensions.
    $static_ext = '';
    $static_ext_element = each($static_ext_elements);

    // If a file already has an extension, see if it is one of the
    // supported extensions.
    $static_file = realpath($full_mkt_path_static . $request_file);
    if ( $static_file && ( ! is_dir($static_file) ) )
    {
      // either the file has no extension, or an extension was already
      // provided
      $path_parts = pathinfo($static_file);

      // override extension if it is a known type
      if (isset($path_parts['extension']))
      {
        $ext = $path_parts['extension'];
        if (isset($static_ext_elements[$ext]))
        {
          $static_ext = $ext;
        }

      }

    }
    else
    {
      // search one of the supported extensions
      while (( (! $static_file) || is_dir($static_file) ) && ($static_ext_element = each($static_ext_elements)))
      {
        $static_ext = $static_ext_element['key'];
        $static_file = realpath($full_mkt_path_static . $request_file . '.' . $static_ext);
      }

    }

    // windows support: change back slashes to forward slashes
    $full_mkt_path_static = preg_replace('/\\\/', '/', $full_mkt_path_static);
    $static_file = preg_replace('/\\\/', '/', $static_file);

    // security check to see if we're below the marketing root path
    if (
        $static_ext_element &&
        (strlen($full_mkt_path_static) <= strlen($static_file)) &&
        (strncmp($full_mkt_path_static, $static_file, strlen($full_mkt_path_static)) === 0)
       )
    {
      $static_cfg = $static_ext_elements[$static_ext];

      if ($static_cfg->mime)
      {
        // check mime
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $static_file);
        finfo_close($finfo);

        // send out mime header
        header("Content-Type: $mime");
      }

      if ($static_cfg->direct)
      {
        $contents = file_get_contents($static_file);

        if ($static_cfg->cache)
        {
          index_mkt_cache_headers($contents, filemtime($static_file));
        }

        echo $contents;
      }
      else
      {
        // before we do a direct include, define the constant
        // MKTBASEPATH that will be available to $static_file
        define('MKTBASEPATH', $full_mkt_path);

        // include general helper
        include('mkt/helpers/general_helper.php');

        // direct include
        include($static_file);
      }

      // done after we go to static
      exit();
    }

  }

  ////////////////////////////////////////////////////////
  // main entry point                                   //
  ////////////////////////////////////////////////////////

  // pre_ci.php needs to be available to at least some parts of the main
  // application, and to all code paths going into marketing.  Load it
  // here unconditionally because it is cheaper than doing checks
  // against the database to see when it is needed.
  require_once('pre_ci.php');

  // Handle campaign cookies for both the marketing and application
  // pages.
  index_mkt_handle_campaign();
  index_mkt_handle_promocodes();

  // Recall that $request_uri was set at the top of this file.

  // Decide if we want to go to the marketing or application pages based
  // on the top level directory of the request.
  $request_array = preg_split('/[\/\?]/', $request_uri);
  $request_dir = isset($request_array[1]) ? $request_array[1] : '';
  $request_dir = strtolower($request_dir);

  if ($request_dir === '')
  {
    // handle special case for root
    // - index_mkt_handle_root returns '' if we're logged in
    // - this works because $request_uri is only considered by the mkt
    //   static handler.  If the static handler falls through, the mkt
    //   application handler grabs its own version of the url (and does
    //   not use $request_uri).
    $request_uri = index_mkt_handle_root($mkt_home_page);

    // If we will be showing the marketing root, we need to send cache
    // invalidation headers for internet explorer.  No other browsers
    // are affected by this problem.
    if ($request_uri !== '')
    {
      index_mkt_cache_invalidation_headers();
    }

  }

  // need to handle db routing here because we might need to redirect
  // a path that is already handled in $appdirs
  // - $db_routing_subsystem === 0 means that we should be doing db
  //   routing inside the APP side.
  // - $db_routing_subsystem < 0 means that we should handle the
  //   request on the marketing side regardless of what $app_dirs
  //   contains.
  $db_routing_subsystem = index_mkt_run_db_routing($request_uri);

  if ( ($request_uri !== '') &&
       (($db_routing_subsystem < 0) || (!isset($appdirs[$request_dir]))) &&
       ($db_routing_subsystem !== 0)
     )
  {
    $db_routing_subsystem = (is_numeric($db_routing_subsystem)) ? abs($db_routing_subsystem) : $db_routing_subsystem;

    // if we get into here, we are not in the normal set of paths for
    // the application side

    // divert to marketing if it is not an application directory
    $root_path = dirname(realpath(__FILE__));

    index_mkt_handle_static($root_path, $request_uri);

    ////////////////////////////////////////////////////////
    // handle dynamics                                    //
    // - the require_once BASEPATH... must NOT be in a    //
    //   function scope                                   //
    ////////////////////////////////////////////////////////

    // change application path to marketing/aplication
    $mkt_path_app = $root_path . '/' . $mkt_path_app;
    define('APPPATH', $mkt_path_app . '/');
    define('VIEWPATH', $mkt_path_view . '/');

    // this needs to be defined as well for compatibility
    define('APPNAME', 'HTW');

    // Done after we go to marketing.  Do NOT fall through to the
    // application because we have already run a code igniter loop.
    require_once BASEPATH . 'core/CodeIgniter.php';
    exit();
  }

  // don't need to know about $db_routing_subsystem anymore
  unset($db_routing_subsystem);

  // Fall through to the application because we should NOT divert to
  // marketing.  This is the end of the current file.
?>

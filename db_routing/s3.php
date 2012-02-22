<?
  /**
   * rewriting module for s3
   */

  /**
   * freelance jobs view
   * - rewrite to a 302 because we need to re-generate an authenticated
   *   link every time
   */
  function db_routing_handler_auth(&$mode, $key, $target, $request_uri)
  {
    // only handle 301 and 302 redirects
    switch ($mode)
    {
      case 301 :
      case 302 :
      case 303 :
      case 307 :
        break;
      default :
        return null;
    }

    // auth handler expects container to be split out
    if (preg_match('/^:(\w+):(\w+):([^:]+):(.+)$/', $target, $matches))
    {
      $container = $matches[3];
      $resource = $matches[4];

      // rewrite mode to 307 (which will be re-written to 302 for
      // HTTP/1.0 clients
      $mode = 307;

      // hard-coded path to s3_auth_helper.php
      require_once(BASEPATH . '../application/helpers/s3_auth_helper.php');

      // for some reason get_link runs its return value through
      // htmlentities
      return html_entity_decode(get_link($container, $resource));
    }

    return false;
  }

  /**
   * freelance jobs view
   * - can 301 to a non-authenticated target
   */
  function db_routing_handler_noauth(&$mode, $key, $target, $request_uri)
  {
    // only handle 301 and 302 redirects
    switch ($mode)
    {
      case 301 :
      case 302 :
      case 303 :
      case 307 :
        break;
      default :
        return null;
    }

    // auth handler expects container to be split out
    if (preg_match('/^:(\w+):(\w+):([^:]+):(.+)$/', $target, $matches))
    {
      $container = $matches[3];
      $resource = $matches[4];

      // hard-coded path to s3_auth_helper.php
      require_once(BASEPATH . '../application/helpers/s3_auth_helper.php');

      // for some reason get_link runs its return value through
      // htmlentities
      return html_entity_decode(get_link($container, $resource, false));
    }

    return false;
  }

?>
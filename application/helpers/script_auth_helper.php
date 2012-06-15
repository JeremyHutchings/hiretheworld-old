<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

  /**
   * authenticate script
   *
   * May be run in the constructor of a script controller to control
   * access to the entire controller.  Exit if the current session can
   * not be authenticated.
   *
   * If this function returns, the script should be allowed to continue.
   */
  function script_auth()
  {
    // allow local access
    $SERVER_ADDR = $_SERVER['SERVER_ADDR'];
    $REMOTE_ADDR = $_SERVER['REMOTE_ADDR'];
    if ($SERVER_ADDR != $REMOTE_ADDR)
    {
      // allow keyed access to UPC code of crystal light.
      $ci = &get_instance();
      for ($i = 1; $i <= $ci->uri->total_segments(); $i++)
      {
        $verification = $ci->uri->segment($i);
        if ($verification === '6810006839')
        {
          // if we don't return, we'll eventually need to call exit()
          // inside the parent conditional
          return;
        }

      }

      // verification not found
      exit();
    }

  }

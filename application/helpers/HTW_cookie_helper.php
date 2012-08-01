<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

  function create_conversion_cookie( $project )
  {
    $contest_cookie_name = 'conversion_cookie';
    $contest_cookie_expire = 5 * 365 * 24 * 60 * 60;
    $cookie_object->id = $project->id;
    $contest_cookie = pre_ci_encode_encrypt_object( $cookie_object );
    setcookie($contest_cookie_name, $contest_cookie, time() + $contest_cookie_expire, '/');
  }

  function expire_conversion_cookie( $project )
  {
    $contest_cookie_name = 'conversion_cookie';
    $contest_cookie_expire = 0;
    $cookie_object->id = $project->id;
    $contest_cookie = pre_ci_encode_encrypt_object( $cookie_object );
    setcookie($contest_cookie_name, $contest_cookie, time() + $contest_cookie_expire, '/');
  }

  function expire_fr_cookie( $cookie_name )
  {
    $job_cookie_expire = 0;
    $cookie_object = new stdClass();
    $cookie_object->id = 0;
    $job_cookie = pre_ci_encode_encrypt_object( $cookie_object );
    $res = setcookie($cookie_name, $job_cookie, time() + $job_cookie_expire, '/');
  }
?>

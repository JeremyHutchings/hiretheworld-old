<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed'); 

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

  function create_HoN_cookie($project, $email = null)
  {
    $cookie_name = 'hon_' . $project->id;
    $cookie_expire = 5 * 365 * 24 * 60 * 60;
    $cookie_value = !empty($email) ? $email : md5(mt_rand(0,2000) . strtotime('now') . substr("something totally random", mt_rand(0,10), mt_rand(11, 18)));
    setcookie($cookie_name, $cookie_value, time() + $cookie_expire, '/');

    return $cookie_value;
  }

  function HoN_vote_count_cookie($project, $value)
  {
    $cookie_name = 'hon_vote_count_' . $project->id;
    $cookie_expire = 5 * 365 * 24 * 60 * 60;
    $cookie_value = !empty($value) ? $value : 1;
    setcookie($cookie_name, $cookie_value, time() + $cookie_expire, '/');
  }

  function expire_HoN_cookies( $project )
  {
    $contest_cookie_expire = 0;
    setcookie('hon_' . $project->id, $contest_cookie, time() + $contest_cookie_expire, '/'); 
    setcookie('hon_vote_count_' . $project->id, $contest_cookie, time() + $contest_cookie_expire, '/'); 
  }
?>

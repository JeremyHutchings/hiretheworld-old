<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

  function tweet($account, $message)
  {
    $CI =& get_instance();
    $CI->load->library('tweet');

    if (ENVIRONMENT == 'production')
    {
        if($account=='design')
        {
         /* $CI->config->item('tweet_access_token');
          $CI->tweet->set_tokens(array('oauth_token' => $CI->config->item('tweet_dc_access_token'), 'oauth_token_secret' => $CI->config->item('tweet_dc_token_secret')));

          $CI->tweet->call('post', 'statuses/update', array('status' => $message));
          $CI->tweet->logout();*/
        }
        elseif($account=='projects')
        {
         /* $CI->config->item('tweet_access_token');
          $CI->tweet->set_tokens(array('oauth_token' => $CI->config->item('tweet_fr_access_token'), 'oauth_token_secret' => $CI->config->item('tweet_fr_token_secret')));

          $CI->tweet->call('post', 'statuses/update', array('status' => $message));
          $CI->tweet->logout();*/
        }
    }
    elseif (ENVIRONMENT != 'production')
    {
      $CI->config->item('tweet_access_token');
       $CI->tweet->set_tokens(array('oauth_token' => $CI->config->item('tweet_dev_access_token'), 'oauth_token_secret' => $CI->config->item('tweet_dev_token_secret')));

       if($account=='design')
          $message= 'DESIGN: ' . $message;
       elseif($account=='projects')
          $message= 'PROJECTS: ' . $message;

        $CI->tweet->call('post', 'statuses/update', array('status' => $message));
        $CI->tweet->logout();
    }
  }
?>
<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

  function tweet($account, $message)
  {
    $ci = &get_instance();
    $ci->load->library('tweet');

    if (ENVIRONMENT == 'production')
    {
      if($account=='design')
      {
        $ci->tweet->set_tokens(array('user_token' => $ci->config->item('tweet_dc_access_token'), 'user_secret' => $ci->config->item('tweet_dc_token_secret'), 'oauth_token' => $ci->config->item('tweet_dc_access_token'), 'oauth_token_secret' => $ci->config->item('tweet_dc_token_secret')));

        $ci->tweet->call('post', 'statuses/update', array('status' => $message));
        $ci->tweet->logout();
      }
      elseif($account=='projects')
      {
        $ci->tweet->set_tokens(array('user_token' => $ci->config->item('tweet_fr_access_token'), 'user_secret' => $ci->config->item('tweet_fr_token_secret'), 'oauth_token' => $ci->config->item('tweet_fr_access_token'), 'oauth_token_secret' => $ci->config->item('tweet_fr_token_secret')));

        $ci->tweet->call('post', 'statuses/update', array('status' => $message));
        $ci->tweet->logout();
      }
      elseif($account=='main')
      {
        $ci->tweet->set_tokens(array('user_token' => $ci->config->item('tweet_htw_access_token'), 'user_secret' => $ci->config->item('tweet_htw_token_secret'), 'oauth_token' => $ci->config->item('tweet_htw_access_token'), 'oauth_token_secret' => $ci->config->item('tweet_htw_token_secret')));

        $ci->tweet->call('post', 'statuses/update', array('status' => $message));
        $ci->tweet->logout();
      }
    }
    elseif (ENVIRONMENT != 'production')
    {
      $ci->tweet->set_tokens(array('user_token' => $ci->config->item('tweet_dev_access_token'), 'user_secret' => $ci->config->item('tweet_dev_token_secret'), 'oauth_token' => $ci->config->item('tweet_dev_access_token'), 'oauth_token_secret' => $ci->config->item('tweet_dev_token_secret')));

      if($account=='design')
        $message= 'DESIGN: ' . $message;
      elseif($account=='projects')
        $message= 'PROJECTS: ' . $message;
      elseif($account=='main')
        $message= 'MAIN: ' . $message;

      $ci->tweet->call('post', 'statuses/update', array('status' => $message));
      $ci->tweet->logout();
    }
  }
?>
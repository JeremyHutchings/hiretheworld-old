<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

  function tweet($account, $message)
  {
    $ci = &get_instance();
    $ci->load->library('tweet');

    if (ENVIRONMENT == 'production')
    {
      switch ($account)
      {
        case 'design' :
          $ci->tweet->set_tokens(array(
            'user_token'          => $ci->config->item('tweet_dc_access_token'),
            'user_secret'         => $ci->config->item('tweet_dc_token_secret'),
            'oauth_token'         => $ci->config->item('tweet_dc_access_token'),
            'oauth_token_secret'  => $ci->config->item('tweet_dc_token_secret')
          ));
          break;
        case 'projects' :
          $ci->tweet->set_tokens(array(
            'user_token'          => $ci->config->item('tweet_fr_access_token'),
            'user_secret'         => $ci->config->item('tweet_fr_token_secret'),
            'oauth_token'         => $ci->config->item('tweet_fr_access_token'),
            'oauth_token_secret'  => $ci->config->item('tweet_fr_token_secret')
          ));
          break;
        case 'main' :
          $ci->tweet->set_tokens(array(
            'user_token'          => $ci->config->item('tweet_htw_access_token'),
            'user_secret'         => $ci->config->item('tweet_htw_token_secret'),
            'oauth_token'         => $ci->config->item('tweet_htw_access_token'),
            'oauth_token_secret'  => $ci->config->item('tweet_htw_token_secret')
          ));
          break;
        default :
          // invalid account
          return;
      }

    }
    elseif (ENVIRONMENT != 'production')
    {
      $ci->tweet->set_tokens(array(
        'user_token'          => $ci->config->item('tweet_dev_access_token'),
        'user_secret'         => $ci->config->item('tweet_dev_token_secret'),
        'oauth_token'         => $ci->config->item('tweet_dev_access_token'),
        'oauth_token_secret'  => $ci->config->item('tweet_dev_token_secret')
      ));

      switch ($account)
      {
        case 'design' :
          $message = 'DESIGN: ' . $message;
          break;
        case 'projects' :
          $message = 'PROJECTS: ' . $message;
          break;
        case 'main' :
          $message = 'MAIN: ' . $message;
          break;
        default :
          // retain $message as-is
          break;
      }

    }

    $ci->tweet->call('post', '1/statuses/update', array('status' => $message));
    $ci->tweet->logout();
  }

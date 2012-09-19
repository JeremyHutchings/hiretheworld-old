<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

  function get_link($container, $resource, $authenticate = true)
  {
// FILE NAME: s3querystringauthentication.php
// DESCRIPTION: Uses your access and secret keys to create access links for files that are not publicly accessible.
// CREATOR: George Pearce, with help from http://moourl.com/li5ab
// LICENSE: GNU GPL
// LAST UPDATED: 14thAUG2008

// This script requires PHP to be able to use the hash_hmac function, if you don't have this, ask your host, or get a hostgator account, as it works on there ( IN TESTING )
// if you want to remove the password (ish) protection, remove the above and the } else { exit; } from the bottom of the script.
    $bucket = $container; // replace this with the name of your bucket, or use $_GET['bucket'] if you want to be able to select a bucket in the address bar.
    if( $authenticate )
    {
      $AWS_S3_KEY = 'AKIAJEQUNA5JPPDTAGTA'; // replace this with your AWS S3 key
      $AWS_S3_SECRET = 'QJ2JI+uNguWK8dSrpXOf5/b3iwqq+z8ef2t4lG8Y'; // replace this with your secret key.
      $expires = time()+3600; // This allows 5 minutes before the policy expires, in which case you can just form another one. The number is seconds from the current time.
      if(strlen($resource) == 0)
      {
        // need to exit because this method is called from another method
        exit_cleanup();
      }
      $string_to_sign = "GET\n\n\n".$expires."\n/".$bucket."/".$resource;
      $signature = urlencode(base64_encode((hash_hmac("sha1", utf8_encode($string_to_sign), $AWS_S3_SECRET, TRUE))));

      $authentication_params = 'AWSAccessKeyId='.$AWS_S3_KEY;
      $authentication_params.= '&Expires='.$expires;
      $authentication_params.= '&Signature='.$signature;

      $link = 'https://s3.amazonaws.com/'.$bucket.'/'.$resource.'?'.$authentication_params;
    }
    else
      $link = 'https://s3.amazonaws.com/'.$bucket.'/'.$resource;

    return htmlentities($link); // Voila!
// This script was written by George Pearce, with plenty of help from the people on the AWS developer forum.  Especially this post, which helped me greatly - http://moourl.com/li5ab
// You are free to do as you wish with this script, but as always, I do not guarentee it's safety, security and I am not liable for anything that happens as a result of using this script.
// THIS SCRIPT IS COVERED BY THE GNU GPL License. You may use it and do as you wish with it, but you may not remove the credits to myself and to the post on the AWS forum that helped me. You may not offer this as your own product.
// KEEP YOUR SECRET KEY SECRET! This script will not show it, but if your php fails then the entire source of this code may end up being shown - put it somewhere that people won't access it. This script does not send anyone your secret key, it simply uses it to generate a link.

  }

<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

// We expect all files to be uploaded before the controllers are run
function checkFileUploadsComplete()
{
  foreach($_FILES as $f)
  {
    switch($f['error'])
    {
      case 0:
      case 4:
        continue 2;
      default:
        exit(1);
    }
  }
}

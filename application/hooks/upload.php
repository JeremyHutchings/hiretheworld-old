<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

// We expect all files to be uploaded before the controllers are run
function checkFileUploadsComplete()
{
  // files may be named
  foreach($_FILES as $f)
  {
    if (is_array($f['error']))
    {
      // each name may be a file array
      foreach ($f['error'] as $key => $value)
      {
        switch ($f['error'][$key])
        {
          case 0:
          case 4:
          {
            continue 2;
          }
          default:
          {
            exit(1);
          }

        }

      }

    }
    else
    {
      switch ($f['error'])
      {
        case 0:
        case 4:
        {
          continue 2;
        }
        default:
        {
          exit(1);
        }

      }

    }

  }

}

<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

function delete_directory($directory)
{
  $files = get_dir_file_info($directory);
  foreach ( $files as $file )
  {
    unlink( $file['server_path'] );
  }
  $files = scandir($directory);
  rmdir( $directory );
}

/**
 * overwriting the CI function to use PHP's native finfo
 * stuff.
 */
  function get_mime_by_info($file)
  {
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($finfo, realpath($file));
    finfo_close($finfo);
    return $mime_type;
  }

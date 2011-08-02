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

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
	function get_mime_by_extension($file)
	{
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($finfo, $file);
    finfo_close($finfo);
    return $mime_type;
  }


  function create_thumb($image_config, $objectname, $objectdata, $bucketname, $content_type, $watermark_config = null)
  {
    $CI = &get_instance();
    $CI->load->library('image_lib');
    $CI->load->library('s3');
    $CI->load->helper('file');

    $CI->image_lib->clear();
    $CI->image_lib->initialize($image_config);
    $CI->image_lib->resize();

    if( $watermark_config )
    {
      $CI->image_lib->clear();
      $CI->image_lib->initialize($watermark_config);
      $CI->image_lib->image_overlay();
    }
    
    return $CI->s3->putObject($objectname, $objectdata, $bucketname, 'authenticated-read', $content_type, null, true);
  }


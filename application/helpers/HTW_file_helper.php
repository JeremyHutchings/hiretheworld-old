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

  // @todo: Re-Implement this function in the file model in the future
  function create_thumb($image_config, $objectname, $bucketname, $watermark_config = null)
  {
    $CI = &get_instance();
    $CI->load->library('image_lib');
    $CI->load->library('s3');
    $CI->load->helper('file');

    $CI->image_lib->clear();
    $CI->image_lib->initialize($image_config);
    if( !$CI->image_lib->resize() )
      return false;
    $objectdata = file_get_contents($image_config['new_image']);
    $content_type = get_mime_by_info($image_config['new_image']);
    if( $watermark_config )
    {
      $CI->image_lib->clear();
      $CI->image_lib->initialize($watermark_config);
      $CI->image_lib->image_overlay();
      $objectdata = file_get_contents($watermark_config['new_image']);
    }

    return $CI->s3->putObject($objectname, $objectdata, $bucketname, 'authenticated-read', $content_type, null, true);
  }

  function convert_to_png($file)
  {
    $ci = & get_instance();
    $ci->load->library('image_lib');
    $ci->image_lib->clear();
    $config['quality'] = 100;
    $config['source_image'] = $file;

    $ci->image_lib->initialize($config);
    $ci->image_lib->convert();
    unlink( $file );
  }


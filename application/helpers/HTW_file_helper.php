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

  // Check for Office 2007+ files
  // Mime types from http://filext.com/faq/office_mime_types.php
  $zipTypes = array('application/zip', 'application/x-zip', 'application/x-zip-compressed');
  $extensions = array(
    '.docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    '.dotx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.template',
    '.xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    '.xltx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.template',
    '.pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
    '.potx' => 'application/vnd.openxmlformats-officedocument.presentationml.template',
    '.ppsx' => 'application/vnd.openxmlformats-officedocument.presentationml.slideshow'
  );
  $extension = pathinfo(realpath($file), PATHINFO_EXTENSION);
  if (in_array($mime_type, $zipTypes) && in_array($extension['extension'], $extensions))
  {
    $mime_type = $extensions[$extension['extension']];
  }
  elseif ($mime_type == "application/pdf" && $extension == ".ai")
  {
    $mime_type = "application/illustrator";
  }

  return $mime_type;
}

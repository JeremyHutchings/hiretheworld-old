<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Takes two strings and creates a badge image.
 *
 * @param  string $type  first label to put on the badge
 * @param  [type] $price [description]
 * @return [type]        [description]
 */
function pricing_badge($label, $price)
{
  if( empty($label) || empty($price) )
    return '';

  // Remove any special characters for the file name
  $file_label = preg_replace('[^0-9a-zA-Z]', '', $label);
  $file_price = preg_replace('[^0-9a-zA-Z]', '', $price);

  $file_name =  $file_label . '_' . $file_price . '.png';
  $file_path = APPPATH . '../assets_cache/images/' . $file_name;

  if( !file_exists($file_path) )
  {
    $badge_path = APPPATH . 'images/icon/empty_badge.png';
    $badge = imagecreatefrompng($badge_path);

  }

  return $file_path;
}
<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Given a width and an image resource
 * this function returns a new image with width set to the given width
 *  - height is calculated by the delta_width ratio
 */
function resize_image_to_width($img, $width)
{
  $img_width = imagesx($img);
  $img_height = imagesy($img);

  $ratio = $width / $img_width;
  $height = $img_height * $ratio;

  $new_image = imagecreatetruecolor($width, $height);

  imagecolortransparent($new_image);

  imagealphablending($new_image, false);
  $color = imagecolorallocatealpha($new_image, 0, 0, 0, 127);
  imagefill($new_image, 0, 0, $color);
  imagesavealpha($new_image, true);

  imagecopyresampled($new_image, $img, 0, 0, 0, 0, $width, $height, $img_width, $img_height);
  return $new_image;
}

function crop_image($img, $width, $height = null)
{
  $img_width = imagesx($img);
  $img_height = imagesy($img);

  if( !isset($height) )
  {
    $ratio = $width / $img_width;
    $height = $img_height * $ratio;
  }

  $new_image = imagecreatetruecolor($width, $height);

  imagecolortransparent($new_image);

  imagealphablending($new_image, false);
  $color = imagecolorallocatealpha($new_image, 0, 0, 0, 127);
  imagefill($new_image, 0, 0, $color);
  imagesavealpha($new_image, true);

  imagecopy ( $new_image , $img , 0 ,0 , ($img_width - $width) /2 , ($img_height - $height) / 2 , $img_width , $img_height );
  return $new_image;
}


/**
 * Takes two strings and creates a badge image.
 *   - Checks for
 */
function pricing_badge($label, $price, $angle = 18, $empty_file = 'images/icon/empty_badge.png')
{
  if( empty($label) || empty($price) )
    return '';

  // Remove any special characters for the file name
  $file_label = preg_replace('/[^0-9a-zA-Z]+/', '_', $label);
  $file_price = preg_replace('/[^0-9a-zA-Z]+/', '_', $price);

  $file_name =  strtolower($file_label . '_' . $file_price . '.png');
  $file_path = APPPATH . '../assets_cache/images/' . $file_name;

  // Make sure we don't have a cached version
  if( !file_exists($file_path) )
  {
    $price_font_size = 8;
    $label_font_size = 18;

    $y_offset = 0;
    $x_offset = 0;

    // Read the empty badge file
    $badge_path = APPPATH . $empty_file;
    $badge_empty = imagecreatefrompng($badge_path);

    imagesavealpha($badge_empty, true);

    $orig_width = imagesx($badge_empty);
    $orig_height = imagesy($badge_empty);

    // Fonts we can use
    $gothic_bold = APPPATH . 'fonts/GOTHICB.TTF';
    $gothic = APPPATH . 'fonts/GOTHIC.TTF';
    $arial = APPPATH . 'fonts/Arial.ttf';

    // Initialize some colors we will be using
    $black = imagecolorallocate($badge_empty, 0, 0, 0);
    $white = imagecolorallocate($badge_empty, 0xFF, 0xFF, 0xFF);
    $grey  = imagecolorallocate($badge_empty, 0x43, 0x3F, 0x3F);
    $transparent = imageColorAllocateAlpha($badge_empty, 255, 255, 255, 127);
    $black_transparent = imagecolorallocatealpha($badge_empty, 0, 0, 0, 127);

    // Calculate the size of our image to fit all the text
    $label_size = imagettfbbox($label_font_size, 0, $gothic_bold, $label);
    $label_width = $label_size[2] - $label_size[0] + 35;
    $label_height = ($label_width / $orig_width) * $orig_height;

    $badge = imagecreatetruecolor($label_width, $label_height);

    imagefill($badge, 0, 0, $black_transparent);
    imagesavealpha($badge, true);

    // Place the first line centered horizontally and half way vertically
    $label_y = $label_height / 2;
    $text_x = ($label_width - $label_size[2] - $label_size[0]) / 2;

    imagettftext($badge, $label_font_size, 0, $text_x, $label_y + ($y_offset * ($label_width / $orig_width)), $black, $gothic_bold, $label);
    imagettftext($badge, $label_font_size, 0, $text_x + 1, $label_y + ($y_offset * ($label_width / $orig_width)), $grey, $gothic_bold, $label);

    $badge = resize_image_to_width($badge, $orig_width);

    imagesavealpha($badge, true);

    // price font size is dependent on the image width after resizing
    $price_size = imagettfbbox($price_font_size, 0, $arial, $price);

    // Place the price line under the label and centered horizontally
    $price_width = $price_size[2] - $price_size[0];
    $price_height = abs($price_size[7] - $price_size[1]);

    $price_x = ($orig_width - $price_width) / 2;
    $price_y = ($orig_height / 2) + $price_height;

    imagettftext($badge, $price_font_size, 0, $price_x + 2, $price_y + 2 + $y_offset, $white, $arial, $price);
    imagettftext($badge, $price_font_size, 0, $price_x + 1, $price_y + 2 + $y_offset, $black, $arial, $price);

    // Rotate the image back
    $badge = imagerotate($badge, -1 * $angle, $transparent);
    $badge = crop_image($badge, $orig_width, $orig_height);

    imagecopy($badge_empty, $badge, 0, 0, 0, 0, $orig_width, $orig_height);

    // Save the result
    imagepng($badge_empty, APPPATH . '../assets_cache/images/' . $file_name);
  }

  return '/assets_cache/images/' . $file_name;
}
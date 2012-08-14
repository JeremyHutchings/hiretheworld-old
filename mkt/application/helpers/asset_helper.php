<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

function get_assets($path)
{
  $assets = array();
  $assets['style_sheets'] = array();
  $assets['scripts'] = array();
  $assets['external_scripts'] = array();
  $assets['code'] = '';
  $assets['category'] = '';

  $ci = &get_instance();
  switch($path)
  {
  /* assets for blog controller */
  case 'blog':
    $assets['category'] = 'blog';
    $assets['scripts'] = array('jquery/form.js');
  break;

   /* assets for home controller */
  case 'home/index':
    $assets['style_sheets'] = array('home/index.css');
    $assets['category'] = 'home';
    break;
  case 'home/howItWorks':
    $assets['style_sheets'] = array('home/how-it-works.css');
    $assets['category'] = 'how-it-works';
    $assets['feedback_widget'] = true;
    break;
  case 'home/careers':
    $assets['style_sheets'] = array('home/careers.css');
    $assets['category'] = 'home';
    break;
  case 'home/contactUs':
    $assets['style_sheets'] = array('home/contact-us.css');
    $assets['category'] = 'contact';
    break;
  case 'home/help':
    $assets['scripts'] = array('home/help.js');
    $assets['category'] = 'help';
    break;
  }

  return $assets;
}
?>

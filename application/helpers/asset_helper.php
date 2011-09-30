<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

function get_assets($path)
{
  $assets = array();
  $assets['style_sheets'] = array();
  $assets['style_sheets_conditional'] = array();
  $assets['scripts'] = array();
  $assets['external_scripts'] = array();
  $assets['code'] = '';
  $assets['category'] = '';

  $ci = &get_instance();
  $site = $ci->config->getSite();
  if ($site == 2) // Design contests
  {
    switch($path)
    {
      /* assets for entries controller */
    case 'entries/add':
<<<<<<< HEAD
      $assets['style_sheets'] = array('HTW/tooltip.css','designtourney/header.css','designtourney/discussion.css');
      $assets['scripts'] = array('jquery/prompt.js','jquery/tooltip.js','jquery/validate.js','jquery/form.js','designtourney/entries/form.js','jquery/modal.js','designtourney/projects/view.js');
      $assets['category'] = 'projects';
      $assets['code'] = '<script type="text/javascript" src="https://static.addtoany.com/menu/page.js"></script>';
      break;
    case 'entries/view':
      $assets['style_sheets'] = array('HTW/tooltip.css','designtourney/header.css','designtourney/discussion.css','designtourney/mkt.css');
      $assets['scripts'] = array('jquery/reverseorder.js','jquery/validate.js','jquery/form.js','jquery/modal.js','jquery/tooltip.js','jquery/imagecenter.js','designtourney/projects/view.js','designtourney/entries/view.js','jquery/timeago.js');
      $assets['category'] = 'projects';
      $assets['code'] = '<script type="text/javascript" src="https://static.addtoany.com/menu/page.js"></script>';
      break;
    case 'entries/codeofconduct':
      $assets['style_sheets'] = array('designtourney/codeofconduct.css');
      $assets['scripts'] = array('jquery/validate.js', 'designtourney/entries/code-of-conduct.js');
      break;
=======
      $assets['style_sheets'] = array('HTW/tooltip.css', 'HTW/headers.css', 'HTW/tables.css', 'HTW/frames.css', 'HTW/icons.css', 'HTW/button-tabs.css','designtourney/discussion.css');
      $assets['scripts'] = array('jquery/prompt.js','jquery/tooltip.js','jquery/validate.js','jquery/form.js','designtourney/entries/form.js','jquery/modal.js','designtourney/projects/view.js');
      $assets['category'] = 'projects';
      $assets['code'] = '<script type="text/javascript" src="https://static.addtoany.com/menu/page.js"></script>';
      break;
    case 'entries/view':
      $assets['style_sheets'] = array('HTW/tooltip.css','designtourney/header.css','designtourney/discussion.css','designtourney/mkt.css','designtourney/entry.css');
      $assets['scripts'] = array('jquery/reverseorder.js','jquery/validate.js','jquery/form.js','jquery/modal.js','jquery/tooltip.js','jquery/imagecenter.js','designtourney/projects/view.js','designtourney/entries/view.js','jquery/timeago.js');
      $assets['category'] = 'projects';
      $assets['code'] = '<script type="text/javascript" src="https://static.addtoany.com/menu/page.js"></script>';
      break;
    case 'entries/codeofconduct':
      $assets['style_sheets'] = array('designtourney/codeofconduct.css');
      $assets['scripts'] = array('jquery/validate.js', 'designtourney/entries/code-of-conduct.js');
      break;
>>>>>>> master

      /* assets for projects controller */
    case 'projects/featured':
      $assets['style_sheets'] = array('designtourney/list.css');
      $assets['scripts'] = array('designtourney/projects/list.js');
      $assets['category'] = 'browse';
      break;
    case 'projects/create':
      $assets['style_sheets'] = array('HTW/tooltip.css', 'designtourney/form.css');
      $assets['scripts'] = array('jquery/ui.js', 'jquery/tooltip.js', 'jquery/progressbar.js', 'designtourney/projects/form.js', 'designtourney/projects/prizes.js', 'jquery/validate.js');
      $assets['category'] = 'projects';
      break;
    case 'projects/nda':
      $assets['scripts'] = array('jquery/validate.js', 'designtourney/projects/nda.js');
      break;
    case 'projects/viewEntries':
      $assets['style_sheets'] = array('HTW/tooltip.css', 'HTW/headers.css', 'HTW/tables.css', 'HTW/frames.css', 'HTW/icons.css', 'HTW/button-tabs.css', 'HTW/pagination.css', 'HTW/rating.css', 'designtourney/entries.css', 'designtourney/rate.css', 'designtourney/discussion.css', 'designtourney/mkt.css');
      $assets['scripts'] = array('jquery/tooltip.js', 'jquery/modal.js', 'jquery/reverseorder.js', 'jquery/rating.js', 'jquery/dragsort.js','jquery/ui.js', 'jquery/draggable.js', 'jquery/dialog.js', 'jquery/form.js', 'jquery/validate.js', 'designtourney/projects/view.js','designtourney/projects/entries.js', 'jquery/timeago.js');
      $assets['category'] = 'projects';
      $assets['code'] = '<script type="text/javascript" src="https://static.addtoany.com/menu/page.js"></script>';
      break;
    case 'projects/viewBrief':
      $assets['style_sheets'] = array('HTW/tooltip.css', 'HTW/headers.css', 'HTW/tables.css', 'HTW/frames.css', 'HTW/icons.css', 'HTW/button-tabs.css', 'HTW/slider.css', 'designtourney/discussion.css', 'designtourney/mkt.css');
      $assets['scripts'] = array('jquery/reverseorder.js', 'jquery/modal.js', 'jquery/validate.js', 'jquery/form.js', 'jquery/tooltip.js', 'designtourney/projects/view.js', 'jquery/timeago.js', 'jquery/slider.js');
      $assets['category'] = 'projects';
      $assets['code'] = '<script type="text/javascript" src="https://static.addtoany.com/menu/page.js"></script>';
      break;
    case 'projects/preview':
      $assets['style_sheets'] = array('HTW/tooltip.css', 'designtourney/preview.css');
      $assets['scripts'] = array('jquery/tooltip.js', 'designtourney/projects/preview.js');
      break;
    case 'projects/payment':
      $assets['scripts'] = array('jquery/validate.js', 'designtourney/projects/payment.js', 'jquery/draggable.js');
      break;
    case 'projects/addOns':
      $assets['style_sheets'] = array('HTW/tooltip.css', 'HTW/headers.css', 'HTW/tables.css', 'HTW/frames.css', 'HTW/icons.css', 'HTW/button-tabs.css', 'designtourney/discussion.css');
      $assets['scripts'] = array('jquery/validate.js', 'jquery/tooltip.js', 'designtourney/projects/view.js', 'designtourney/projects/add-ons.js', 'jquery/timeago.js');
      break;
    case 'projects/wrapUp':
      $assets['style_sheets'] = array('HTW/tooltip.css', 'HTW/slider.css', 'HTW/tables.css', 'HTW/headers.css', 'HTW/button-tabs.css', 'HTW/icons.css', 'HTW/frames.css', 'designtourney/wrap-up.css', 'HTW/rating.css', 'designtourney/discussion.css', 'designtourney/mkt.css');
      $assets['scripts'] = array('jquery/tooltip.js', 'jquery/rating.js', 'jquery/validate.js', 'jquery/form.js', 'designtourney/projects/view.js', 'designtourney/projects/wrap-up.js', 'jquery/modal.js', 'jquery/timeago.js');
      $assets['category'] = 'projects';
      $assets['code'] = '<script type="text/javascript" src="https://static.addtoany.com/menu/page.js"></script>';
      break;
      /*
      case 'projects/pdf':
        $assets['style_sheets'] = array('designtourney/view.css', 'HTW/tooltip.css'); 
        $assets['scripts'] = array('jquery/tooltip.js','jquery/modal.js','jquery/validate.js','jquery/form.js','designtourney/projects/view.js'); 
        $assets['category'] = 'projects';
        $assets['code'] = '<script type="text/javascript" src="https://static.addtoany.com/menu/page.js"></script>';
      break;*/
    case 'projects/mine':
      $assets['style_sheets'] = array('HTW/portal.css');
      $assets['category'] = 'mine';
      break;
    case 'projects/watched':
      $assets['style_sheets'] = array('designtourney/list.css');
      $assets['category'] = 'projects';
      break;
    case 'projects/all':
      $assets['style_sheets'] = array('HTW/pagination.css','designtourney/list.css');
      $assets['scripts'] = array('designtourney/projects/list.js');
      $assets['category'] = 'browse';
      break;
    case 'projects/newProject':
      $assets['style_sheets'] = array('HTW/tooltip.css', 'designtourney/new.css', 'designtourney/budget-level.css', 'path-to-x.css','HTW/tooltip.css', 'HTW/slider.css', 'HTW/modal.css', 'HTW/fallr.css');
      $assets['scripts'] = array('jquery/tooltip.js', 'jquery/jquery.tipTip.min.js', 'designtourney/projects/tip-tip-run.js', 'jquery/ui.js','jquery/slider.js', 'jquery/form.js', 'jquery/selectToSlider.js', 'jquery/modal.js','jquery/fallr.js', 'designtourney/projects/new.js');
      $assets['category'] = 'projects';
      $assets['style_sheets_conditional'] = array('<!--[if IE 7]><link rel="stylesheet" type="text/css" href="'.site_url('application/css/path-to-x-ie7.css').'" /><![endif]-->');
      break;
    }
  }
  elseif ($site == 4) // Idea-contests
  {
    switch($path)
    {
      /* assets for entries controller */
    case 'entries/add':
      $assets['style_sheets'] = array('HTW/tooltip.css','idea-contests/header.css','idea-contests/discussion.css');
      $assets['scripts'] = array('jquery/prompt.js','jquery/tooltip.js','jquery/validate.js','jquery/form.js','idea-contests/entries/form.js','jquery/modal.js','idea-contests/projects/view.js');
      $assets['category'] = 'projects';
      $assets['code'] = '<script type="text/javascript" src="https://static.addtoany.com/menu/page.js"></script>';
      break;
    case 'entries/view':
      $assets['style_sheets'] = array('HTW/tooltip.css','idea-contests/header.css','HTW/rating.css', 'HTW/portal.css', 'idea-contests/text_gallery.css', 'idea-contests/simplerating.css', 'HTW/pagination.css', );
      $assets['scripts'] = array('jquery/reverseorder.js','jquery/validate.js','jquery/form.js','jquery/modal.js','jquery/tooltip.js','jquery/imagecenter.js','idea-contests/projects/view.js','idea-contests/entries/view.js', 'jquery/rating.js', 'jquery/simplerating.js','jquery/timeago.js');
      $assets['category'] = 'projects';
      $assets['code'] = '<script type="text/javascript" src="https://static.addtoany.com/menu/page.js"></script>';
      break;

      /* assets for projects controller */
    case 'projects/create':
      $assets['style_sheets'] = array('HTW/ui.css','HTW/tooltip.css', 'idea-contests/form.css');
      $assets['scripts'] = array('jquery/ui.js','jquery/tooltip.js','jquery/progressbar.js','idea-contests/projects/form.js', 'idea-contests/projects/prizes.js','jquery/validate.js');
      $assets['category'] = 'projects';
      break;
    case 'projects/nda':
      $assets['scripts'] = array('jquery/validate.js','idea-contests/projects/nda.js');
      break;
    case 'projects/viewEntries':
      $assets['style_sheets'] = array('HTW/tooltip.css','idea-contests/header.css','HTW/rating.css', 'HTW/portal.css', 'idea-contests/text_gallery.css', 'idea-contests/simplerating.css', 'HTW/pagination.css','idea-contests/discussion.css');
      $assets['scripts'] = array('jquery/modal.js', 'jquery/reverseorder.js', 'jquery/tooltip.js','jquery/rating.js','jquery/dialog.js','jquery/form.js', 'jquery/simplerating.js', 'jquery/validate.js','idea-contests/projects/view.js', 'idea-contests/projects/text_gallery.js', 'jquery/sortElements.js', 'jquery/pagination.js', 'jquery/blockUI.js','jquery/timeago.js');
      $assets['category'] = 'projects';
      $assets['code'] = '<script type="text/javascript" src="https://static.addtoany.com/menu/page.js"></script>';
      break;
    case 'projects/viewBrief':
      $assets['style_sheets'] = array('HTW/tooltip.css','idea-contests/header.css','idea-contests/discussion.css');
      $assets['scripts'] = array('jquery/reverseorder.js','jquery/modal.js','jquery/validate.js','jquery/form.js', 'jquery/tooltip.js', 'idea-contests/projects/view.js','jquery/timeago.js');
      $assets['category'] = 'projects';
      $assets['feedback_widget'] = true;
      break;
    case 'projects/preview':
      $assets['style_sheets'] = array('HTW/tooltip.css','idea-contests/preview.css');
      $assets['scripts'] = array('jquery/tooltip.js', 'idea-contests/projects/preview.js');
      break;
    case 'projects/payment':
      $assets['scripts'] = array('jquery/validate.js','idea-contests/projects/payment.js','jquery/draggable.js');
      break;
    case 'projects/addOns':
      $assets['style_sheets'] = array('HTW/tooltip.css','idea-contests/header.css','idea-contests/discussion.css');
      $assets['scripts'] = array('jquery/validate.js','jquery/tooltip.js','idea-contests/projects/view.js','idea-contests/projects/add-ons.js','jquery/timeago.js');
      break;
    case 'projects/wrapUp':
      $assets['style_sheets'] = array('HTW/tooltip.css','idea-contests/header.css','idea-contests/wrap-up.css','HTW/rating.css','idea-contests/discussion.css');
      $assets['scripts'] = array('jquery/tooltip.js','jquery/rating.js','jquery/validate.js','jquery/form.js','idea-contests/projects/view.js', 'idea-contests/projects/wrap-up.js','jquery/timeago.js');
      $assets['category'] = 'projects';
      $assets['feedback_widget'] = true;
      break;
    /*
    case 'projects/pdf':
      $assets['style_sheets'] = array('idea-contests/view.css', 'HTW/tooltip.css');
      $assets['scripts'] = array('jquery/tooltip.js','jquery/modal.js','jquery/validate.js','jquery/form.js','idea-contests/projects/view.js');
      $assets['category'] = 'projects';
      $assets['code'] = '<script type="text/javascript" src="https://static.addtoany.com/menu/page.js"></script>';
    break;
     */
    case 'projects/mine':
      $assets['style_sheets'] = array('idea-contests/list.css');
      $assets['category'] = 'mine';
      break;
    case 'projects/watched':
      $assets['style_sheets'] = array('idea-contests/list.css');
      $assets['category'] = 'projects';
      break;
    case 'projects/all':
      $assets['style_sheets'] = array('HTW/pagination.css','idea-contests/list.css');
      $assets['scripts'] = array('idea-contests/projects/list.js');
      $assets['category'] = 'browse';
      break;
    case 'projects/newProject':
      $assets['style_sheets'] = array('HTW/tooltip.css','idea-contests/new.css');
      $assets['scripts'] = array('jquery/tooltip.js','idea-contests/projects/new.js');
      $assets['category'] = 'projects';
      break;
    }
  }
  elseif ($site == 5) // Viral video contests
  {
    switch($path)
    {
    case 'home/home':
      $assets['scripts']=
        array(
          'viral-contests/videos/swfobject.js',
          'viral-contests/videos/videos.js'
        );
      break;
    case 'home/plot':
      $assets['scripts']=
        array(
          'jquery/plot.js',
          'plot.js',
          'jquery/pieRenderer.js'
        );
      $assets['style_sheets']=
        array(
          'HTW/plot.css'
        );
      break;
    case 'home/intro':
      $assets['scripts']=
        array(
          'home/intro.js',
          'jquery/tooltip.js'
        );
      $assets['style_sheets']=
        array(
          'home/intro.css',
          'HTW/portal.css',
          'HTW/tooltip.css'
        );
      break;
    case 'contests/new':
      $assets['scripts']=
        array(
          'viral-contests/contests/new.js'
        );
      $assets['style_sheets']=
        array(
          'viral-contests/contests/new.css',
          'HTW/portal.css'
        );
      break;
    case 'contests/index':
      $assets['scripts']=
        array(
          'viral-contests/contests/index.js'
        );
      $assets['style_sheets']=
        array(
          'viral-contests/contests/index.css',
          'HTW/portal.css'
        );
      break;
    case 'contests/create':
      $assets['scripts']=
        array(
          'jquery/modal.js',
          'jquery/datepicker.js',
          'jquery/slider.js',
          'viral-contests/contests/create.js',
          'jquery/validate.js'
        );
      $assets['style_sheets']=
        array(
          'HTW/modal.css',
          'HTW/ui.css',
          'HTW/tooltip.css',
          'viral-contests/contests/create.css',
          'viral-contests/contests/ds-font.css',
        );
      break;
    case 'contests/brief-preview':
      $assets['scripts']=
        array(
          'viral-contests/contests/brief-preview.js'
        );
      $assets['style_sheets']=
        array(
          'HTW/portal.css',
          'viral-contests/contests/brief-preview.css'
        );
      break;
    case 'contests/payment':
      $assets['scripts']=
        array(
          'jquery/form.js',
          'jquery/jqdialog.js',
          'jquery/modal.js',
          'jquery/sharethis.js',
          'viral-contests/contests/header.js',
          'viral-contests/contests/payment.js'
        );
      $assets['style_sheets']=
        array(
          'HTW/portal.css',
          'HTW/jqdialog.css',
          'HTW/modal.css',
          'viral-contests/contests/header.css',
          'viral-contests/contests/payment.css'
        );
      $assets['external_scripts']=
        array(
          'https://ws.sharethis.com/button/buttons.js'
        );
      break;
    case 'contests/brief':
      $assets['scripts']=
        array(
          'jquery/form.js',
          'jquery/jqdialog.js',
          'jquery/modal.js',
          'jquery/sharethis.js',
          'viral-contests/contests/header.js',
          'viral-contests/contests/brief.js'
        );
      $assets['style_sheets']=
        array(
          'HTW/portal.css',
          'HTW/jqdialog.css',
          'HTW/modal.css',
          'viral-contests/contests/header.css',
          'viral-contests/contests/brief.css'
        );
      $assets['external_scripts']=
        array(
          'https://ws.sharethis.com/button/buttons.js'
        );
      break;
    case 'contests/entries':
      $assets['scripts']=
        array(
          'jquery/datepicker.js',
          'jquery/form.js',
          'jquery/jqdialog.js',
          'jquery/modal.js',
          'jquery/sharethis.js',
          'viral-contests/contests/header.js',
          'viral-contests/contests/entries.js',
          'jquery/rating.js'
        );
      $assets['style_sheets']=
        array(
          'HTW/pagination.css',
          'HTW/portal.css',
          'HTW/jqdialog.css',
          'HTW/modal.css',
          'viral-contests/contests/header.css',
          'viral-contests/contests/entries.css',
          'HTW/rating.css',
          'HTW/plot.css'
        );
      $assets['external_scripts']=
        array(
          'https://ws.sharethis.com/button/buttons.js',
          'https://www.google.com/jsapi'
        );
      break;
    case 'contests/clientAnalytics':
      $assets['scripts']=
        array(
          'jquery/datepicker.js',
          'jquery/form.js',
          'jquery/jqdialog.js',
          'jquery/modal.js',
          'jquery/sharethis.js',
          'viral-contests/contests/header.js',
          'viral-contests/contests/client-analytics.js',
          'jquery/rating.js'
        );
      $assets['style_sheets']=
        array(
          'HTW/pagination.css',
          'HTW/portal.css',
          'HTW/jqdialog.css',
          'HTW/modal.css',
          'viral-contests/contests/header.css',
          'viral-contests/contests/client-analytics.css',
          'HTW/rating.css',
          'HTW/plot.css'
        );
      $assets['external_scripts']=
        array(
          'https://ws.sharethis.com/button/buttons.js',
          'https://www.google.com/jsapi'
        );
      break;
    case 'contests/myPitches':
      $assets['scripts']=
        array(
          'jquery/datepicker.js',
          'jquery/form.js',
          'jquery/tooltip.js',
          'jquery/validate.js',
          'jquery/jqdialog.js',
          'jquery/modal.js',
          'jquery/sharethis.js',
          'viral-contests/contests/header.js',
          'viral-contests/contests/my-pitches-page.js'
        );
      $assets['style_sheets']=
        array(
          'HTW/portal.css',
          'HTW/jqdialog.css',
          'HTW/modal.css',
          'viral-contests/contests/header.css',
          'viral-contests/contests/my-pitches-page.css',
          'HTW/tooltip.css'
        );
      $assets['external_scripts']=
        array(
          'https://ws.sharethis.com/button/buttons.js',
          'https://www.google.com/jsapi'
        );
      break;
    case 'contests/submitPitch':
      $assets['scripts']=
        array(
          'jquery/tooltip.js',
          'jquery/validate.js',
          'jquery/jqdialog.js',
          'jquery/modal.js',
          'jquery/sharethis.js',
          'viral-contests/contests/header.js',
          'viral-contests/contests/pitch-form.js'
        );
      $assets['style_sheets']=
        array(
          'HTW/jqdialog.css',
          'HTW/modal.css',
          'viral-contests/contests/header.css',
          'viral-contests/contests/pitch-form.css',
          'HTW/tooltip.css'
        );
      $assets['external_scripts']=
        array(
          'https://ws.sharethis.com/button/buttons.js'
        );
      break;
    case 'contests/uploadEntry':
      $assets['scripts']=
        array(
          'jquery/fileUpload.js',
          'jquery/tooltip.js',
          'jquery/validate.js',
          'jquery/jqdialog.js',
          'jquery/modal.js',
          'jquery/sharethis.js',
          'viral-contests/contests/header.js',
          'viral-contests/contests/video-form.js'
        );
      $assets['style_sheets']=
        array(
          'HTW/jqdialog.css',
          'HTW/modal.css',
          'viral-contests/contests/header.css',
          'viral-contests/contests/video-form.css',
          'HTW/tooltip.css'
        );
      $assets['external_scripts']=
        array(
          'https://ws.sharethis.com/button/buttons.js'
        );
      break;
    case 'contests/approvePitches':
      $assets['scripts']=
        array(
          'jquery/form.js',
          'jquery/tooltip.js',
          'jquery/validate.js',
          'jquery/jqdialog.js',
          'jquery/modal.js',
          'jquery/sharethis.js',
          'viral-contests/contests/header.js',
          'viral-contests/contests/approve-pitches.js'
        );
      $assets['style_sheets']=
        array(
          'HTW/portal.css',
          'HTW/jqdialog.css',
          'HTW/modal.css',
          'viral-contests/contests/header.css',
          'viral-contests/contests/approve-pitches.css',
          'HTW/tooltip.css'
        );
      $assets['external_scripts']=
        array(
          'https://ws.sharethis.com/button/buttons.js'
        );
      break;
    case 'contests/approveVideos':
      $assets['scripts']=
        array(
          'jquery/form.js',
          'jquery/tooltip.js',
          'jquery/validate.js',
          'jquery/jqdialog.js',
          'jquery/modal.js',
          'jquery/sharethis.js',
          'viral-contests/contests/header.js',
          'viral-contests/contests/approve-videos.js',
          'jquery/rating.js'
        );
      $assets['style_sheets']=
        array(
          'HTW/portal.css',
          'HTW/jqdialog.css',
          'HTW/modal.css',
          'viral-contests/contests/header.css',
          'viral-contests/contests/approve-videos.css',
          'HTW/tooltip.css',
          'HTW/rating.css'
        );
      $assets['external_scripts']=
        array(
          'https://ws.sharethis.com/button/buttons.js'
        );
      break;
    }
  }
  else
  {
    switch($path)
    {
    case 'projects/browse':
      $assets['scripts']=
        array(
          'jquery/form.js',
          'jquery/slider.js',
          'jquery/modal.js',
          'jquery/qtip.js',
          'jquery/validate.js',
          'projects/browse.js'
        );
      $assets['style_sheets']=
        array(
          'HTW/portal.css',
          'HTW/slider.css',
          'HTW/modal.css',
          'HTW/qtip.css',
          'HTW/pagination.css',
          'projects/browse.css'
        );
      break;
      /* assets for blog controller */
    case 'blog':
      $assets['category'] = 'blog';
      $assets['scripts'] = array('jquery/form.js');
      break;

      /* assets for admin controller */
    case 'admin/archived':
      $assets['style_sheets'] = array('HTW/sorter.css','HTW/tooltip.css','HTW/ui.css','admin/report.css');
      $assets['scripts'] = array('jquery/ui.js','jquery/datepicker.js','jquery/sorter.js','jquery/tooltip.js','admin/archive.js','admin/common.js');
      break;
    case 'admin/surveys':
      $assets['style_sheets'] = array('admin/report.css');
      $assets['scripts'] = array('admin/common.js','admin/surveys.js');
      break;
    case 'admin/designers':
      $assets['style_sheets'] = array('HTW/sorter.css','admin/users.css');
      $assets['scripts'] = array('jquery/sorter.js','admin/designers.js');
      break;
    case 'admin/clients':
      $assets['style_sheets'] = array('HTW/sorter.css','HTW/tooltip.css','admin/users.css');
      $assets['scripts'] = array('jquery/sorter.js','admin/clients.js');
      break;
    case 'admin/affiliates':
      $assets['style_sheets'] = array('HTW/sorter.css','admin/users.css','HTW/tooltip.css');
      $assets['scripts'] = array('jquery/sorter.js','jquery/tooltip.js','admin/affiliate.js');
      break;
    case 'admin/userDetails':
      $assets['style_sheets'] = array('HTW/sorter.css','admin/users.css');
      $assets['scripts'] = array('jquery/sorter.js','admin/user-details.js');
      break;
    case 'admin/financial_summary':
      $assets['style_sheets'] = array('HTW/modal.css','admin/admin-header.css');
      $assets['scripts'] = array('jquery/modal.js','jquery/datepicker.js', 'admin/financial_summary.js');
      break;
    case 'admin/users':
      $assets['style_sheets'] = array('admin/report.css', 'admin/admin-header.css');
      $assets['scripts'] = array('jquery/modal.js','jquery/datepicker.js', 'admin/users.js');
      break;
    case 'admin/campaigns':
      $assets['style_sheets'] = array('admin/report.css', 'admin/admin-header.css');
      $assets['scripts'] = array('jquery/modal.js','jquery/datepicker.js', 'admin/campaigns.js');
      break;
    case 'admin/users-list':
      $assets['style_sheets'] = array('admin/admin-header.css','HTW/pagination.css','admin/report.css');
      $assets['scripts'] = array('jquery/modal.js','jquery/form.js','jquery/datepicker.js','admin/users-list.js');
      break;
    case 'admin/withdrawals':
      $assets['style_sheets'] = array('admin/withdrawals.css','admin/admin-header.css');
      break;
    case 'admin/leaderboard':
      $assets['style_sheets'] = array('admin/leaderboard.css', 'HTW/modal.css','admin/admin-header.css');
      $assets['scripts'] = array('jquery/modal.js','jquery/datepicker.js', 'admin/leaderboard.js');
      break;
    case 'admin/unpaidProjects':
      $assets['style_sheets'] = array('admin/report.css','admin/admin-header.css');
      $assets['scripts'] = array('admin/unpaid-projects.js');
      break;
    case 'admin/revenue':
      $assets['style_sheets'] = array('admin/revenue.css','HTW/modal.css','admin/admin-header.css');
      $assets['scripts'] = array('jquery/modal.js','jquery/datepicker.js','admin/revenue.js');
      break;
    case 'admin/jobs':
      $assets['style_sheets'] = array('admin/report.css','HTW/pagination.css','admin/admin-header.css');
      $assets['scripts'] = array('jquery/modal.js','jquery/form.js','jquery/datepicker.js','admin/jobs.js');
      break;
    case 'admin/promoCodes':
      $assets['style_sheets'] = array('HTW/tooltip.css','admin/promo-codes.css','admin/admin-header.css');
      $assets['scripts'] = array('jquery/datepicker.js','jquery/tooltip.js','admin/promo-codes.js');
      break;
    case 'admin/edit':
      $assets['style_sheets'] = array('HTW/tooltip.css','admin/edit.css','admin/admin-header.css');
      $assets['scripts'] = array('jquery/datepicker.js','jquery/tooltip.js','admin/edit.js');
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
    case 'home/startContest':
      $assets['style_sheets'] = array( 'home/start-contest.css' );
      break;

      /* assets for messages controller */
    case 'messages/index':
      $assets['style_sheets'] = array('messages/messages.css');
      $assets['scripts'] = array('messages/messages.js');
      $assets['category'] = 'messages';
      break;
    case 'messages/view':
      $assets['style_sheets'] = array('HTW/modal.css','messages/messages.css');
      $assets['scripts'] = array('jquery/form.js','jquery/modal.js','messages/view.js');
      $assets['category'] = 'messages';
      break;

      /* assets for notifications controller */
    case 'notifications/index':
      $assets['style_sheets'] = array('messages/notifications.css','HTW/portal.css');
      $assets['category'] = 'notifications';
      break;
    case 'notifications/settings':
      $assets['scripts'] = array('notifications/settings.js','jquery/tristatecheck.min.js');
      $assets['style_sheets'] = array('HTW/tri-state-checkbox.css','users/connect.css');
      $assets['category'] = 'notifications';
      break;

      /* assets for users controller */
    case 'users/home':
      $assets['style_sheets'] = array('users/home.css', 'HTW/portal.css', 'HTW/buttons.css', 'HTW/completeness-bar.css', 'HTW/checklist.css');
      $assets['category'] = 'home';
      $assets['scripts'] = array('users/dashboard.js');
      break;
    case 'users/register':
      $assets['style_sheets'] = array('home/login-registration.css','users/connect.css');
      $assets['scripts'] = array('users/register.js');
      break;
    case 'users/login':
      $assets['style_sheets'] = array('home/login-registration.css');
      $assets['scripts'] = array('users/login.js');
      break;
    case 'users/contactInformation':
      $assets['style_sheets'] = array('users/new-profile.css','HTW/portal.css','HTW/tooltip.css');
      $assets['scripts'] = array('users/contact.js','jquery/tooltip.js','jquery/modal.js');
      $assets['category'] = 'settings';
      break;
    case 'users/interests':
      $assets['style_sheets'] = array('users/interests.css','HTW/portal.css','HTW/tooltip.css');
      $assets['scripts'] = array('users/interests.js','jquery/tooltip.js');
      $assets['category'] = 'settings';
      break;
    case 'users/forgot':
      $assets['style_sheets'] = array();
      $assets['scripts'] = array('users/forgot.js');
      break;
    case 'users/team':
      $assets['style_sheets'] = array('HTW/modal.css','HTW/prompt.css','HTW/autocomplete.css','users/team.css');
      $assets['scripts'] = array('jquery/modal.js','jquery/draggable.js','jquery/form.js','jquery/autocomplete.js','users/team.js');
      break;
    case 'users/browse':
      $assets['style_sheets'] = array('HTW/portal.css','HTW/tooltip.css','HTW/rating.css','users/browse.css','users/relationship.css','HTW/pagination.css','HTW/modal.css','users/profile-approval.css');
      $assets['scripts'] = array('jquery/modal.js','jquery/form.js','jquery/rating.js','jquery/tooltip.js','users/browse.js','users/relationship.js');
      $assets['category'] = 'browse';
      break;
    case 'users/changeAvatar':
      $assets['style_sheets'] = array('HTW/modal.css','HTW/portal.css','HTW/tooltip.css');
      $assets['scripts'] = array('jquery/modal.js','jquery/tooltip.js','users/avatar.js');
      $assets['category'] = 'settings';
      break;
    case 'users/changePassword':
      $assets['style_sheets'] = array('HTW/modal.css','HTW/portal.css','HTW/tooltip.css');
      $assets['scripts'] = array('jquery/modal.js','jquery/tooltip.js','users/password.js');
      $assets['category'] = 'settings';
      break;
    case 'users/mine':
      $assets['style_sheets'] = array('HTW/portal.css');
      $assets['category'] = 'mine';
      break;
    case 'users/profile':
      $assets['style_sheets'] = array('HTW/modal.css','HTW/portal.css','HTW/tooltip.css','users/profile.css','users/relationship.css','users/profile-approval.css');
      $assets['scripts'] = array('jquery/modal.js','jquery/tooltip.js','users/profile.js', 'users/activity-list.js', 'jquery/sortElements.js','users/relationship.js');
      $assets['category'] = 'settings';
      break;
    case 'provider/portfolio':
      $assets['style_sheets'] = array('HTW/portal.css','HTW/tooltip.css','users/profile.css','users/portfolio.css','users/profile-approval.css');
      $assets['scripts'] = array('jquery/tooltip.js','users/portfolio.js');
      $assets['category'] = 'settings';
      break;
    case 'provider/portfolioEdit':
      $assets['style_sheets'] = array('HTW/modal.css','HTW/portal.css','HTW/tooltip.css','users/profile.css','users/portfolio.css','users/profile-approval.css');
      $assets['scripts'] = array('jquery/modal.js','jquery/datepicker.js','jquery/tooltip.js','users/portfolio.js','users/profile-provider-edit.js');
      $assets['category'] = 'settings';
      break;
    case 'provider/portfolioItem':
      $assets['style_sheets'] = array('HTW/portal.css','HTW/tooltip.css','users/profile.css');
      $assets['scripts'] = array('jquery/tooltip.js');
      $assets['category'] = 'settings';
      break;
    case 'employer/profileEdit':
      $assets['style_sheets'] = array('HTW/autocomplete.css','HTW/portal.css','users/profile.css','HTW/tooltip.css','users/profile-approval.css');
      $assets['scripts'] = array('jquery/autocomplete.js','jquery/form.js','jquery/tooltip.js','users/profile-employer-edit.js', 'users/activity-list.js', 'jquery/sortElements.js');
      $assets['category'] = 'settings';
      break;
    case 'provider/profileEdit':
      $assets['style_sheets'] = array('HTW/autocomplete.css','HTW/portal.css','users/profile.css','HTW/tooltip.css','users/profile-approval.css');
      $assets['scripts'] = array('jquery/autocomplete.js','jquery/form.js','jquery/tooltip.js','users/profile-provider-edit.js', 'users/activity-list.js','jquery/sortElements.js');
      $assets['category'] = 'settings';
      break;

      /* assets for financial controller */
    case 'users/financials':
      $assets['style_sheets'] = array('users/financials.css','HTW/portal.css');
      $assets['scripts'] = array('jquery/datepicker.js','jquery/draggable.js','users/financials.js','users/withdrawal-box.js');
      $assets['category'] = 'account';
      $assets['feedback_widget'] = true;
      break;
    case 'users/withdrawalMethods':
      $assets['style_sheets'] = array('HTW/portal.css');
      $assets['scripts'] = array('users/withdrawal-methods.js');
      $assets['category'] = 'account';
      $assets['feedback_widget'] = true;
      break;
    case 'users/paymentMethods':
      $assets['style_sheets'] = array('HTW/portal.css','HTW/modal.css','HTW/tooltip.css');
      $assets['scripts'] = array('jquery/tooltip.js','jquery/form.js','jquery/modal.js','users/payment-methods.js');
      $assets['category'] = 'account';
      $assets['feedback_widget'] = true;
      break;

      /************************************************************************
       * FREELANCE
       ************************************************************************/
      /* assets for freelance lists */
    case 'freelance/list':
      $assets['style_sheets'] = array('HTW/portal.css');
      $assets['scripts'] = array();
      $assets['category'] = 'my jobs';
      break;

      /* assets for applications controller */
    case 'freelance/applications/form':
<<<<<<< HEAD
      $assets['style_sheets'] = 
        array(
          'HTW/header.css',
          'HTW/tooltip.css',
          'freelance/view.css'
        );
      $assets['scripts'] = 
        array(
          'jquery/tooltip.js',
          'freelance/applications/create.js'
        );
      break;
    case 'freelance/applications/hire':
      $assets['style_sheets'] = 
        array(
          'HTW/header.css',
          'users/profile.css',
          'freelance/view.css'
        );
      $assets['scripts'] = 
        array(
          'jquery/form.js',
          'freelance/applications/view.js',
          'freelance/jobs/interview.js',
          'freelance/applications/hire.js'
        );
      break;
    case 'freelance/applications/view':
      $assets['style_sheets'] = 
        array(
          'HTW/header.css',
          'users/profile.css',
          'freelance/view.css'
        );
      $assets['scripts'] = 
        array(
          'jquery/form.js',
          'freelance/applications/view.js',
          'freelance/jobs/interview.js'
        );
      break;

      /* assets for jobs controller */
    case 'freelance/jobs/create':
      $assets['style_sheets'] = 
        array(
          'HTW/tooltip.css', 
          'HTW/modal.css', 
          'HTW/autocomplete.css',
          'path-to-x.css',
          'tipTip.css',
          'freelance/posting-level.css'
        );
      $assets['scripts'] = 
        array(
          'jquery/ui.js',
          'jquery/tooltip.js',
          'jquery/datepicker.js', 
          'jquery/jquery.tipTip.min.js', 
          'jquery/form.js',
          'jquery/modal.js',
          'designtourney/projects/tabs.js', 
          'designtourney/projects/tip-tip-run.js',
          'designtourney/projects/tab.loader.js',
          'freelance/jobs/create.js'
        );
      $assets['category'] = 'freelance';
      $assets['style_sheets_conditional'] = array('<!--[if IE 7]><link rel="stylesheet" type="text/css" href="'.site_url('application/css/path-to-x-ie7.css').'" /><![endif]-->');
      break;
    /*
=======
      $assets['style_sheets'] = array('HTW/header.css','HTW/tooltip.css','freelance/view.css');
      $assets['scripts'] = array('jquery/tooltip.js','freelance/applications/create.js');
      break;
    case 'freelance/applications/hire':
      $assets['style_sheets'] = array('HTW/header.css','users/profile.css','freelance/view.css');
      $assets['scripts'] = array('jquery/form.js','freelance/applications/view.js','freelance/jobs/interview.js','freelance/applications/hire.js');
      break;
    case 'freelance/applications/view':
      $assets['style_sheets'] = array('HTW/header.css','users/profile.css','freelance/view.css');
      $assets['scripts'] = array('jquery/form.js','freelance/applications/view.js','freelance/jobs/interview.js');
      break;

      /* assets for jobs controller */
>>>>>>> master
    case 'freelance/jobs/create':
      $assets['style_sheets'] = array('HTW/modal.css','HTW/autocomplete.css','HTW/tooltip.css','freelance/form.css');
      $assets['scripts'] = array('jquery/datepicker.js','jquery/modal.js','jquery/autocomplete.js','jquery/tooltip.js','freelance/jobs/create.js');
      break;
<<<<<<< HEAD
     */
=======
>>>>>>> master
    case 'freelance/jobs/view':
      $assets['style_sheets'] = array('HTW/header.css','HTW/modal.css','HTW/prompt.css','HTW/header.css','HTW/portal.css','freelance/view.css','freelance/candidates.css');
      $assets['scripts'] = array('jquery/form.js','freelance/jobs/view.js','freelance/jobs/interview.js');
      break;
    case 'freelance/jobs/browse':
      $assets['style_sheets'] = array('HTW/tooltip.css','HTW/portal.css','HTW/pagination.css','HTW/modal.css','freelance/browse.css');
      $assets['scripts'] = array('jquery/modal.js','jquery/form.js','jquery/tooltip.js','freelance/jobs/browse.js');
      $assets['category'] = 'browse';
      break;

      /* assets for assignments controller */
    case 'freelance/assignments/view':
      $assets['style_sheets'] = array('HTW/header.css','HTW/portal.css','users/profile.css','freelance/view.css','freelance/assignment-details.css');
      $assets['scripts'] = array('jquery/modal.js','freelance/assignments/view.js','freelance/jobs/interview.js');
      break;
    case 'freelance/assignments/form-pay':
      $assets['style_sheets'] = array('freelance/hire.css');
      $assets['scripts'] = array('freelance/jobs/form-pay.js');
      break;
    case 'freelance/assignments/ending':
    case 'freelance/assignments/feedback':
      $assets['style_sheets'] = array('HTW/header.css','HTW/portal.css','HTW/rating.css','HTW/modal.css');
      $assets['scripts'] = array('jquery/modal.js','jquery/rating.js','freelance/assignments/ending.js');
      break;
    }
  }
  return $assets;
}

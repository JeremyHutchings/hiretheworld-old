<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * get_assets: makes an array of javascript and CSS to include for the path specified.
 *
 * Note: the following files are included site-wide by default so don't include them again here as they may conflict:
 *   - CSS
 *     - header-footer/menu.css
 *     - header-footer/list.css
 *     - header-footer/icon.css
 *     - header-footer/footer.css
 *     - header-footer/navbar.css
 *     - header-footer/dropdown-login-box.css
 *     - HTW/screen.css
 *     - HTW/custom.css
 *     - HTW/dropdown.css
 *     - HTW/ui.css
 *     - HTW/buttons.css
 *     - HTW/fallr.css
 *     - HTW/qtip.css
 *     - HTW/inputs.css
 *     - HTW/message-counter.css
 *     - HTW/social-widgets.css
 *     - HTW/notification-messages.css
 *
 *   - Javascript
 *     - jquery/jquery.validate.js
 *     - jquery/jquery.qtip.js
 *     - jquery/dropdown.js
 *     - jquery/fallr.js
 *     - jquery/form.js
 *     - jquery/singleClickReset.form.js
 *     - jquery/jquery.autoresize.js
 *     - jquery/json2.js
 *     - jquery/viewport.js
 *     - jquery/jquery.htw.placeholder.js
 *     - HTW/login-dropdown.js
 *     - HTW/main.js
 *     - HTW/navbar.js
 *     - HTW/validate.js
 *     - HTW/analytics.js
 *     - HTW/zenhelp.js
 *
 *     - jQuery:          (https://ajax.googleapis.com/ajax/libs/jquery/1.6.4/jquery.min.js)
 *     - jQuery UI:       (https://ajax.googleapis.com/ajax/libs/jqueryui/1.8.16/jquery-ui.min.js)
 *
 *       This provides the following jQueryUI plugins:
 *        - Accordion
 *        - Autocomplete
 *        - Button
 *        - Datepicker
 *        - Dialog
 *        - Draggable
 *        - Droppable
 *        - Menu
 *        - Mouse
 *        - Position
 *        - Progressbar
 *        - Resizable
 *        - Selectable
 *        - Slider
 *        - Sortable
 *        - Tabs (including the Rotate extension)
 *        - Widget
 *
 *        - Effects, Colours & Easing
 *
 *       This also provides the following jQueryUI Effects:
 *        - Blind
 *        - Bounce
 *        - Clip
 *        - Drop
 *        - Explode
 *        - Fade
 *        - Fold
 *        - Highlight
 *        - Pulsate
 *        - Scale
 *        - Shake
 *        - Slide
 *        - Transfer
 *
 *  NB: If you add new site wide files to basic_javascript.php or css.php, please add it here as a reminder.
 *
 * @param mixed $path
 */

function get_assets($path)
{
  $assets = array();
  $assets['style_sheets'] = array();
  $assets['style_sheets_conditional'] = array();
  $assets['scripts'] = array();
  $assets['external_scripts'] = array();

  $assets['category'] = '';
  $assets['path'] = $path;
  $assets['share_ref'] = '';
  $assets['share_link'] = '';

  /* Patterns */
  $listCSS = array('HTW/pagination.css', 'HTW/headers.css', 'HTW/button-tabs.css', 'HTW/icons.css', 'HTW/tables.css', 'HTW/sidebar.css', 'HTW/completeness-bar.css');
  $viewCSS = array('HTW/headers.css', 'HTW/button-tabs.css', 'HTW/icons.css', 'HTW/tables.css', 'HTW/tooltip.css', 'HTW/frames.css');

  $xmppJS = array('jquery/strophe.js', 'jquery/strophe.muc.js', 'jquery/strophe.cm.js', 'jquery/base64.js', 'HTW/xmpp.js', 'HTW/comments.js', 'jquery/modal.js', 'tinycon.min.js');

  $ci = &get_instance();
  $site = $ci->config->getSite();
  $assets['site'] = $site;
  $assets['style_version'] = 1;
  if ($site == 2) // Design contests
  {
    switch($path)
    {
      /* assets for entries controller */
    case 'entries/add':
      $assets['style_sheets'] = array_merge($viewCSS, array('htw-forms.less', 'HTW/chosen.css', 'HTW/slider.css', 'designtourney/progressbar.css', 'designtourney/comments.css', 'designtourney/stats.css', 'designtourney/header.css', 'designtourney/contest-brief.css', 'designtourney/add-entry.less'));
      $assets['scripts'] = array('jquery/modal.js', 'jquery/prompt.js', 'jquery/chosen.jquery.js', 'HTW/form-helper.js',  'HTW/expander.js', 'HTW/validate.js', 'HTW/ip-auto-fill.js', 'designtourney/entries/form.js', 'designtourney/projects/view.js', 'designtourney/projects/contest-brief.js');
      $ci = &get_instance();
      if( !$ci->auth_user->hasCompleted('contact') )
      {
        $assets['style_sheets'][] = 'forms/registration.css';
        $assets['scripts'][] = 'forms/registration.js';
      }
      $assets['category'] = 'projects';
      $assets['style_version'] = 2;
      break;
    case 'entries/view':
      $assets['style_sheets'] = array('designtourney/progressbar.css', 'HTW/comments.css', 'HTW/headers.css', 'HTW/tables.css', 'HTW/frames.css', 'HTW/icons.css', 'HTW/button-tabs.css', 'HTW/rating.css', 'HTW/thumbnailScroller.css', 'designtourney/stats.css', 'designtourney/comments.css', 'HTW/did-you-know.css', 'designtourney/mkt.css', 'designtourney/entry.css', 'designtourney/header.css', 'designtourney/contest-brief.css', 'HTW/slider.css', 'HTW/mini-profiles.css');
      $assets['scripts'] = array_merge($xmppJS, array('jquery/reverseorder.js', 'jquery/form.js', 'jquery/modal.js', 'jquery/imagecenter.js', 'HTW/expander.js', 'jquery/rating.js', 'designtourney/projects/view.js', 'designtourney/entries/view.js', 'designtourney/projects/comments.js', 'jquery/timeago.js', 'designtourney/projects/contest-brief.js', 'jquery/jquery-ui-1.8.13.custom.min.js', 'jquery/jquery.thumbnailScroller.js'));
      $assets['category'] = 'projects';
      $assets['style_version'] = 2;
      break;
    case 'entries/security':
      $assets['style_sheets'] = array('HTW/headers.css', 'HTW/tables.css', 'HTW/frames.css', 'HTW/icons.css', 'HTW/button-tabs.css', 'HTW/rating.css', 'designtourney/stats.css', 'designtourney/header.css', 'designtourney/contest-brief.css', 'designtourney/security.css');
      $assets['scripts'] = array('jquery/form.js', 'jquery/modal.js', 'jquery/imagecenter.js', 'HTW/expander.js', 'jquery/rating.js', 'designtourney/projects/contest-brief.js');
      $assets['category'] = 'projects';
      $assets['style_version'] = 2;
      break;
    case 'entries/codeofconduct':
      $assets['style_sheets'] = array('designtourney/codeofconduct.css');
      $assets['scripts'] = array('designtourney/entries/code-of-conduct.js');
      break;

      /* assets for projects controller */
    case 'projects/payment':
      $assets['style_sheets'] = array('designtourney/payment.css', 'forms/new_credit_card.css');
      $assets['scripts'] = array('designtourney/projects/payment.js', 'HTW/form-helper.js', 'HTW/ip-auto-fill.js', 'jquery/jquery.maskedinput.js', 'forms/payment_verification.js', 'forms/new_credit_card.js');
      break;
    case 'projects/featured':
      $assets['style_sheets'] = array('designtourney/list.css');
      $assets['scripts'] = array('designtourney/projects/list.js');
      $assets['category'] = 'browse';
      break;
    case 'projects/nda':
      $assets['scripts'] = array('designtourney/projects/nda.js');
      break;
    case 'projects/view':
      $assets['style_sheets'] = array_merge($viewCSS, array('htw-forms.less','designtourney/progressbar.css', 'HTW/comments.css', 'scalable-content/skills-lists.css', 'HTW/pagination.css', 'HTW/rating.css', 'HTW/slider.css', 'designtourney/stats.css', 'designtourney/entries.css', 'designtourney/rate.css', 'designtourney/comments.css', 'HTW/did-you-know.css',  'designtourney/mkt.css', 'designtourney/mkt_banner.css' , 'designtourney/header.css', 'designtourney/contest-brief.css'));
      $assets['scripts'] = array_merge($xmppJS, array('jquery/modal.js', 'jquery/reverseorder.js', 'jquery/rating.js', 'jquery/dragsort.js', 'HTW/expander.js', 'designtourney/projects/view.js', 'designtourney/projects/entries.js', 'designtourney/projects/comments.js', 'designtourney/projects/contest-brief.js', 'jquery/timeago.js'));
      $assets['category'] = 'projects';
      $assets['style_version'] = 2;
      break;
    case 'projects/addOns':
      $assets['style_sheets'] = array('designtourney/progressbar.css', 'forms/new_credit_card.css', 'designtourney/add-ons.css', 'HTW/tooltip.css', 'HTW/headers.css', 'HTW/tables.css', 'HTW/frames.css', 'HTW/icons.css', 'HTW/button-tabs.css', 'designtourney/stats.css', 'designtourney/comments.css', 'designtourney/header.css', 'designtourney/contest-brief.css', 'HTW/slider.css');
      $assets['scripts'] = array('designtourney/projects/view.js', 'designtourney/projects/add-ons.js', 'jquery/timeago.js',  'HTW/expander.js', 'designtourney/projects/contest-brief.js', 'HTW/form-helper.js', 'HTW/ip-auto-fill.js', 'jquery/jquery.maskedinput.js', 'forms/payment_verification.js', 'forms/new_credit_card.js');
      break;
    case 'projects/wrapUp':
      $assets['style_sheets'] = array('designtourney/progressbar.css', 'HTW/comments.css', 'HTW/tooltip.css', 'HTW/slider.css', 'HTW/tables.css', 'HTW/headers.css', 'HTW/button-tabs.css', 'HTW/icons.css', 'HTW/frames.css', 'designtourney/stats.css', 'designtourney/wrap-up.css', 'HTW/rating.css', 'designtourney/comments.css', 'HTW/did-you-know.css',  'designtourney/mkt.css', 'designtourney/header.css', 'designtourney/contest-brief.css');
      $assets['scripts'] =  array_merge($xmppJS, array('jquery/rating.js', 'designtourney/projects/view.js', 'designtourney/projects/wrap-up.js', 'jquery/modal.js', 'jquery/timeago.js', 'designtourney/projects/comments.js',  'HTW/expander.js', 'designtourney/projects/contest-brief.js'));
      $assets['category'] = 'projects';
      $assets['style_version'] = 2;
      break;
    case 'projects/congrats':
      $assets['style_sheets'] = array('HTW/frames.css', 'HTW/tooltip.css', 'HTW/headers.css', 'designtourney/congrats.css', 'HTW/icons.css', 'designtourney/header.css');
      $assets['scripts'] = array('designtourney/projects/view.js', 'designtourney/projects/congrats.js');
      $assets['category'] = 'projects';
      $assets['style_version'] = 2;
      break;
    case 'projects/mine':
      $assets['style_sheets'] = array_merge($listCSS, array('HTW/contests-vs-freelance.css'));
      $assets['category'] = 'mine';
      break;
    case 'projects/watched':
      $assets['style_sheets'] = array('designtourney/list.css');
      $assets['category'] = 'projects';
      break;
    case 'projects/exampleContests':
      $assets['style_sheets'] = array_merge($viewCSS, array('type/font-awesome.css', 'HTW/jquery.fancybox-1.3.4.css', 'HTW/modal.css', 'HTW/portal.css', 'HTW/count.less', 'designtourney/examples.css'));
      $assets['scripts'] = array('jquery/jquery.cycle.all.js', 'jquery/jquery.infinitescroll.min.js', 'jquery/jquery.masonry.min.js', 'jquery/jquery.fancybox-1.3.4.pack.js', 'jquery/modal.js', 'HTW/count.js', 'designtourney/projects/examples.js');
      $assets['category'] = 'examples';
      break;
    case 'hotornot/preview':
      $assets['style_sheets'] = array_merge($viewCSS , array('designtourney/hon_entries.css', 'designtourney/hon_preview.css'));
      $assets['scripts'] = array('HTW/form-helper.js','HTW/validate.js', 'jquery/modal.js', 'jquery/rating.js', 'designtourney/hotornot/entries.js', 'designtourney/hotornot/preview.js');
      $assets['style_version'] = 2;
      break;
    case 'hotornot/rate':
      $assets['style_sheets'] = array_merge($viewCSS , array('designtourney/hon_entries.css', 'designtourney/hon_rating.css', 'HTW/jquery.fancybox-1.3.4.css'));
      $assets['scripts'] = array('HTW/form-helper.js','HTW/validate.js', 'jquery/modal.js', 'jquery/jquery.fancybox-1.3.4.pack.js', 'jquery/rating.js', 'designtourney/hotornot/entries.js', 'designtourney/hotornot/rating.js');
      $assets['external_scripts'] = array('https://www.youtube.com/player_api');
      $assets['style_version'] = 2;
      break;
    case 'hotornot/done':
      $assets['style_sheets'] = array_merge($viewCSS , array('designtourney/hon_entries.css', 'designtourney/hon_done.css'));
      $assets['scripts'] = array('HTW/form-helper.js','HTW/validate.js', 'jquery/modal.js', 'jquery/rating.js', 'designtourney/hotornot/entries.js', 'designtourney/hotornot/done.js');
      $assets['style_version'] = 2;
      break;
    case 'projects/startNewContest':
      $assets['style_sheets'] = array('htw-forms.less', 'designtourney/start-design-contest.less', 'HTW/chosen.css', 'HTW/slider.css', 'home/pricing.less');
      $assets['scripts'] = array('designtourney/projects/start-new-contest.js', 'jquery/chosen.jquery.js', 'jquery/jquery.filedrop.js', 'HTW/ip-auto-fill.js');
      $assets['style_version'] = 2;
      break;
    case 'projects/registerComplaint':
      $assets['style_sheets'] = array('htw-forms.less', 'designtourney/register-complaint.less');
      $assets['scripts'] = array('designtourney/projects/register-complaint.js');
      $assets['style_version'] = 2;
      break;
    case 'projects/showComplaint':
      $assets['style_sheets'] = array('htw-forms.less', 'designtourney/register-complaint.less');
      $assets['scripts'] = array('designtourney/projects/register-complaint.js');
      $assets['style_version'] = 2;
      break;
    }
  }
  elseif ($site == 4) // Idea-contests
  {
    switch($path)
    {
      /* assets for entries controller */
    case 'entries/add':
      $assets['style_sheets'] = array('HTW/tooltip.css', 'idea-contests/header.css', 'designtourney/comments.css');
      $assets['scripts'] = array('jquery/prompt.js', 'idea-contests/entries/form.js', 'jquery/modal.js', 'idea-contests/projects/view.js');
      $assets['category'] = 'projects';
      break;
    case 'entries/view':
      $assets['style_sheets'] = array('HTW/tooltip.css', 'idea-contests/header.css', 'HTW/rating.css', 'HTW/portal.css', 'idea-contests/text_gallery.css', 'idea-contests/simplerating.css', 'HTW/pagination.css');
      $assets['scripts'] = array('jquery/reverseorder.js', 'jquery/modal.js', 'jquery/imagecenter.js', 'idea-contests/projects/view.js', 'idea-contests/entries/view.js', 'jquery/rating.js', 'jquery/simplerating.js', 'jquery/timeago.js');
      $assets['category'] = 'projects';
      break;

      /* assets for projects controller */
    case 'projects/create':
      $assets['style_sheets'] = array('HTW/tooltip.css', 'idea-contests/form.css');
      $assets['scripts'] = array('jquery/progressbar.js', 'idea-contests/projects/form.js', 'idea-contests/projects/prizes.js');
      $assets['category'] = 'projects';
      break;
    case 'projects/nda':
      $assets['scripts'] = array('idea-contests/projects/nda.js');
      break;
    case 'projects/viewEntries':
      $assets['style_sheets'] = array('HTW/tooltip.css', 'idea-contests/header.css', 'HTW/rating.css', 'HTW/portal.css', 'idea-contests/text_gallery.css', 'idea-contests/simplerating.css', 'HTW/pagination.css', 'idea-contests/discussion.css', 'designtourney/comments.css');
      $assets['scripts'] = array('jquery/modal.js', 'jquery/reverseorder.js', 'jquery/rating.js', 'jquery/simplerating.js', 'idea-contests/projects/view.js', 'idea-contests/projects/text_gallery.js', 'jquery/sortElements.js', 'jquery/pagination.js', 'jquery/blockUI.js');
      $assets['category'] = 'projects';
      break;
    case 'projects/viewBrief':
      $assets['style_sheets'] = array('HTW/tooltip.css', 'idea-contests/header.css', 'designtourney/comments.css');
      $assets['scripts'] = array('jquery/reverseorder.js', 'jquery/modal.js', 'idea-contests/projects/view.js', 'jquery/timeago.js');
      $assets['category'] = 'projects';
      $assets['feedback_widget'] = true;
      break;
    case 'projects/payment':
      $assets['scripts'] = array('idea-contests/projects/payment.js');
      break;
    case 'projects/addOns':
      $assets['style_sheets'] = array('HTW/tooltip.css', 'idea-contests/header.css', 'designtourney/comments.css');
      $assets['scripts'] = array('idea-contests/projects/view.js', 'idea-contests/projects/add-ons.js', 'jquery/timeago.js');
      break;
    case 'projects/wrapUp':
      $assets['style_sheets'] = array('HTW/tooltip.css', 'idea-contests/header.css', 'idea-contests/wrap-up.css', 'HTW/rating.css', 'designtourney/comments.css');
      $assets['scripts'] = array('jquery/rating.js',  'idea-contests/projects/view.js', 'idea-contests/projects/wrap-up.js', 'jquery/timeago.js');
      $assets['category'] = 'projects';
      $assets['feedback_widget'] = true;
      break;
    case 'projects/mine':
      $assets['style_sheets'] = array('idea-contests/list.css', 'HTW/icons.css');
      $assets['category'] = 'mine';
      break;
    case 'projects/watched':
      $assets['style_sheets'] = array('idea-contests/list.css');
      $assets['category'] = 'projects';
      break;
    case 'projects/all':
      $assets['style_sheets'] = array('HTW/pagination.css', 'idea-contests/list.css');
      $assets['scripts'] = array('idea-contests/projects/list.js');
      $assets['category'] = 'browse';
      break;
    case 'projects/newProject':
      $assets['style_sheets'] = array('HTW/tooltip.css', 'idea-contests/new.css');
      $assets['scripts'] = array('idea-contests/projects/new.js');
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
          'viral-contests/contests/create.js'
        );
      $assets['style_sheets']=
        array(
          'HTW/modal.css',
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
          'jquery/jqdialog.js',
          'jquery/modal.js',
          'jquery/sharethis.js',
          'viral-contests/contests/header.js',
          'viral-contests/contests/brief.js'
        );
      $assets['style_sheets']= array_merge( $viewCSS,
        array(
          'HTW/portal.css',
          'HTW/jqdialog.css',
          'HTW/modal.css',
          'viral-contests/contests/header.css',
          'viral-contests/contests/brief.css'
        )
      );
      $assets['external_scripts']=
        array(
          'https://ws.sharethis.com/button/buttons.js'
        );
      break;
    case 'contests/entries':
      $assets['scripts']=
        array(
          'jquery/jqdialog.js',
          'jquery/modal.js',
          'jquery/sharethis.js',
          'viral-contests/contests/header.js',
          'viral-contests/contests/entries.js',
          'jquery/rating.js'
        );
      $assets['style_sheets']= array_merge( $viewCSS,
        array(
          'HTW/pagination.css',
          'HTW/portal.css',
          'HTW/jqdialog.css',
          'HTW/modal.css',
          'viral-contests/contests/header.css',
          'viral-contests/contests/entries.css',
          'viral-contests/contests/comments.css',
          'HTW/rating.css',
          'HTW/plot.css'
        )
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
          'jquery/jqdialog.js',
          'jquery/modal.js',
          'jquery/sharethis.js',
          'viral-contests/contests/header.js',
          'viral-contests/contests/client-analytics.js',
          'jquery/rating.js'
        );
      $assets['style_sheets']= array_merge( $viewCSS,
        array(
          'HTW/pagination.css',
          'HTW/portal.css',
          'HTW/jqdialog.css',
          'HTW/modal.css',
          'viral-contests/contests/header.css',
          'viral-contests/contests/client-analytics.css',
          'HTW/rating.css',
          'HTW/plot.css'
        )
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
          'jquery/jqdialog.js',
          'jquery/modal.js',
          'jquery/sharethis.js',
          'viral-contests/contests/header.js',
          'viral-contests/contests/my-pitches-page.js'
        );
      $assets['style_sheets']= array_merge( $viewCSS,
        array(
          'HTW/portal.css',
          'HTW/jqdialog.css',
          'HTW/modal.css',
          'viral-contests/contests/header.css',
          'viral-contests/contests/my-pitches-page.css',
          'HTW/tooltip.css'
        )
      );
      $assets['external_scripts']=
        array(
          'https://ws.sharethis.com/button/buttons.js',
          'https://www.google.com/jsapi'
        );
      break;
    case 'contests/leaderboards':
      $assets['scripts']=
        array(
          'jquery/jqdialog.js',
          'jquery/modal.js',
          'jquery/sharethis.js',
          'viral-contests/contests/header.js',
          'viral-contests/contests/leaderboards.js'
        );
      $assets['style_sheets']= array_merge( $viewCSS,
        array(
          'HTW/portal.css',
          'HTW/jqdialog.css',
          'HTW/modal.css',
          'viral-contests/contests/header.css',
          'viral-contests/contests/leaderboards.css',
          'HTW/tooltip.css'
        )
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
          'jquery/jqdialog.js',
          'jquery/modal.js',
          'jquery/sharethis.js',
          'viral-contests/contests/header.js',
          'viral-contests/contests/pitch-form.js'
        );
      $assets['style_sheets']= array_merge( $viewCSS,
        array(
          'HTW/jqdialog.css',
          'HTW/modal.css',
          'viral-contests/contests/header.css',
          'viral-contests/contests/pitch-form.css',
          'HTW/tooltip.css'
        )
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
          'jquery/jqdialog.js',
          'jquery/modal.js',
          'jquery/sharethis.js',
          'viral-contests/contests/header.js',
          'viral-contests/contests/video-form.js'
        );
      $assets['style_sheets']= array_merge( $viewCSS,
        array(
          'HTW/jqdialog.css',
          'HTW/modal.css',
          'viral-contests/contests/header.css',
          'viral-contests/contests/video-form.css',
          'HTW/tooltip.css'
        )
      );
      $assets['external_scripts']=
        array(
          'https://ws.sharethis.com/button/buttons.js'
        );
      break;
    case 'contests/approvePitches':
      $assets['scripts']=
        array(
          'jquery/jqdialog.js',
          'jquery/modal.js',
          'jquery/sharethis.js',
          'viral-contests/contests/header.js',
          'viral-contests/contests/approve-pitches.js'
        );
      $assets['style_sheets']= array_merge( $viewCSS,
        array(
          'HTW/portal.css',
          'HTW/jqdialog.css',
          'HTW/modal.css',
          'viral-contests/contests/header.css',
          'viral-contests/contests/approve-pitches.css',
          'HTW/tooltip.css'
        )
      );
      $assets['external_scripts']=
        array(
          'https://ws.sharethis.com/button/buttons.js'
        );
      break;
    case 'contests/approveVideos':
      $assets['scripts']=
        array(
          'jquery/jqdialog.js',
          'jquery/modal.js',
          'jquery/sharethis.js',
          'viral-contests/contests/header.js',
          'viral-contests/contests/approve-videos.js',
          'jquery/rating.js'
        );
      $assets['style_sheets']= array_merge( $viewCSS,
        array(
          'HTW/portal.css',
          'HTW/jqdialog.css',
          'HTW/modal.css',
          'viral-contests/contests/header.css',
          'viral-contests/contests/approve-videos.css',
          'HTW/tooltip.css',
          'HTW/rating.css'
        )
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
    case 'projects/browseContests':
      $assets['style_sheets'] = array('htw-forms.less', 'projects/browse-contests.less');
      $assets['scripts'] = array('projects/browse-contests.js');
      $assets['style_version'] = 2;
      break;
    case 'projects/newBrowse':
      $assets['style_sheets'] = array('type/font-awesome.css', 'users/announcement-widget.css', 'HTW/project-posting.css', 'users/relationship.css', 'HTW/modal.css', 'HTW/chosen.css', 'HTW/slider.css', 'HTW/frames.css', 'HTW/mini-profiles.css', 'projects/new-browse.css', 'HTW/portal.css', 'HTW/pagination.css');
      $assets['scripts'] = array('users/announcement-widget.js', 'jquery/jquery.cycle.all.js', 'HTW/project-posting.js', 'users/relationship.js', 'jquery/chosen.jquery.js', 'jquery/modal.js', 'projects/new-browse.js');
      $assets['category'] = 'browse';
      break;
    case 'projects/browse':
      $assets['scripts']=
        array(
          'users/announcement-widget.js',
          'jquery/jquery.cycle.all.js',
          'jquery/modal.js',
          'projects/browse.js'
        );
      $assets['style_sheets']=
        array(
          'users/announcement-widget.css',
          'HTW/portal.css',
          'HTW/slider.css',
          'HTW/modal.css',
          'HTW/pagination.css',
          'projects/browse.css',
          'HTW/widget.css'
        );
      break;

    /* tags */
    case 'tags/list':
      $assets['style_sheets'] = array('HTW/chosen.css', 'HTW/count.less', 'htw-forms.less', 'tags/list.less');
      $assets['scripts'] = array('jquery/chosen.jquery.js', 'HTW/count.js', 'tags/element.js', 'tags/common.js');
      $assets['style_version'] = 2;
      break;
    case 'tags/grid':
      $assets['style_sheets'] = array('HTW/chosen.css', 'HTW/count.less', 'htw-forms.less', 'tags/grid.less');
      $assets['scripts'] = array('jquery/chosen.jquery.js', 'HTW/count.js', 'tags/element.js', 'tags/common.js');
      $assets['style_version'] = 2;
      break;

    /* assets for blog controller */
    case 'blog':
      $assets['category'] = 'blog';
      break;

      /* assets for admin controller */
    case 'admin/welcome':
      $assets['style_version'] = 2;
      $assets['style_sheets'] = array('admin/admin-welcome.css');
      break;
    case 'admin/surveys':
      $assets['style_sheets'] = array('admin/report.css');
      $assets['scripts'] = array('admin/surveys.js');
      break;
    case 'admin/affiliates':
      $assets['style_sheets'] = array('HTW/button-tabs.css', 'HTW/sorter.css', 'admin/users.css', 'HTW/tooltip.css');
      $assets['scripts'] = array('jquery/jquery.tablesorter.js', 'admin/affiliate.js');
      break;
    case 'admin/userDetails':
      $assets['style_sheets'] = array('HTW/button-tabs.css', 'HTW/sorter.css', 'admin/users.css');
      $assets['scripts'] = array('jquery/jquery.tablesorter.js', 'admin/user-details.js');
      break;
    case 'admin/financial_summary':
      $assets['style_sheets'] = array('HTW/button-tabs.css', 'HTW/modal.css', 'admin/admin-header.css');
      $assets['scripts'] = array('jquery/modal.js', 'admin/financial_summary.js');
      break;
    case 'admin/users':
      $assets['style_sheets'] = array('HTW/button-tabs.css', 'admin/report.css', 'admin/admin-header.css');
      $assets['scripts'] = array('jquery/modal.js', 'admin/users.js');
      break;
    case 'admin/securityReports':
      $assets['style_sheets'] = array('HTW/button-tabs.css', 'HTW/modal.css', 'admin/ajax-loader.css', 'admin/admin-header.css', 'admin/securityReports.css');
      break;
    case 'admin/campaigns':
      $assets['style_sheets'] = array('HTW/button-tabs.css', 'admin/report.css', 'admin/admin-header.css');
      $assets['scripts'] = array('jquery/modal.js', 'admin/campaigns.js');
      break;
    case 'admin/notifications':
      $assets['style_sheets'] = array('HTW/button-tabs.css', 'admin/report.css', 'HTW/pagination.css', 'admin/admin-header.css','admin/mkt.css');
      $assets['scripts'] = array();
      break;
    case 'admin/users-list':
      $assets['style_sheets'] = array('HTW/button-tabs.css', 'admin/admin-header.css', 'HTW/pagination.css', 'admin/report.css');
      $assets['scripts'] = array('jquery/modal.js', 'admin/users-list.js');
      break;
    case 'admin/withdrawals':
      $assets['style_sheets'] = array('HTW/button-tabs.css', 'admin/withdrawals.css', 'admin/admin-header.css');
      $assets['scripts'] = array('admin/withdrawals.js');
      break;
    case 'admin/leaderboard':
      $assets['style_sheets'] = array('HTW/button-tabs.css', 'admin/leaderboard.css', 'HTW/modal.css', 'admin/admin-header.css');
      $assets['scripts'] = array('jquery/modal.js', 'admin/leaderboard.js');
      break;
    case 'admin/freelancers':
      $assets['style_sheets'] = array('HTW/button-tabs.css', 'admin/report.css', 'HTW/modal.css', 'admin/admin-header.css');
      $assets['scripts'] = array('jquery/modal.js', 'admin/date-filter.js', 'admin/freelancers.js');
      break;
    case 'admin/employers':
      $assets['style_sheets'] = array('HTW/button-tabs.css', 'admin/report.css', 'HTW/modal.css', 'admin/admin-header.css');
      $assets['scripts'] = array('jquery/modal.js', 'admin/date-filter.js');
      break;
    case 'admin/revenue':
      $assets['style_sheets'] = array('HTW/button-tabs.css', 'admin/report.css', 'HTW/modal.css', 'admin/admin-header.css');
      $assets['scripts'] = array('jquery/modal.js', 'admin/revenue.js');
      break;
    case 'admin/jobs':
      $assets['style_sheets'] = array('HTW/button-tabs.css', 'admin/report.css', 'HTW/pagination.css', 'admin/admin-header.css');
      $assets['scripts'] = array('jquery/modal.js', 'admin/jobs.js');
      break;
    case 'admin/designContests':
      $assets['style_sheets'] = array('HTW/button-tabs.css', 'admin/report.css', 'HTW/pagination.css', 'admin/admin-header.css', 'designtourney/progressbar.css');
      $assets['scripts'] = array('jquery/modal.js', 'admin/jobs.js');
      break;
    case 'admin/promoCodes':
      $assets['style_sheets'] = array('HTW/button-tabs.css', 'HTW/tooltip.css', 'admin/promo-codes.css', 'admin/admin-header.css');
      $assets['scripts'] = array('admin/promo-codes.js');
      break;
    case 'admin/edit':
      $assets['style_sheets'] = array('HTW/button-tabs.css', 'HTW/tooltip.css', 'admin/edit.css', 'admin/admin-header.css');
      $assets['scripts'] = array('admin/edit.js', 'jquery/charCount.jquery.js', 'admin/campaigns-edit.js');
      break;
    case 'admin/comments':
      $assets['style_sheets'] = array('HTW/button-tabs.css', 'HTW/modal.css', 'admin/ajax-loader.css', 'admin/admin-header.css', 'admin/comments.css');
      $assets['scripts'] = array('jquery/modal.js', 'jquery/timeago.js', 'admin/comments.js');
      break;
    case 'admin/simulation':
      $assets['style_sheets'] = array('HTW/button-tabs.css','HTW/tooltip.css', 'admin/edit.css', 'admin/admin-header.css');
      $assets['scripts'] = array('admin/edit.js', 'admin/simulation.js');
      break;
    case 'admin/online':
      $assets['style_sheets'] = array('HTW/button-tabs.css', 'HTW/modal.css', 'admin/ajax-loader.css', 'admin/admin-header.css', 'admin/online.css');
      $assets['scripts'] = array('jquery/modal.js', 'jquery/timeago.js', 'admin/online.js');
      break;
    case 'admin/mkt':
      $assets['style_sheets'] = array('HTW/button-tabs.css', 'HTW/jquery.Jcrop.css', 'admin/report.css', 'HTW/pagination.css', 'admin/admin-header.css','admin/mkt.css', 'HTW/chosen.css');
      $assets['scripts'] = array('jquery/modal.js', 'jquery/jquery.Jcrop.js', 'jquery/jquery.color.js', 'jquery/chosen.jquery.js', 'admin/jobs.js', 'admin/mkt.js');
      break;
    case 'admin/heard_about_us':
      $assets['style_sheets'] = array('HTW/button-tabs.css', 'HTW/pagination.css', 'admin/admin-header.css', 'admin/report.css');
      $assets['scripts'] = array('admin/heard-about-us.js');
      break;
    case 'admin/landing_pages':
      $assets['style_sheets'] = array('HTW/frames.css', 'HTW/button-tabs.css','admin/admin-header.css', 'admin/landing_pages.css', 'HTW/modal.css');
      $assets['scripts'] = array('admin/landing_pages.js', 'jquery/form.js', 'jquery/modal.js');
      break;
    case 'admin/client_software_updates':
      $assets['style_sheets'] = array('HTW/frames.css', 'HTW/button-tabs.css','admin/admin-header.css');
      $assets['scripts'] = array('jquery/form.js');
      break;
    case 'admin/client_software_errors':
      $assets['style_sheets'] = array('HTW/pagination.css', 'HTW/frames.css', 'HTW/button-tabs.css','admin/admin-header.css');
      $assets['scripts'] = array('');
      break;
    case 'admin/social':
      $assets['style_sheets'] = array('HTW/button-tabs.css', 'admin/admin-header.css');
      $assets['scripts'] = array('admin/social.js');
      break;
    case 'admin/bpdata':
      $assets['style_sheets'] = array('HTW/button-tabs.css', 'HTW/modal.css', 'admin/ajax-loader.css', 'admin/admin-header.css');
      $assets['scripts'] = array('jquery/modal.js', 'admin/bp-data.js');
      break;
    case 'admin/intervaldata':
      $assets['style_sheets'] = array('HTW/button-tabs.css', 'HTW/modal.css', 'admin/ajax-loader.css', 'admin/admin-header.css');
      $assets['scripts'] = array('jquery/modal.js', 'admin/interval-data.js');
      break;
    case 'admin/bumpVersion':
      $assets['style_sheets'] = array('HTW/button-tabs.css', 'HTW/modal.css', 'admin/ajax-loader.css', 'admin/admin-header.css');
      break;

      /* assets for home controller */
    case 'home/howItWorks':
      $assets['style_sheets'] = array('home/how-it-works.css');
      $assets['category'] = 'how-it-works';
      $assets['feedback_widget'] = true;
      break;
    case 'home/pricing':
      $assets['style_sheets'] = array('htw-forms.less', 'home/pricing.less');
      $assets['scripts'] = array('home/pricing.js');
      $assets['style_version'] = 2;
      break;
    case 'home/careers':
      $assets['style_sheets'] = array('home/careers.css');
      $assets['category'] = 'home';
      break;
    case 'home/contactUs':
      $assets['style_sheets'] = array('htw-forms.less', 'home/contact-us.less');
      $assets['scripts'] = array('home/contact.js');
      $assets['category'] = 'contact';
      $assets['style_version'] = 2;
      break;
    case 'home/help':
      $assets['scripts'] = array('home/help.js');
      $assets['category'] = 'help';
      break;
    case 'home/startContest':
      $assets['style_sheets'] = array('home/start-contest.css');
      $assets['category'] = 'start-a-contest';
      break;
    case 'home/freelance':
      $assets['style_sheets'] = array('HTW/frames.css', 'HTW/project-posting.css', 'home/freelance.css');
      $assets['category'] = 'home';
      $assets['scripts'] = array('HTW/project-posting.js');
      break;

      /* assets for users controller */
    case 'users/home':
      $assets['style_sheets'] = array('HTW/widget.css', 'HTW/completeness-bar.css', 'HTW/icons.css', 'HTW/sidebar.css', 'HTW/frames.css', 'users/home.css', 'HTW/tri-state-checkbox.css', 'users/announcement-widget.css');
      $assets['category'] = 'home';
      $assets['scripts'] = array('users/announcement-widget.js', 'jquery/jquery.cycle.all.js', 'HTW/widget.js', 'users/path-freelance.js', 'jquery/tristatecheck.min.js');
      break;
    case 'users/home-choose':
      $assets['style_sheets'] = array('HTW/widget.css', 'HTW/completeness-bar.css', 'HTW/icons.css', 'HTW/sidebar.css', 'HTW/frames.css', 'users/home.css', 'users/home-choose.css', 'users/announcement-widget.css');
      $assets['category'] = 'home';
      $assets['scripts'] = array('users/home-choose.js', 'HTW/widget.js');
      break;
    case 'users/home-freelance':
      $assets['style_sheets'] = array('HTW/completeness-bar.css', 'HTW/icons.css', 'HTW/sidebar.css', 'users/path-freelance.css', 'HTW/tri-state-checkbox.css');
      $assets['category'] = 'home';
      $assets['scripts'] = array('users/path-freelance.js', 'jquery/tristatecheck.min.js');
      break;
    case 'users/register':
      $assets['style_sheets'] = array('htw-forms.less', 'home/login-registration.less');
      $assets['scripts'] = array('users/register.js');
      $assets['style_version'] = 2;
      break;
    case 'users/login':
      $assets['style_sheets'] = array('htw-forms.less', 'home/login-registration.less');
      $assets['scripts'] = array('users/login.js');
      $assets['style_version'] = 2;
      break;
    case 'users/forgot':
      $assets['style_sheets'] = array('htw-forms.less', 'home/login-registration.less');
      $assets['scripts'] = array('users/forgot.js');
      $assets['style_version'] = 2;
      break;
    case 'users/expectations-page':
      $assets['style_sheets'] = array('users/expectations-page.css');
      $assets['scripts'] = array('users/expectations-page.js');
      break;
    case 'users/changes-page':
      $assets['style_sheets'] = array('users/changes-page.css');
      break;
    case 'users/browse':
      $assets['style_sheets'] = array('type/font-awesome.css', 'users/relationship.css', 'HTW/modal.css', 'HTW/chosen.css', 'HTW/slider.css', 'HTW/frames.css', 'HTW/mini-profiles.css', 'users/browse.css', 'HTW/portal.css', 'HTW/pagination.css');
      $assets['scripts'] = array('users/relationship.js', 'jquery/chosen.jquery.js', 'jquery/modal.js', 'users/browse.js');
      $assets['category'] = 'browse';
      break;
    case 'users/myFreelancers':
      $assets['style_sheets'] = array_merge($listCSS, array('users/my-freelancers.css', 'HTW/frames.css'));
      $assets['scripts'] = array('jquery/modal.js', 'users/my-freelancers.js');
      break;
    case 'users/profile':
      $assets['style_sheets'] = array('HTW/chosen.css', 'HTW/count.less', 'users/profile.less');
      $assets['scripts'] = array('jquery/jquery.lazyload.min.js', 'jquery/chosen.jquery.js', 'jquery/timeago.js', 'HTW/count.js', 'users/profile.js', 'users/portfolio-featured.js');
      $assets['category'] = 'settings';
      $assets['style_version'] = 2;
      break;
    case 'users/portfolio':
      $assets['style_sheets'] = array('HTW/comments.css', 'HTW/count.less', 'users/portfolio.less');
      $assets['scripts'] = array_merge($xmppJS, array('HTW/count.js', 'users/portfolio-view-set.js'));
      $assets['category'] = 'settings';
      $assets['style_version'] = 2;
      break;
    case 'users/portfolio-edit':
      $assets['style_sheets'] = array('HTW/chosen.css', 'users/portfolio-edit.less');
      $assets['scripts'] = array('jquery/jquery.filedrop.js', 'jquery/chosen.jquery.js', 'users/portfolio-edit-set.js');
      $assets['category'] = 'settings';
      $assets['style_version'] = 2;
      break;
    case 'users/setRole':
      $assets['style_version'] = 2;
      break;
    case 'users/setProfile':
      $assets['style_sheets'] = array('HTW/chosen.css', 'htw-forms.less', 'users/set-profile.less');
      $assets['scripts'] = array('jquery/chosen.jquery.js', 'jquery/jquery.filedrop.js', 'HTW/ip-auto-fill.js', 'users/set-profile.js');
      $assets['style_version'] = 2;
      break;

    /* assets for designer funnel */
    case 'designerfunnel/getting-started':
      $assets['style_sheets'] = array_merge($listCSS, array('designerfunnel/getting-started.less'));
      $assets['scripts'] = array('users/announcement-widget.js');
      $assets['category'] = 'home';
      $assets['style_version'] = 1;
      break;
    case 'designerfunnel/copyright':
      $assets['style_sheets'] = array('designerfunnel/copyright.less');
      $assets['category'] = 'home';
      $assets['style_version'] = 1;
      break;
    case 'designerfunnel/code-of-conduct':
      $assets['style_sheets'] = array('designerfunnel/code-of-conduct.less');
      $assets['category'] = 'home';
      $assets['style_version'] = 1;
      break;

    /* assets for settings controller */
    case 'settings/settings':
      $assets['style_sheets'] = array_merge($listCSS, array('users/connect.css', 'users/settings.css', 'HTW/popup.css'));
      $assets['scripts'] = array('HTW/form-helper.js', 'HTW/ip-auto-fill.js', 'settings/settings.js', 'settings/change-email.js');
      $assets['category'] = 'settings';
      break;
    case 'settings/notifications':
      $assets['style_sheets'] = array_merge($listCSS, array('HTW/tri-state-checkbox.css', 'users/settings.css', 'HTW/popup.css'));
      $assets['scripts'] = array('HTW/form-helper.js', 'jquery/tristatecheck.htw.js', 'settings/notifications.js', 'settings/change-email.js');
      $assets['category'] = 'settings';
      break;
    case 'settings/password':
      $assets['style_sheets'] = array_merge($listCSS, array('users/settings.css'));
      $assets['scripts'] = array('HTW/form-helper.js', 'settings/password.js');
      $assets['category'] = 'settings';
      break;
      case 'settings/social':
      $assets['style_sheets'] = array_merge($listCSS, array('users/settings.css', 'HTW/frames.css'));
      $assets['scripts'] = array('HTW/validate.js', 'settings/social.js');
      $assets['category'] = 'settings';
      break;

    /* assets for financial controller */
    case 'users/financials':
      $assets['style_sheets'] = array_merge($listCSS, array('users/financials.css', 'HTW/portal.css'));
      $assets['scripts'] = array('users/financials.js', 'users/withdrawal-box.js');
      $assets['category'] = 'account';
      $assets['feedback_widget'] = true;
      break;
    case 'users/withdrawalMethods':
      $assets['style_sheets'] = array_merge($listCSS, array('HTW/portal.css'));
      $assets['scripts'] = array('users/withdrawal-methods.js');
      $assets['category'] = 'account';
      $assets['feedback_widget'] = true;
      break;
    case 'users/paymentMethods':
      $assets['style_sheets'] = array_merge($listCSS, array('HTW/modal.css', 'HTW/portal.css', 'forms/new_credit_card.css'));
      $assets['scripts'] = array('jquery/modal.js', 'users/payment-methods.js', 'HTW/form-helper.js', 'jquery/jquery.maskedinput.js', 'forms/new_credit_card.js', 'HTW/ip-auto-fill.js');
      $assets['category'] = 'account';
      $assets['feedback_widget'] = true;
      break;

      /* assets for messages controller */
    case 'messages/index':
      $assets['style_sheets'] = $listCSS;
      $assets['scripts'] = array();
      $assets['category'] = 'messages';
      break;
    case 'messages/view':
      $assets['style_sheets'] = array_merge($listCSS, array('HTW/modal.css', 'messages/messages.css'));
      $assets['scripts'] = array('jquery/modal.js', 'messages/view.js');
      $assets['category'] = 'messages';
      break;

      /* assets for notifications controller */
    case 'notifications/index':
      $assets['style_sheets'] = $listCSS;
      $assets['category'] = 'notifications';
      break;
    case 'notifications/settings':
      $assets['scripts'] = array('notifications/settings.js', 'jquery/tristatecheck.min.js');
      $assets['style_sheets'] = array('HTW/headers.css', 'HTW/button-tabs.css', 'HTW/sidebar.css', 'HTW/tri-state-checkbox.css', 'HTW/completeness-bar.css', 'users/connect.css');
      $assets['category'] = 'notifications';
      break;

    /************************************************************************
     * FREELANCE
     ************************************************************************/
    /* assets for freelance lists */
    case 'freelance/list':
      $assets['style_sheets'] = array_merge($listCSS, array('freelance/list.css', 'HTW/contests-vs-freelance.css'));
      $assets['scripts'] = array();
      break;

      /* assets for applications controller */
    case 'freelance/applications/form':
      $assets['style_sheets'] = array_merge($viewCSS, array('type/font-awesome.css', 'freelance/header.css', 'HTW/mini-profiles.css', 'HTW/jquery.fancybox-1.3.4.css', 'freelance/job-brief-expander.css', 'freelance/negotiation.css'));
      $assets['scripts'] = array('HTW/screencast.js','HTW/form-helper.js', 'HTW/expander.js', 'HTW/validate.js',  'jquery/jquery.ui.datepicker.validation.min.js', 'HTW/ip-auto-fill.js', 'freelance/applications/create.js', 'jquery/jquery.fancybox-1.3.4.pack.js');
      $ci = &get_instance();
      if( !$ci->auth_user->hasCompleted('contact') )
      {
        $assets['style_sheets'][] = 'forms/registration.css';
        $assets['scripts'][] = 'forms/registration.js';
      }
      break;
    case 'freelance/applications/view':
      $assets['style_sheets'] = array_merge($viewCSS, array('type/font-awesome.css', 'HTW/comments.css', 'freelance/header.css', 'HTW/jquery.fancybox-1.3.4.css', 'HTW/mini-profiles.css', 'freelance/application.css',  'freelance/message-box.css', 'freelance/discussion-board.css'));
      $assets['scripts'] = array_merge($xmppJS, array('HTW/screencast.js', 'jquery/jquery.htwscroll.js', 'freelance/applications/view.js'));
      break;
    case 'freelance/applications/negotiation':
      $assets['style_sheets'] = array_merge($viewCSS, array('type/font-awesome.css', 'freelance/header.css', 'HTW/jquery.fancybox-1.3.4.css', 'HTW/mini-profiles.css', 'freelance/negotiation.css', 'forms/new_credit_card.css'));
      $assets['scripts'] = array('jquery/jquery.ui.datepicker.validation.min.js', 'freelance/applications/negotiation.js', 'HTW/form-helper.js', 'HTW/ip-auto-fill.js', 'jquery/jquery.maskedinput.js', 'forms/new_credit_card.js', 'forms/payment_verification.js');
      break;

      /* assets for jobs controller */
    case 'freelance/jobs/create':
      $assets['style_sheets'] = array('HTW/contact-us.css', 'HTW/frames.css','HTW/chosen.css', 'HTW/modal.css', 'path-to-x.css', 'freelance/posting-level.css', 'forms/new_credit_card.css', 'forms/registration.css');
      $assets['scripts'] = array('HTW/ip-auto-fill.js', 'jquery/chosen.jquery.js', 'jquery/modal.js', 'HTW/form-helper.js', 'freelance/jobs/create.js', 'HTW/form-helper.js', 'jquery/jquery.maskedinput.js', 'forms/payment_verification.js', 'forms/new_credit_card.js', 'forms/registration.js');
      $assets['category'] = 'freelance';
      $assets['style_sheets_conditional'] = array('if IE 7'=>'path-to-x-ie7.css');
      break;
    case 'freelance/jobs/new_job':
      $assets['style_sheets'] = array( 'HTW/contact-us.css', 'HTW/frames.css', 'HTW/chosen.css', 'HTW/modal.css', 'path-to-x-2.css', 'freelance/posting-level.css', 'forms/new_credit_card.css', 'forms/registration.css', 'HTW/slider.css');
      $assets['scripts'] = array('HTW/ip-auto-fill.js', 'jquery/chosen.jquery.js', 'jquery/modal.js', 'jquery/charCount.jquery.js', 'HTW/form-helper.js', 'freelance/jobs/new_job_create.js', 'HTW/form-helper.js', 'jquery/jquery.maskedinput.js', 'forms/payment_verification.js', 'forms/new_credit_card.js', 'forms/registration.js', 'jquery/jquery.placeholder.js');
      $assets['category'] = 'freelance';
      $assets['style_sheets_conditional'] = array('if IE 7'=>'path-to-x-ie7.css');
      break;
    case 'freelance/jobs/new_job_account_information':
      $assets['style_sheets'] = array('HTW/frames.css', 'path-to-x-2.css','forms/new_job_new_credit_card.css', 'forms/new_job_registration.css');
      $assets['scripts'] = array('HTW/ip-auto-fill.js', 'jquery/modal.js', 'HTW/form-helper.js', 'jquery/jquery.maskedinput.js', 'jquery/jquery.placeholder.js', 'forms/payment_verification.js', 'forms/new_job_new_credit_card.js', 'forms/new_job_registration.js');
      $assets['category'] = 'freelance';
      break;
    case 'freelance/jobs/hire':
      $assets['style_sheets'] = array('htw-forms.less', 'HTW/chosen.css', 'HTW/slider.css', 'freelance/hire.less');
      $assets['scripts'] = array('jquery/chosen.jquery.js', 'HTW/form-helper.js', 'freelance/jobs/hire.js');
      $assets['category'] = 'freelance';
      $assets['style_version'] = 2;
      break;
    case 'freelance/jobs/view':
      $assets['style_sheets'] = array_merge($viewCSS, array('type/font-awesome.css', 'freelance/header.css', 'HTW/jquery.fancybox-1.3.4.css', 'HTW/mini-profiles.css', 'freelance/view.css', 'freelance/discussion-board.css', 'scalable-content/skills-lists.css'));
      $assets['scripts'] = array('jquery/jquery.fancybox-1.3.4.pack.js', 'HTW/screencast.js', 'freelance/jobs/view.js');
      $assets['external_scripts'] = array('https://www.youtube.com/player_api');
      break;
    case 'freelance/jobs/applicants':
      $assets['style_sheets'] = array_merge($viewCSS, array('type/font-awesome.css', 'HTW/comments.css', 'freelance/header.css', 'HTW/jquery.fancybox-1.3.4.css', 'HTW/mini-profiles.css', 'freelance/candidates.css',  'freelance/message-box.css', 'freelance/discussion-board.css' ));
      $assets['scripts'] = array_merge($xmppJS, array('jquery/jquery.htwscroll.js', 'freelance/jobs/view.js', 'freelance/jobs/applicants.js'));
      break;

      /* assets for assignments controller */
    case 'freelance/assignments/view':
      $assets['style_sheets'] = array_merge($viewCSS, array('HTW/sidebar.css', 'HTW/message-counter.css', 'freelance/assignment.css', 'forms/new_credit_card.css'));
      $assets['scripts'] = array('forms/payment_verification.js', 'freelance/assignments/common.js');
      break;
    case 'freelance/assignments/discussion':
      $assets['style_sheets'] = array_merge($viewCSS, array('type/font-awesome.css', 'HTW/comments.css', 'HTW/sidebar.css', 'HTW/message-counter.css', 'freelance/assignment.css', 'freelance/message-box.css',  'forms/new_credit_card.css'));
      $assets['scripts'] = array_merge($xmppJS, array('jquery/modal.js', 'freelance/assignments/discussion.js','freelance/assignments/message-box.js', 'forms/payment_verification.js', 'freelance/assignments/common.js', 'jquery/jquery.htwscroll.js'));
      break;
    case 'freelance/assignments/files':
      $assets['style_sheets'] = array_merge($viewCSS, array('type/font-awesome.css', 'HTW/comments.css', 'HTW/sidebar.css', 'HTW/message-counter.css', 'freelance/assignment.css', 'freelance/files.css', 'freelance/message-box.css', 'forms/new_credit_card.css'));
      $assets['scripts'] = array_merge($xmppJS, array('freelance/assignments/message-box.js','freelance/assignments/files.js', 'forms/payment_verification.js', 'freelance/assignments/common.js'));
      break;
    case 'freelance/assignments/timeline':
      $assets['style_sheets'] = array_merge($viewCSS, array('HTW/jquery.fancybox-1.3.4.css', 'HTW/sidebar.css', 'HTW/message-counter.css', 'freelance/assignment.css', 'freelance/workdiary.css', 'HTW/slider.css', 'forms/new_credit_card.css'));
      $assets['scripts'] = array('jquery/modal.js', 'freelance/assignments/workdiary.js', 'jquery/jquery.fancybox-1.3.4.pack.js', 'jquery/jquery.htwscroll.js', 'forms/payment_verification.js', 'freelance/assignments/common.js');
      break;
    case 'freelance/assignments/payments':
      $assets['style_sheets'] = array_merge($viewCSS, array('HTW/sidebar.css', 'HTW/message-counter.css', 'freelance/assignment.css', 'forms/new_credit_card.css'));
      $assets['scripts'] = array('HTW/form-helper.js', 'forms/payment_verification.js', 'freelance/assignments/common.js', 'freelance/assignments/escrow-common.js');
      break;
    case 'freelance/assignments/payment-form':
      $assets['style_sheets'] = array_merge($viewCSS, array('HTW/sidebar.css', 'HTW/message-counter.css', 'freelance/assignment.css', 'path-to-x.css', 'forms/new_credit_card.css'));
      $assets['scripts'] = array('jquery/modal.js', 'HTW/form-helper.js', 'forms/payment_verification.js', 'freelance/assignments/escrow-common.js', 'freelance/assignments/escrow-common-employer.js');
      break;
    case 'freelance/assignments/fund-escrow':
      $assets['style_sheets'] = array_merge($viewCSS, array('HTW/sidebar.css', 'HTW/message-counter.css', 'freelance/assignment.css', 'forms/new_credit_card.css'));
      $assets['scripts'] = array('jquery/modal.js', 'HTW/form-helper.js', 'forms/payment_verification.js', 'freelance/assignments/escrow-common.js', 'freelance/assignments/escrow-common-employer.js');
      break;
    case 'freelance/assignments/request':
      $assets['style_sheets'] = array_merge($viewCSS, array('HTW/sidebar.css', 'HTW/message-counter.css', 'freelance/assignment.css', 'forms/new_credit_card.css'));
      $assets['scripts'] = array('jquery/modal.js', 'HTW/form-helper.js', 'forms/payment_verification.js', 'freelance/assignments/escrow-common.js', 'freelance/assignments/escrow-common-freelancer.js');
      break;
    case 'freelance/assignments/dispute':
      $assets['style_sheets'] = array_merge($viewCSS, array('HTW/sidebar.css', 'HTW/message-counter.css', 'freelance/assignment.css', 'forms/new_credit_card.css'));
      $assets['scripts'] = array('jquery/modal.js', 'HTW/form-helper.js', 'forms/payment_verification.js', 'freelance/assignments/dispute.js', 'freelance/assignments/common.js');
      break;
    case 'freelance/assignments/ending':
      $assets['style_sheets'] = array_merge($viewCSS, array('freelance/end-contract.css', 'HTW/rating.css', 'HTW/modal.css'));
      $assets['scripts'] = array('jquery/modal.js', 'jquery/rating.js', 'freelance/assignments/ending.js');
      break;
    case 'freelance/assignments/feedback':
      $assets['style_sheets'] = array_merge($viewCSS, array('freelance/end-contract.css', 'HTW/rating.css'));
      $assets['scripts'] = array('jquery/rating.js', 'freelance/assignments/feedback.js');
      break;

    /*assets for scalable content controller */
    case 'scalable-content/createPage':
      $assets['style_sheets'] = array_merge($viewCSS, array('type/font-awesome.css', 'HTW/jquery.fancybox-1.3.4.css', 'HTW/credibility-bar.css', 'scalable-content/mkt.css', 'HTW/featured-in.css', 'HTW/frames.css', 'HTW/mini-profiles.css','HTW/project-posting.css','scalable-content/keyword-page.css', 'scalable-content/skills-lists.css'));
      $assets['scripts'] = array('jquery/jquery.fancybox-1.3.4.pack.js', 'jquery/modal.js', 'HTW/how-it-works.js', 'HTW/project-posting.js','scalable-content/keyword-page.js');
      $assets['external_scripts'] = array('https://www.youtube.com/player_api');
      break;
    case 'scalable-content/skills':
      $assets['style_sheets'] = array_merge($viewCSS, array('scalable-content/mkt.css', 'scalable-content/skills-lists.css'));
      $assets['scripts'] = array();
      break;
    case 'scalable-content/contestPage':
      $assets['style_sheets'] = array('scalable-content/mkt.css', 'scalable-content/contest-page.css', 'HTW/contest-posting.css', 'HTW/did-you-know.css', 'designtourney/mkt.css', 'scalable-content/skills-lists.css', 'HTW/featured-in.css', 'HTW/frames.css');
      $assets['scripts'] = array('HTW/contest-posting.js', 'scalable-content/contest-page.js', 'jquery/jquery.cycle.all.js');
      break;
    case 'scalable-content/relatedContests':
      $assets['style_sheets'] = array('HTW/contest-posting.css', 'HTW/pagination.css');
      $assets['scripts'] = array('HTW/contest-posting.js');
      break;

    case 'referrals/invite-your-friends':
      $assets['style_sheets'] = array_merge(array('htw-forms.less', 'HTW/widget.css', 'HTW/frames.css', 'HTW/bootstrap.css', 'referrals/invite-your-friends.less'), $viewCSS);
      $assets['scripts'] = array('HTW/form-helper.js', 'jquery/bootstrap-collapse.js', 'jquery/bootstrap-transition.js', 'referrals/invite-your-friends.js');
      $assets['style_version'] = 2;
      break;

    case 'referrals/contest-contest':
      $assets['style_sheets'] = array_merge(array('HTW/widget.css', 'referrals/contest-contest.css', 'HTW/frames.css'), $viewCSS);
      $assets['scripts'] = array('HTW/form-helper.js', 'referrals/contest-contest.js', 'jquery/modal.js');
      break;

    case 'landing-pages/editor':
      $assets['style_sheets'] = array('landing-pages/landing-pages.css');
      $assets['scripts'] = array('landing-pages/landing-pages.js');
      break;

    case 'landing-pages/layout-1':
      $assets['style_sheets'] = array_merge(array('HTW/did-you-know.css', 'scalable-content/mkt.css', 'landing-pages/layout-1.css'), $viewCSS);
      $assets['scripts'] = array();
      break;

    case 'landing-pages/layout-2':
      $assets['style_sheets'] = array_merge(array('HTW/did-you-know.css', 'scalable-content/mkt.css', 'landing-pages/layout-2.css', 'HTW/featured-in.css', 'HTW/contest-posting.css', 'scalable-content/skills-lists.css'), $viewCSS);
      $assets['scripts'] = array('HTW/contest-posting.js');
      break;

    case 'landing-pages/layout-3':
      $assets['style_sheets'] = array_merge(array('HTW/did-you-know.css', 'scalable-content/mkt.css', 'landing-pages/layout-3.css', 'HTW/map.css', 'HTW/counter.css', 'HTW/contest-posting.css', 'HTW/featured-in.css'), $viewCSS);
      $assets['scripts'] = array('HTW/contest-posting.js', 'jquery/jquery.flip.min.js', 'HTW/map.js', 'HTW/counter.js');
      break;
    case 'landing-pages/layout-4':
      $assets['style_sheets'] = array('landing-pages/layout-4.less');
      $assets['style_version'] = 2;
    }

  }
  return $assets;
}

<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

function get_assets($path)
{
  $assets = array();
  $assets['style_sheets'] = array();
  $assets['scripts'] = array();
  $assets['external_scripts'] = array();
  $assets['code'] = '';
  $assets['category'] = '';
  switch($path)
  {
  /* assets for blog controller */
  case 'blog':
    $assets['category'] = 'blog';

  /* assets for admin controller */
  case 'admin/financial_summary':
    $assets['style_sheets'] = array('HTW/modal.css');
    $assets['scripts'] = array('jquery/modal.js','jquery/datepicker.js', 'admin/financial_summary.js');
    break;
  case 'admin/users':
    $assets['style_sheets'] = array('admin/users.css', 'HTW/modal.css');
    $assets['scripts'] = array('jquery/modal.js','jquery/datepicker.js', 'admin/users.js');
    break;
  case 'admin/withdrawals':
    $assets['style_sheets'] = array('admin/withdrawals.css');
    break;
  case 'admin/leaderboard':
    $assets['style_sheets'] = array('admin/leaderboard.css', 'HTW/modal.css');
    $assets['scripts'] = array('jquery/modal.js','jquery/datepicker.js', 'admin/leaderboard.js');
    break;
  case 'admin/unpaidProjects':
    $assets['style_sheets'] = array('admin/projects.css');
    $assets['scripts'] = array('admin/unpaid-projects.js');
    break;
  case 'admin/revenue':
    $assets['style_sheets'] = array('admin/revenue.css','HTW/modal.css');
    $assets['scripts'] = array('jquery/modal.js','jquery/datepicker.js','admin/revenue.js');
    break;

   /* assets for entries controller */
  case 'entries/add':
    $assets['style_sheets'] = array('projects/common.css','projects/view.css','HTW/prompt.css','HTW/tooltip.css','entries/entry.css');
    $assets['scripts'] = array('jquery/prompt.js','jquery/tooltip.js','entries/form.js','share.js');
    $assets['category'] = 'projects';
    $assets['code'] = '<script type="text/javascript" src="https://static.addtoany.com/menu/page.js"></script>';
    break;
  case 'entries/view':
    $assets['style_sheets'] = array('projects/common.css','projects/view.css','HTW/prompt.css','HTW/tooltip.css');
    $assets['scripts'] = array('jquery/reverseorder.js','jquery/prompt.js','jquery/tooltip.js','entries/form.js','entries/view.js');
    $assets['category'] = 'projects';
    $assets['code'] = '<script type="text/javascript" src="https://static.addtoany.com/menu/page.js"></script>';
    break;
  case 'entries/rate':
    $assets['style_sheets'] = array('HTW/modal.css','projects/common.css','HTW/prompt.css','HTW/tooltip.css','HTW/pagination.css','projects/view.css','imagePreview.css','entries/rate.css');
    $assets['scripts'] = array('jquery/modal.js','jquery/rater.js','entries/rate.js','jquery/prompt.js','jquery/tooltip.js','projects/common.js','jquery/reverseorder.js','projects/view.js','imagePreview.js');
    $assets['category'] = 'projects';
    $assets['code'] = '<script type="text/javascript" src="https://static.addtoany.com/menu/page.js"></script>';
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
  case 'home/features':
    $assets['style_sheets'] = array('home/index.css');
    $assets['scripts'] = array('home/features.js');
    $assets['category'] = 'home';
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
    $assets['style_sheets'] = array('HTW/tri-state-checkbox.css');
    $assets['category'] = 'notifications';
    break;

   /* assets for projects controller */
  case 'assignments/view':
    $assets['style_sheets'] = array('HTW/modal.css','rating.css','jobs/assignment-details.css');
    $assets['scripts'] = array('jquery/modal.js','jquery/draggable.js','jquery/form.js','jquery/rating.js','jobs/assignment-details.js');
    $assets['category'] = 'my jobs';
    break;
  case 'projects/create':
    $assets['style_sheets'] = array('HTW/tooltip.css');
    $assets['scripts'] = array('jquery/tooltip.js','jquery/progressbar.js','jquery/accordion.js','projects/form.js');
    $assets['category'] = 'projects';
    break;
  case 'projects/nda':
    $assets['style_sheets'] = array('projects/common.css','users/register.css');
    $assets['category'] = 'projects.js';
    break;
  case 'projects/viewEntries':
    $assets['style_sheets'] = array('projects/common.css','HTW/prompt.css','HTW/tooltip.css','HTW/pagination.css','projects/view.css','imagePreview.css','HTW/modal.css');
    $assets['scripts'] = array('jquery/prompt.js','jquery/tooltip.js','jquery/modal.js','jquery/reverseorder.js','projects/view.js','imagePreview.js','projects/entries.js');
    $assets['category'] = 'projects';
    $assets['code'] = '<script type="text/javascript" src="https://static.addtoany.com/menu/page.js"></script>';
    break;
  case 'projects/viewBrief':
    $assets['style_sheets'] = array('projects/common.css','HTW/prompt.css','HTW/tooltip.css','projects/view.css');
    $assets['scripts'] = array('jquery/prompt.js','jquery/tooltip.js','projects/share.js','jquery/reverseorder.js','projects/view.js','jquery/edit.js','projects/edit.js');
    $assets['category'] = 'projects';
    $assets['feedback_widget'] = true;
    break;
  case 'projects/survey':
    $assets['style_sheets'] = array('projects/common.css','projects/view.css','projects/survey.css');
    $assets['category'] = 'projects';
    $assets['code'] = '<script type="text/javascript" src="https://static.addtoany.com/menu/page.js"></script>';
    break;
  case 'projects/uploadZIP':
    $assets['style_sheets'] = array('projects/common.css','projects/view.css');
    $assets['category'] = 'projects';
    $assets['code'] = '<script type="text/javascript" src="https://static.addtoany.com/menu/page.js"></script>';
    break;
  case 'projects/pdf':
    $assets['style_sheets'] = array('projects/common.css','projects/view.css');
    $assets['category'] = 'projects';
    $assets['code'] = '<script type="text/javascript" src="https://static.addtoany.com/menu/page.js"></script>';
   break;
  case 'projects/mine':
    $assets['style_sheets'] = array('projects/view.css','projects/common.css','projects/list.css');
    $assets['scripts'] = array('projects/mine.js');
    $assets['category'] = 'projects';
    break;
  case 'projects/watched':
    $assets['style_sheets'] = array('projects/view.css','projects/common.css','projects/list.css');
    $assets['category'] = 'projects';
    break;
  case 'projects/all':
    $assets['style_sheets'] = array('projects/common.css','projects/view.css','HTW/pagination.css','projects/list.css');
    $assets['scripts'] = array('projects/list.js');
    $assets['category'] = 'projects';
    break;
  case 'projects/entries':
    $assets['style_sheets'] = array('HTW/modal.css','projects/common.css','projects/view.css','projects/entries.css','HTW/tooltip.css','HTW/prompt.css','imagePreview.css');
    $assets['scripts'] = array('jquery/modal.js','jquery/draggable.js','jquery/reverseorder.js','imagePreview.js','projects/entries.js','projects/view.js','projects/share.js','jquery/tooltip.js','jquery/prompt.js');
    $assets['category'] = 'projects';
    $assets['code'] = '<script type="text/javascript" src="https://static.addtoany.com/menu/page.js"></script>';
    break;
  case 'projects/newProject':
    $assets['style_sheets'] = array('projects/common.css','projects/view.css');
    $assets['scripts'] = array('projects/new.js');
    $assets['category'] = 'projects';
    break;

   /* assets for users controller */
  case 'users/home':
    $assets['style_sheets'] = array('users/home.css','HTW/portal.css');
    $assets['category'] = 'home';
    $assets['scripts'] = array('users/dashboard.js');
    break;
  case 'users/register':
    $assets['style_sheets'] = array('home/login-registration.css');
    $assets['scripts'] = array('users/register.js');
    break;
  case 'users/login':
    $assets['style_sheets'] = array('home/login-registration.css');
    $assets['scripts'] = array('users/login.js');
    break;
  case 'users/contactInformation':
    $assets['style_sheets'] = array('users/new-profile.css','HTW/portal.css','HTW/tooltip.css');
    $assets['scripts'] = array('users/contact.js','jquery/tooltip.js');
    $assets['category'] = 'settings';
    break;
  case 'users/interests':
    $assets['style_sheets'] = array('users/new-profile.css','users/interests.css','HTW/portal.css','HTW/tooltip.css');
    $assets['scripts'] = array('users/interests.js','jquery/tooltip.js');
    $assets['category'] = 'settings';
    break;
  case 'users/team':
    $assets['style_sheets'] = array('HTW/modal.css','HTW/prompt.css','HTW/autocomplete.css','users/team.css');
    $assets['scripts'] = array('jquery/modal.js','jquery/draggable.js','jquery/form.js','jquery/autocomplete.js','users/team.js');
    break;
  case 'users/browse':
    $assets['style_sheets'] = array('HTW/portal.css','HTW/tooltip.css','HTW/rating.css','users/browse.css','HTW/pagination.css','HTW/modal.css');
    $assets['scripts'] = array('jquery/modal.js','jquery/form.js','jquery/rating.js','jquery/tooltip.js','users/browse.js');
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
  case 'users/profile':
    $assets['style_sheets'] = array('HTW/modal.css','HTW/portal.css','HTW/tooltip.css','users/profile.css');
    $assets['scripts'] = array('jquery/modal.js','jquery/tooltip.js','users/profile.js');
    $assets['category'] = 'settings';
    break;
  case 'provider/portfolio':
    $assets['style_sheets'] = array('HTW/portal.css','HTW/tooltip.css','users/profile.css','users/portfolio.css');
    $assets['scripts'] = array('jquery/tooltip.js','users/portfolio.js');
    $assets['category'] = 'settings';
    break;
  case 'provider/portfolioEdit':
    $assets['style_sheets'] = array('HTW/modal.css','HTW/portal.css','HTW/tooltip.css','users/profile.css','users/portfolio.css');
    $assets['scripts'] = array('jquery/modal.js','jquery/datepicker.js','jquery/tooltip.js','users/portfolio.js');
    $assets['category'] = 'settings';
    break;
  case 'provider/portfolioItem':
    $assets['style_sheets'] = array('HTW/portal.css','HTW/tooltip.css','users/profile.css');
    $assets['scripts'] = array('jquery/tooltip.js');
    $assets['category'] = 'settings';
    break;
  case 'employer/profileEdit':
    $assets['style_sheets'] = array('HTW/autocomplete.css','HTW/portal.css','users/profile.css','HTW/tooltip.css');
    $assets['scripts'] = array('jquery/autocomplete.js','jquery/form.js','jquery/tooltip.js','users/profile-employer-edit.js');
    $assets['category'] = 'settings';
    break;
  case 'provider/profileEdit':
    $assets['style_sheets'] = array('HTW/autocomplete.css','HTW/portal.css','users/profile.css','HTW/tooltip.css');
    $assets['scripts'] = array('jquery/autocomplete.js','jquery/form.js','jquery/tooltip.js','users/profile-provider-edit.js');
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
  case 'users/affiliate':
    $assets['style_sheets'] = array('projects/common.css','messages/messages.css');
    break;
  case 'users/balance':
    $assets['style_sheets'] = array('projects/common.css','messages/messages.css');
    $assets['scripts'] = array('users/balance.js');
    break;
  case 'users/forgot':
    $assets['scripts'] = array('users/forgot.js');
    break;

  /* assets for freelance lists */
  case 'my_freelance/list':
    $assets['style_sheets'] = array('HTW/portal.css');
    $assets['scripts'] = array('jobs/list.js');
    $assets['category'] = 'my jobs';
  break;

  /* assets for applications controller */
  case 'applications/form':
    $assets['style_sheets'] = array('HTW/tooltip.css','applications/form.css','HTW/header.css');
    $assets['scripts'] = array('jquery/tooltip.js','applications/create.js');
    $assets['category'] = 'my jobs';
    $assets['code'] = '<script type="text/javascript" src="https://static.addtoany.com/menu/page.js"></script>';
  break;
  case 'applications/hire':
    $assets['style_sheets'] = array('jobs/view.css','HTW/header.css','users/profile.css','jobs/interview.css','applications/hire.css');
    $assets['scripts'] = array('jquery/form.js','applications/view.js','jobs/interview.js','applications/hire.js');
    $assets['category'] = 'my jobs';
  break;
  case 'applications/interview':
    $assets['style_sheets'] = array('HTW/tooltip.css','jobs/view.css','HTW/header.css','users/profile.css');
    $assets['scripts'] = array('jquery/tooltip.js','applications/interview.js');
    $assets['category'] = 'my jobs';
  break;
  case 'applications/view':
    $assets['style_sheets'] = array('jobs/view.css','HTW/header.css','users/profile.css','jobs/interview.css');
    $assets['scripts'] = array('jquery/form.js','applications/view.js','jobs/interview.js');
    $assets['category'] = 'my jobs';
  break;

  /* assets for jobs controller */
  case 'jobs/create':
    $assets['style_sheets'] = array('HTW/modal.css','HTW/autocomplete.css','HTW/tooltip.css','jobs/form.css');
    $assets['scripts'] = array('jquery/datepicker.js','jquery/modal.js','jquery/autocomplete.js','jquery/tooltip.js','jobs/create.js');
    $assets['category'] = 'my jobs';
  break;
  case 'jobs/candidates':
    $assets['style_sheets'] = array('HTW/modal.css','prompt.css','jobs/candidates.css','HTW/header.css','HTW/portal.css');
    $assets['scripts'] = array('jquery/modal.js','jquery/draggable.js','jquery/form.js','jobs/candidates.js');
    $assets['category'] = 'my jobs';
  break;
  case 'jobs/view':
    $assets['style_sheets'] = array('jobs/view.css','HTW/header.css','jobs/interview.css');
    $assets['scripts'] = array('jquery/form.js','jobs/view.js','jobs/interview.js');
    $assets['category'] = 'my jobs';
    $assets['code'] = '<script type="text/javascript" src="https://static.addtoany.com/menu/page.js"></script>';
  break;
  case 'jobs/browse':
    $assets['style_sheets'] = array('HTW/tooltip.css','HTW/portal.css','jobs/browse.css','HTW/pagination.css','HTW/modal.css');
    $assets['scripts'] = array('jquery/modal.js','jquery/form.js','jquery/tooltip.js','jobs/browse.js');
    $assets['category'] = 'browse';
  break;
  case 'jobs/viewCandidate':
    $assets['style_sheets'] = array('HTW/modal.css','prompt.css');
    $assets['scripts'] = array('jquery/modal.js','jquery/draggable.js','jquery/form.js','jobs/candidate.js');
    $assets['category'] = 'my jobs';
  break;

  /* assets for assignments controller */
  case 'assignments/view':
    $assets['style_sheets'] = array('jobs/view.css','HTW/header.css','users/profile.css','jobs/assignment-details.css','jobs/interview.css','HTW/portal.css');
    $assets['scripts'] = array('assignments/view.js','jobs/interview.js');
    $assets['category'] = 'my jobs';
  break;
  case 'assignments/form-pay':
    $assets['style_sheets'] = array('applications/hire.css');
    $assets['scripts'] = array('jobs/form-pay.js');
    $assets['category'] = 'my jobs';
  break;
  case 'assignments/ending':
  case 'assignments/feedback':
    $assets['style_sheets'] = array('HTW/header.css','HTW/portal.css','HTW/rating.css','HTW/modal.css');
    $assets['scripts'] = array('jquery/modal.js','jquery/rating.js','assignments/ending.js');
    $assets['category'] = 'my jobs';
    break;
  }
  
  return $assets;
}
?>

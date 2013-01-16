<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * CodeIgniter
 *
 * An open source application development framework for PHP 5.2.4 or newer
 *
 * NOTICE OF LICENSE
 *
 * Licensed under the Academic Free License version 3.0
 *
 * This source file is subject to the Academic Free License (AFL 3.0) that is
 * bundled with this package in the files license_afl.txt / license_afl.rst.
 * It is also available through the world wide web at this URL:
 * http://opensource.org/licenses/AFL-3.0
 * If you did not receive a copy of the license and are unable to obtain it
 * through the world wide web, please send an email to
 * licensing@ellislab.com so we can send you a copy immediately.
 *
 * @package   CodeIgniter
 * @author    EllisLab Dev Team
 * @copyright Copyright (c) 2008 - 2012, EllisLab, Inc. (http://ellislab.com/)
 * @license   http://opensource.org/licenses/AFL-3.0 Academic Free License (AFL 3.0)
 * @link    http://codeigniter.com
 * @since   Version 1.0
 * @filesource
 */

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
| example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
| http://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are two reserved routes:
|
| $route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
| $route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router what URI segments to use if those provided
| in the URL cannot be matched to a valid route.
|
*/

$route['default_controller'] = 'home';
$route['404_override'] = '';

$route['users/register'] = 'users/signUp';

$route['my-contests'] = "users/myContests";
$route['contact-us'] = "home/contactUs";
$route['pricing'] = "home/pricing";
$route['users/login/process'] = "users/processLogin";
$route['notification/(:num)'] = "notifications/read/$1";

$route['start-a-contest'] = "home/startContest";
$route['start-a-design-project'] = 'freelance/jobs/startProject';
$route['start-a-design-contest'] = 'designtourney/projects/startNewContest';
$route['start-a-design-contest/(:any)'] = 'designtourney/projects/startNewContest/$1';

$route['getting-started'] = "designer_funnel/gettingStarted";
$route['copyright-policy'] = "designer_funnel/copyright";
$route['code-of-conduct'] = "designer_funnel/codeOfConduct";

$route['browse'] = "projects/browse";
$route['browse/projects'] = 'projects/browseContests';
$route['browse/projects/(:any)'] = 'projects/browseContests/$1';
$route['browse/people'] = 'users/browse';
$route['browse/people/(:any)'] = 'users/browse/$1';
$route['browse/(:any)'] = "projects/browse/$1";

$route['feed/(:any)'] = "projects/feed/$1";
$route['rss'] = "projects/feed/rss2";
$route['rss/(:any)'] = "projects/feed/rss2/$1";
$route['atom'] = "projects/feed/atom";
$route['atom/(:any)'] = "projects/feed/atom/$1";

$route['financials'] = 'users/financials';
$route['financials/payments'] = 'users/paymentMethods';
$route['financials/payments/(:any)'] = 'users/paymentMethods/$1';
$route['financials/withdrawals'] = 'users/withdrawalMethods';
$route['invoice/(:num)'] = 'users/invoice/$1';
$route['affiliate'] = "users/affiliate";
$route['balance'] = "users/balance";
$route['cashout'] = "users/cashout";

$route['users/contact-information'] = 'settings';
$route['users/contactInformation'] = 'settings';
$route['users/contact-information/(:any)'] = 'settings';
$route['profile'] = 'users/profile';
$route['profile/(:any)/tag/(:any)/(:num)'] = 'users/profile/$1/tag/$2/$3';
$route['profile/(:any)/portfolio/(:any)/(:num)/edit'] = 'portfolios/editSet/$3';
$route['profile/(:any)/portfolio/(:any)/(:num)'] = 'portfolios/viewSet/$3';
$route['profile/(:any)/(:any)'] = 'users/profile/$1/$2';
$route['profile/(:any)'] = 'users/profile/$1';
$route['profile/privateProfile'] = 'users/privateProfile';
$route['set-profile'] = 'users/setProfile';

// FOR NOW WE ARE GOING TO SEND PEOPLE DIRECTLY TO THE BROWSE PAGE
// WHERE THEY SEE A LIST OF PEOPLE. IF WE WANT TO GO BACK TO THE
// LSIT OF CATEGORIES AND SUBCATEGORIES, THEN WE NEED TO UNCOMMENT
// /THE LINE BELOW
//$route['contractors/browse-by-category'] = 'users/browseCategories';
$route['contractors/browse-by-category'] = 'users/browse';
$route['contractors/browse-by-category/search'] = 'users/browse/search';
$route['contractors/browse-by-category/(:any)'] = 'users/browse/';
$route['contractors/browse-by-category/(:any)/(:num)'] = 'users/browse/$1/$2';
$route['contractors/browse-by-category/(:any)/(:num)/(:num)'] = 'users/browse/$1/$2';
$route['contractors/search/(:any)/(:num)'] = 'users/searchContractors/$1/$2';
$route['contractors/search'] = 'users/searchContractors';

$route['admin/revenue/exportToExcel/(:any)/(:any)'] = 'admin/exportToExcel/$1/$2';

$route['freelance/jobs/(:num)'] = 'freelance/jobs/view/$1';
$route['freelance/jobs/browse-by-category/search'] = 'freelance/jobs/browse/search';
$route['freelance/jobs/browse-by-category/(:any)/(:num)'] = 'freelance/jobs/browse/$1/$2';
$route['freelance/jobs/browse-by-category'] = 'freelance/jobs/browseCategories';
$route['freelance/jobs/view-candidate/(:num)/(:num)'] = 'freelance/jobs/viewCandidate/$1/$2';
$route['freelance/workroom/(:num)/(:any)'] = 'freelance/assignments/view/$1/$2';

$route['freelance/projects/new'] = 'freelance/jobs/new_job';
$route['freelance/projects/new/(:any)'] = 'freelance/jobs/new_job/$1';
$route['freelance/projects/new/(:any)/(:any)'] = 'freelance/jobs/new_job/$1/$2';

$route['idea-contests/(:num)'] = "idea-contests/projects/viewEntries/$1";
$route['idea-contests/entries/rate/(:num)'] = "idea-contests/projects/viewEntries/$1/";
$route['idea-contests/entries/rate/(:num)/(:any)'] = "idea-contests/projects/viewEntries/$1/$2/";
$route['idea-contests/entries/save/rating'] = "idea-contests/entries/saveRating";
$route['idea-contests/design/add/comment'] = "idea-contests/projects/addCommentToDesign";
$route['idea-contests/projects/add-ons/(:num)'] = "idea-contests/projects/addOns/$1";
$route['idea-contests/projects/new'] = "idea-contests/projects/newProject";
$route['idea-contests/projects/wrap-up/(:num)'] = "idea-contests/projects/viewEntries/$1";
$route['idea-contests/projects/new/(:any)'] = "idea-contests/projects/newProject/$1";
$route['idea-contests/project/add/comment'] = "idea-contests/projects/addComment";
$route['idea-contests/project/add/winnerComment'] = "idea-contests/projects/addWinnerComment";
$route['idea-contests/project/upload/winner/(:num)'] = "idea-contests/projects/uploadZIP/$1";
$route['idea-contests/project/process/upload'] = "idea-contests/projects/processUpload";
$route['idea-contests/project/(:any)/entries/(:num)'] = "idea-contests/projects/viewEntries/$2";
$route['idea-contests/project/(:any)/entries/(:num)/(:any)'] = "idea-contests/projects/viewEntries/$2/$3";
$route['idea-contests/project/(:any)/brief/(:num)'] = "idea-contests/projects/viewBrief/$2";
$route['idea-contests/project/(:any)/preview/(:num)'] = "idea-contests/projects/preview/$2";

$route['idea-contests/nightly/notify/designers'] = "idea-contests/nightly/notifyDesigners";

$route['designtourney/(:num)'] = "designtourney/projects/view/$1";
$route['designtourney/entries/rate/(:num)'] = "designtourney/projects/view/$1/all/1/1";
$route['designtourney/entries/rate/(:num)/(:any)'] = "designtourney/projects/view/$1/$2/1/1";
$route['designtourney/entries/save/rating'] = "designtourney/entries/saveRating";
$route['designtourney/code-of-conduct'] = "designtourney/entries/showCodeOfConduct";
$route['designtourney/design/add/comment'] = "designtourney/projects/addCommentToDesign";
$route['designtourney/projects/add-ons/(:num)'] = "designtourney/projects/addOns/$1";
$route['designtourney/projects/new'] = "designtourney/projects/newProject";
$route['designtourney/projects/wrap-up/(:num)'] = "designtourney/projects/wrapUp/$1";
$route['designtourney/projects/new/(:any)'] = "designtourney/projects/newProject/$1";
$route['designtourney/project/add/comment'] = "designtourney/projects/addComment";
$route['designtourney/project/add/winnerComment'] = "designtourney/projects/addWinnerComment";
$route['designtourney/project/upload/winner/(:num)'] = "designtourney/projects/uploadZIP/$1";
$route['designtourney/project/process/upload'] = "designtourney/projects/processUpload";
$route['designtourney/project/(:any)/(:num)/(:any)'] = "designtourney/projects/view/$2/$3";
$route['designtourney/project/(:any)/(:num)'] = "designtourney/projects/view/$2";

$route['designtourney/nightly/notify/designers'] = "designtourney/nightly/notifyDesigners";

$route['viral-contests/contests/upload-entry/(:num)'] = "viral-contests/contests/uploadEntry/$1";
$route['viral-contests/contests/approve-pitches/(:num)'] = "viral-contests/contests/approvePitches/$1";
$route['viral-contests/contests/approve-videos/(:num)'] = "viral-contests/contests/approveVideos/$1";
$route['viral-contests/contests/my-pitches/(:num)'] = "viral-contests/contests/myPitches/$1";
$route['viral-contests/contests/leaderboards/(:num)'] = "viral-contests/contests/leaderboards/$1";
$route['viral-contests/contests/client-analytics/(:num)'] = "viral-contests/contests/clientAnalytics/$1";
$route['viral-contests/contests/submit-pitch/(:num)'] = "viral-contests/contests/submitPitch/$1";
$route['viral-contests/contests/upload-entry/(:num)'] = "viral-contests/contests/uploadEntry/$1";
$route['viral-contests/contests/new'] = "viral-contests/contests/newContest";
$route['viral-contests/contests/submit-pitch/(:num)'] = "viral-contests/contests/submitPitch/$1";
$route['viral-contests/brief/(:any)/(:num)'] = "viral-contests/contests/brief/$2";

$route['users/notify/all'] = "users/notifyAll";
$route['users/notify/all/(:num)'] = "users/notifyAll/$1";

$route['skill/(:any)'] = "scalable_content/createPage/skill/$1";
$route['freelance/related/(:any)'] = "scalable_content/createPage/keyword/$1";
$route['freelancers/(:any)'] = "scalable_content/createPage/niche/$1";
$route['skills'] = "scalable_content";

$route['design-contests/related/(:any)'] = "scalable_content/relatedContests/$1";
$route['design-contests/(:any)'] = "scalable_content/contestPage/$1";

$route['referrals/(:num)/(:any)'] = 'referrals/referralLink/$1/$2';
$route['referrals/affiliate-program'] = 'referrals/affiliateProgram';
$route['book-cover-contest'] = 'referrals/contestContest';
$route['book-cover-contest/(:num)'] = 'referrals/contestContest/$1';
$route['design/(:any)'] = 'landing_pages/view/$1';

$route['tags/list'] = 'tags/tag_list/';
$route['tags/list/(:any)'] = 'tags/tag_list/$1';
$route['tags/grid'] = 'tags/tag_grid/';
$route['tags/grid/(:any)'] = 'tags/tag_grid/$1';

// insert extra routes
global $EXTRA_ROUTES;
if (isset($EXTRA_ROUTES))
{
  $route += $EXTRA_ROUTES;
  unset($EXTRA_ROUTES);
}

/* End of file routes.php */
/* Location: ./application/config/routes.php */

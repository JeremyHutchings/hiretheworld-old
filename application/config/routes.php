<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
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
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	http://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There area two reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router what URI segments to use if those provided
| in the URL cannot be matched to a valid route.
|
*/

$route['default_controller'] = "home";
$route['404_override'] = '';

$route['my-contests'] = "users/myContests";
$route['team'] = "users/team";
$route['team/(:any)'] = "users/team/$1";

$route['users/login/process'] = "users/processLogin";

$route['team'] = "users/team";
$route['team/(:any)'] = "users/team/$1";

$route['notification/(:num)'] = "notifications/read/$1";

$route['financials'] = 'users/financials';
$route['financials/payments'] = 'users/paymentMethods';
$route['financials/withdrawals'] = 'users/withdrawalMethods';
$route['invoice/(:num)'] = 'users/invoice/$1';
$route['affiliate'] = "users/affiliate";
$route['balance'] = "users/balance";
$route['cashout'] = "users/cashout";

$route['users/contact-information'] = 'users/contactInformation';
$route['users/confirm-email/(:any)/(:any)'] = 'users/confirmEmail/$1/$2';
$route['users/contact-information/(:any)'] = 'users/contactInformation/$1';
$route['profile'] = 'users/profile';
$route['profile/(:any)/(:any)'] = 'users/profile/$1/$2';
$route['profile/(:any)'] = 'users/profile/$1';
$route['freelancer-profile/(:any)/(:any)'] = 'users/profile/$1/$2/Provider';
$route['freelancer-profile/(:any)'] = 'users/profile/$1/overview/Provider';
$route['employer-profile/(:any)/(:any)'] = 'users/profile/$1/$2/Client';
$route['employer-profile/(:any)'] = 'users/profile/$1/overview/Client';

$route['contractors/browse-by-category'] = 'users/browseCategories';
$route['contractors/browse-by-category/search'] = 'users/browse/search';
$route['contractors/browse-by-category/(:any)/(:num)'] = 'users/browse/$1/$2';
$route['contractors/search/(:any)/(:num)'] = 'users/searchContractors/$1/$2';
$route['contractors/search'] = 'users/searchContractors';

$route['admin/revenue/exportToExcel/(:any)/(:any)'] = 'admin/exportToExcel/$1/$2';

$route['freelance/jobs/(:num)'] = 'freelance/jobs/view/$1';
$route['freelance/jobs/browse-by-category/search'] = 'freelance/jobs/browse/search';
$route['freelance/jobs/browse-by-category/(:any)/(:num)'] = 'freelance/jobs/browse/$1/$2';
$route['freelance/jobs/browse-by-category'] = 'freelance/jobs/browseCategories';
$route['freelance/jobs/view-candidate/(:num)/(:num)'] = 'freelance/jobs/viewCandidate/$1/$2';

$route['idea-contests/(:num)'] = "idea-contests/projects/viewEntries/$1";
$route['idea-contests/entries/rate/(:num)'] = "idea-contests/projects/viewEntries/$1/";
$route['idea-contests/entries/rate/(:num)/(:any)'] = "idea-contests/projects/viewEntries/$1/$2/";
$route['idea-contests/entries/save/rating'] = "idea-contests/entries/saveRating";
$route['idea-contests/design/add/comment'] = "idea-contests/projects/addCommentToDesign";
$route['idea-contests/projects/add-ons/(:num)'] = "idea-contests/projects/addOns/$1";
$route['idea-contests/projects/list/(:any)/(:any)/(:num)/(:num)'] = "idea-contests/projects/all/$3/$4";
$route['idea-contests/projects/list/(:any)/(:num)'] = "idea-contests/projects/all/NULL/$2";
$route['idea-contests/projects/list'] = "idea-contests/projects"; 
$route['idea-contests/projects/open/(:any)/(:any)/(:num)/(:num)'] = "idea-contests/projects/all/$3/$4/open";
$route['idea-contests/projects/open/(:any)/(:num)'] = "idea-contests/projects/all/NULL/$2/open";
$route['idea-contests/projects/open'] = "idea-contests/projects/all/NULL/NULL/open"; 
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

$route['designtourney/(:num)'] = "designtourney/projects/viewEntries/$1";
$route['designtourney/entries/rate/(:num)'] = "designtourney/projects/viewEntries/$1/all/1/1";
$route['designtourney/entries/rate/(:num)/(:any)'] = "designtourney/projects/viewEntries/$1/$2/1/1";
$route['designtourney/entries/save/rating'] = "designtourney/entries/saveRating";
$route['designtourney/design/add/comment'] = "designtourney/projects/addCommentToDesign";
$route['designtourney/projects/add-ons/(:num)'] = "designtourney/projects/addOns/$1";
$route['designtourney/projects/list/(:any)/(:any)/(:num)/(:num)'] = "designtourney/projects/all/$3/$4";
$route['designtourney/projects/list/(:any)/(:num)'] = "designtourney/projects/all/NULL/$2";
$route['designtourney/projects/list'] = "designtourney/projects"; 
$route['designtourney/projects/open/(:any)/(:any)/(:num)/(:num)'] = "designtourney/projects/all/$3/$4/open";
$route['designtourney/projects/open/(:any)/(:num)'] = "designtourney/projects/all/NULL/$2/open";
$route['designtourney/projects/open'] = "designtourney/projects/all/NULL/NULL/open"; 
$route['designtourney/projects/new'] = "designtourney/projects/newProject";
$route['designtourney/projects/wrap-up/(:num)'] = "designtourney/projects/wrapUp/$1";
$route['designtourney/projects/new/(:any)'] = "designtourney/projects/newProject/$1";
$route['designtourney/project/add/comment'] = "designtourney/projects/addComment";
$route['designtourney/project/add/winnerComment'] = "designtourney/projects/addWinnerComment";
$route['designtourney/project/upload/winner/(:num)'] = "designtourney/projects/uploadZIP/$1";
$route['designtourney/project/process/upload'] = "designtourney/projects/processUpload";
$route['designtourney/project/(:any)/entries/(:num)'] = "designtourney/projects/viewEntries/$2";
$route['designtourney/project/(:any)/entries/(:num)/(:any)'] = "designtourney/projects/viewEntries/$2/$3";
$route['designtourney/project/(:any)/brief/(:num)'] = "designtourney/projects/viewBrief/$2";
$route['designtourney/project/(:any)/preview/(:num)'] = "designtourney/projects/preview/$2";

$route['designtourney/nightly/notify/designers'] = "designtourney/nightly/notifyDesigners";

$route['viral-contests/contests/upload-entry/(:num)'] = "viral-contests/contests/uploadEntry/$1";
$route['viral-contests/contests/approve-pitches/(:num)'] = "viral-contests/contests/approvePitches/$1";
$route['viral-contests/contests/approve-videos/(:num)'] = "viral-contests/contests/approveVideos/$1";
$route['viral-contests/contests/my-pitches/(:num)'] = "viral-contests/contests/myPitches/$1";
$route['viral-contests/contests/client-analytics/(:num)'] = "viral-contests/contests/clientAnalytics/$1";
$route['viral-contests/contests/submit-pitch/(:num)'] = "viral-contests/contests/submitPitch/$1";
$route['viral-contests/contests/upload-entry/(:num)'] = "viral-contests/contests/uploadEntry/$1";
$route['viral-contests/contests/new'] = "viral-contests/contests/newContest";
$route['viral-contests/contests/submit-pitch/(:num)'] = "viral-contests/contests/submitPitch/$1";
$route['viral-contests/brief/(:any)/(:num)'] = "viral-contests/contests/brief/$2";

$route['users/notify/all'] = "users/notifyAll";
$route['users/notify/all/(:num)'] = "users/notifyAll/$1";


/* End of file routes.php */
/* Location: ./application/config/routes.php */

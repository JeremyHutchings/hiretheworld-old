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
| There area two reserved routes:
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

$route['default_controller'] = "home";
$route['404_override'] = '';

$route['careers'] = "home/careers";
$route['help'] = "home/help";
$route['how-it-works'] = "home/howItWorks/design";
$route['how-it-works/freelance'] = "home/howItWorks/freelance";
$route['how-it-works/idea'] = "home/howItWorks/idea";
$route['how-it-works/video'] = "home/howItWorks/video";
$route['feedback'] = "home/feedback";
$route['contests-vs-freelance'] = "home/contestsVsFreelance";

// insert extra routes
global $EXTRA_ROUTES;
if (isset($EXTRA_ROUTES))
{
  $route += $EXTRA_ROUTES;
  unset($EXTRA_ROUTES);
}

/* End of file routes.php */
/* Location: ./application/config/routes.php */
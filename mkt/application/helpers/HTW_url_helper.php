<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/**
 * @param  string  $uri
 * @param  boolean $has_anchor if set to true site_url will not append url_suffix
 * @return [type]
 */
function site_url($uri = '',$has_anchor = false)
{
  $ci = &get_instance();
  $buffer = $ci->config->site_url($uri,$has_anchor);
  $position = strpos($uri, '?');

  if ($position !== false)
  {
    $filename = substr($uri, 0, $position);
    if ($has_anchor == false && !is_file($filename))
    {
      $buffer = preg_replace('/([^\/])\?/', '$1/?', $buffer);
      $buffer = trim($buffer, '/');
    }
  }
  return $buffer;
}

function redirect($uri = '', $has_anchor = false, $method = 'location', $http_response_code = 302)
{
  $CI = &get_instance();

  // If we're directing to the login page, save the request uri so that we
  // can get back to it later.
  // We save the request uri only if it is not the uri to the login page
  // because this uri will be used to redirect back to the original landing
  // page, and we aren't interested in redirecting back to the login page.
  if (preg_match('/^users\/login\/?$/', $uri) || preg_match('/\/users\/login\/?$/', $uri))
  {
    $req_uri = $_SERVER['REQUEST_URI'];
    if ( !(preg_match('/^users\/login\/?$/', $req_uri)) && !(preg_match('/\/users\/login\/?$/', $req_uri)) )
    {
      $CI->session->set_userdata('prelogin_request_uri', $req_uri);
    }
  }

  // If $uri is not set - check the history. If there is something in it take it out and redirect to it
  if (!$uri and !$CI->history->isEmpty()) $uri = $CI->history->pop();

  if ( ! preg_match('#^https?://#i', $uri)) $uri = site_url($uri,$has_anchor);

  switch($method)
  {
    case 'refresh':
      header("Refresh:0;url=".$uri);
		break;
    default:
      header("Location: ".$uri, TRUE, $http_response_code);
		break;
  }
}

function current_page()
{
  return urlencode(current_url());
}

  /**
   * returns the base url path for the correct contest type (ie /designtourney/ or /idea-contests/ for now
   *
   * @param void
   * @return string
   */

function contest_uri( $project )
{
  $CI =& get_instance();
  $CI->load->model('category','category',true);
  $contestType = $project->getContestType();
  switch ($contestType->type)
  {
    case category::$_TYPES['dt_project']:
      return 'designtourney/';
      break;
    case category::$_TYPES['idea_contest']:
      return 'idea-contests/';
      break;
    default: //something broke, we should probably go to home page; returning nothing and relying on the outer site_url that should accompany this function call
      return;
    break;
  }
}

function shorten($url)
{
  $ci = &get_instance();
  $ci->load->library('bitly');
  return $ci->bitly->shorten($url);
}

function url_cleanup($url)
{
  if( !empty( $url ) )
  {
    $url = parse_url( $url );
    $url = $url['host'];

    $url = explode('.',$url);
    if( count($url) >= 2 )
      $url = $url[ count( $url )-2 ].'.'.$url[ count($url)-1 ];
    else
      $url = implode('.',$url);
    return $url;
  }
  else
    return '';
}
?>

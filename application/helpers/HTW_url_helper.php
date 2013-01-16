<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * @param  string  $uri
 * @param  boolean $has_anchor if set to true site_url will not append url_suffix
 * @return [type]
 */
function site_url($uri = '', $has_anchor = false)
{
  $ci = &get_instance();
  $buffer = $ci->config->site_url($uri, $has_anchor);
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
  else
  {
    $buffer = preg_replace('/^(.*?)\/+$/', '$1/', $buffer);
  }

  return $buffer;
}

/**
 * creates url for entries
 *
 * Function takes in an entry object and
 * creates a URL from that object.  This is provides a
 * similar functionality to /db_routing/dc.php.
 *
 * Returns URL.
 *
 * @param mixed object
 * @return string
 */
function createEntryURL($entry)
{
  $entry_id = $entry->id;
  $designer_name = $entry->designer()->user_name;
  $contest_name = $entry->project()->name;
  $type_name = $entry->project()->projectType()->name . ' Design';

  $contest_name = pre_ci_run_db_routing_helper_url_segment($contest_name);
  $designer_name = pre_ci_run_db_routing_helper_url_segment($designer_name);
  $type_name = pre_ci_run_db_routing_helper_url_segment($type_name);

  $url = "$type_name/contests/$contest_name/$designer_name/entry/$entry_id";
  return site_url($url);
}

/**
 * creates url for freelance/job
 *
 * Function takes in either a job object or a job ID and
 * creates a URL from that object.  This is provides a
 * similar functionality to /db_routing/fr.php.
 *
 * Returns URL.
 *
 * @param mixed object|integer
 * @return string
 */
function createFreelanceJobURL($jobInput)
{
  if (is_numeric($jobInput))
  {
    $ci = &get_instance();
    $job = $ci->load->model_temp('job', true);
    $job->read($jobInput);
  }
  else
  {
    $job = $jobInput;
  }

  $category_name = $job->category()->name;
  $job_title = $job->title;
  $job_id = $job->id;

  // maybe we have an unkown category?
  $category_name = (empty($category_name)) ? 'graphic-design' : $category_name;

  $job_title = pre_ci_run_db_routing_helper_url_segment($job_title);
  $category_name = pre_ci_run_db_routing_helper_url_segment($category_name);

  $url = "$category_name/projects/$job_title/view/$job_id";
  return site_url($url);
}

/**
 * creates url for /entries/view/# and /project/#
 *
 * Function takes in either a project object or a project ID and
 * creates a URL from that object.  This is provides a
 * similar functionality to /db_routing/dc.php.
 *
 * Returns URL.
 *
 * @param mixed object|integer
 * @return string
 */
function createProjectURL($projInput)
{
  if (is_numeric($projInput))
  {
    $ci = &get_instance();
    $proj = $ci->load->model_temp('project', true);
    $proj->read($projInput);
  }
  else
  {
    $proj = $projInput;
  }

  $contest_name = ($proj->project_get_auth_required()) ? 'private-contest' : $proj->name;
  $type_name = $proj->projectType()->name . ' design';
  $project_id = $proj->id;

  $contest_name = pre_ci_run_db_routing_helper_url_segment($contest_name);
  $type_name = pre_ci_run_db_routing_helper_url_segment($type_name);

  $url = "$type_name/contests/$contest_name/$project_id";
  return site_url($url);
}

/**
 * createPortsetURL  creates url for /profile/#/portfolio/#
 *
 * @param mixed $setInput
 * @access public
 * @return string
 */
function createPortfolioURL($setInput)
{
  if (is_numeric($setInput))
  {
    $ci = &get_instance();
    $set = $ci->load->model_temp('portfolioSet', true);
    $set->read($setInput);
  }
  else
  {
    $set = $setInput;
  }

  $setName = empty($set->title)? 'untitled' : pre_ci_run_db_routing_helper_url_segment($set->title);
  $setId = $set->id;
  $setOwner = $set->owner()->user_name;

  $url = "profile/$setOwner/portfolio/$setName/$setId";
  return site_url($url);
}

/**
 * creates url for user profile
 *
 * $user is either a user id or user object.
 *
 * Returns URL.
 *
 * @param mixed object|integer
 * @return string
 */
function createUserURL($userInput)
{
  if (is_numeric($userInput))
  {
    $ci = &get_instance();
    $user = $ci->load->model_temp('htw_user', true);
    $user->read($userInput);
  }
  else
  {
    $user = $userInput;
  }

  $url = 'profile/' . $user->user_name;
  return site_url($url);
}

/**
 * creates url for emails
 *
 * Function takes in either a complete URL, or a partial one,
 * a boolean for adding the forward slash at the end that gets
 * passed to site_url, and the email address to md5 to append to
 * the link.
 *
 * Because we are parsing the # in this function $has_anchor is irrelevant so we
 * force it to false when calling site_url(). We are keeping it here for backward
 * compatiblity
 *
 * Returns URL with confirmation info appended.
 *
 * @param string
 * @param string
 * @param boolean
 * @return string
 */
function email_url($email, $url, $has_anchor = false)
{
  $ci = &get_instance();
  $user = $ci->load->model_temp('htw_user', true);
  $user->readFromEmail($email);

  if (empty($email))  // if no email given
  {
    $em='';
  }
  else
  {
    $char = (strpos($url, '?') === false) ? "?" : "&";
    $em = ($user->confirmed) ? "" : $char."em=".substr(hash_hmac('md5', $email, 'HireTheWorld'), 0, 6);
  }

  $hash = '';
  if(preg_match('/^([^#]+)(#.*)$/', $url, $matches))
  {
    $url = $matches[1];
    $hash = $matches[2];
  }

  // if url has already been site_url'd
  $url = (substr($url, 0, 4) == 'http') ? $url.$em : site_url($url, false).$em;
  $url .= $hash;

  return $url;
}

/**
 * Redirects to a new URL with a header redirect
 *
 * @param  string  $uri                URL to redirect to
 * @param  boolean $has_anchor         If true, we don't append a trailing slash/suffix.
 * @param  string  $method             Can be set to 'Refresh' to use a refresh header instead of a location header.
 * @param  integer $http_response_code The HTTP status/response code to supply; defaults to 302
 * @return void
 */
function redirect($uri = '', $has_anchor = false, $method = 'location', $http_response_code = 302)
{
  $ci = &get_instance();

  // Preserve the POST data so we can repopulate fields if needed
  $ci->session->preservePOSTFlashData();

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
      $ci->session->set_userdata('prelogin_request_uri', $req_uri);
    }
  }

  if (empty($uri) && (!$ci->history->isEmpty()))
  {
    // If $uri is not set - check the history. If there is something in
    // it take it out and redirect to it
    $uri = $ci->history->pop();
  }
  elseif ($uri == 'REFERER')
  {
    // handle the special 'REFERER' symbol
    $uri = (isset($_SERVER['HTTP_REFERER'])) ? $_SERVER['HTTP_REFERER'] : site_url();
  }

  // prepend http(s)
  if (!preg_match('#^https?://#i', $uri))
  {
    $uri = site_url($uri, $has_anchor);
    $uri = preg_replace('/\/+$/', '/', $uri);
  }

  // make sure we have something to redirect to
  if (empty($uri))
  {
    $uri = site_url();
  }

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

// Encode URLs
// Exclude the http(s):// from encoding and don't encode /'s
function current_page()
{
  $url = current_url();
  preg_match('/(https?:\/\/)(.*)/', $url, $matches);
  return $matches[1] . htmlspecialchars(implode('/', array_map('rawurlencode', explode('/', $matches[2]))));
}

  /**
   * returns the base url path for the correct contest type (ie /designtourney/ or /idea-contests/ for now
   *
   * @param void
   * @return string
   */

function contest_uri( $project )
{
  $ci = &get_instance();
  $ci->load->model('category','category',true);
  $contestType = $project->getContestType();
  switch ($contestType)
  {
    case category::$_TYPES['dt_project']:
      return 'designtourney/';
      break;
    case category::$_TYPES['idea_contest']:
      return 'idea-contests/';
      break;
    case category::$_TYPES['viral_contest']:
      return 'viral-contests/';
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

/**
 * deletes any query included in the url
 *  anything after "?" and "#" is removed
 * @param  string $url
 * @return string
 */
function canonicalize_url($url)
{
  if( strpos($url, '?') !== false )
  {
    $url = substr($url, 0, strpos($url, '?'));
  }

  if( strpos($url, '#') !== false )
  {
    $url = substr($url, 0, strpos($url, '#'));
  }

  return $url;
}

/**
 * Corrects (mainly user-submitted) URLs.
 * Disallows mailto: and javascript URL's
 *
 * @param $address string
 * @return string
 */
function correct_url($address)
{
    if (!empty($address) AND $address{0} != '#' AND
    strpos(strtolower($address), 'mailto:') === FALSE AND
    strpos(strtolower($address), 'javascript:') === FALSE)
    {
        $address = explode('/', $address);
        $keys = array_keys($address, '..');

        foreach($keys AS $keypos => $key)
            array_splice($address, $key - ($keypos * 2 + 1), 2);

        $address = implode('/', $address);
        $address = str_replace('./', '', $address);

        $scheme = parse_url($address);

        if (empty($scheme['scheme']))
            $address = 'http://' . $address;

        $parts = parse_url($address);
        $address = strtolower($parts['scheme']) . '://';

        if (!empty($parts['user']))
        {
            $address .= $parts['user'];

            if (!empty($parts['pass']))
                $address .= ':' . $parts['pass'];

            $address .= '@';
        }

        if (!empty($parts['host']))
        {
            $host = str_replace(',', '.', strtolower($parts['host']));

            if (strpos(ltrim($host, 'www.'), '.') === FALSE)
                $host .= '.com';

            $address .= $host;
        }

        if (!empty($parts['port']))
            $address .= ':' . $parts['port'];

        $address .= '/';

        if (!empty($parts['path']))
        {
            $path = trim($parts['path'], ' /\\');

            if (!empty($path) AND strpos($path, '.') === FALSE)
                $path .= '/';

            $address .= $path;
        }

        if (!empty($parts['query'])) {
            $address .= '?' . $parts['query'];
        }

        return $address;
    } else {
        return '';
    }
}

/**
 * Searches a comment for any number preceded by a hashtag, and uses the passed in array of entry objects
 * to automatically turn it into a link to the entry, and adds the toolip class for the image preview hover.
 * The comment must contain the same entry numbers as in the array passed in
 *
 * @param string $comment , array $entries
 * @return string $comment
 */
function entries_urls($comment, $entries)
{
  $ci = &get_instance();
  $entryObject = $ci->load->model_temp('entry', true);

  foreach( $entries as $entry )
  {
    $entry = $entryObject->load($entry);
    if($ci->auth_user->canView($entry))
    {
      $entryDiv = entry_urls($entry, $ci->auth_user);
      $comment = preg_replace("/#".$entry->number."(\D|$)/", $entryDiv."$1", $comment);
    }
  }

  return $comment;
}

/**
 * Checks that the user can view the entry
 * then generates the html for previewing the entry in a qtip
 *
 * @param $entry The entry object
 * @param $user The user object which is an instance of DT_user
 * @return The html to display the entry preview qtip
 */
function entry_urls($entry, $user)
{
  if($user instanceof DT_User && $user->canView($entry))
  {
    $rel = $entry->file()->thumb();
    return '<a class="tooltip-comment" href="'.createEntryURL($entry).'">#'.$entry->number.'</a> <div class="hidden"> <img src="'.$rel.'" alt="#'.$entry->number.'" /></div>';
  }

  return "#".$entry->number;
}


/**
 * Searches a comment for any string (username), and uses the passed in array of user objects to automatically turn it into a link to the user profile
 * The comment must contain the same usernames as in the array passed in
 *
 * @param string $comment , array $users
 * @return string $comment
 */
function username_urls($comment, $users)
{
  $md5 = array();
  foreach ($users as $user)
  {
    $md5['@' . md5($user->user_name)] = "<a href=".site_url('profile/'.$user->user_name).">@".$user->user_name."</a>";
  }

  foreach ($users as $user)
  {
    $comment = preg_replace("/@".$user->user_name."\b/ui", '@' . md5($user->user_name), $comment);
  }

  return str_replace(array_keys($md5), array_values($md5), $comment);
}

/**
* Return the url to the main
* HTW logo that's used for
* og data
*/
function share_img_url()
{
  return site_url('/application/images/og_logo_2.png');
}


/**
 * Generates a link to a comment for use in the comment digest email
 * This allows us to record which comments the user clicks on in the email
 *
 * @param $email_address The email address to which the email is being sent
 * @param $user_id The user who will receive the email
 * @param $project_id The system project id of the project to which the comment belongs
 * @param $min_comment The comment id of the first comment in the discussion
 * @param $max_comment The comment id of the most recent comment in the discussion
 * @return The url to which to link in the email
 */
function generateCommentEmailLink($email_address, $user_id, $project_id, $min_comment, $max_comment)
{
  return email_url($email_address, site_url('ajax/commentsRedirect/'.$user_id.'/'.$project_id.'/'.$min_comment.'/'.$max_comment));
}

?>

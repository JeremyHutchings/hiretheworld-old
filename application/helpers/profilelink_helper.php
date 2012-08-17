<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * the profile link helper
 *
 * The functions in this helper are to do with determining whether a profile
 * is private or not, and then outputting the correct link depending whether
 * the user is private or isn't.
 *
 */

/**
 * creates links for profiles
 *
 * Function takes in a user object (and a string to append if necessary)
 * and outputs a user name with or without a link depending on if they
 * are a private user or not.
 *
 * Returns string.
 *
 * @param mixed object
 * @param string
 * @return string
 */
  function profileLink($user, $append = "")
  {
    $ci = &get_instance();

    // if user is private and isn't the current user, return a
    // blank anchor tag.  Otherwise, provide the link to their
    // profile.

    if (is_numeric($user))
    {
      $userobj = $ci->load->model_temp('htw_user');
      $userobj->read($user);
      $user = $userobj;
    }

    if ($user->isPrivate() && ($user->id != $ci->auth_user->id) && !$ci->auth_user->loggedIn())
    {
      return site_url('profile/privateProfile');
    }
    else
    {
      return site_url('profile/'.$user->_uri->user_name) . $append;
    }
  }



<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/**
 * the profile link helper
 *
 * The functions in this helper are to do with determining whether a profile
 * is private or not, and then outputting the correct link depending whether
 * the user is private or isn't.
 *
 */

// The following four functions were done separately because they need special
// styling.  The last function is the major case.

/**
 * creates avatars for the project board.
 *
 * Function takes in a user object and outputs an avatar with
 * or without a link depending on if they are a private user
 * or not.
 *
 * Returns string.
 *
 * @param mixed object
 * @return string
 */
  function contestAvatar($user)
  {
    $CI =& get_instance();
    $image = $user->avatar(35);

    if ($user->isPrivate() && ($user->id != $CI->auth_user->id))
    {
      return "<a rel='author'><img src='$image' alt='Avatar of $user->user_name'/></a>";
    }
    else
    {
      $link = site_url('profile/'.$user->_uri->user_name.'/');
      return "<a rel='author' href='$link'><img src='$image' alt='Avatar of $user->user_name'/></a>";
    }
  }

/**
 * creates the profile links for the project board
 *
 * Function takes in a user object and outputs a user name with
 * or without a link depending on if they are a private user
 * or not.
 *
 * Returns string.
 *
 * @param mixed object
 * @param string
 * @return string
 */
  function contestProfileLink($user, $highlight)
  {
    $CI =& get_instance();

    if ($user->isPrivate() && ($user->id != $CI->auth_user->id))
    {
      return "<a rel='author' style='color: #06C' class='$highlight'><b>$user->user_name</b></a>";
    }
    else
    {
      $link = site_url('profile/'.$user->_uri->user_name.'/');
      return "<a rel='author' href='$link' class='$highlight'>$user->user_name</a>";
    }
  }

/**
 * creates avatars for the clarification board
 *
 * Function takes in a user object and outputs an avatar with
 * or without a link depending on if they are a private user
 * or not.
 *
 * Returns string.
 *
 * @param mixed object
 * @return string
 */
  function jobAvatar($user)
  {
    $CI =& get_instance();
    $image = $user->avatar();
    $name = $user->displayName(false);

    if ($user->isPrivate() && ($user->id != $CI->auth_user->id))
    {
      return "<a rel='author'><img src='$image' alt='Avatar of $name'/></a>";
    }
    else
    {
      $link = site_url('profile/'.$user->_uri->user_name.'/');
      return "<a rel='author' href='$link'><img src='$image' alt='Avatar of $name'/></a>";
    }
  }

/**
 * creates the profile links for the clarification board
 *
 * Function takes in a user object and outputs a user name with
 * or without a link depending on if they are a private user
 * or not.
 *
 * Returns string.
 *
 * @param mixed object
 * @param string
 * @return string
 */
  function jobProfileLink($user, $highlight)
  {
    $CI =& get_instance();
    $name = $user->displayName(false);

    if ($user->isPrivate() && ($user->id != $CI->auth_user->id))
    {
      return "<a rel='author' style='color: #06C' class='$highlight'><b>$name</b></a>";
    }
    else
    {
      $link = site_url('profile/'.$user->_uri->user_name.'/');
      return "<a rel='author' href='$link' class='$highlight'>$name</a>";
    }
  }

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
    $CI =& get_instance();

    if ($user->isPrivate() && ($user->id != $CI->auth_user->id))
    {
      return "#";
    }
    else
    {
      return site_url('profile/'.$user->_uri->user_name.'/') . $append;
    }
  }


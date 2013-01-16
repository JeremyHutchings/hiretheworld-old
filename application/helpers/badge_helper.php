<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
  // badge functions

  /**
   * Returns an image for the designer level badge for this user
   *
   * @param object
   * @return string
   */
  function designerLevelBadgeImg($user)
  {
    if ($user->isElite() || $user->isPro())
    {
      return '<img src="' . site_url('application/images/') . $user->currentLevel()->code . '-badge.png" alt="' . $user->currentLevel()->name . '">';
    }

    return '';
  }

  /**
   * Returns an image for the small version of the designer level badge for this user
   *
   * @param object
   * @return string
   */
  function designerLevelSmallBadgeImg($user)
  {
    if ($user->isElite() || $user->isPro())
    {
      return '<img src="' . site_url('application/images/') . $user->currentLevel()->code . '-badge-small.png" alt="' . $user->currentLevel()->name . '">';
    }

    return '';
  }

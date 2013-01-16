<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

  /**
   * Load a view with a users mini profile
   *
   * @param  htw_user $user             The user whose miniprofile this is
   * @param  boolean  $scalable_content If true, featured skills will link to scalable content pages, if not, they link to freelancer search by skill
   * @param  boolean  $earned           Do you want to display the Total Earned?
   * @param  string   $target           Applies the target attribute to the links in the mini-profile
   */
  function getMiniProfile($user, $scalable_content = false, $earned = true, $target = '')
  {
    $ci = &get_instance();
    $ci->load->helper('text');

    $data['scalable_content'] = $scalable_content;
    $data['target'] = $target;
    if(!empty($user->hourly_rate) && $user->hourly_rate > 0)
      $data['stats']['Hourly Rate'] = money($user->hourly_rate);
    if($earned)
      $data['stats']['Total Earned'] = money($user->totalEarned());

    $data['limit'] = 128;
    $data['user'] = $user;

    $ci->load->view('includes/mini-profile/mini-profile-small', $data);
  }

  /**
   * Load a view with a users mini profile for the browse people page
   *
   * @param  htw_user $user The user whose miniprofile this is
   */
  function getBrowseProfile($user)
  {
    $ci = &get_instance();
    $ci->load->helper('text');
    $ci->load->helper('badge');

    if(!empty($user->hourly_rate) && $user->hourly_rate > 0)
      $data['stats']['Hourly Rate'] = money($user->hourly_rate);

    $data['stats']['Earned'] = money($user->totalEarned());
    $data['stats']['Projects'] = $user->earnStats('f')->count;
    $data['stats']['Contests Won'] = $user->earnStats('d')->count;

    $data['social']['assets']['share_link'] = share_url( $user );
    $data['social']['assets']['share_ref'] = 'contractor-browse';

    // Data is persistent between partial views. need to reset if we don't want a
    // variable.
    if($user->hasRelationship())
      $data['relationship'] = $user->relationship();
    else
      $data['relationship'] = null;

    $data['limit'] = 300;
    $data['user'] = $user;

    $ci->load->view('includes/mini-profile/mini-profile-browse', $data);
  }
<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

  /**
   * Returns an HTML fragment containing the mini-profile for this user.
   *
   * @param  boolean $scalable_content If true, featured skills will link to scalable content pages, if not, they link to freelancer search by skill
   * @param  boolean $earned           Do you want to display the Total Earned?
   * @param  string  $target           Applies the target attribute to the links in the mini-profile
   * @return string                    HTML fragment containing the mini-profile
   */
  function getMiniProfile($user, $scalable_content = false, $earned = true, $target = '')
  {
  	$ci = &get_instance();
    $ci->load->helper('text');

    $data['scalable_content'] = $scalable_content;
    $data['target'] = $target;
    $data['stats']['Hourly Rate'] = money($user->hourly_rate);
    if($earned)
      $data['stats']['Total Earned'] = money($user->totalEarned());

    $data['limit'] = 128;
    $data['user'] = $user;

    $ci->load->view('users/mini-profile', $data);
  }

  function getBrowseProfile($user)
  {
  	$ci = &get_instance();
    $ci->load->helper('text');

    $fr_user = $ci->load->model_temp('fr_user', true);
    $fr_user->read($user->id);

    $data['stats']['Hourly Rate'] = money($user->hourly_rate);
    $data['stats']['Total Earned'] = money($user->totalEarned());
    $data['stats']['Projects Completed'] = $fr_user->numberOfAssignments('completed');
    $data['stats']['Contests Won'] = $user->numberOfTourneysWon();
    $data['portfolio'] = true;

    $data['social']['assets']['share_link'] = share_url( $user );
    $data['social']['assets']['share_ref'] = 'contractor-browse';

    if($user->hasRelationship())
      $data['relationship'] = $user->relationship();

    $data['limit'] = 300;
    $data['user'] = $user;

    $ci->load->view('users/mini-profile', $data);
  }

?>
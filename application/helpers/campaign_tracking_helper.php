<?php
  /**
   * register_user_to_campaign
   *
   * checks current input for a campaign cookie and if found adds a campaign to the given user
   *
   * @param {mixed} $user
   */
  function register_user_to_campaign($user)
  {
    $ci = & get_instance();
    //If a campaign cookie is found then make sure it's not expired. If the campaign is
    //still valid then associate the user with the campaign, and send out any related
    //emails if they exist.
    if( $ci->input->cookie('campaign') and $campaign = pre_ci_decode_decrypt_object( $ci->input->cookie('campaign') ) )
    {
      $ci->load->model('campaign', 'campaign', true);
      $ci->campaign->readByCode($campaign->code);
      $ci->campaign->addUser($user);
    
      //unset the cookie, because it's already been saved into the database now
      $cookie = array('name'=>'campaign', 'value'=>$ci->campaign->id, 'expire'=>'');
      $ci->input->set_cookie($cookie);
    }
  } // register_user_to_campaign
?>
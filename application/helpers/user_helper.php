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
    $ci = &get_instance();
    //If a campaign cookie is found then make sure it's not expired. If the campaign is
    //still valid then associate the user with the campaign, and send out any related
    //emails if they exist.
    if($ci->input->cookie('campaign') and $campaign = pre_ci_decode_decrypt_object($ci->input->cookie('campaign')))
    {
      $ci->load->model('campaign', 'campaign', true);

      // If using new style of campaign code (stored in an array)
      // read in multiple values.
      if (isset($campaign->codearray))
      {
        foreach ($campaign->codearray as $value)
        {
          $ci->campaign->readByCode($value);
          $ci->campaign->addUser($user);
        }
      }
      // If using old style of campaign code (string) read in one value.
      else
      {
        $ci->campaign->readByCode($campaign->code);
        $ci->campaign->addUser($user);
      }

      //unset the cookie, because it's already been saved into the database now
      $cookie = array('name'=>'campaign', 'value'=>$ci->campaign->id, 'expire'=>'');
      $ci->input->set_cookie($cookie);
    }
  } // register_user_to_campaign

  /**
   * rocesses user contact/registration info and creates a new
   * user if the current user doesn't exist. Returns true if
   * the user is created/saved successfully and false in case
   * of an error
   *
   * @return {boolean}
   */
  function processUserInfo()
  {
    $ci = &get_instance();
    $input = $ci->input;
    $user = $ci->auth_user;

    // If current user is not defined - try to create a new account
    if( !$user->loggedIn() )
      if( $user->createNew($input->post('email'), $input) === false ) return false;

    // Saving user's contact information
    if($input->post('first_name'))
      $user->first_name = $input->post('first_name');

    if($input->post('last_name'))
      $user->last_name = $input->post('last_name');

    if($input->post('first_name') || $input->post('last_name'))
      $user->save();

    if(!$input->post('countryCode') || $input->post('different_billing'))
    {
      $countryCode = $input->post('registration_countryCode');
      $state = $input->post('registration_state');

      if(empty($countryCode))
      {
        $countryCode = $user->address()->country()->code;
      }
      if(empty($state))
      {
        $state = $user->address()->state;
      }
	  //cancel saving address if country is empty
      if(empty($countryCode))
        return true;

      $ci->load->model('country');
      $ci->country->readByCode($countryCode);

      if(!empty($state))
        $user->address()->state = $state;
      else if( ($state = $input->post('registration_provinceCode')) !== false )
        $user->address()->state = $state;

      if( ($phone_number = $input->post('registration_phone')) !== false && preg_match ( '/\d+-\d+-\d+/' , $phone_number ))
        $user->address()->phone_number = $phone_number;

      $user->address()->user_id = $user->id;
      $user->address()->country_id = $ci->country->id;
      $user->address()->date = date('Y-m-d H:i:s');
      if( $ci->country->exists() )
        $user->address()->save();
    }

    return true;
  }
?>

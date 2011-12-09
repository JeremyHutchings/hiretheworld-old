  /*function sendMail()
  {
    $this->load->helper('email');
    $this->load->model('htw_user', 'user', true);
    $users = $this->user->db->query('
      select users.*
      from users
      join users_types on users_types.user_id = users.id
      where users_types.type = 2
      group by users.id')->result();
    $data['recipients'] = '';
    $data['from']['email_address'] = 'sam@hiretheworld.com';
    $data['from']['name'] = 'Sam Chan';
    $data['reply_to']['email_address'] = 'sam@hiretheworld.com';
    $data['reply_to']['name'] = 'Sam Chan';
    $data['subject'] = 'A New Way to Find Work!';
    $data['exclude_footer'] = true;
    $br = '';
    foreach( $users as $user )
    {
      $data['recipients'] .= $br . $user->email_address;
      $br = ',';
    }
    sendMassEmail('emails/tips', $data);
  }*/

  /*function fixNotifications()
  {
    $this->load->model('htw_user', 'user', true);
    $filters = $this->db->where('name', 'Open Jobs & Contests')->get('users_filters')->result();
    $counter = 0;
    foreach( $filters as $filter )
    {
      $this->user->read( $filter->user_id );
      if( $this->user->exists() and !$this->user->prefers(37) and !$this->user->isClient() )
      {
        $this->user->notifications .= '37|';
        $this->user->save();
        $counter++;
      }
    }
    echo $counter;
  }

  function fixFilters()
  {
    $this->db->query("UPDATE users SET notifications = '1|2|3|4|5|6|7|9|10|11|12|13|15|16|17|19|21|22|24|25|26|28|30|31|32|33|36|38|41|51|52|54|56|58|1|3|4|5|6|8|9|10|11|12|13|14|17|18|19|20|21|22|23|27|29|30|31|32|35|37_2|37_4|37_6|38|39|40|50|52|53|54|' WHERE notifications IS NULL AND id > 3209");
    $this->db->query("UPDATE users SET notifications = REPLACE(notifications,'37_3|37_6','37_2|37_4|37_6') WHERE notifications LIKE '%37_3|37_6|%'");

    $subs = $this->db->order_by('id','desc')->get('users_filters')->result();
    $counter = 0;
    foreach( $subs as $sub )
    {
      $this->db->query( "DELETE FROM users_filters WHERE `name` = 'Open Freelance Jobs' AND display_order = 0 AND sort_order = 'time|amount|total|entries|type' AND global_status_mask = 6 AND modified_low = '-1.00' AND modified_high = '-1.00' AND time_low = '-1.00' AND time_high = '-1.00' AND amount_low = '-1.00' AND amount_high = '-1.00' AND total_low = '-1.00' AND total_high = '-1.00' AND entries_low = '-1.00' AND entries_high = '-1.00' AND user_id = ".$sub->user_id);
      $counter++;
    }
    echo 'deleted '.$counter;

    $this->db->query("UPDATE users_filters SET `name` = 'Open Jobs & Contests', subcategory_list_freelance = '{\"0\":0}', subcategory_list_contest = '{\"0\":0}' WHERE `name` = 'Open Design Contests' AND display_order = 0 AND sort_order = 'time|amount|total|entries|type' AND global_status_mask = 6 AND modified_low = '-1.00' AND modified_high = '-1.00' AND subcategory_list_contest = '{\"3\":3}' AND subcategory_list_freelance = '' AND time_low = '-1.00' AND time_high = '-1.00' AND amount_low = '-1.00' AND amount_high = '-1.00' AND total_low = '-1.00' AND total_high = '-1.00' AND entries_low = '-1.00' AND entries_high = '-1.00'");
  }*/
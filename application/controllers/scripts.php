<?
/**
 * the scripts controller
 *
 * Manages admin/maintanance scripts
 *
 * @package HTW-Admin
 * @subpackage scripts
 */
class Scripts extends CI_Controller {

  function __construct()
  {
    parent::__construct();
    $this->config->setSite('hiretheworld');
    // ini_set('memory_limit', '64M');
  }

  function images()
  {
    $this->load->model('entry', 'entry', true);
    $this->load->model('project', 'project', true);
    $this->load->library('s3');
    $projs = $this->project->featured();
    $proj_obj = $this->project;
    $ent_obj = $this->entry;
    foreach($projs as $proj)
    {
      $proj_obj->load($proj);
      $ents = $proj_obj->entries(null, null, array('deleted'=>'0'));
      foreach($ents as $ent)
      {
        $ent_obj->load($ent);
        $image = $this->s3->getObject($ent_obj->name(), $ent_obj->project()->thumbsBucket());
        file_put_contents('./application/tmp/'.$ent_obj->name(), $image);
        $ent_obj->createThumb('./application/tmp/'.$ent_obj->name());
        unlink('./application/tmp/'.$ent_obj->name());
      }
    }
  }

  /*
   * To show original contest entries without the deprecated "Not interested" watermark
   *
   * @param int $limit limits the amount of entries to revert
   */
  function revertImages( $limit )
  {
    set_time_limit(120);

    $this->load->model('entry', 'entry', true);
    $this->load->library('s3');
    $ents = $this->db->select('dt_entries.*')->where(array('rating'=>-1, 'deleted'=>0))->limit( $limit )->order_by('dt_entries.id','desc')->get('dt_entries')->result();
    $ent_obj = $this->entry;
    foreach($ents as $ent)
    {
      $ent_obj->load($ent);
      $image = $this->s3->getObject($ent_obj->name(), $ent_obj->project()->thumbsBucket());
      file_put_contents('./application/tmp/'.$ent_obj->name(), $image);
      $ent_obj->createThumb('./application/tmp/'.$ent_obj->name());
      unlink('./application/tmp/'.$ent_obj->name());
      $ent_obj->rating = 0;
      $ent_obj->save();
    }
  }

  function sendMail()
  {
    ini_set('memory_limit', '64M');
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
      $br = ', ';
    }
    sendMassEmail('emails/tips', $data);
  }

  function prefs()
  {
    $this->load->model('htw_user', 'user', true);
    foreach( $this->user->all() as $user )
    {
      $prefs = $this->user->db->select('notifications')->where('user_id = '.$user->id)->get('fr_users');
      if( $prefs->num_rows == 1 )
      {
        $prefs = $prefs->row()->notifications;
        $this->user->db->update('fr_users', array('notifications'=>$prefs.'in|'), array('user_id'=>$user->id));
      }
    }
  }

  public function withdrawalMethods()
  {
    $this->load->model('withdrawalmethod', 'withdrawalMethod', true);
    $wms = $this->withdrawalMethod->get( array('type'=>3) );

    foreach( $wms as $wm )
    {
      $this->withdrawalMethod->load($wm);
      switch( $wm->id )
      {
      case 11:
      case 12:
        $this->withdrawalMethod->credential1 = 'Lukman Rizha';
        break;
      case 19:
        $this->withdrawalMethod->credential1 = 'Lakeshia Wheeler';
        break;
      case 34:
        $this->withdrawalMethod->credential1 = 'Mohamed El-Hamdani';
        break;
      case 46:
      case 49:
        $this->withdrawalMethod->credential1 = 'Donniecar M. Gesmundo';
        break;
      case 58:
        $this->withdrawalMethod->credential1 = 'Karim Ben Mansour';
        break;
      case 66:
      case 67:
        $this->withdrawalMethod->credential1 = 'Velibor Golubovic';
        break;
      case 70:
        $this->withdrawalMethod->credential1 = 'Alexander Ramsland';
        break;
      case 81:
        $this->withdrawalMethod->credential1 = 'Mian Arslan Ali';
        break;
      case 84:
        $this->withdrawalMethod->credential1 = 'Kris Haryono';
        break;
      case 100:
        $this->withdrawalMethod->credential1 = 'Lady Helen Mabandos';
        break;
      case 103:
      case 111:
        $this->withdrawalMethod->credential1 = 'Yuri Podoba';
        break;
      case 107:
        $this->withdrawalMethod->credential1 = 'Valdimir Kostetskiy';
        break ;
      case 116:
        $this->withdrawalMethod->credential1 = 'Marifi A. Tediong';
        break;
      case 119:
        $this->withdrawalMethod->credential1 = 'Karlo Andrei Rodriguez Aguilar';
        break;
      case 125:
        $this->withdrawalMethod->credential1 = 'Nicholas Holmes';
        break;
      case 130:
        $this->withdrawalMethod->credential1 = 'Jecson L. Oafallas';
        break;
      case 166:
        $this->withdrawalMethod->credential1 = 'Marie Claire Bretaña';
        break;
      case 168:
        $this->withdrawalMethod->credential1 = $this->withdrawalMethod->owner()->first_name.' '.$this->withdrawalMethod->owner()->last_name;
        break;
      case 173:
        $this->withdrawalMethod->credential1 = 'Syed Shahzad Asim';
        break;
      }
      $this->withdrawalMethod->credential2 = $this->withdrawalMethod->owner()->address()->country()->name;
      $this->withdrawalMethod->save();
    }
    $remaining = $this->withdrawalMethod->db->query('SELECT * FROM withdrawal_methods WHERE type = 3 and id NOT IN (11, 12, 19, 34, 46, 49, 58, 66, 67, 70, 81, 84, 100, 103, 107, 111, 116, 119, 125, 130, 148, 166, 168, 173)')->result();
    var_dump($remaining);
    $wms = $this->withdrawalMethod->get( array('type'=>2) );

    foreach( $wms as $wm )
    {
      $this->withdrawalMethod->load($wm);

      switch( $wm->id )
      {
      case 75:
        $this->withdrawalMethod->credential2 = '4906';
        break;
      case 77:
        $this->withdrawalMethod->credential2 = '5252';
        break;
      case 96:
        $this->withdrawalMethod->credential2 = '9146';
        break;
      case 98:
        $this->withdrawalMethod->credential2 = '0927';
        break;
      case 124:
        $this->withdrawalMethod->credential2 = '1356';
        break;
      case 167:
        $this->withdrawalMethod->credential2 = '8720';
        break;
      case 174:
        $this->withdrawalMethod->credential2 = '3856';
        break;
      }
      $this->withdrawalMethod->save();
    }
    $remaining = $this->withdrawalMethod->db->query('SELECT * FROM withdrawal_methods WHERE type = 2 and id NOT IN (75, 77, 96, 98, 124, 167, 174)')->result();
    var_dump($remaining);
  }

  function addresses()
  {
    $this->load->model('htw_user', 'user', true);
    $this->load->model('address', 'address', true);
    $users = $this->user->all();
    foreach( $users as $user )
    {
      $this->address->clear();
      $this->address->user_id = $user->id;
      $this->address->street = $user->address;
      $this->address->city = $user->city;
      $this->address->state = $user->state;
      $this->address->zip_code = $user->zip_code;
      $this->address->country_id = $user->country_id;
      $this->address->phone_number = $user->phone_number;
      $this->address->date = $user->registration_date;
      $this->address->save();
    }
  }

  function projects()
  {
    $this->load->model('project', 'project', true);
    $projects = $this->project->all();
    foreach( $projects as $project )
    {
      $this->project = $this->project->load($project);
      $paid_features = explode('|', $project->paid_features);
      foreach($paid_features as $feature_id)
      {
        if( is_numeric($feature_id) )
        {
          $feature_type = $this->project->featureType('paid')->id;
          $this->project->db->insert('dt_projects_features', array('project_id'=>$this->project->id, 'feature_id'=>$feature_id, 'feature_type'=>$feature_type, 'date'=>$this->project->start_date));
        }
      }
      $free_features = explode('|', $project->free_features);
      foreach($free_features as $feature_id)
      {
        if( is_numeric($feature_id) )
        {
          $feature_type = $this->project->featureType('free')->id;
          $this->project->db->insert('dt_projects_features', array('project_id'=>$this->project->id, 'feature_id'=>$feature_id, 'feature_type'=>$feature_type, 'date'=>$this->project->start_date));
        }
      }
    }
  }

  function financials()
  {
    $this->load->model('htw_user', 'user', true);
    $this->load->model('projectwinner', 'winner', true);
    $this->load->model('project', 'project', true);
    $this->load->model('payment', 'payment', true);
    $projects = $this->project->get( array('start_date IS NOT null'=>null) );

    foreach( $projects as $project )
    {
      $this->project->load( $project );
      $winners = $this->project->winners();
      if( count($this->project->winners()) > 0 )
      {
        //$this->winner->load($winner);
        $prize = $this->project->combinedPrizeAmounts();
        $payment = $this->payment->db->where( array('source_id'=>$this->project->id, 'type'=>payment::$_TYPES['design contest fee']) )->get('payments')->row();
        if( $prize > $payment->amount )
        {
          $this->payment->load( $payment );
          $this->payment->amount = $payment->amount + $prize;
          $this->payment->save();
        }
      }
    }
    $users = $this->user->db->select('users.*')->join('dt_projects', 'dt_projects.owner_id=users.id')->join('dt_projects_winners', 'dt_projects_winners.project_id=dt_projects.id')->group_by('users.id')->get('users')->result();
    foreach( $users as $user )
    {
      $this->user->load($user);
      if( ($balance = $this->user->balance(null, 1) ) > 0 )
      {
        echo $user->user_name.' Has '.$balance.'<br />';
      }
    }
  }

  function owing($start)
  {
    $this->load->model('htw_user', 'user', true);
    $users = $this->user->db->limit(500, $start)->get('users')->result();

    foreach( $users as $user )
    {
      $this->user->load($user);
      if( ($balance = $this->user->balance(null, 1)) < 0 )
        echo $this->user->user_name.' owes '.$balance.'<br />';
    }
  }

  function prizes()
  {
    $this->load->model('project', 'project', true);
    $projects = $this->project->all();
    foreach( $projects as $project )
    {
      $this->project = $this->project->load($project);
      $this->project->db->update('dt_prizes', array('date'=>$this->project->start_date), array('project_id'=>$this->project->id));
    }
  }

  function extended()
  {
    $this->load->model('project', 'project', true);
    $projects = $this->project->all();
    foreach( $projects as $project )
    {
      $this->project = $this->project->load($project);
      if( $project->extended )
      {
        $this->project->date = $this->project->start_date;
        $this->project->save();
      }
    }
  }

  function entries()
  {
    $this->load->model('project', 'project', true);

    foreach($this->project->all() as $project)
    {
      $this->project = $this->project->load($project);
      if( $this->project->is( $this->project->feature('see') ) )
        $this->project->db->update('dt_entries', array('private'=>1), array('project_id'=>$this->project->id));
    }
  }

  function notifications()
  {
    $this->load->model('htw_user', 'user', true);
    $users = $this->user->db->where('user_type_id = 1')->get('users')->result();
    foreach($users as $user)
    {
      $notification = $this->user->db->where('user_id = '.$user->id )->get('dt_users')->row()->notifications;
      $notification .= 'cc|';
      $this->user->db->update('dt_users', array('notifications'=>$notification), array('user_id'=>$user->id));
    }
  }

  function confirmed()
  {
    $this->load->model('projectwinner', 'projectWinner', true);
    $projectWinners = $this->projectWinner->all();
    foreach( $projectWinners as $projectWinner )
    {
      $this->projectWinner = $this->projectWinner->load($projectWinner);
      if( $projectWinner->confirmed )
        $this->projectWinner->date = $this->projectWinner->project()->end_date();
      else
        $this->projectWinner->date = '(null)';
      $this->projectWinner->save();
    }
  }

  public function status()
  {
    $this->load->model('project', 'project', true);
    $this->load->model('projectwinner', 'projectWinner', true);

    foreach( $this->project->all() as $project )
    {
      $this->project->load($project);
      $start_date = strtotime( $project->start_date );
      $end_date = strtotime( '+ '.$project->length.' days', $start_date);
      if( $project->draft )
        $this->project->status = project::$_STATUS['Draft'];
      elseif( !$this->project->published() or $end_date > strtotime('now') )
        $this->project->status = project::$_STATUS['Open'];
      elseif( count( $this->project->winners() ) == 0 and $end_date > strtotime('2011-03-06') )
        $this->project->status = project::$_STATUS['Wrap Up'];
      elseif( count( $this->project->winners() ) == 0 or $this->project->winners() > 0 and $end_date < strtotime('2011-03-06') )
      {
        $this->project->last_rated = date('Y-m-d H:i:s', $end_date);
        $this->project->status = project::$_STATUS['Complete'];
      }
      else
      {
        foreach( $this->project->winners() as $winner )
        {
          $this->projectWinner->load($winner);
          if( $this->projectWinner->requiresRating() and $this->project->owner()->rated($this->projectWinner) and $this->projectWinner->entry()->designer()->rated($this->projectWinner) and $this->projectWinner->confirmed )
          {
            $this->project->last_rated = $this->projectWinner->confirmed;
            $this->project->status = project::$_STATUS['Complete'];
          }
          else
          {
            $this->project->status = project::$_STATUS['Wrap Up'];
            break;
          }
        }
      }
      $this->project->save();
    }
  }

  function comments()
  {
    $this->load->model('assignment', 'assignment', true);
    $this->load->model('comment', 'comment', true);
    $assignments = $this->assignment->db->query('SELECT * FROM fr_assignments')->result();
    foreach( $assignments as $assignment )
    {
      if( $assignment->comments_for_client != '' )
      {
        $this->comment->clear();
        $this->assignment->load($assignment);
        $this->comment->body = $assignment->comments_for_client;
        $this->comment->user_id = $this->assignment->provider_id;
        $this->comment->date = $this->assignment->end_date;
        $this->comment->toClient($this->assignment->id, 3);
      }
      if( $assignment->comments_for_provider != '' )
      {
        $this->comment->clear();
        $this->assignment->load($assignment);
        $this->comment->body = $assignment->comments_for_provider;
        $this->comment->user_id = $this->assignment->job()->owner_id;
        $this->comment->date = $this->assignment->end_date;
        $this->comment->toProvider($this->assignment->id, 3);
      }
      if( $assignment->site_comments_client != '' )
      {
        $this->comment->clear();
        $this->assignment->load($assignment);
        $this->comment->body = $assignment->site_comments_client;
        $this->comment->user_id = $this->assignment->job()->owner_id;
        $this->comment->date = $this->assignment->end_date;
        $this->comment->toSite($this->assignment->id, 3);
      }
      if( $assignment->site_comments_provider != '' )
      {
        $this->comment->clear();
        $this->assignment->load($assignment);
        $this->comment->body = $assignment->site_comments_provider;
        $this->comment->user_id = $this->assignment->provider_id;
        $this->comment->date = $this->assignment->end_date;
        $this->comment->toSite($this->assignment->id, 3);
      }
    }
  }

  function fileformats()
  {
    $this->load->model('project', 'project', true);
    $file_types = array('Vector EPS', 'JPG', 'Layered PSD', 'PNG');
    foreach( $file_types as $file_type)
      $this->project->db->insert('dt_file_formats', array('name'=>$file_type));
    $project_types = $this->project->db->get('dt_project_types')->result();
    foreach( $project_types as $project_type )
    {
      if( strtolower($project_type->name) == 'small website' or strtolower($project_type->name) == 'large website' or strtolower($project_type->name) == 'landing page' )
      {
        $file_format_id = $this->project->db->where(array('name'=>'layered psd'))->get('dt_file_formats')->row()->id;
        $this->project->db->insert('dt_project_types_file_formats', array('file_format_id'=>$file_format_id, 'project_type_id'=>$project_type->id));
        $file_format_id = $this->project->db->where(array('name'=>'JPG'))->get('dt_file_formats')->row()->id;
        $this->project->db->insert('dt_project_types_file_formats', array('file_format_id'=>$file_format_id, 'project_type_id'=>$project_type->id));
      }
      else
      {
        $file_format_id = $this->project->db->where(array('name'=>'Vector EPS'))->get('dt_file_formats')->row()->id;
        $this->project->db->insert('dt_project_types_file_formats', array('file_format_id'=>$file_format_id, 'project_type_id'=>$project_type->id));
        $file_format_id = $this->project->db->where(array('name'=>'JPG'))->get('dt_file_formats')->row()->id;
        $this->project->db->insert('dt_project_types_file_formats', array('file_format_id'=>$file_format_id, 'project_type_id'=>$project_type->id));
      }
    }
  }

  function fixUserTypes()
  {
    set_time_limit(300);
    $this->load->model('htw_user', 'user', true);

    foreach( $this->user->all() as $user )
    {
      $this->db->insert('users_types', array('user_id'=>$user->id, 'type'=>$user->user_type_id));
      if( $user->user_type_id == 4 )
      {
        $this->db->update('users_types', array('type'=>2), array('user_id'=>$user->id));
        $this->db->insert('users_types', array('user_id'=>$user->id, 'type'=>$user->user_type_id));
      }
    }
  }

  public function calculateRatings()
  {
    set_time_limit(3000);
    $this->load->model('rating', 'rating', true);

    $users = $this->db->query('
      select u.id, v.user_type,
      SUM(v.value*r.weight*v.project_weight/20)/SUM(v.project_weight) positive,
      SUM(5*r.weight*v.project_weight/20)/SUM(v.project_weight) total
      from summary_rating v, users u, ratings r
      where v.user_id=u.id and r.id=v.rating_id
      group by u.id, v.user_type')->result();
    foreach ($users as $user)
    {
      $wr = rating::calculateWeight($user->total, $user->positive, 0.25);
      $this->db->where('id ='.$user->id);
      if ($user->user_type == 'cl')
        $this->db->update('users', array('rating_weight_client'=>$wr, 'rating_client' => $user->positive));
      else
        $this->db->update('users', array('rating_weight_provider'=>$wr, 'rating_provider' => $user->positive));
    }
  }

  function fixUserSearchAcceptance()
  {
    set_time_limit(3000);
    $this->load->model('htw_user', 'user', true);

    $list = $this->user->all();
    foreach( $list as $user )
    {
      $this->user->clear();
      $this->user->read($user->id);
      $this->user->searchAcceptance();
    }
  }

  function mailChimpSubscribeAll()
  {
    $this->load->model('htw_user', 'user', true);
    $result = $this->user->db->select("email_address as 'EMAIL', first_name as 'FNAME', last_name as 'LNAME', 'HTW' as 'SOURCELOC', '1' as 'HTWUSER'", false)
      ->from('users')
      ->where('id in ( SELECT users_types.user_id FROM users_types WHERE users_types.type = 1 )', null, false)
      ->order_by('lname asc')
      ->limit('100')->get()->result();

    echo "<pre>";
    var_export( $result );
    echo "</pre>";

    $this->load->library('MCAPI');
    $listID = htw_user::$_MAILING_LIST_ID['htw'];
    $this->mcapi->listBatchSubscribe( $listID, $result, false, true);

    if ( $this->mcapi->errorCode )
      echo $this->mcapi->errorCode . "\n" . $this->mcapi->errorMessage;
  }

  /** HTML tag identification
   * 
   * Looks through the entire database, checking for any text that looks like HTML tags, 
   * and counts it on a per-table and per-column basis, and outputs this as an echo.
   */
  function fieldHTMLIdentify()
  {
    $HTML_char_number = 0;
    $HTML_query = "#</?.+?>#"; //Query regex for HTML tags

    //Start by finding table names from the information_schema table
    $query = $this->db->query("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = 'htw'")->result();

    //Once we have the table names, loop through them
    foreach( $query as $table )
    {
      if($table->TABLE_NAME != "all_activity")
      { //all_activity does not exist in the database but exists in the information_schema table. Quick way to avoid it.

        //initialize the per-table counting variables
        $table_HTML_char_number = 0;
        $field_name_print = ""; //This will get appended with the stats of every field

        $table_name_print = $table->TABLE_NAME; //Part of the output, store the table name

        //Get query as a query so we can free it during the script's runtime
        $active_table_query = $this->db->query("SELECT * FROM ".$table->TABLE_NAME);
        $active_table = $active_table_query->result();

        //Get all the column meta_data (column name, type, etc.). We need this to scan through all columns.
        $fields = $this->db->field_data($table->TABLE_NAME);

        //Loop through all columns. This needs to be done first so that the output formatting will work
        foreach($fields as $field)
        {

          //Initialize per-field counting variable
          $field_HTML_char_number = 0;

          //Loop through each row
          foreach($active_table as $entry)
          {

            //Get field_name string for simplicity
            $field_name = $field->name;

            //If the row has a non-null entry at the given column, check for HTML tags and count the row if the tags exist
            if (isset($entry->$field_name))
            {
              $HTML_char_number += preg_match($HTML_query, $entry->$field_name)." ";
              $table_HTML_char_number += preg_match($HTML_query, $entry->$field_name)." ";
              $field_HTML_char_number += preg_match($HTML_query, $entry->$field_name)." ";
            }
          }

          //If there are any rows with HTML tags in the current column, count them. Otherwise ignore them
          if ($field_HTML_char_number > 0)
          {
            $field_name_print = $field_name_print.$field_name.": ".$field_HTML_char_number."  ";
          }
        }

        //If the current table has any HTML tags in any rows, count it. Otherwise ignore.
        if ($table_HTML_char_number > 0)
        {
          echo $table_name_print.": ".$table_HTML_char_number."<br>".$field_name_print."<br><br>";
        }
        $active_table_query->free_result();
      }
    }

    echo "<br>Total: ".$HTML_char_number;
  }

  /** Convert line break tags to newlines
   * 
   * Converts any <br />, <br>, or <BR> tags to \n.
   * 
   * @params $table name of table to convert tags in
   *         $column name of column to convert tags in. If not given, will search through all columns in a table
   */
  function fixbr($table, $column="") {
    $br_array = array("<br />","<br>","<BR>"); //String replacement set for possible br tags.


    //If no column specified, run through them all
    if($column == "")
    {
      $avail_columns = $this->db->field_data($table); //Get column names for this table

      foreach($avail_columns as $column_object)
      {

        //print out column name
        $column = $column_object->name;
        echo $column." ";  

        //Check column for any br tags, so that we only touch rows that have what we want
        $entries_query = $this->db->query("SELECT * FROM ".$table." WHERE `".$column."` LIKE '%<br />%' OR `".$column."` LIKE '%<br>%' OR `".$column."` LIKE '%<BR>%'");

        echo $entries_query->num_rows()."<br>"; //Print the number of rows in this column that have these tags

        //If there are rows with these tags, run through and replace all of them with \n
        if ($entries_query->num_rows()>0)
        {
          $entries = $entries_query->result();
          foreach($entries as $row)
          {
            $no_html_string = str_replace($br_array, "\n", $row->$column);
            $this->db->where("id = ".$row->id);
            $this->db->update($table, array($column => $no_html_string));
          }
          echo "'&lt;br /&gt;' stripped from `".$column."` in ".$table."<br>";
        }
        //}
      }
    }

    //If a column is specified, only search through it for relevant rows
    else {
      $entries_query = $this->db->query("SELECT * FROM ".$table." WHERE `".$column."` LIKE '%<br />%' OR `".$column."` LIKE '%<br>%' OR `".$column."` LIKE '%<BR>%'");

      //If there are rows with these tags, run through and replace all of them with \n
      if ($entries_query->num_rows()>0)
      {
        foreach($entries as $row)
        {
          $entries = $entries_query->result();
          $no_html_string = str_replace($br_array, "\n", $row->$column);
          $this->db->where("id = ".$row->id);
          $this->db->update($table, array($column => $no_html_string));
        }
      }
      echo $entries_query->num_rows()." rows with '&lt;br /&gt;' tags stripped from `".$column."` in ".$table;
    }
  }

  /** Convert formatting tags
   * 
   * Converts strong, bold, header, and underline tags to appropriate characters:
   * 
   * <strong>, <b>, and <h#> become '**'
   * <em> becomes '*'
   * <u>  is removed
   * 
   * @params $table name of table to convert tags in
   *         $column name of column to convert tags in. If not given, will search through all columns in a table
   */
  function fixformatting($table, $column="") {

    //String replacement set for possible formatting tags.
    $strong_array = array("<strong>", "</strong>","<b>","</b>","<B>","</B>","<h1>","<h2>","<h3>","<h4>","<h5>","</h1>","</h2>","</h3>","</h4>","</h5>");


    //If no column specified, run through them all
    if($column == "")
    {
      $avail_columns = $this->db->field_data($table);//Get column names for this table

      foreach($avail_columns as $column_object)
      {

        //print out column name
        $column = $column_object->name;
        echo $column." ";

        //Check column for any formatting tags, so that we only touch rows that have what we want
        $entries_query = $this->db->query("SELECT * FROM ".$table." WHERE `".$column."` LIKE '%strong>%' OR `".$column."` LIKE '%b>%' OR `".$column."` LIKE '%h_>%' OR `".$column."` LIKE '%em>%' OR `".$column."` LIKE '%u>%'");

        echo $entries_query->num_rows()."<br>"; //Print the number of rows in this column that have these tags

        //If there are rows with these tags, run through and replace all of them with the appropriate characters
        if ($entries_query->num_rows()>0)
        {
          $entries = $entries_query->result();
          foreach($entries as $row)
          {
            $no_html_string = str_replace($strong_array, "**", $row->$column); //Replace any strong, bold, or header tags with '**'  
            $no_html_string_no_em = str_replace(array("<em>","</em>"), "*", $no_html_string); //Replace any em tags with '*'
            $no_html_string_no_u = str_replace(array("<u>","</u>"), "", $no_html_string_no_em); //Replace any underline tags with nothing
            $this->db->where("id = ".$row->id);
            $this->db->update($table, array($column => $no_html_string_no_u));
          }
          echo $entries_query->num_rows()." rows with formatting tags stripped from `".$column."` in ".$table."<br>";
        }
      }
    }

    //If a column is specified, only search through it for relevant rows
    else {
      $entries_query = $this->db->query("SELECT * FROM ".$table." WHERE `".$column."` LIKE '%strong>%' OR `".$column."` LIKE '%b>%' OR `".$column."` LIKE '%h_>%' OR `".$column."` LIKE '%em>%'");

      if ($entries_query->num_rows()>0)
      {
        $entries = $entries_query->result();
        foreach($entries as $row)
        {
          $no_html_string = str_replace($strong_array, "**", $row->$column);   
          $no_html_string_no_em = str_replace(array("<em>","</em>"), "*", $no_html_string);
          $no_html_string_no_u = str_replace(array("<u>","</u>"), "", $no_html_string_no_em);
          $this->db->where("id = ".$row->id);
          $this->db->update($table, array($column => $no_html_string_no_u));
        }
      }
      echo $entries_query->num_rows()." rows with formatting tags stripped from `".$column."` in ".$table."<br>";
    }
  }

  /** Remove link tags and leave the target link
   * 
   * Removes any <a href="(link)">(text)</a> strings and replaces them with (link).
   * 
   * @params $table name of table to convert tags in
   *         $column name of column to convert tags in. If not given, will search through all columns in a table
   */
  function fixahref($table, $column="")
  {
    //Get regex for link pattern
    $href_pattern = "#<a .*?=\s*?\"(.*?)\">(.*?)</a>#";
    $href_multiline_pattern = "#<a .*?=\s*?\"(.*?)\">(.*?)</a>#se"; //We need a single line and multiline pattern because multiline doesn't handle strings ending with </a>

    //If no column specified, run through them all.
    if($column == "")
    {
      $avail_columns = $this->db->field_data($table);//Get column names for this table

      foreach($avail_columns as $column_object)
      {

        //print out column name 
        $column = $column_object->name;
        echo $column." ";

        //Check column for any link tags, so that we only touch rows that have what we want
        $entries_query = $this->db->query("SELECT * FROM ".$table." WHERE `".$column."` LIKE '%<a href%' OR `".$column."` LIKE '%</a>%'");

        echo $entries_query->num_rows()."<br>"; //Print the number of rows in this column that have these tags

        //If there are rows with these tags, run through and replace all of them with the appropriate characters
        if ($entries_query->num_rows()>0)
        {
          $entries = $entries_query->result();
          foreach($entries as $row)
          {
            $no_html_string = preg_replace($href_pattern, "$2 ($1)", $row->$column); //Replace any single-line tags first, to make sure we don't have issues with ending </a> tags
            $no_html_string_multiline = preg_replace($href_multiline_pattern, "str_replace('\n','','$2').' '.str_replace('\n','','($1)')", $no_html_string); //Then replace multi-line, in case there are tags whose links span multiple lines
            $no_html_string_two = str_replace(array("</a>", "\" target=\"_blank", "\\\" target=\\\"_blank"), "", $no_html_string_multiline); //Some entries happen to have a random </a> in them
            $this->db->where("id = ".$row->id);
            $this->db->update($table, array($column => $no_html_string_two));
          }
          echo "'&lt;a href&gt;' stripped from column `".$column."`, row #".$row->id." in ".$table."<br>";
        }
        //}
      }
    }

    //If a column is specified, only search through it for relevant rows
    else
    {
      $entries_query = $this->db->query("SELECT * FROM ".$table." WHERE `".$column."` LIKE '%<a href%' OR `".$column."` LIKE '%</a>%'");

      //If there are rows with these tags, run through and replace all of them with the appropriate characters
      if ($entries_query->num_rows()>0)
      {
        $entries = $entries_query->result(); 
        foreach($entries as $row)
        {
          $no_html_string = preg_replace($href_pattern, "$2 ($1)", $row->$column); //Replace any single-line tags first, to make sure we don't have issues with ending </a> tags
          $no_html_string_multiline = preg_replace($href_multiline_pattern, "str_replace('\n','','$2').' '.str_replace('\n','','($1)')", $no_html_string); //Then replace multi-line, in case there are tags whose links span multiple lines
          $no_html_string_two = str_replace(array("</a>", "\" target=\"_blank", "\\\" target=\\\"_blank"), "", $no_html_string_multiline); //Some entries happen to have a random </a> in them
          $this->db->where("id = ".$row->id);
          $this->db->update($table, array($column => $no_html_string_two));
        }
      }
      echo $entries_query->num_rows()." rows had '&lt;a href&gt;' tags stripped from `".$column."` in ".$table;
    }
  }

  /** Replace all HTML tags with appropriate text
   * 
   * Runs through all selected tables and columns and replaces HTML tags. Check fixbr, fixformattin and fixahref for more information
   * 
   * @params $table name of table to convert tags in
   *         $column name of column to convert tags in. If not given, will search through all columns in a table
   */
  function fixtags($table, $column="")
  {
    echo "<br>Fixing line break tags<br>";
    $this->fixbr($table, $column);
    echo "<br>Fixing formatting tags<br>";
    $this->fixformatting($table, $column);
    echo "<br>Fixing hyperlinks tags<br>";
    $this->fixahref($table, $column);
  }

  function updateDTProjectfiles()
  {
    $old_rows = $this->db->get('dt_projects_files')->result();
    foreach ( $old_rows as $old_row )
      $this->db->insert('files', array('project_id'=>$old_row->project_id,'name'=>$old_row->file,'hashed_name'=>$old_row->file,'type'=>4,'date'=>date('Y-m-d H:i:s'),'deleted'=>0) );
  }

}

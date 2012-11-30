<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * The design contest projects controller
 *
 * @uses CI_Controller
 * @package Designtourney
 */
class Hotornot extends CI_Controller
{
  function __construct()
  {
    parent::__construct();
    $this->config->setSite('designtourney');
    $this->load->helper( array('form', 's3_auth', 'number', 'string') );
    $this->load->library(array('form_validation', 'bitly'));
    $this->load->model('project', 'project', true);
  }

  /**
   * This function register's who is voting and returns the voter info
   *
   * @param  object  $project
   * @param  boolean $voting
   * @return [user, is_cookie, vote_count]
   */
  private function registerVoter($project, $voting = false)
  {
    $this->load->helper('cookie_helper');
    $data = array();
    if( !$this->auth_user->loggedIn() )
    {
      if( $this->input->post('email') )
      {
        $this->load->model('htw_user', 'user', true);
        if( $this->user->createNew($this->input->post('email'))->exists() )
        {
          $user = $this->user->id;
          $old_user = $this->session->userdata('hon_' . $project->id);

          // Connect the user
          $this->load->model('UserConnection', 'userconnection', true);
          $this->userconnection->primary_user_id = $project->owner_id;
          $this->userconnection->secondary_user_id = $this->user->id;
          $this->userconnection->medium = UserConnection::$_MEDIA['design_jury'];
          $this->userconnection->setCreated();
          $this->userconnection->save();

          if( $old_user )
          {
            $this->load->model_temp('entry');
            Entry::ChangeVoter($old_user, $user);
          }

          $this->session->unset_userdata('hon_' . $project->id);
          $this->session->unset_userdata('hon_vote_count_' . $project->id);

          $data['vote_count'] = -1;
          $data['is_cookie'] = false;
        }
      }
      else
      {
        if( !$this->session->userdata('hon_' . $project->id) )
        {
            $user = $this->session->userdata('original_session_id');
            $vote_count = 0;

            $this->session->set_userdata('hon_' . $project->id, $user);
            $this->session->set_userdata('hon_vote_count_' . $project->id, $vote_count);

            $data['is_cookie'] = true;
            $data['vote_count'] = $vote_count;
        }
        else
        {
          $vote_count = $this->session->userdata('hon_vote_count_' . $project->id);
          $user = $this->session->userdata('hon_' . $project->id);

          if( $voting && $vote_count >= 0)
          {
            $vote_count = ($vote_count > 5) ? 1 : $vote_count + 1;
            $this->session->set_userdata('hon_vote_count_' . $project->id, $vote_count);
          }

          $data['is_cookie'] = true;
          $data['vote_count'] = $vote_count;
        }
      }
    }
    else
    {
      $user = $this->auth_user->id;
      $data['is_cookie'] = false;

      // if they log in during voting
      if( $this->session->userdata('hon_' . $project->id) )
      {
        $old_user = $this->session->userdata('hon_' . $project->id);
        $this->load->model_temp('entry');
        Entry::ChangeVoter($old_user, $user, false);

        $this->session->unset_userdata('hon_' . $project->id);
        $this->session->unset_userdata('hon_vote_count_' . $project->id);
      }

    }

    $data['user'] = $user;

    return $data;
  }

  /**
   * AJAX call to register user's email
   *  Does a call to registerVoter with the provided email
   *
   * @param  integer $id   project id
   * @param  integer $code project code
   * @return JSON    {response: true|false}
   */
  public function registerUserEmail($id = 0, $code = null)
  {
    $this->project->read($id);
    if( $this->project->exists() && $this->project->isHoNUnlocked() )
    {
      if( $code === $this->project->code || $this->project->hot_or_not_public != NULL || ($this->project->hot_or_not_designers != NULL && $this->auth_user->designedFor($this->project)) )
      {
        $this->registerVoter($this->project);
        $data['response'] = true;
      }
      else
      {
        $data['response'] = false;
      }
    }
    else
    {
      $data['response'] = false;
    }

    view_json_response($data);
  }


  /**
   * The preview page when the user first is invited to rate
   * @param  integer $id   project id
   * @param  integer $code project code
   */
  public function preview($id = null, $code = 0)
  {
    $this->project->read($id);
    if( $this->project->exists() && $this->project->isHoNUnlocked() )
    {
      if( $code === $this->project->code || $this->project->hot_or_not_public != NULL || ($this->project->hot_or_not_designers != NULL && $this->auth_user->designedFor($this->project)) )
      {
        $this->load->model('entry');

        $voter = $this->registerVoter($this->project, false);
        $entry_rating = $this->project->hot_or_not_entry_rating;

        $this->session->set_userdata('prelogin_request_uri', $_SERVER['REQUEST_URI']);

        $entries = $this->project->hot_or_not_entries($voter['user'], false, 14, $entry_rating);

        if( count($entries) > 0)
        {
          $data['entries'] = $this->project->hot_or_not_entries($voter['user'], false, 14, $entry_rating);
          $data['code'] = $code;
          $data['project'] = $this->project;
          $data['entry'] = $this->entry;
          $data['entry_rating'] = $entry_rating;
          $data['session'] = $this->session;
          $data['view'] = 'hotornot/preview';
          $data['assets'] = get_assets('hotornot/preview');
          $data['page_title'] = 'Graphic Design Jury';
          $data['page_description'] = '';
          $data['hot_or_not_code'] = $code;
          set_OG_data($this->project, $data);

          $this->load->view('includes/main', $data);
        }
        else
        {
         $this->session->set_usermsg(4, 'Sorry, there are no entries to rate.');
         redirect('home');
         return;
        }

      }
      else
      {
        $this->session->set_usermsg(9, 'Sorry, only invited people can participate.');
        redirect('users/login');
        return;
      }

    }
    else
    {
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
      return;
    }

  }

  /**
   * Action to register user's rating for an entry
   *  user gets redirected to the next entry page or to the done page
   * @param  integer $id   project id
   * @param  integer $code project code
   */
  public function registerVote($id = null, $code = 0)
  {
    $this->project->read($id);
    if( $this->project->exists() && $this->project->isHoNUnlocked() )
    {
      if( $this->project->code === $code || $this->project->hot_or_not_public != NULL || ($this->project->hot_or_not_designers != NULL && $this->auth_user->designedFor($this->project)) )
      {
        if( $this->input->post('entry_id') && $this->input->post('rating') )
        {
          $voter = $this->registerVoter($this->project, true);

          $this->load->model('entry');
          $this->entry->read($this->input->post('entry_id'));

          if( $this->project->code === $code && $this->auth_user->designedFor($this->project) )
            $vote_type = Entry::$_VOTE_TYPES['designer'];
          else if( $this->project->code === $code )
            $vote_type = Entry::$_VOTE_TYPES['friend'];
          else
            $vote_type = Entry::$_VOTE_TYPES['public'];

          $this->entry->registerVote($this->input->post('rating'), $voter['user'], $voter['is_cookie'], $vote_type);
        }
        // Forward to the next page
        if( $this->input->post('next_id') )
        {
          redirect( hot_or_not_share($this->project, $code) . $this->input->post('next_id') );
          return;
        }
        else
        {
          redirect( hot_or_not_share($this->project, $code) . 'done/' );
          return;
        }

      }
      else
      {
        $this->session->set_usermsg(9, 'Sorry, only invited people can participate.');
        redirect('users/login');
        return;
      }

    }
    else
    {
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
      return;
    }

  }

  /**
   * Shown when user is done rating entries
   * @param  integer $id   project id
   * @param  integer $code project code
   */
  public function done($id = null, $code = 0)
  {
    $this->project->read($id);
    if( $this->project->exists() && $this->project->isHoNUnlocked() )
    {
      if( $this->project->code === $code || $this->project->hot_or_not_public != NULL || ($this->project->hot_or_not_designers != NULL && $this->auth_user->designedFor($this->project)) )
      {
        $this->load->model('entry');

        $this->session->unset_userdata('prelogin_request_uri');

        $data['project'] = $this->project;
        $data['entry'] = $this->entry;
        $data['code'] = $code;
        $data['entry_rating'] = $this->project->hot_or_not_entry_rating;
        $data['view'] = 'hotornot/done';
        $data['assets'] = get_assets('hotornot/done');
        $data['page_title'] = 'Graphic Design Jury';
        $data['page_description'] = '';
        $data['hot_or_not_code'] = $code;
        set_OG_data($this->project, $data);
        $this->load->view('includes/main', $data);
      }
      else
      {
        $this->session->set_usermsg(9, 'Sorry, only invited people can participate.');
        redirect('users/login');
        return;
      }

    }
    else
    {
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
      return;
    }

  }

  /**
   * Builds the rating page
   *
   * @param  integer $id       project id
   * @param  integer $code     project code
   * @param  integer $entry_id entry id
   */
  public function rate($id = null, $code = 0, $entry_id = 0)
  {
    $this->project->read($id);
    if( $this->project->exists() && $this->project->isHoNUnlocked() )
    {
      // Show the preview page
      if($entry_id == 0)
      {
        $this->preview($id, $code);
        return;
      }

      if( $this->project->code === $code || $this->project->hot_or_not_public != NULL || ($this->project->hot_or_not_designers != NULL && $this->auth_user->designedFor($this->project)) )
      {
        $voter = $this->registerVoter($this->project);

        $this->load->model('entry');

        $this->session->set_userdata('prelogin_request_uri', $_SERVER['REQUEST_URI']);

        $entry_rating = $this->project->hot_or_not_entry_rating;
        $entries = $this->project->hot_or_not_entries($voter['user'], false, null, $entry_rating);

        if( $entry_id != $entries[0]->id )
        {
          foreach($entries as $index => $entry)
          {
            if( $entry->id == $entry_id )
            {
              $data['rating_entry'] = $entry;

              $next = ($index + 1) % count($entries);
              $data['next_entry'] = $entries[$next];

              if( $data['next_entry']->rated == 1 )
              {
                $data['next_entry'] = $entries[0];
              }

              if( $data['rating_entry']->rated == 1 )
              {
                $data['prev_entry'] = $entries[$index - 1];
              }

              break;
            }
          }
        }
        else
        {
          $data['rating_entry'] = $entries[0];
          $data['next_entry'] = $entries[1];
        }

        if( !isset($data['prev_entry']) )
        {
          $data['prev_entry'] = end($entries);
          if( $data['prev_entry']->rated == 0 )
          {
            $data['first_page'] = true;
            $data['prev_entry'] = null;
          }
        }

        if( $data['rating_entry']->rated == 0 && $data['next_entry']->rated == 1 )
        {
          $data['last_page'] = true;
          $data['next_entry'] = null;
        }

        $data['project'] = $this->project;
        $data['entry'] = $this->entry;
        $data['code'] = $code;
        $data['entry_rating'] = $entry_rating;
        $data['hot_or_not_code'] = $code;
        set_OG_data($this->project, $data);
        $data['voter'] = $voter;
        $data['view'] = 'hotornot/rate';
        $data['assets'] = get_assets('hotornot/rate');
        $data['page_title'] = 'Graphic Design Jury';
        $data['page_description'] = '';
        $this->load->view('includes/main', $data);
      }
      else
      {
        $this->session->set_usermsg(9, 'Sorry, only invited people can participate.');
        redirect('users/login');
        return;
      }

    }
    else
    {
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
      return;
    }

  }

  /**
   * Generates a secret code and sets project settings for design jury
   *   Sends an email to all designers in the contest if invited
   *
   * @return JSON {response: true|false, link: string, hot_or_not_code: integer, share: Social Sharing links}
   */
  public function generateLink()
  {
    $this->project->read($this->input->post('project_id'));

    if( $this->auth_user->owns($this->project) )
    {
      $this->load->helper('share_helper');
      $this->load->helper('email');

      $now = dbtime();

      $entry_rating = ($this->input->post('rating') != false) ? $this->input->post('rating') : 0;
      $friends = ($this->input->post('ask-friends') != false) ? $now : '(null)';
      $designers = ($this->input->post('ask-designers') != false) ? $now : '(null)';
      $public = ($this->input->post('ask-public') != false) ? $now : '(null)';

      // if this is the first time creating the code
      if( empty($this->project->code) )
      {
        $this->project->code = mt_rand(100,2000) . mt_rand(100,2000);

        if( $designers != NULL )
        {
          $this->load->model('htw_user', 'designer');
          $project_designers = $this->project->designers();
          foreach($project_designers as $designer_id)
          {
            $this->designer->clear();
            $this->designer->read($designer_id->designer_id);

            $email_data['recipients'] = $this->designer->email_address;
            $email_data['subject'] = 'Design Jury Invite';
            $email_data['user']= $this->designer;
            $email_data['project']=$this->project;
            $email_data['link'] = hot_or_not_share($this->project, $this->project->code);
            $email_data['email_type'] = 105;
            sendMassEmail('emails/contest-hon-invitation', $email_data);
          }
        }
      }

      $data['response'] = true;
      $data['hot_or_not_code'] = $this->project->code;
      $data['link'] = hot_or_not_share($this->project, $this->project->code);


      // They clearly have seen the unlock message!
      if( $this->auth_user->mustSee('hot_or_not_unlocked') && !$this->auth_user->isHacked() )
        $this->auth_user->recordSystemMessageAction('hot_or_not_unlocked', 1);

      $this->project->hot_or_not_public = $public;
      $this->project->hot_or_not_friends = $friends;
      $this->project->hot_or_not_designers = $designers;
      $this->project->hot_or_not_entry_rating = $entry_rating;
      $this->project->save();

      $data['assets']['share_ref'] = 'graphic-design-jury';
      $data['assets']['share_link'] = $data['link'];
      $this->session->set_userdata('social_ref', 'graphic-design-jury');
      $data['share'] = $this->load->view('includes/social-widgets/social-widget-vert', $data, true);
    }
    else
    {
      $data['response'] = false;
    }

    view_json_response($data);
  }

  /**
  * AJAX function to save which entry ratings
  * to show in design jury
  */
  public function saveRating()
  {
    $this->project->read($this->input->post('project_id'));
    if( $this->auth_user->owns( $this->project ) )
    {
      $this->project->hot_or_not_entry_rating = $this->input->post('rating');
      $this->project->save();
    }
  }

  /**
   * AJAX function to show entries selected for this design jury
   *
   * @param  integer $id   project id
   * @param  integer $code project code
   * @param  integer $page_number
   */
  public function entries_ajax($id = 0 , $code = null, $page_number = 1 )
  {
    $this->history->exclude();
    $this->load->model('entry', 'entry', true);

    $this->project->read($id);

    if( $this->project->exists() && $this->project->isHoNUnlocked() )
    {
      if( $this->project->code === $code || $this->project->hot_or_not_public != NULL || ($this->project->hot_or_not_designers != NULL && $this->auth_user->designedFor($this->project)) )
      {
        if( $page_number == 'null' )
        {
          unset($page_number);
        }

        $this->load->library('pagination');

        $_PER_PAGE = $this->input->get('preview') ? 14 : 15;
        $entry_rating = $this->project->hot_or_not_entry_rating;
        $conditions['dt_entries.rating >='] = $entry_rating;
        $conditions['dt_entries.deleted'] = 0;
        $conditions['dt_entries.withdrawn'] = 0;

        $config['per_page'] = 1;
        $config['uri_segment'] = 8;
        $config['total_rows'] = ceil($this->project->numberOfEntries($entry_rating, $conditions, true) / $_PER_PAGE );
        $config['base_url'] = hot_or_not_share($this->project, $code) .'entries_ajax/';
        $this->pagination->initialize($config);

        $voter = $this->registerVoter($this->project);
        $data['entries'] = $this->project->hot_or_not_entries($voter['user'], $page_number, $_PER_PAGE, $entry_rating);

        $data['entryObject'] = $this->entry;
        $data['project'] = $this->project;
        $data['page_number'] = $page_number;
        $data['voter'] = $voter;
        $data['code'] = $code;
        $data['is_preview'] = $this->input->get('preview');

        $this->load->view('hotornot/entries', $data);
      }
      else
      {
        $this->session->set_usermsg(9, 'Sorry, only invited people can participate.');
        redirect('users/login');
        return;
      }

    }
    else
    {
      $this->session->set_usermsg(4, 'This contest does not exist.');
      redirect('home');
      return;
    }

  }

}

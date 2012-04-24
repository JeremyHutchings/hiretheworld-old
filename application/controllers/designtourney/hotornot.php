<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * The design contest projects controller
 *
 * @uses CI_Controller
 * @package Designtourney
 */
class Hotornot extends CI_Controller {

	public static $_SECRET_CODE = 148;

	function __construct()
	{
		parent::__construct();
		$this->config->setSite('designtourney');
		$this->load->helper( array('form', 's3_auth', 'number', 'string') );
		$this->load->library(array('form_validation', 'bitly'));
		$this->load->model('project', 'project', true);
	}

	private function decode_hon_code($code)
	{
		$code = $code / self::$_SECRET_CODE;
    $config = array();
		while($code > 1)
		{
			// add more config if needed
			$config[] = floor($code) % self::$_SECRET_CODE;	
			$code = $code / self::$_SECRET_CODE;
		}	
		return $config;
	}

	private function encode_hon_code($arr)
	{
		$result = 0;
		$count = 1;
		foreach($arr as $val)
		{
			$result += ($val * pow(self::$_SECRET_CODE, $count));
			$count++;
		}

		return $result;
	}

  private function registerVoter($project, $voting = false)
  {
    $this->load->helper('cookie_helper');
    $data = array();
    if( !$this->auth_user->loggedIn() )
    {
      if( !$this->input->cookie('hon_' . $project->id) )
      {
        $user = create_HoN_cookie($project, $this->input->post('email'));
        $vote_count = ($this->input->post('email')) ? -1 : 0;

        HoN_vote_count_cookie($project,0);

        $data['vote_count'] = 0;
        $data['is_cookie'] = true;
      }
      else
      {
        $vote_count = $this->input->cookie('hon_vote_count_' . $project->id);

        // User has entered their email now.
        if( $this->input->post('email') )
        {
          $old_user = $this->input->cookie('hon_' . $project->id);
          $user = create_HoN_cookie($project, $this->input->post('email'));

          // Change user's votes
          $this->load->model_temp('entry');
          Entry::ChangeVoter($old_user, $user);

          $vote_count = -1;
        }
        else
        {
          $user = $this->input->cookie('hon_' . $project->id);
        }

        if( $voting && $vote_count >= 0)
        {
          $vote_count = ($vote_count > 5) ? 1 : $vote_count + 1;
          HoN_vote_count_cookie($project, $vote_count);
        }

        $data['is_cookie'] = true;
        $data['vote_count'] = $vote_count;
      }
    }
    else
    {
      $user = $this->auth_user->id;
      $data['is_cookie'] = false;

      // if they log in during voting
      if( $this->input->cookie('hon_' . $project->id) )
      {
        $old_user = $this->input->cookie('hon_' . $project->id);
        $this->load->model_temp('entry');
        Entry::ChangeVoter($old_user, $user, false);

        expire_HoN_cookies($project);
      }

    }

    $data['user'] = $user;

    return $data;
  }

  public function registerUserEmail($id = 0, $code = null)
  {
    $this->project->read($id);
    if( $this->project->exists() && !$this->project->winnersSelected() && $this->project->isHoNUnlocked() )
    {
      if( $code === $this->project->code || $this->project->hot_or_not_public == 1 )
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

    $view_data['data'] = json_encode($data);
    $this->load->view('ajax-response', $view_data);
  }

	/**
	 * The preview page for Jury
	 */
	public function preview($id = null, $code = 0)
	{
		$this->project->read($id);

		if( $this->project->exists() && !$this->project->winnersSelected() && $this->project->isHoNUnlocked() )
		{
      if( $code === $this->project->code || $this->project->hot_or_not_public == 1 )
      {
        $this->session->set_userdata('prelogin_request_uri', site_url('designtourney/hotornot/' . $this->project->id . '/' . $code));

  			$data['code'] = $code;

  			$code = $this->decode_hon_code($this->project->code);
        $entry_rating = $code[0];

				$this->load->model('entry');

        $conditions['dt_entries.rating >='] = $entry_rating;
        $conditions['dt_entries.deleted'] = 0;
        $conditions['dt_entries.withdrawn'] = 0;

				$data['project'] = $this->project;
				$data['entries'] = $this->project->entries(null, null, $conditions, null, null, 'rating', 14);
				$data['entry'] = $this->entry;
        $data['entry_rating'] = $entry_rating;
				$data['session'] = $this->session;
	    	$data['view'] = 'hotornot/preview';
	      $data['assets'] = get_assets('hotornot/preview');
	      $data['page_title'] = 'Graphic Design Jury';
	      $data['page_description'] = '';
	      $this->load->view('includes/main', $data);
      }
      else
      {
        $this->session->set_usermsg(9, 'Sorry, only invited people can participate.');
        redirect('users/login');
      }
    }
    else
    {
      $this->session->set_usermsg(9, 'This project is not available.');
      redirect('users/login');
    }
	}

  public function registerVote($id = null, $code = 0)
  {
    $this->project->read($id);
    if( $this->project->exists() && !$this->project->winnersSelected() && $this->project->isHoNUnlocked() )
    {
      if( $this->project->code === $code || $this->project->hot_or_not_public == 1 )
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
          redirect('/designtourney/hotornot/' . $this->project->id . '/' . $code . '/' . $this->input->post('next_id'));
        else
          redirect('/designtourney/hotornot/done/' . $this->project->id . '/' . $code);
      }
      else
      {
        $this->session->set_usermsg(9, 'Sorry, only invited people can participate.');
        redirect('users/login');
      }
    }
  }

  public function done($id = null, $code = 0)
  {
    $this->project->read($id);
    if( $this->project->exists() && !$this->project->winnersSelected() && $this->project->isHoNUnlocked() )
    {
      if( $this->project->code === $code || $this->project->hot_or_not_public == 1 )
      {
        $decode = $this->decode_hon_code($this->project->code);
        $entry_rating = $decode[0];
        $this->load->model('entry');

        $conditions['dt_entries.rating >='] = $entry_rating;
        $conditions['dt_entries.deleted'] = 0;
        $conditions['dt_entries.withdrawn'] = 0;

        $entries = $this->project->entries(null, null, $conditions, null, null, 'rating', null);

        $data['project'] = $this->project;
        $data['entry'] = $this->entry;
        $data['code'] = $code;
        $data['entry_rating'] = $entry_rating;
        $data['hot_or_not_code'] = $code;
        $data['view'] = 'hotornot/done';
        $data['assets'] = get_assets('hotornot/done');
        $data['page_title'] = 'Graphic Design Jury';
        $data['page_description'] = '';
        $this->load->view('includes/main', $data);
      }
    }
  }
	public function rate($id = null, $code = 0, $entry_id = 0)
	{
		$this->project->read($id);
		if( $this->project->exists() && !$this->project->winnersSelected() && $this->project->isHoNUnlocked() )
		{
			// Show the preview page
			if($entry_id == 0)
			{
				$this->preview($id, $code);
				return;
			}

      if( $this->project->code === $code || $this->project->hot_or_not_public == 1 )
      {
        $voter = $this->registerVoter($this->project);

  			$this->load->model('entry');

        $decode = $this->decode_hon_code($this->project->code);
        $entry_rating = $decode[0];

        $conditions['dt_entries.rating >='] = $entry_rating;
        $conditions['dt_entries.deleted'] = 0;
        $conditions['dt_entries.withdrawn'] = 0;

  			$entries = $this->project->entries(null, null, $conditions, null, null, 'rating', null);

  			foreach($entries as $index=>$entry)
  			{
  				if( $entry->id == $entry_id )
  				{
  					if($index == 0)
  					{
  						$data['first_page'] = true;
              if( count($entries) > 1 )
  						  $data['next_entry'] = $entries[$index + 1];
  					}
  					elseif ($index == count($entries) - 1)
  					{
  						$data['last_page'] = true;
  						$data['prev_entry'] = $entries[$index - 1];
  					}
  					else
  					{
  						$data['next_entry'] = $entries[$index + 1];
  						$data['prev_entry'] = $entries[$index - 1];		
  					}

  					$data['rating_entry'] = $entry;

  					break;
  				}
  			}

  			// @TODO: add rel_next 
  			// @TODO: add rel_prev
        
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
		}
		else
		{

		}
	}

	/**
	 * Generates the share link for the project
	 */
	public function generateLink()
	{
		$this->project->read($this->input->post('project_id'));

		if( $this->auth_user->owns($this->project) )
		{
			$entry_rating = ($this->input->post('rating') != false) ? $this->input->post('rating') : 3;
			$friends = ($this->input->post('ask-friends') != false) ? 1 : 0;
			$community = ($this->input->post('ask-community') != false) ? 1 : 0;
			$public = ($this->input->post('public') != false) ? 1 : 0;
			$random_security_number = mt_rand(1, self::$_SECRET_CODE - 2);

			$this->load->helper('share_helper');
      $this->load->helper('email');

			$share_link = share_url($this->project);

			$data['response'] = true;

			$code = $this->encode_hon_code(array($entry_rating,$friends,$community,$public,$random_security_number));

      $data['link'] = $share_link . 'graphic-design-hot-or-not/' . $code;
      $data['hot_or_not_code'] = $code;

      // if this is the first time creating the code
      if( empty($this->project->code) )
      {
        if( $community == 1 )
        {
          $this->load->model('htw_user', 'designer');
          $designers = $this->project->designers();
          foreach($designers as $designer_id)
          {
            $this->designer->clear();
            $this->designer->read($designer_id->designer_id);
            
            $email_data['recipients'] = $this->designer->email_address;
            $email_data['subject'] = 'You have been invited for Graphic Design Jury Duty';
            $email_data['user']= $this->designer;
            $email_data['project']=$this->project;
            $email_data['link'] = share_url($this->project, $data);

            sendMassEmail('emails/contest-hon-invitation', $email_data);
          } 
        }
      }

      // They clearly have seen the unlock message!
      if( $this->auth_user->mustSee('hot_or_not_unlocked') )
        $this->auth_user->recordSystemMessageAction('hot_or_not_unlocked', 1);

      $this->project->code = $code;
      $this->project->hot_or_not_public = ($public == 1) ? 1 : 0;
      $this->project->save();

			
      $data['assets']['share_ref'] = 'hot-or-not-page';
      $data['assets']['share_link'] = share_url( $this->project, $data );
      $this->session->set_userdata('social_ref', 'hot-or-not-page');
      $data['share'] = $this->load->view('includes/social-widgets/social-widget-vert', $data, true);
		}
		else
		{
			$data['response'] = false;
		}

		$view_data['data'] = json_encode($data);
    $this->load->view('ajax-response', $view_data);
	}


  public function entries_ajax($id = 0 , $code = null, $page_number = 1)
  {
    $this->history->exclude();
    $this->load->model('entry', 'entry', true);

    $this->project->read($id);
    $conditions = array('dt_entries.deleted' => 0);

    if( $this->project->exists() && !$this->project->winnersSelected() && $this->project->isHoNUnlocked() )
    {
      if( $this->project->code === $code || $this->project->hot_or_not_public == 1 )
      {
        if( $page_number == 'null' )
        {
          unset($page_number);
        }

        $this->load->library('pagination');
        
        $_PER_PAGE = 15;

        $decode = $this->decode_hon_code($this->project->code);
        $entry_rating = $decode[0];

        $config['per_page'] = 1;
        $config['uri_segment'] = 6;
        $config['total_rows'] = ceil($this->project->numberOfEntries($entry_rating, $conditions, true) / $_PER_PAGE );
        $config['base_url'] = site_url('designtourney/hotornot/entries_ajax/' . $this->project->id . '/' . $code . '/');
        $this->pagination->initialize($config);

        $conditions['dt_entries.rating >='] = $entry_rating;
        $conditions['dt_entries.deleted'] = 0;
        $conditions['dt_entries.withdrawn'] = 0;

        $data['entries'] = $entries = $this->project->entries(null, $page_number, $conditions, null, null, 'rating', $_PER_PAGE);
        $data['entryObject'] = $this->entry;
        $data['project'] = $this->project;
        $data['page_number'] = $page_number;
        $data['voter'] = $this->registerVoter($this->project);
        $data['code'] = $code;

        $this->load->view('hotornot/entries', $data);
      }
    }
  }
}
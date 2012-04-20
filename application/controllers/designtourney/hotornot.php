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

  private function registerVoter($project)
  {
    $data = array();
    if( !$this->auth_user->loggedIn() )
    {
      if( !$this->input->cookie('hot_or_not_cookie_' . $project->id) )
      {
        $this->load->helper('cookie_helper');
        $user = create_HoN_cookie($project, $this->input->post('email'));
        $data['is_cookie'] = true;
      }
      else
      {
        $user = $this->input->cookie('hot_or_not_cookie_' . $project->id);
        $data['is_cookie'] = true;
      }
    }
    else
    {
      $user = $this->auth_user->id;
      $data['is_cookie'] = false;
    }

    $data['user'] = $user;

    return $data;
  }

	/**
	 * The preview page for Hot or Not
	 */
	public function preview($id = null, $code = 0)
	{
		$this->project->read($id);
		if( $this->project->exists() && !$this->project->winnersSelected() && $this->project->numberOfEntries() > Project::$_HOT_OR_NOT_ENTRY_THRESHOLD )
		{
      if( $code === $this->project->code || $this->project->hot_or_not_public == 1 )
      {
  			$data['code'] = $code;

  			$code = $this->decode_hon_code($code);
        $entry_rating = $code[0];

				$this->load->model('entry');

				$data['project'] = $this->project;
				$data['entries'] = $this->project->entries(null, null, null, null, null, 'rating', 14);
				$data['entry'] = $this->entry;
				$data['session'] = $this->session;
	    	$data['view'] = 'hotornot/preview';
	      $data['assets'] = get_assets('hotornot/preview');
	      $data['page_title'] = 'Graphic Design Hot or Not';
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
    if( $this->project->exists() && !$this->project->winnersSelected() && $this->project->numberOfEntries() > Project::$_HOT_OR_NOT_ENTRY_THRESHOLD )
    {
      if( $this->project->code === $code || $this->project->hot_or_not_public == 1 )
      {
        $voter = $this->registerVoter($this->project);

        $this->load->model('entry');
        $this->entry->read($this->input->post('entry_id'));

        if( $this->project->code === $code && $this->auth_user->designedFor($this->project) )
          $vote_type = Entry::$_VOTE_TYPES['designer'];
        else if( $this->project->code === $code )
          $vote_type = Entry::$_VOTE_TYPES['friend'];
        else
          $vote_type = Entry::$_VOTE_TYPES['public'];

        $this->entry->registerVote($this->input->post('rating'), $voter['user'], $voter['is_cookie'], $vote_type);

        // Forward to the next page
        $this->rate($id, $code, $this->input->post('next_id'));
      }
    }
  }

	public function rate($id = null, $code = 0, $entry_id = 0)
	{
		$this->project->read($id);
		if( $this->project->exists() && !$this->project->winnersSelected() && $this->project->numberOfEntries() > Project::$_HOT_OR_NOT_ENTRY_THRESHOLD )
		{
			// Show the preview page
			if($entry_id == 0)
			{
				$this->preview($id, $code);
				return;
			}

      if( $this->project->code === $code || $this->project->hot_or_not_public == 1 )
      {
  			$entry_rating = $code[0];

  			$this->load->model('entry');

        $this->registerVoter($this->project);

  			$entries = $this->project->entries(null, null, null, null, null, 'rating', null);

  			foreach($entries as $index=>$entry)
  			{
  				if( $entry->id == $entry_id )
  				{
  					if($index == 0)
  					{
  						$data['first_page'] = true;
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
      	$data['view'] = 'hotornot/rate';
        $data['assets'] = get_assets('hotornot/rate');
        $data['page_title'] = 'Graphic Design Hot or Not';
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
			$share_link = share_url($this->project);

			$data['response'] = true;

			$code = $this->encode_hon_code(array($entry_rating,$friends,$community,$public,$random_security_number));

      $this->project->code = $code;
      $this->project->hot_or_not_public = ($public == 1) ? 1 : 0;
      $this->project->save();

			$data['link'] = $share_link . 'graphic-design-hot-or-not/' . $code;
			$data['code'] = $code;
		}
		else
		{
			$data['response'] = false;
		}

		$view_data['data'] = json_encode($data);
    $this->load->view('ajax-response', $view_data);
	}
}
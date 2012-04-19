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
			$config[] = floor( $code ) % self::$_SECRET_CODE ;	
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

	/**
	 * The preview page for Hot or Not
	 */
	public function preview($id = null, $settings = 0)
	{
		$this->project->read($id);
		if( $this->project->exists() && !$this->project->winnersSelected() && $this->project->numberOfEntries() > Project::$_HOT_OR_NOT_ENTRY_THRESHOLD )
		{
			$data['code'] = $settings;

			$settings = $this->decode_hon_code($settings);
			if( count($settings) )
			{
				$entry_rating = $settings[0];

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
      	//wrong code ?
      }
    }
    else
    {
    	// Cant rate this project buddy
    }
	}

	public function rate($id = null, $settings = 0, $entry_id = 0)
	{
		$this->project->read($id);
		if( $this->project->exists() && !$this->project->winnersSelected() && $this->project->numberOfEntries() > Project::$_HOT_OR_NOT_ENTRY_THRESHOLD )
		{
			// Show the preview page
			// @TODO: Check for the last rated.
			if($entry_id == 0)
			{
				$this->preview($id, $settings);
				return;
			}

			$email = $this->input->post('email');
			if( $this->auth_user->loggedIn() or !empty($email) or $this->session->userdata('hotornot_email_' . $this->project->id) )
			{
				if( !empty($email) )
			  	$this->session->set_userdata('hotornot_email_' . $this->project->id, $email);

				$data['code'] = $settings;

				$this->session->
				$settings = $this->decode_hon_code($settings);
				if( count($settings) )
				{
					$entry_rating = $settings[0];

					$this->load->model('entry');

					// check if we are rating....
					
					
					$data['project'] = $this->project;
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
					
					$data['entry'] = $this->entry;
		    	$data['view'] = 'hotornot/rate';
		      $data['assets'] = get_assets('hotornot/rate');
		      $data['page_title'] = 'Graphic Design Hot or Not';
		      $data['page_description'] = '';
		      $this->load->view('includes/main', $data);
	      }
	      else
	      {
	      	//wrong code ?
	      }
	    }
	    else
	    {
	    	// Cannot access. need email or register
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

			$settings = $this->encode_hon_code(array($entry_rating,$friends,$community, $random_security_number));

			$data['link'] = $share_link . 'graphic-design-hot-or-not/' . $settings;
			$data['code'] = $settings;
		}
		else
		{
			$data['response'] = false;
		}

		$view_data['data'] = json_encode($data);
    $this->load->view('ajax-response', $view_data);
	}
}
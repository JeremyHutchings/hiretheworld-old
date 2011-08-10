<?php
class Entries extends CI_Controller
{
  function __construct()
  {
    parent::__construct();
/*     if ( ENVIRONMENT == 'production' )
    {
      $this->session->set_usermsg(3, 'Coming Soon!');
      redirect();
      exit;
    } */
    $this->config->setSite('viral_contests');
    $this->load->model('vt_entry', 'entry', true);
	}
	
	function index()
	{
    redirect('viral-contests/contests');
	}

  function analytics()
  {
    $this->entry->read($this->input->get('id'));
    $time = date("Y-m-d", strtotime($this->input->get('start')));
    $start_date = $this->entry->date;
    $stats = array();
    if ( !$this->input->get('source') or $this->input->get('source') == 'total' )
      $source = 'total';
    else
      $source = vt_entry::sourceType($this->input->get('source'));
    if ( $this->input->get('view_options') )
    {
      $options = explode(',', $this->input->get('view_options'));
      $all = $this->entry->contest()->clientBonuses();
      foreach ( $options as $option )
      {
        if ( is_numeric($option) )
        {
          foreach ($all as $c)
          {
            if ($c->country_id == $option)
              $countries[] = $c;
          }
        }
        else
          $sources[] = $option;
      }
      if ( isset($sources) )
      {
        if ( sizeof($sources) > 1 )
          $source = 'total';
        else
          $source = vt_entry::sourceType($sources[0])->source;
      }
      else
        $source = 'none';
    }
    while ( $time < date( "Y-m-d", strtotime( $this->input->get('end') ) ) )
    {
      $formatted_date = date('M j, Y', strtotime($time));
      if ( isset($countries) )
        $values['points'] = $this->entry->points($this->input->get('type'), $start_date, date("Y-m-d", strtotime($time.'+1 day')), $source, $countries);
      else
        $values['points'] = $this->entry->points($this->input->get('type'), $start_date, date("Y-m-d", strtotime($time.'+1 day')), $source);
      $values['rank'] = $this->entry->viralRank(date("Y-m-d", strtotime($time.'+1 day')), null, $source);
      $values['max_rank'] = $this->entry->contest()->numberOfVideos('approved');
      $stats[$formatted_date] = $values;
      $time = date("Y-m-d", strtotime($time.'+1 day'));
    }
    $data['data'] = json_encode($stats);
    $this->load->view('ajax-response', $data);
  }

  function getYoutubeCredits()
  {
    $this->load->model('vt_contest', 'contest', true);
    $this->contest->read( $this->input->post('contest_id') );
    if ( $this->auth_user->loggedIn() )
    {
      $this->entry->populate( $this->input );
      $this->entry->user_id = $this->auth_user->id;
      $this->entry->save();
      $tags = explode(', ', $this->input->post('tags'));
      $this->entry->saveTags( $tags );
      $this->load->library('youtube');
      $this->load->library('simplexml');
      $metadata = 
        '<?xml version="1.0"?>
          <entry xmlns="http://www.w3.org/2005/Atom"
            xmlns:media="http://search.yahoo.com/mrss/"
            xmlns:yt="http://gdata.youtube.com/schemas/2007">
            <media:group>
              <media:title type="plain">'.$this->input->post('title').'</media:title>
              <media:description type="plain">'.
                $this->input->post('description').'
              </media:description>
              <media:category
                scheme="http://gdata.youtube.com/schemas/2007/categories.cat">People
              </media:category>
              <media:keywords>'.$this->input->post('tags').'</media:keywords>
            </media:group>
            <yt:accessControl action=\'list\' permission=\'denied\'></yt:accessControl>
          </entry>';
      $response = $this->youtube->getFormUploadToken($metadata);
      $response = $this->simplexml->xml_parse($response);
      $data['action'] = $response['url'].'?nexturl='.site_url('viral-contests/entries/setIdentifier/'.$this->entry->id);
      $data['token'] = $response['token'];
      $data['data'] = json_encode($data);
      $this->load->view('ajax-response', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in before uploading your video.');
      redirect('users/login');
    }
  }

  function setThumbnail($id)
  {
		$this->load->model('vt_contest', 'contest', true);
		$this->contest->read( $id );
		if ($this->auth_user->hasJoined($this->contest))
		{
			$config['upload_path'] = './application/tmp/';
			$config['allowed_types'] = '*';
			$config['max_size'] = '4096';
			$config['encrypt_name'] = true;

			$this->load->library('upload');
			$this->upload->initialize($config) ;
			$upload_errors = false;
			$file_data = array();
			
			if( $_FILES['thumbnail']['name'] != '' )
			{
				if( $this->upload->do_upload('thumbnail') )
					$file_data = $this->upload->data();
				else
					$upload_errors = $this->upload->display_errors();
			}
			if( !$upload_errors )
			{
				$this->entry->status = $this->entry->statusId('uploading');
				$this->entry->saveImage($file_data);
				$data['response'] = true;
				$data['entry_id'] = $this->entry->id;
			}
			else
				$data['response'] = false;

			$data['data'] = json_encode($data);
			$this->load->view('ajax-response', $data);
		}
		else
		{
			$this->session->set_usermsg(9, 'Please log in before uploading your video.');
			redirect('users/login/');
		}
  }

  function setIdentifier($id)
  {
    $this->entry->read($id);
    $this->entry->identifier = $this->input->get('id');
    $this->entry->date = date('Y-m-d H:i:s');
    $this->entry->status = $this->entry->statusId('processing');
    $this->entry->save();
    $this->session->set_usermsg(2, 'Success! Your video entry was submitted! It will be available to the employer within the next 15 minutes');
    redirect('viral-contests/contests/my-pitches/'.$this->entry->contest_id);
  }
  
  function approve()
  {
    $this->entry->read( $this->input->post('id') );
    $this->entry->saveShareLinks();
    if ($this->auth_user->owns( $this->entry->contest() ))
    {
      $this->load->library('youtube');
      $metadata = 
        '<?xml version="1.0"?>
          <entry xmlns="http://www.w3.org/2005/Atom"
            xmlns:media="http://search.yahoo.com/mrss/"
            xmlns:yt="http://gdata.youtube.com/schemas/2007">
            <media:group>
              <media:title type="plain">'.$this->entry->title.'</media:title>
              <media:description type="plain">'.$this->entry->description.'</media:description>
              <media:category
                scheme="http://gdata.youtube.com/schemas/2007/categories.cat">People
              </media:category>
              <media:keywords>'.commaDelimit($this->entry->tags(), 'name').'</media:keywords>
            </media:group>
            <yt:accessControl action=\'list\' permission=\'allowed\'></yt:accessControl>
          </entry>';
      $response = $this->youtube->updateVideo($this->entry->identifier, $metadata);
      if( $response )
      {
        $this->entry->populate( $this->input );
        $this->entry->rating = $this->input->post('client_rating');
        $this->entry->status = $this->entry->statusId('approved');
        $this->entry->save();
        $data['response'] = true;
        $data['data'] = json_encode($data);
        $this->load->view('ajax-response', $data);
        $this->load->model('notification', 'notification', true);
        $this->notification->entryApproved($this->entry);
      }
      else
      {
        $data['response'] = false;
        $data['data'] = json_encode($data);
        $this->load->view('ajax-response', $data);
      }
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in before approving the video.');
      redirect('users/login/');
    }
  } 

  function decline()
  {
    $this->entry->read( $this->input->post('id') );
    if ($this->auth_user->owns( $this->entry->contest() ))
    {
      $this->entry->populate( $this->input );
      $this->entry->status = $this->entry->statusId('rejected');
      $this->entry->save();
      $data['response'] = true;
      $data['data'] = json_encode($data);
      $this->load->view('ajax-response', $data);
      $this->load->model('notification', 'notification', true);
      $this->notification->entryDeclined($this->entry);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in before declining the video.');
      redirect('users/login/');
    }
  }
  
  function addComment()
  {
    if ( $this->auth_user->exists() )
    {
      $this->load->model('comment', 'comment', true);
      $this->entry->read( $this->input->post('entry_id') );
      $this->comment->body = $this->input->post('body');
      $this->comment->user_id = $this->auth_user->id;
      $this->comment->date = date('Y-m-d H:i:s');
      $this->comment->toVideo( $this->entry );
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in before commenting.');
      redirect('users/login/');
    }
  }

  function comments($id)
  {
    $this->entry->read($id);
    $this->load->model('comment', 'comment', true);
    $data['comments'] = $this->comment->videos($this->entry);
    $data['data'] = json_encode($data['comments']);
    $this->load->view('ajax-response', $data);
  }

  function clientRate()
  { 
    $this->entry->read( $this->input->post('entry_id') );
    if ($this->auth_user->owns($this->entry->contest()))
    {
      $rating = $this->input->post('client_rating');

      $this->entry->saveClientRating($rating, $this->contest);
      $data['response'] = true;
      $data['vote'] = $this->input->post('client_rating');
      $data['data'] = json_encode($data);
      $this->load->view('ajax-response', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in before rating the video.');
      redirect('users/login/');
    }
  }

  function publicVote()
  {
    $this->entry->read( $this->input->post('entry_id') );
    $rating = $this->input->post('public_vote');
    $ip = $this->session->userdata('ip_address');
    $this->entry->savePublicVote($rating, $this->auth_user, $ip);
    $data['response'] = true;
    $data['vote'] = $this->input->post('public_vote');
    $data['data'] = json_encode($data);
    $this->load->view('ajax-response', $data);
  }

  function pageNumber($identifier)
  {
    $this->entry->readByIdentifier($identifier);
    $number = $this->entry->numberOfRecordsPreceding();
    $data['page_number'] = ceil($number/10);
    $data['data'] = json_encode($data['page_number']);
    $this->load->view('ajax-response', $data);
  }
}

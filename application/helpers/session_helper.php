<?php

  /**
   * current user takes ownership of projects/jobs floating in the session 
   */
  function assignFloatingProjects()
  {
  	$ci = &get_instance();

  	if( $ci->auth_user->loggedIn() )
  	{
	    if( $ci->session->userdata('project_id') )
	    {
	      $ci->load->model('project');
	      $ci->project->read( $ci->session->userdata('project_id') );
	      $ci->project->owner_id = $ci->auth_user->id;
	      $ci->project->save();
	      $ci->session->unset_userdata('project_id');
	    }
	    
	    if( $ci->session->userdata('job_id') )
	    {
	      $ci->load->model('job');
	      $ci->job->read( $ci->session->userdata('job_id') );
	      $ci->job->owner_id = $ci->auth_user->id;
	      $ci->job->save();
	      $ci->session->unset_userdata('job_id');
	    }
  	}
  }

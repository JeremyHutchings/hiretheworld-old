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
        $project = $ci->load->model_temp('project', true);
        $project->read( $ci->session->userdata('project_id') );
        $project->owner_id = $ci->auth_user->id;
        $project->save();
        $ci->session->unset_userdata('project_id');
      }

      if( $ci->session->userdata('job_id') )
      {
        $job = $ci->load->model_temp('job', true);
        $job->read( $ci->session->userdata('job_id') );
        $job->owner_id = $ci->auth_user->id;
        $job->save();
        $ci->session->unset_userdata('job_id');
      }
    }
  }

  /**
   * Converts all of user's loves from session data to their user_id
   */
  function assignFloatingLoves()
  {
    $ci = &get_instance();
    $ci->load->model_only('project_love');

    if( $ci->auth_user->loggedIn() )
    {
      Project_Love::convert($ci->session->userdata('original_session_id'),$ci->auth_user->id);
    }
  }

  /**
   * Converts all of user's loves from session data to their user_id
   */
  function assignFloatingViews()
  {
    $ci = &get_instance();
    $ci->load->model_only('project_view');

    if( $ci->auth_user->loggedIn() )
    {
      Project_View::convert($ci->session->userdata('original_session_id'),$ci->auth_user->id);
    }
  }

  function sanitize_rating_user($user)
  {
    return preg_replace('[^0-9a-f]', '', $user);
  }
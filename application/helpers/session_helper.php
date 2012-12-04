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

  /**
   * get the user used to record a rating or count
   *
   * If a user is logged in, use the user id, otherwise, use the current
   * session id.
   *
   * @return string
   */
  function get_rating_user()
  {
    $ci = &get_instance();
    return ($ci->auth_user->loggedIn()) ? $ci->auth_user->id : $ci->session->userdata('original_session_id');
  }

  /**
   * sanitize the rating user into a hexadecimal number
   *
   * If $user is null, return the result of get_rating_user.
   *
   * @param string
   * @return string
   */
  function sanitize_rating_user($user = null)
  {
    return (empty($user)) ? get_rating_user() : preg_replace('[^0-9a-f]', '', $user);
  }

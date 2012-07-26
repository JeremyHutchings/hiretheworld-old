<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
   * Returns the html for a project posting for this job
   * Todo: load view instead of outputting html
   *
   * @return  html string
   */
  function getPosting($project, $showStatus = true)
  {
    $ci = &get_instance();

    $data['project'] = $project;
    $data['showStatus'] = $showStatus;

    $data['dt_user'] = $ci->load->model_temp('dt_user');
    $data['user_filter'] = $ci->load->model_temp('userfilter');

    $ci->load->view('projects/project-posting', $data);
  }

  function getContestPosting($contest, $size = 'small', $seo_link = null)
  {
    $ci = &get_instance();

    $data['contest'] = $contest;
    $data['size'] = $size;
    $data['proj_url'] = (empty($seo_link) ? createProjectURL($contest) : site_url('design-contests/'.$seo_link));

    $winner = $ci->load->model_temp('entry');
    $winner->read($contest->winners(1)->entry_id);
    $data['winner'] = $winner;

    $ci->load->view('projects/contest-posting', $data);
  }
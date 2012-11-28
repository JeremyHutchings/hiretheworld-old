<div class="comments">
  <span class="show-comments-days">Show comments for the last <?= form_input('days', $days, 'id="days"') ?> days:</span>
  <span class="show-comments-keywords">filtered by keywords <?= form_input('keywords', $keywords, 'id="keywords"') ?>:</span>
<?
  $ci = &get_instance();

  $user_obj = $ci->load->model_temp('htw_user', true);
  $system_project_obj = $ci->load->model_temp('SystemProject', true);
  $comment_obj = $ci->load->model_temp('Comment', true);

  /**
   * get a user object given a user id
   *
   * @param integer
   */
  $get_user = function($user_id) use ($user_obj)
  {
    return $user_obj->scache_read($user_id);
  };

  /**
   * get SystemProject object given a system project id
   */
  $get_system_project = function($project_id) use ($system_project_obj)
  {
    return $system_project_obj->scache_read($project_id);
  };

  /**
   * get a BaseProject object given a system project id
   *
   * @param integer
   */
  $get_base_project = function($project_id) use ($system_project_obj)
  {
    return $system_project_obj->scache_baseProject($project_id);
  };

  /**
   * show comment given comment data
   *
   * If $comment is an array, call recursively with array elements.
   *
   * @param object|array
   */
  $show_comment = function($comment) use ($keywords, $comment_obj, &$show_comment, &$get_user, &$get_base_project) {
    // array adapter
    if (is_array($comment))
    {
      foreach ($comment as $key => $value)
      {
        $show_comment($value);
      }

      return;
    }

    $user = $get_user($comment->user_id);
    $project = $get_base_project($comment->project_id);

    $delete_str = ($comment->deleted) ? 'undelete' : 'delete';

    $body = $comment->body;
    $keywords = preg_split('/\s+/', $keywords, null, PREG_SPLIT_NO_EMPTY);
    foreach ($keywords as $keyword)
    {
      if (preg_match('/^[^!-]/', $keyword))
      {
        $body = str_replace($keyword, "{{{ {$keyword} }}}", $body);
      }

    }
    $body = str_replace('{{{ ', '<span class="keyword-highlight">', $body);
    $body = str_replace(' }}}', '</span>', $body);

    // render comment block
    echo '<div class="comment-block ' . (($comment->deleted) ? 'deleted' : '') . '">';
    echo '<div class="comment-block-header" time="' . strtotime($comment->date) . '">';
    echo '<span class="comment-author"><a class="author" href="' . site_url('admin/loginAs/'.$user->id) . '" target="_blank">' . $user->displayName(true) . '</a></span>';

    if ($user->isAdministrator())
    {
      echo '<span class="comment-project-admin">Admin</span>';
    }
    elseif ($user->owns($project))
    {
      echo '<span class="comment-project-owner">Project Owner</span>';
    }

    echo '<span class="comment-time">' . $comment->date . '</span>';
    echo '<span class="comment-age">(<span class="comment-age-value" title="' . date('c', strtotime($comment->date)) . '"></span>)</span>';

    if ($comment->feedback)
    {
      switch ($comment->feedback)
      {
        case 2 :
        case 3 :
        case 4 :
        case 5 :
          echo '<span class="comment-feedback">feedback: ' . $comment_obj->feedbackDescription($comment->feedback) . '</span>';
      }

    }
    else
    {
      echo '<span class="comment-delete-link"><a href="#" class="action tiny delete-button multi-click" id="delete_' . $comment->id . '">' . $delete_str . '</a></span>';
    }

    echo '<span class="comment-id">comment id: ' . $comment->id . '</span>';
    echo '</div><!-- comment-block-header -->';
    echo '<hr>';
    echo '<span class="comment-body">' . nl2br($body) . '</span>';
    echo '</div><!-- comment-block -->';
  };

  // because we want to nest projects, but still keep the project head
  // first, we will be doing a nested loop.  Keep track of which
  // projects we've already displayed for.
  $displayed_projects = array();

  // clone $project_data because we'll be doing a nested loop over the
  // same dataset
  $project_data_clone = array();
  foreach ($project_data as $key => $data)
  {
    $project_data_clone[$key] = $data;
  }

  foreach ($project_data as $key => $data)
  {
    // display each project id only once
    if (isset($displayed_projects[$data->project_id]))
    {
      continue;
    }
    $displayed_projects[$data->project_id] = true;

    $systemProject = $get_system_project($data->project_id);
    $baseProject = $get_base_project($data->project_id);

    // always display null projects if the project is a contest
    $isContest = ($systemProject->project_type == SystemProject::$_PROJECT_MODEL['designtourney']);

    // temporarily only handle contests
    if (!$isContest)
    {
      continue;
    }

    if ($isContest)
    {
      $loadNull = true;
    }
    else
    {
      // find the null freelancer_id for this project_id
      foreach ($project_data_clone as $clone_key => $clone_data)
      {
        if (($clone_data->project_id == $data->project_id) && is_null($clone_data->freelancer_id))
        {
          $loadNull = true;
          break;
        }

      }

    }

?>
  <div class="project-container" project_id="<?= $data->project_id ?>">
    <div>
      <h1><a href="<?= createProjectURL($baseProject) ?>" target="_blank"><?= $systemProject->project_name ?></a> (<?= $systemProject->project_job_id ?>) [<?= $systemProject->project_id ?>]</h1>
      <span class="project-freelancers-container-visibility"><a href="#" class="action tiny silver show-freelancers-container multi-click">show private</a></span>
    </div>
    <div class="project-null-container project-freelancer-comments" freelancer_id="null">
<?
    // load null comment set
    if ($loadNull)
    {
      $this->db->where('project_id', $data->project_id)->where('freelancer_id', NULL);
      $this->db->where('date >=', $comment_date);
      $this->db->order_by('date', 'DESC');
      $comments = $this->db->get('comments')->result();

      if (count($comments))
      {
        echo '<h2><a href="' . createProjectURL($baseProject) . '" target="_blank">public comments</a></h2>';
        $show_comment($comments);
      }

    }
?>
    </div><!-- project-null-container -->
    <div class="project-freelancers-container">
<?
    // load private comment set
    foreach ($project_data_clone as $clone_key => $clone_data)
    {
      // only show comments from freelancers for this project
      if (($clone_data->project_id != $data->project_id) || is_null($clone_data->freelancer_id))
      {
        continue;
      }

      $this->db->where('project_id', $data->project_id)->where('freelancer_id', $clone_data->freelancer_id);
      $this->db->where('date >=', $comment_date);
      $this->db->order_by('date', 'DESC');
      $comments = $this->db->get('comments')->result();

      if (count($comments))
      {
        $user = $get_user($clone_data->freelancer_id);
        $latest_entry = $baseProject->latestEntryByDesigner($clone_data->freelancer_id);
?>
      <div class="project-freelancer-comments" freelancer_id="<?= $clone_data->freelancer_id ?>">
        <div>
          <h2><a href="<?= createEntryURL($latest_entry) ?>" target="_blank"><?= $user->displayName() ?></a></h2>
          <span class="comment-visibility"><a href="#" class="action tiny silver show-comment multi-click">hide</a></span>
        </div>
<?
        $show_comment($comments);
?>
      </div><!-- project-freelancer-comments -->
<?
      }

    }
?>
    </div><!-- project-freelancers-container -->
  </div><!-- project-container -->
<?
  }
?>
</div><!-- comments -->

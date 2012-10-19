<div class="comments">
<?
  /**
   * get a user object given a user id
   *
   * @param integer
   */
  $get_user = function($user_id)
  {
    static $user_cache = array();

    if (isset($user_cache[$user_id]))
    {
      return $user_cache[$user_id];
    }

    $ci = &get_instance();
    $user_cache[$user_id] = $ci->load->model_temp('htw_user', true);
    $user_cache[$user_id]->read($user_id);

    return $user_cache[$user_id];
  };

  /**
   * show comment given comment data
   *
   * If $comment is an array, call recursively with array elements.
   *
   * @param object|array
   */
  $show_comment = function($comment) use (&$show_comment, &$get_user) {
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

    // render comment block
    echo '<div class="comment-block">';
    echo '<span class="comment-id">' . $comment->id . '</span>';
    echo '<span class="comment-date">' . $comment->date . '</span>';
    echo '<span class="comment-author">' . $user->displayName(true) . '</span>';
    echo '<span class="comment-body">' . $comment->body . '</span>';
    echo '</div>';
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

    $systemProject->read($data->project_id);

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
    <h1><?= $systemProject->project_name ?> (<?= $systemProject->project_job_id ?>) [<?= $systemProject->project_id ?>]</h1>
    <div class="project-null-container" freelancer_id="null">
<?
    // load null comment set
    if ($loadNull)
    {
      $this->db->where('project_id', $data->project_id)->where('freelancer_id', NULL);
      $this->db->where('date >=', $comment_date);
      $this->db->order_by('date', 'ASC');
      $comments = $this->db->get('comments')->result();

      if (count($comments))
      {
        echo '<h2>public comments</h2>';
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
      $this->db->order_by('date', 'ASC');
      $comments = $this->db->get('comments')->result();

      if (count($comments))
      {
        $user = $get_user($clone_data->freelancer_id);
?>
      <div class="project-freelancer-comments" freelancer_id="<?= $clone_data->freelancer_id ?>">
        <h2><?= $user->displayName() ?></h2>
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

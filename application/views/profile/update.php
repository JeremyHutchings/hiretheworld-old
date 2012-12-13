<?
  // initialize categories for private contests
  $ci = &get_instance();
  $ci->load->model_only('ProjectType');

  $categories = prepare_for_dropdown(ProjectType::contestTypes(), 'name', 'id');
  $counter = 0;
?>

<? if ( $numberOfActivities == 0): ?>
  <div class="no-activity-message"><p>
  <?
    echo (($user->id == $this->auth_user->id)?'You haven’t ':$user->_html->displayName(false). ' hasn’t') . ' recieved any feedback yet.';
    if($user->id == $this->auth_user->id) {
      echo ' To earn employer feedback, use the “Earn Money” menu to apply to projects and enter contests.';
    }
  ?></p>
  </div>
<? endif ?>

<? foreach( $activities as $activity ): ?>
  <?
    $budget = '';
    $project = systemproject::factory($activity->project_type, $activity->project_id);
    $systemProject = $project->systemProject();

    switch ($systemProject->project_type)
    {
      case 3 :
        // ignore jobs
        continue 2;
      case 101: // assignments
        $url = createFreelanceJobURL($project->job()->id);
        break;
      case 2: // design contests
        $url = createProjectURL($project);
        break;
      case 4: // idea contest
        $url = "/idea-contests/project/".url_title($project->project_get_name())."/entries/".$project->id;
        break;
    }

    $rating = $batch_ratings[$activity->spid];
    $item_rating = null;

    // If we've got no feedback rating - and this is a design contest we've won - fallback to displaying the entry rating instead
    if (empty($rating->score) && ($systemProject->project_type == 2) && ($activity->user_type == 'pr'))
    {
      $entry = $entryObj->read($activity->object_id);
      $item_rating = $entry->rating;
    }

    // Consider this feedback item to be private if it's marked as private AND the current visitor is NOT logged in
    $private_project = ((!$this->auth_user->exists()) && $systemProject->project_auth_required)? true : false;

    // If this is a public contest, show the winning thumbnail
    if((!$private_project) && ($systemProject->project_type == 2)) {

      if ($activity->user_type == 'pr')
      {
        // Designer - use only their winning entry, because there might be more than one winner
        $winner = $project->winners(null, $user->id);
        if (is_array($winner))
        {
          $winner = $winner[0];
        }

      }
      else
      {
        // Contest Holder - show the 1st place entry
        $winner = $project->winners(1);
      }

      $entry = $entryObj->read($winner->entry_id);
      $link = $entry->thumbFile();
    }
    else
    {
      $entry = null;
      $link = null;
    }

    $counter++;
    if (($counter % 2 != 0))
    {
      echo '<div class="row">';
    }
  ?>
  <div class="media media-grid span6" itemscope="itemscope" itemtype="http://schema.org/Event">
    <?
      if (!$private_project && $link)
      {
        echo '<a class="pull-left thumbnail" href="'.$url.'">';
        echo '<img class="media-object" width="176" height="176" alt="" src="'.$link.'" />';
        echo '</a>';
      }
      elseif (!$private_project && !$link)
      {
        echo '<a class="pull-left thumbnail" href="'.$url.'">';
        echo '<img class="media-object" width="176" height="176" alt="" src="/application/images/profiles/freelance-project-thumbnail.png" />';
        echo '</a>';
      }
      else
      {
        echo '<span class="pull-left thumbnail">';
        echo '<img class="media-object" width="176" height="176" alt="" src="/application/images/profiles/private-project-thumbnail.png" />';
        echo '</span>';
      }
    ?>
    <div class="media-body">
      <h4 itemprop="name" class="media-heading">
        <? if ($private_project): ?>
          <? if ($systemProject->type_name('designtourney')): ?>
            Private <?= $categories[$systemProject->project_subcategory_id] ?> Design Contest
          <? else: ?>
            Private Project
          <? endif ?>
        <? else: ?>
          <a href="<?=$url?>"><?= ((($systemProject->project_type == 2) && ($activity->user_type == 'pr')) ? 'Winner - ' : '') . $project->project_get_name() ?></a>
        <? endif ?>
      </h4>
      <? if($item_rating !== null || count($rating->score) > 0): ?>
        <div itemprop="aggregateRating" itemscope itemtype="http://schema.org/AggregateRating">
          <?
            $stars = 0;
            if (count($rating->score) > 0)
            {
              ?>
              <div class = "hidden star-ratings" >
                <? foreach ($rating->score as $cur): ?>
                  <div itemprop="name" class="span-3 last"><?= _htmltransform($cur->name) ?></div>
                  <div class="span-3 align-right"><?= starRating(round($cur->value)) ?></div>
                  <? $stars += $cur->value ?>
                  <meta itemprop="ratingValue" content="<?= round($cur->value) ?>" />
                  <meta itemprop="bestRating" content="5" />
                  <meta itemprop="worstRating" content="0" />
                  <meta itemprop="reviewCount" content="<?= round($cur->rating_count) ?>" />
                <? endforeach ?>
              </div>
              <div class="detail-star-rating"><?= starRating($stars/5)?></div>
              <?
            }
            elseif ($item_rating > 0)
            {
              ?>
              <div class = "hidden star-ratings" >
                <div itemprop="name" class="span-3 last">Rating</div>
                <div class="span-3 align-right"><?= starRating($item_rating) ?></div>
                <meta itemprop="ratingValue" content="<?= $item_rating ?>" />
                <meta itemprop="bestRating" content="5" />
                <meta itemprop="worstRating" content="0" />
                <meta itemprop="reviewCount" content="1" />
              </div>
              <div class="detail-star-rating"><?= starRating($item_rating)?></div><?
            }
            else
            {
              echo '<div class="muted">Not Rated</div>';
            }
          ?>

        </div>
      <? else: ?>
        <div class="muted">Not Rated</div>
      <? endif ?>
      <? if ($rating->comment): ?>
        <?
          if ($activity->user_type == 'pr')
          {
            $comment_author = $project->owner()->displayName(false);
          }
          else
          {
            $userObject->readFromUsername($rating->user_name);
            $comment_author = (empty($rating->user_name)) ? '' : $userObject->displayName(false);
          }
        ?>
        <blockquote>
        <p itemprop="description">"<?= trim(_htmltransform($rating->comment)) ?>"</p>
          <small><cite itemprop="author">
            <?= $comment_author ?>
          </cite></small>
        </blockquote>
      <? else: ?>
        <span class="muted">No comment was left for this project.</span>
      <? endif ?>
    </div>
  </div>
  <?
    if ($counter % 2 === 0)
    {
      echo '</div>';
    }
  ?>
<? endforeach ?>

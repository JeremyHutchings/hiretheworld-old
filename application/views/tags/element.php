<?
  // This is a special view that loads and renders a project id.
  // Pass in the system project id in the load->view method.
  if (!isset($project_id))
  {
    return;
  }

  /**
   * If the function exists, the models have already been loaded.
   * Also define other functions here...
   */
  if (!function_exists('element_load_models'))
  {
    function element_load_models($scope)
    {
      $scope->load->model_only('Project_Love');
      $scope->load->model_only('Project_View');
    }

    element_load_models($this);
  }

  $systemProject = $this->load->model_temp('SystemProject', true);
  $systemProject->read($project_id);
  if (!$systemProject->exists() || $systemProject->project_auth_required || (!$systemProject->project_visible) || $systemProject->project_deleted)
  {
    return;
  }

  // load according to object type
  // - populate the following empty variables
  $img_alt = 'no thumbnail available';
  $img_src = site_url('application/images/profiles/bl.png');
  $title = '';
  $description = '';
  $url = '';

  // normally the love and view project ids are the same
  $love_project_id = $project_id;
  $view_project_id = $project_id;

  switch ($systemProject->project_type)
  {
    /******************************************************************
     * CONTESTS
     ******************************************************************/
    case SystemProject::$_PROJECT_MODEL['designtourney']:
      $contest = $systemProject->project_factory();
      $projectType = $contest->projectType();

      $title = "{$projectType->name} Design Contest:<br>{$contest->name}";
      $description = $contest->public_description;
      $url = createProjectUrl($contest);

      $winners = $contest->winners();
      if (empty($winners))
      {
        $entry_data = $contest->entries(null, 1, null, null, null, 'rating', 1);
        if (empty($entry_data))
        {
          // no entry is available
        }
        else
        {
          // highest rated entry
          $entry = $this->load->model_temp('entry', true);
          $entry->load($entry_data[0]);

          $name = $entry->designer()->displayName();
          $img_alt = "highest rated entry for {$title} by {$name}";
          $img_src = $entry->thumbFile();
        }

      }
      else
      {
        // winner entry
        $entry = $this->load->model_temp('entry', true);
        $entry->read($winners[0]->entry_id);

        $name = $entry->designer()->displayName();
        $img_alt = "winning entry for {$title} by {$name}";
        $img_src = $entry->thumbFile();
      }

      break;

    /******************************************************************
     * ENTRIES
     ******************************************************************/
    case SystemProject::$_PROJECT_MODEL['entry']:
      $entry = $systemProject->project_factory();
      $contest = $entry->project();

      $projectType = $contest->projectType();

      $title = "{$projectType->name} Design Entry:<br>{$contest->name}";
      $description = "Entry for {$projectType->name} Design Contest";
      $url = createEntryURL($entry);

      $name = $entry->designer()->displayName();
      $img_alt = "entry for {$title} by {$name}";
      $img_src = $entry->thumbFile();

      if ($entry->is_winner)
      {
        $description = preg_replace('/^Entry/', 'Winning entry', $description);
        $img_alt = "winning {$img_alt}";
      }

      break;

    /******************************************************************
     * PORTFOLIO SETS
     ******************************************************************/
    case SystemProject::$_PROJECT_MODEL['portfolioset']:
      $set = $systemProject->project_factory();
      $item = $set->coverItem();

      $name = $set->owner()->displayName();
      $title = "portfolio set for {$name}: {$set->title}";
      $description = $set->shortDescription();
      $url = createPortfolioURL($set);

      $img_alt = "portfolio set: {$title}";
      $img_src = $item->file()->thumb();
      $img_src = (empty($img_src)) ? $item->file()->link() : $img_src;

      break;

    /******************************************************************
     * PORTFOLIO ITEMS
     ******************************************************************/
    case SystemProject::$_PROJECT_MODEL['portfolioitem']:
      $item = $systemProject->project_factory();
      $set = $item->parentSet();

      $name = $set->owner()->displayName();
      $title = "portfolio item by {$name} for set: {$set->title}";
      $description = $set->shortDescription();
      $url = createPortfolioURL($set) . '#' . $project_id;

      $img_alt = "portfolio item for set: {$title}";
      $img_src = $item->file()->thumb();
      $img_src = (empty($img_src)) ? $item->file()->link() : $img_src;

      // the view project id is the portfolio set's view count until we
      // have separate counts for portfolio items (todo?)
      $view_project_id = $set->spid;

      break;

    /******************************************************************
     * USERS
     ******************************************************************/
    case SystemProject::$_PROJECT_MODEL['htw_user']:
      $user = $systemProject->project_factory();

      $title = "Designer Profile:<br>{$user->displayName()}";
      $description = $user->title;
      $url = createUserURL($user);

      $name = $user->displayName();
      $img_alt = "profile for {$name}";
      $img_src = $user->avatar(250);

      break;

    default:
      // we currently don't handle any other types
      return;
  }

  // loves and views
  $love_count = Project_Love::countByProject($love_project_id);
  $view_count = Project_View::countByProject($view_project_id);

  $loved = (Project_Love::statusByProject(null, $love_project_id)) ? 1 : 0;
  $viewed = (Project_View::statusByProject(null, $view_project_id)) ? 1 : 0;
?>
<div class="tag-element-wrapper">

  <div class="tag-element">
    <div class="element-thumb">
      <img alt="<?= str_replace('<br>', '', $img_alt) ?>" src="<?= $img_src ?>" class="element-thumb-image">
    </div>
    <div class="element-info-overlay hide">
      <div class="element-info-body">
        <h3 class="element-title"><a href="<?= $url ?>"><?= $title ?></a></h3>
        <div class="element-description"><?= $description ?></div>
        <div class="element-last-tagged">Last Tagged: <?= (empty($systemProject->project_tags_modified)) ? 'unknown' : $systemProject->project_tags_modified ?></div>
      </div>
    </div>
  </div>

  <div class="element-stats">
    <div class="project-stats">
      <div class="left clearfix views-loves">
        <a class="count-views <?= $viewed ? 'count-viewed' : '' ?> view-btn" href="<?= $url ?>" id="<?= "count:view:{$project_id}" ?>"><div class="icon-eye-open"></div><div class="count-count"><?= $view_count ?></div></a>
        <a class="count-loves <?= $loved ? 'count-loved' : '' ?> love-btn" href="#" id="<?= "count:love:{$project_id}:{$loved}" ?>"><div class="icon-heart"></div><div class="count-count"><?= $love_count ?></div></a>
      </div>
    </div>
  </div>

</div>
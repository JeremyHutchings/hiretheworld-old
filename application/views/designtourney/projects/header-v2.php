<?
  // work-around polluted namespace
  if (isset($data) && (!is_array($data)))
  {
    $data = array();
  }
?>

<? // PAGE HEADER ?>
<div id="page-header" itemscope="itemscope" itemtype="http://schema.org/Event">
  <? // HIDDEN FIELDS ?>
  <input type="hidden" name="page_number" id="page_number" value="<?= isset($page_number)? $page_number : '1'?>" />
  <input type="hidden" name="project_id" value="<?= $project->id ?>" />
  <input type="hidden" name="is_blind" id="is_blind" value="<?= ($project->has('ps') && (!$project->ended())) ? 1 : 0 ?>" />
  <input type="hidden" name="entry_count" id="entry_count" value="<?= $project->numberOfEntries() ?>" />
  <? if( $page == 'entries' ): ?>
    <input type="hidden" id="uri" value="project/<?= url_title($project->name) .'/'. $project->id ?>" />
  <? elseif( $page == 'rating' ): ?>
    <input type="hidden" id="uri" value="entries/rate/<?= $project->id ?>" />
    <?= form_hidden('owner_is_rating', '1') ?>
  <? elseif( $page == 'designer' ): ?>
    <input type="hidden" name="designer_id" value="<?= $user_id ?>" />
  <? endif ?>

  <? // PROJECT MICRODATA  ?>
  <meta itemprop="startDate" content="<?= $project->start_date ?>"/>
  <meta itemprop="endDate"   content="<?= date_format(date_add(date_create($project->start_date), date_interval_create_from_date_string($project->length.' days')), 'Y-m-d H:i:s') ?>"/>
  <meta itemprop="duration"  content="<?= $project->length?>"/>

  <div class="row">
    <div class="span first">Held by:
      <span itemprop="performers" itemscope="itemscope" itemType="http://schema.org/Person">
        <a itemprop="url" rel="author" href="<?= profileLink($project->owner()) ?>">
          <strong itemprop="name"><?= $project->owner()->_html->displayName() ?></strong></a>
      </span>
    </div>
    <?
      $health = $project->healthiness();
      if ((diff('now', $project->start_date)->days <= 2) && ($project->numberOfEntries() <= 20))
      {
        $health_color = 'info';
        $health_text = 'AWAITING ENTRIES';
        if( $this->auth_user->owns($project) )
        {
          $health_title = 'The health status of your project is calculated
          based on your engagement with the designers involved in the contest.
          A contest is considered healthy if it has comments and designs are
          rated frequently. Having a healthy contest attracts more designers.';
        }
        else
        {
          $health_title = 'Health status of a contest is calculated based on
          a contest holder\'s engagement with the designers. It is too early
          to calculate the status.';
        }

        $health_active = false;
      }
      elseif( $health > 50 )
      {
        $health_color = 'success';
        $text_color = 'success';
        $health_text = 'HEALTHY';

        if( $this->auth_user->owns($project) )
        {
          $health_title = 'You\'ve been checking on your contest frequently,
          and have been providing regular feedback for your designers.
          Awesome job! You\'re on track for a great design!';
        }
        else
        {
          $health_title = 'This contest holder is super active!';
        }

        $health_active = true;
      }
      elseif ($health > 40)
      {
        $health_color = 'warning';
        $text_color = 'warning';
        $health_text = 'NEEDS ATTENTION';
        if( $this->auth_user->owns($project) )
        {
          $health_title = 'A healthy contest encourages designers to submit
          more and better designs. You can improve the health of your contest
          by providing feedback and rating your designs more often.';
        }
        else
        {
          $health_title = 'The contest holder is taking a breather, hopefully they\'ll be back shortly.';
        }

        $health_active = true;
      }
      else
      {
        $health_color = 'important';
        $text_color = 'error';
        $health_text = 'UNHEALTHY';
        if( $this->auth_user->owns($project) )
        {
          $health_title = 'A healthy contest encourages designers to submit
          more and better designs. You can improve the health of your contest
          by providing feedback and rating your designs more often.';
        }
        else
        {
          $health_title = 'The contest holder isn\'t very active.';
        }

        $health_active = true;
      }
    ?>
    <div class="span">
      Last rated:
      <strong class="text-<?= $text_color ?> bold">
        <? if( is_null($project->last_rated) ): ?>
          Not rated yet
        <? else: ?>
           <abbr class="timeago" title="<?=$project->last_rated ?>"></abbr>
        <? endif?>
      </strong>
    </div>
    <div class="span label health label-<?= $health_color ?>" title="<?= $health_title ?>">
      <?= $health_text ?>
    </div>
  </div>
  <?= form_hidden('health', $health); ?>

  <? // Show project status bar and toolbar only for contest owners, contest winners and for open projects ?>
  <? // For other users on closed projects show marketing banner ?>
  <? if( $project->winnersSelected() and !$this->auth_user->owns($project) and !$this->auth_user->wins($project) and $page != 'entries' ): ?>
  <?  $this->load->view('projects/mkt_banner') ?>
  <? else: ?>


  <? // STATUS BAR AND ACTIONS ?>
  <!-- <div id="status-bar" class="frame toolbar grey span"> -->
    <ul class="nav nav-tabs space-above">
      <? if( $this->auth_user->owns($project) ): ?>
        <li class="first">
          <a href="#" id="add-winner-link" class="action-link">
            <?
              $budgetType = (object) $project->budgetType();
            ?>
            <? if( $budgetType->code == 'Pro' ): ?>
              <img class="pro" src="<?= site_url('application/images/elite-badge.png') ?>" alt="Elite Project">
            <? elseif( $budgetType->code == 'Standard'): ?>
              <img class="pro" src="<?= site_url('application/images/pro-badge.png') ?>" alt="Professional Project">
            <? else: ?>
              <img class="pro" src="<?= site_url('application/images/budget-badge.png') ?>" alt="Budget Project">
            <? endif ?>
            <i class="icon-sort-down pull-right"></i>
            <br class="clearFix" />
            <span class="action-word">ADD WINNER</span>
          </a>
        </li>
        <li>
          <a href="#" id="add-time-link" class="action-link">
            <? if( $project->ended() ): ?>
              <span class="large"><?= dateShort($project->end_date()) ?></span>
              <i class="icon-sort-down pull-right"></i>
              <br class="clearFix" />
              <Ended</span>
            <? else: ?>
              <span class="large"><?= $project->remainingTime('short') ?></span>
              <i class="icon-sort-down pull-right"></i>
              <br class="clearFix" />
              <span class="space-right">Remaining</span>
            <? endif ?>
            <? if( $project->extended ): ?>
              <span class="text-info">EXTENDED</span>
            <? else: ?>
              <span class="action-word">ADD TIME</span>
            <? endif ?>
          </a>
        </li>
        <li>
          <a href="#" id="add-prizes-link" class="action-link">
            <span class="large"><?= $project->numberOfEntries(null, array('dt_entries.deleted' => 0)) ?> Entries</span>
            <i class="icon-sort-down pull-right"></i>
            <br class="clearFix" />
            <span class="action-word">GET MORE ENTRIES</span>
          </a>
        </li>
        <li>
          <a href="#" id="ask-dj-link" class="action-link">
            <? $hon_unlocked = $project->isHoNUnlocked() ?>
            <span class="large">Design Jury</span>
            <i class="icon-sort-down pull-right"></i>
            <br />
            <? if( $hon_unlocked ): ?>
             <span class="action-word">ASK THE DESIGN JURY</spam>
            <? else: ?>
              Need <?= Project::$_HOT_OR_NOT_ENTRY_THRESHOLD - $project->numberOfEntries(null, array('dt_entries.deleted'=>0, 'dt_entries.withdrawn'=> 0)) ?> more entries
            <? endif ?>
          </a>
        </li>
        <li>
          <a href="#" id="social-sharing-link" class="action-link">
            <span class="large">Share</span>
            <img src="<?= site_url('application/images/design-jury-social-icons.png') ?>" class="dj-social-icons" />
            <i class="icon-sort-down pull-right"></i>
            <br />
            <span class="action-word">SHARE WITH YOUR FRIENDS</span>
          </a>
        </li>
        <li class="last">
          <a href="#" id="change-settings-link" class="action-link">
            <span class="large">Settings</span>
            <i class="icon-sort-down pull-right"></i>
            <br />
            <span class="action-word">PRIVACY - MORE</span>
          </a>
        </li>
      <? endif ?>
    </ul>
  <!-- </div> -->
  <? endif ?>

  <? $this->load->view('projects/default-brief'); ?>
</div>

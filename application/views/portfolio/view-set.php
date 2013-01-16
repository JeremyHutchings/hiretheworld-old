<?
  // final check for supressing private contests
  if ($set->isContest() && $set->originContest()->systemProject()->project_auth_required)
  {
?>
<div id="portfolio-container">
  <div class="container">
    Sets are not available for private contests.
  </div>
</div>
<?
    return;
  }

  // everything below this line is for normal set rendering
?>
<div id="portfolio-container">
  <div class="container">
    <h1><?= $set->title ?></h1>

    <div class="row">
      <div class="span9" id="set-content">
<?
  foreach($set->items() as $item)
  {
    $item = $pItemObj->load($item);

    // final check: don't show entries that belong to private contests
    if ($pItemObj->isEntry() && $pItemObj->entry()->project()->systemProject()->project_auth_required)
    {
      continue;
    }

    if ($item->isVisible())
    {
      $f = $item->file()->link();

      // link to entry if the portfolio item was generated from an entry
      $entry = $item->entry();
      $entry_link_head = '';
      $entry_link_tail = '';
      if (!empty($entry))
      {
        $entry_link_head = '<a href="' . createEntryURL($entry) . '">';
        $entry_link_tail = '</a>';
      }
?>
        <a name="<?= $item->spid ?>">
        <div class="image-wrapper">
          <?= $entry_link_head ?><img class="img-rounded" src="<?= $f ?>" /><?= $entry_link_tail ?>
          <? if (!empty($item->description)): ?><div class="image-description"><?= $item->_html->description ?></div><? endif ?>
        </div>
<?
    } // endif

  } //endforeach
?>
        <hr />
        <h2>Join the Discussion</h2>
        <?= ($this->auth_user->loggedIn()) ? '' : '<a href="/users/login">Log in</a> to join the conversation.' ?>
        <div class="row comments-v2">
          <a name="comment-area"></a>
          <input type="hidden" id="current_sorter" value="desc"/>
          <div class="span9">
            <? if( $this->auth_user->loggedIn() ): ?>
              <?= $this->load->view('comments/form', array(
                    'assets' => $assets,
                    'system_project_id' => $commentObject->project_id,
                    'employer_id' => $owner->id
               )); ?>
            <? endif ?>
            <div class="comments">
              <div class="comment-thread comments-translate-you">
                <?= $this->load->view('comments/list'); ?>
              </div>
            </div>
          </div>
        </div>

      </div>

      <div class="span3" id="info-content">
        <div class="section" id="owner-deets">
          <? if ($owns): ?>
            <p>This set is part of <a href="<?= site_url('profile/'.$owner->user_name)?>">your portfolio</a>.</p>
            <a href="<?= createPortfolioURL($set) . 'edit' ?>" class="btn btn-primary"><i class="icon-edit"></i> Edit Set</a>
          <? else: ?>
            <a href="<?= site_url('profile/'.$owner->user_name)?>">
              <img itemprop="image" class="avatar pull-left img-rounded" src="<?= $owner->avatar(60) ?>" alt ="" />
            </a>
            <a href="<?= site_url('profile/'.$owner->user_name)?>">
              <?= $owner->displayName(); ?>
            </a>
            <div id="loc-container">
              <span id="location" itemprop="address" itemscope="itemscope" itemtype="http://schema.org/PostalAddress">
                <? if(!empty($owner->address()->city)): ?>
                  <span itemprop="addressLocality" itemscope="itemscope" class="" id="city"><?= $owner->address()->_html->city ?></span>
                <? endif ?>

                <? if(!empty($owner->address()->state)): ?>
                  <span itemprop="addressRegion" itemscope="itemscope" class="" id="state"><?= $owner->address()->_html->state ?></span>
                <? endif ?>

                <? if(!empty($owner->address()->country()->_html->name)): ?>
                  <span itemprop="nationality" itemscope="itemscope" itemtype="Country" class="" id="country"><?= $owner->address()->country()->_html->name ?></span>
                <? endif ?>
              </span>
            </div>
          <? endif ?>

        </div>

        <? if($set->isContest()): ?>
          <div class="section" id="contest-deets">
            These are entries from the contest <a href="<?= createProjectURL($set->originContest()) ?>"><?= $set->originContest()->name ?></a>.
            <? if($set->coverItem()->entry()->isWinner()): ?>The top image is a winning entry.<? endif ?>
          </div>
        <? endif ?>

        <div class="section" id="set-deets">
          <h2>Project Description</h2>
          <p><?= $set->_html->description ?></p>
          <p id="last-modified">Last modified: <?= dateShort($set->last_modified) ?></p>
        </div>

        <div class="section" id="sharing">
        <?
          $data['assets']['share_ref'] = 'set-page';
          $data['assets']['share_link'] = share_url( $set );
          $this->session->set_userdata('social_ref', 'profile-page');
          $this->load->view_escaped('includes/social-widgets/social-widget-hor', $data);
        ?>
        </div>

        <div class="section" id="stats">

          <? if (!empty($set->url)): ?>
            <div id="origin">
              <a href="<?= $set->url ?>">
                <i class="icon-globe"></i>
                <?= $set->url ?>
              </a>
              <span class="tooltip-content hide">This website has more info</span>
            </div>
          <? endif ?>

          <div id="views">
            <a class="count-views <?= $viewed ? 'count-viewed' : '' ?> view-btn nolink" href="#" id="<?= "count:view:{$project_global_id}" ?>"><div class="icon-eye-open"></div><div class="count-count"><?= $view_count ?></div> views</a>
            <span class="tooltip-content hide">Views</span>
          </div>

          <div id="loves">
            <a class="count-loves <?= $loved ? 'count-loved' : '' ?> love-btn" href="#" id="<?= "count:love:{$project_global_id}:{$loved}" ?>"><div class="icon-heart"></div><div class="count-count"><?= $love_count ?></div> loves</a>
            <span class="tooltip-content hide">Loves</span>
          </div>

          <div id="comments">
            <a class="count-comments <?= $commented ? 'count-commented' : '' ?> comment-btn" href="#comment-area" id="<?= "count:comment:{$project_global_id}" ?>"><div class="icon-comments"></div><div class="count-count"><?= $comment_count ?></div> comments</a>
            <span class="tooltip-content hide">Comments</span>
          </div>

          <div id="link">
            <div id="link-text">
              <i class="icon-link"></i>
              <?= createPortfolioURL($set) ?>
            </div>
            <?= form_input('link-field', createPortfolioURL($set), 'class="span3 hide"') ?>
            <span class="tooltip-content hide">Click to copy this set's permalink</span>
          </div>
        </div>

        <div class="section" id="set-tags">
          <h2>Tags</h2>
          <?
            if ($tags) {
              echo '<div id="tag-cloud">';
              foreach (Tag::$_TYPES as $tag_type) {
                if (array_key_exists($tag_type, $tags) && $tags[$tag_type]) {
                  foreach ($tags[$tag_type] as $tag)
                  {
                    $count = (isset($tag->tag_count) && $tag->tag_count > 1) ? $count = ' <span class="tag-count">'.$tag->tag_count.'</span>' : '';
                    $url = site_url('profile/'.$owner->user_name).'tag/'.$tag->tag_name.'/'.$tag->tag_type;

                    echo '<a class="tag" href="'.$url.'">'.$tag->tag_name.$count.'</a> ';
                  }
                }
              }
              echo '</div>';
            }
          ?>
        </div>

      </div>
    </div>
  </div>
</div>

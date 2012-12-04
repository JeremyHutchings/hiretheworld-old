<div id="portfolio-container">
  <div class="container">
    <h1><?= $set->title ?></h1>

    <div class="row">
      <div class="span9" id="set-content">
<?
  foreach($set->items() as $item) {
    $item = $pItemObj->load($item);
    if ($item->isVisible()) {
      $f = $item->file()->link();
?>
        <div class="image-wrapper">
          <img class="img-rounded" src="<?= $f ?>" />
          <? if (!empty($item->description)): ?><div class="image-description"><?= $item->_html->description ?></div><? endif ?>
        </div>
<? }} //endforeach ?>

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
            <p>This set belongs to <a href="<?= site_url('profile/'.$owner->user_name)?>">you</a>.</p>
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
          /* disabling on local
          $data['assets']['share_ref'] = 'set-page';
          $data['assets']['share_link'] = share_url( $set );
          $this->session->set_userdata('social_ref', 'profile-page');
          $this->load->view_escaped('includes/social-widgets/social-widget-hor', $data);
           */
        ?>
        </div>

        <div class="section" id="stats">
          <div class="project-stats">
            <a class="count-views <?= $viewed ? 'count-viewed' : '' ?> view-btn" href="#" id="<?= "count:view:{$project_global_id}" ?>"><div class="icon-eye-open"></div><div class="count-count"><?= $view_count ?></div> views</a>
            <a class="count-loves <?= $loved ? 'count-loved' : '' ?> love-btn" href="#" id="<?= "count:love:{$project_global_id}:{$loved}" ?>"><div class="icon-heart"></div><div class="count-count"><?= $love_count ?></div> loves</a>
            <a class="count-comments <?= $commented ? 'count-commented' : '' ?> comment-btn" href="#comment-area" id="<?= "count:comment:{$project_global_id}" ?>"><div class="icon-comments"></div><div class="count-count"><?= $comment_count ?></div> comments</a>
          </div>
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
            <span class="tooltip-content hide"></span>
          </div>

          <div id="loves">
            <span class="tooltip-content hide"></span>
          </div>

          <div id="comments">
            <span class="tooltip-content hide"></span>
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
          <h3>Industry</h3>
          <div id="tag-cloud">
            <?
              foreach ($industry_tags as $tag)
              {
                 echo '<span class="tag-item">'.$tag->tag_name.'</span>';
              }
            ?>
          </div>
          <h3>Adjectives</h3>
          <div id="tag-cloud">
            <?
              foreach ($adjective_tags as $tag)
              {
                 echo '<span class="tag-item">'.$tag->tag_name.'</span>';
              }
            ?>
          </div>
          <h3>Project</h3>
          <div id="tag-cloud">
            <?
              foreach ($project_tags as $tag)
              {
                if ($tag->tag_count > 1) {
                 echo '<span class="tag-item">'.$tag->tag_name.' <span class="tag-count">'.$tag->tag_count.'</span></span>';
                } else {
                 echo '<span class="tag-item">'.$tag->tag_name.'</span>';
                }
              }
            ?>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>

<div id="portfolio-container">
  <div class="container">
    <h1><?= $set->title ?></h1>

    <div class="row">
      <div class="span9" id="set-content">
<?
  foreach($set->items() as $item) {
  $item = $pItemObj->load($item); 
  $f = $item->file()->link();
?>
        <div class="image-wrapper">
          <img class="img-rounded" src="<?= $f ?>" />
          <div class="image-description"><?= $item->description ?></div>
        </div>
<? } //endforeach ?>
      </div>

      <div class="span3" id="info-content">
        <div class="section" id="owner-deets">
          <? if ($owns): ?>
            This set belongs to you. 
            <? if ($set->contest_id): ?>
              You can <a href="<?= createPortfolioURL($set) . 'edit' ?>">edit</a> the title, description, and tags.
              <span class="tooltip-content hide">Since this set was automatically generated from a contest, you won't be able to delete or reorder the individual images in this set.</span>
            <? else: ?> 
              You can <a href="<?= createPortfolioURL($set) . 'edit' ?>">edit</a> it.
            <? endif ?>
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

        <? if(is_numeric($set->contest_id)): ?>
          <div class="section" id="contest-deets">
          This is an entry from the contest: <a href="<?= createProjectURL($set->originContest()) ?>"><?= $set->originContest()->name ?></a>.
          </div>
        <? endif ?>

        <div class="section" id="set-deets">
          <h2>Project Description</h2> 
          <p><?= $set->description ?></p>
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
          <div id="origin">
            <a href="<?= $set->url ?>">
              <i class="icon-globe"></i>
              <?= $set->url ?>
            </a>
            <span class="tooltip-content hide">This website has more info</span>
          </div>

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
          <div id="tag-cloud">
            <span class="tag-item">a handful <span class="tag-count">5</span></span>
            <span class="tag-item">more tags <span class="tag-count">3</span></span>
            <span class="tag-item">that <span class="tag-count">2</span></span>
            <span class="tag-item">don't <span class="tag-count">1</span></span>
            <span class="tag-item">work <span class="tag-count">1</span></span>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>

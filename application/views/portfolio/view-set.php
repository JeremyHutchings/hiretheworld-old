<div id="portfolio-container">
  <div class="container">
    <h1><?= $set->title ?></h1>

    <div class="row">
      <div class="span9" id="set-content">
<?
foreach($set->items() as $item) {
  $item = $pItemObj->load($item); 
  $t = $item->file()->link();
?>
        <img src="<?= $t ?>" />
<? } //endforeach ?>
      </div>

      <div class="span3" id="info-content">

        <div class="section" id="owner-deets">
          <a href="<?= site_url('profile/'.$owner->user_name)?>">
            <img itemprop="image" class="avatar pull-left img-rounded" src="<?= $owner->avatar(60) ?>" alt ="" />
          </a>
          <a href="<?= site_url('profile/'.$owner->user_name)?>">
            <?= $owner->displayName(true); ?>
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
        </div>

        <? if($set->contest_id): ?>
          <div class="section" id="contest-deets">
          </div>
        <? endif ?>

        <div class="section" id="set-deets">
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
        </div>

        <div class="section" id="tags">
        </div>

      </div>
    </div>
  </div>
</div>

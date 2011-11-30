<? if( $mktBanner ): ?>
  <?
    $projectTypeName = $project->projectType()->name;
    switch ($projectTypeName)
    {
      case 'Custom' :
        $button_label = 'Custom Design';
        break;
      default :
        $button_label = $project->projectType()->_html->name;
    }
  ?>
  <? $winning_entry = $project->winners(1)->entry() ?>
  <div class="span-24 append-bottom">
    <? $name = strtolower($project->projectType()->_html->name) ?>
    <h1 class="prepend-top append-bottom align-center" id="question">
      <? if( $page == 'entries' ): ?>
        Are you looking for the World's BEST <?= $name ?> designers?
      <? elseif( $page == 'brief' ): ?>
        Are you using the World's BEST <?= $project->projectType()->_html->name ?> Design Process?
      <? endif ?>
    </h1>
    <div class="span-8" id="win-frame">
      <img src="<?= site_url('application/images/contest-winner-ribbon.png') ?>" id="win-ribbon" alt="<?= $project->projectType()->_html->name ?> Design Contest winner" />

      <? if ( !is_null($project->owner_url )): ?>
        <a href="<?= $project->owner_url ?>">
      <? endif ?>
      <img src="<?= get_link($this->config->item('container_bucket'), $project->thumbsBucket().'/'.$winning_entry->name()) ?>" class="span-8" id="winning-entry" alt="New <?= $name ?> by <?= $winning_entry->designer()->_html->user_name ?> for <?= $project->owner()->_html->user_name ?>" />
      <? if ( !is_null($project->owner_url )): ?>
        </a>
      <? endif ?>

      <div class="span-8 align-right append-bottom">
        Winning <?= $name ?> design by <a href="<?= site_url('freelancer-profile/'.$winning_entry->designer()->_uri->user_name) ?>" class="bold"><?= $winning_entry->designer()->_html->user_name ?></a>
      </div>
      <? if ( !is_null($project->owner_url )): ?>
        <div class="span-8 align-center header-lg append-bottom">
          <a href="<?= $project->owner_url?>"><?= (is_null($project->owner_url_title) ? $project->owner_url : $project->owner_url_title)?></a>
        </div>
      <? endif ?>
      <img src="<?= site_url('application/images/100percent-satisfaction-guarantee-ribbon.png') ?>" alt="100% satisfaction guaranteed in HiretheWorld's <?= $project->projectType()->_html->name ?> Design Contests" />
    </div>
    <div class="span-15 prepend-1 last">
      <div class="append-bottom" id="stats">
        <?= $project->owner()->_html->user_name ?> ran a successful contest for only <span>$<?= $project->combinedPrizeAmounts() ?></span>
        and received <span><?= $project->numberOfEntries(null, array('dt_entries.deleted' => 0)) ?> custom <?= $name ?> designs</span> from <span><?= $project->designersCount() ?> designers</span>
        in <span><?= $project->length ?> days</span>!
      </div>
      <div class="append-bottom" id="blurp">
        You, too, can get your <b>perfect <?= $name ?></b>! Set a budget, tell us what you want, and relax as you
        <? if( $page == 'entries' ): ?>
          watch <b>hundreds of <?= $name ?> design concepts</b> roll in.
        <? else: ?>
          <a href="<?= site_url('designtourney/project/'.url_title($project->name).'/entries/'.$project->id) ?>">watch <b>hundreds of <?= $name ?> design concepts</b> roll in</a>.
        <? endif ?>
        Entries arrive within hours, and our <b>money-back guarantee</b> ensures there is no risk.
      </div>
      <div class="align-center">
        <a href="<?= site_url('designtourney/projects/new') ?>" class="action large">Get Your Perfect <?= $button_label ?> Now</a>
        <br/>
        <? if( ($name == 'stationery') or (substr($name,-1,1) == 's') ): ?>
          <? $name_plural = $name; ?>
        <? else: ?>
          <? $name_plural = $name.'s'; ?>
        <? endif ?>
        <? if( $name == 'package graphics' ): ?>
          <a href="<?= site_url('packaging-design') ?>">see more <?= $name_plural ?> designed for happy customers</a>
        <? elseif( $name == 'web page'): ?>
          <a href="<?= site_url('website-design') ?>">see more <?= $name_plural ?> designed for happy customers</a>
        <? elseif( $name == 'button &amp; icon'): ?>
          <a href="<?= site_url('icons-buttons-design') ?>">see more <?= $name_plural ?> designed for happy customers</a>
        <? elseif( $name != 'banner ad' || $name != 'clothing' || $name != 'twitter background'): ?>
          <a href="<?= site_url(url_title($name . "-design")) ?>">see more <?= $name_plural ?> designed for happy customers</a>
        <? else: ?>
          <a href="<?= site_url('graphic-design') ?>">see more <?= $name_plural ?> designed for happy customers</a>
        <? endif ?>
      </div>
    </div>
  </div>
  <hr/>
<? endif ?>

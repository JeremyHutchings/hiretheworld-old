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
  <div id="mkt_banner" class="span-24 frame border append-bottom">
    <? $name = strtolower($project->projectType()->_html->name) ?>

    <div id="winner" class="span-8 prepend-top last">
      <? if ( !is_null($project->owner_url )): ?>
        <a href="<?= $project->owner_url ?>">
      <? endif ?>
      <img src="<?= get_link($this->config->item('container_bucket'), $project->thumbsBucket().'/'.$winning_entry->name()) ?>" id="winning-entry" alt="New <?= $name ?> by <?= $winning_entry->designer()->_html->user_name ?> for <?= $project->owner()->_html->user_name ?>" width="300" height="300" />
      <? if ( !is_null($project->owner_url )): ?>
        </a>
      <? endif ?>
      <p class="align-center">
        Winning <?= $name ?> design by <a href="<?= site_url('profile/'.$winning_entry->designer()->_uri->user_name) ?>" class="action small narrow"><?= $winning_entry->designer()->_html->user_name ?></a>
      </p>
    </div>
    <div class="span-14 prepend-half last blurb">
      <h2>
          Are you using the World's BEST <?= $project->projectType()->_html->name ?> Design Process?
      </h2>
      <p>
        <?= $project->owner()->_html->user_name ?> ran a successful <strong><?= $project->projectType()->_html->name ?> design contest</strong> for only <strong>$<?= $project->combinedPrizeAmounts() ?></strong>
        and received <strong><?= $project->numberOfEntries(null, array('dt_entries.deleted' => 0)) ?> custom <?= $name ?> designs</strong> from <strong><?= $project->designersCount() ?> designers</strong>
        in <strong><?= $project->length ?> days</strong>!
      </p>
      <p>
        You too can get your perfect logo! Set a budget, tell us what you want, and relax as you watch hundreds of logo design concepts roll in. Entries arrive within hours, and our money-back guarantee ensures there is no risk. <a href="<?= site_url('designtourney/project/'.url_title($project->name).'/entries/'.$project->id) ?>">Learn more.</a>
      </p>
    </div>

      <div class="span-14 prepend-top append-bottom prepend-1 align-center">
        <a href="<?= site_url('designtourney/projects/new') ?>" class="action large">Start a <?= $button_label ?> Design Contest</a>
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

<div class="span-24 prepend-top frame border how-it-works">
  <h2>How Design Contests Work</h2>
  <ul class="center">
    <a href="#"><li><img alt="list" src="<?= site_url('application/images/homepage-icons_18.png')?>" >Tell your Design <br /> Community what you need</li></a>
    <a href="#"><li><img alt="world" src="<?= site_url('application/images/howitworks-contests-icons_06.png')?>" >Receive Designs <br /> From Around the World</li></a>
    <a href="#"><li><img alt="speech bubble" src="<?= site_url('application/images/closed-contests_11.png')?>" >Give Feedback To Guide <br /> Designers Towards Your Goal</li></a>
    <a href="#"><li class="last"><img alt="ribbon" src="<?= site_url('application/images/howitworks-contests-icons_03.png')?>" >Choose Your <br /> Favourite</li></a>
  </ul>
  <a href="#" id="learn-more" class="align-right">Learn more</a>
  </div>

<? endif ?>

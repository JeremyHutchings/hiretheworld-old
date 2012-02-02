<? if( $mktBanner ): ?>
  <?
    $projectTypeName = $project->projectType()->name;
    $button_label = $project->projectType()->_html->name;
    if($button_label=='Package Graphics')
      $button_label='Packaging';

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
        and received <strong><?= $project->numberOfEntries(null, array('dt_entries.deleted' => 0)) ?> custom <?= ($name=='custom' ? '' : $name) ?> designs</strong> from <strong><?= $project->designersCount() ?> designers</strong>
        in <strong><?= $project->length ?> days</strong>!
      </p>
      <p>
        You too can get your perfect <?= strtolower($project->projectType()->_html->name) . ' ' .($name=='custom' ? 'design' : '') ?>! Set a budget, tell us what you want, and relax as you watch hundreds of <?= strtolower($project->projectType()->_html->name) ?> design concepts roll in. Entries arrive within hours, and our money-back guarantee ensures there is no risk. <a href="<?= site_url('how-it-works/contests-employers') ?>">Learn more.</a>
      </p>
    </div>

      <div class="span-14 prepend-top append-bottom prepend-1 align-center">
        <a href="<?= site_url('designtourney/projects/new') . '?pti=' . $project->projectType()->id . '&amp;step=2' ?>" class="action large">Start a <?= $button_label ?> Design Contest</a>
        <br/>
        <? if( ($name == 'stationery') or (substr($name,-1,1) == 's') ): ?>
          <? $name_plural = $name; ?>
        <? elseif($name == 'custom'): ?>
          <? $name_plural = $name.' designs'; ?>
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

<? endif ?>

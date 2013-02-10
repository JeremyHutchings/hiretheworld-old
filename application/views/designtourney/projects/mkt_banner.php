<? if( $mktBanner ): ?>
  <?
    $projectTypeName = $project->projectType()->name;
    $button_label = $project->projectType()->_html->name;

  ?>
  <? $winning_entry = $project->winners(1)->entry() ?>
  <div class="row">
    <div id="mkt_banner" class="span frame border append-bottom">
      <? $name = strtolower($project->projectType()->_html->name) ?>

      <div id="winner" class="span4 prepend-top last">
        <? if ( !is_null($project->owner_url )): ?>
          <a href="<?= $project->owner_url ?>">
        <? endif ?>
        <img src="<?= $winning_entry->file()->thumb() ?>" id="winning-entry" alt="New <?= $name ?> by <?= $winning_entry->designer()->_html->user_name ?> for <?= $project->owner()->_html->user_name ?>" width="300" height="300" />
        <? if ( !is_null($project->owner_url )): ?>
          </a>
        <? endif ?>
        <p class="align-center">
          Winning <?= $name ?> design by <a href="<?= profileLink($winning_entry->designer()) ?>" class="action small narrow"><?= $winning_entry->designer()->_html->user_name ?></a>
        </p>
      </div>
      <div class="span7 blurb">
        <h2>
          <?= $project->owner()->_html->displayName(false) ?> ran a successful <strong><?= $project->projectType()->_html->name ?> design contest</strong> for only <strong>$<?= $project->combinedPrizeAmounts() + $project->adminFee() ?></strong> &amp; received <strong><?= $project->numberOfEntries(null, array('dt_entries.deleted' => 0)) ?> custom <?= ($name=='custom' ? '' : $name) ?> designs</strong> from <strong><?= $project->designersCount() ?> designers</strong>
          in only <strong><?= $project->length ?> days</strong>.
        </h2>
        <p>
            <strong>Are you using the World's BEST <?= $project->projectType()->_html->name ?> Design Process?</strong>
        </p>
        <p>
          You can get your perfect <?= strtolower($project->projectType()->_html->name).($name=='custom' ? ' design' : '') ?> too: Set a budget, tell us what you want, and relax as you watch hundreds of <?= strtolower($project->projectType()->_html->name) ?> design concepts roll in. Entries arrive within hours, and our money-back guarantee ensures there is no risk. <a href="<?= site_url('how-it-works/contests-employers') ?>">Learn more.</a>
        </p>
      </div>

      <div class="span7 offset4 space-above align-center">
        <a href="<?= site_url('start-a-design-contest/'.$project->projectType()->url_name) ?>" class="btn btn-primary btn-xlarge">Start a <?= $button_label ?> Design Contest</a>
        <br/>
        <? if($name == 'custom'): ?>
          <? $name_plural = $name.' designs'; ?>
        <? else: ?>
          <? $name_plural = $name.'s'; ?>
        <? endif ?>
        <? if( $name == 'packaging' ): ?>
          <a href="<?= site_url('packaging-design') ?>">see more <?= $name_plural ?> designed for happy customers</a>
        <? elseif( $name == 'web page'): ?>
          <a href="<?= site_url('website-design') ?>">see more <?= $name_plural ?> designed for happy customers</a>
        <? elseif( $name == 'button &amp; icon'): ?>
          <a href="<?= site_url('icons-buttons-design') ?>">see more <?= $name_plural ?> designed for happy customers</a>
        <? else: ?>
          <a href="<?= site_url('graphic-design/examples/all') ?>">see more <?= $name_plural ?> designed for happy customers</a>
        <? endif ?>
      </div>
    </div>
  </div>
  <div class="row">
    <div class="space-above">
      &nbsp;
    </div>
  </div>
<? endif ?>

<div id="header-yellow">
  <div class="container">
      <h1>
        Featured Design Contests
      </h1>
  </div>
</div>
<div class="content">
  <div class="container append-bottom">
    <p class="span-24 prepend-top login-msg">
    <a href="<?= site_url('browse/Design-Contests~(DESIGN)') ?>">View all contests</a>
      or
      <a href="<?= site_url('designtourney/projects/new') ?>">start your own contest now!</a>
    </p>
    <? foreach ( $projects as $project ): ?>
      <? $project = $projectObject->load($project); ?>
      <? $entries = $project->entries(null,null,array('deleted'=>'0', 'rating >'=>'-1')); ?>
      <?
        if ( count($entries) > 0 )
        {
          $top_entry = $entryObject->load(array_shift($entries));
          $max_rand = min(10, count($entries));
          $rand_entries = array_rand($entries, $max_rand);
        }
      ?>
      <div class="span-24 append-bottom featured">
        <div class="prepend-1 span-13 last">
          <a href="<?= HTW.'designtourney/project/'.url_title($project->name).'/entries/'.$project->id; ?>"><?= $project->_html->name; ?></a>
        </div>
        <div class="span-12">
          <div class="prepend-1 span-11 last">
            <?= $project->_html->public_description; ?>
          </div>
          <div class="prepend-1 prepend-top span-11 last">
            <div class="span-5">
              Type:
              <strong>
                <?= $project->projectType()->_html->name; ?>
                <?= ( $project->projectType()->_html->name == 'Small Website' or $project->projectType()->_html->name == 'Large Website' ) ? '('.$project->number_of_pages.' pages)' : ''; ?>
              </strong>
            </div>
            <div class="span-3">
              Prize:
              <strong>
                <?= money($project->combinedPrizeAmounts()); ?>
              </strong>
            </div>
            <div class="span-3 last">
              Entries:
              <strong>
                <?= $project->numberOfEntries(); ?>
              </strong>
            </div>
            <div class="span-11 last">
              Status:
              <strong <?= $project->remainingTime() ? 'class="open"' : '' ?>>
                <?= $project->remainingTime() ? 'Open! '.$project->remainingTime().' remaining!' : 'Closed'; ?>
              </strong>
            </div>
          </div>
        </div>
        <div class="span-12 last">
          <div class="top">
            <img src="<?= get_link( $container_bucket, $project->thumbsBucket().'/'.$top_entry->name() ); ?>" class="top-img" />
            <? if ( $top_entry->isWinner() ): ?>
              <img src="<?= HTW.'application/images/contest-winner-ribbon.png' ?>" class="ribbon" />
            <? endif; ?>
          </div>
          <div class="randoms">
            <? foreach ( $rand_entries as $entry ): ?>
              <? $entry = $entryObject->load( $entries[$entry] ); ?>
              <img src="<?= get_link( $container_bucket, $entry->project()->thumbsBucket('small').'/'.$entry->name()); ?>" />
            <? endforeach; ?>
          </div>
        </div>
      </div>
    <? endforeach; ?>
  </div>
</div>
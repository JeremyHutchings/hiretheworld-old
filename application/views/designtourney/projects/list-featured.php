
<div id="header-yellow">
  <div class="container">
      <h1>Featured Design Contests</h1>
  </div>
</div>

<div class="content">
  <div class="container">
    <p class="span-23 last prepend-top" id="please-login">
      <a href="<?= HTW.'users/login' ?>">Login</a> to view all <?= $project->numberOfPaidProjects() ?> contests or <a href="<?= HTW.'users/register/?register_action=start-a-contest' ?>">start your own contest now!</a>
    </p>
    <? foreach($projects as $project): $project = $projectObject->load($project) ?>
      <div class="span-23 featured last append-bottom">
        <?
          $remaining_time = ''; 
          if( $date = diff($project->end_date()) )
          {
            if($date->days > 0 and $date->hours > 0)
              $remaining_time = $date->days.' days '.$date->hours.' hours';
            elseif($date->days > 0)
              $remaining_time = $date->days.' days';
            elseif($date->hours > 0)
              $remaining_time = $date->hours.' hours';
            elseif($date->minutes > 0)
              $remaining_time = $date->minutes.' minutes';
          }

          $entries = $project->Entries(NULL, NULL);
          if(count($entries) > 0)
          {
            $top_entry = $entryObject->load(array_shift($entries));
            $max_rand = min(10, count($entries));
            $rand_entries = array_rand($entries, $max_rand);
          }
        ?>
        <div class="span-11">
          <strong class="header-xlg"><a href="<?= HTW.'designtourney/project/'.url_title($project->name).'/entries/'.$project->id ?>"><?= $project->name ?></a></strong>
          <p><?= $project->public_description ?></p>
          <span class="span-5">Type:
            <strong>
            <?= $project->projectType()->name ?>
            <? if( $project->projectType()->name == 'Small Website' or $project->projectType()->name == 'Large Website' ): ?>
              (<?= $project->number_of_pages ?> pages)
            <? endif ?>
            </strong>
          </span>
          <span class="span-3">Prize: <strong>$<?= number_format($project->combinedPrizeAmounts(),2) ?></strong></span>
          <span class="span-3 last">Entries: <strong><?= $project->numberOfEntries() ?></strong></span>
          <span class="span-10 last">Status: 
            <? if($project->status('Open')): ?>
              <strong class="contest-open">Open! <?= $remaining_time ?> remaining</strong>
            <? else: ?>
              <strong>Closed</strong>
            <? endif ?>
          </span>
        </div>
      <? if(count($entries) > 0): ?>
        <div>
          <div class="featured-image">
            <img src="<?= get_link($this->config->item('container_bucket'),$project->thumbsBucket().'/'.$top_entry->name()) ?>" class="featured-image" alt="#<?= $top_entry->number() ?>" />
            <? if($top_entry->isWinner()): ?><span class="ribbon"><img src="<?= HTW.'system/application/images/contest-winner-ribbon.png' ?>" /></span><? endif ?>
            <div class="tooltip">
              <img src="<?= get_link($this->config->item('container_bucket'),$project->thumbsBucket().'/'.$top_entry->name()) ?>" />
              <div class="text-left font-white"><?=$top_entry->description ?></div>
            </div>
          </div>

          <ul>
            <? foreach($rand_entries as $entry): ?>
              <? $entry = $entryObject->load($entries[$entry]);
                 $bucket = $entry->project()->thumbsBucket();
                 $container = $this->config->item('container_bucket');
                 $rel = get_link($container,$bucket.'/'.$entry->name());
                 $rel_small = get_link($container,$entry->project()->thumbsBucket('small').'/'.$entry->name());
              ?>
              <li class="random-image"><img class="image_preview" src="<?= $rel_small ?>" alt="#<?= $entry->number ?>" height="48" />
                  <div class="tooltip"> <img src="<?= $rel ?>" alt="#<?= $entry->number ?>" />
                    <div class="text-left font-white"><?=$entry->description ?></div>
              </li>
            <? endforeach ?>
          </ul>
        </div>
      <? endif ?>
      </div>
    <? endforeach ?>
</div>
</div>

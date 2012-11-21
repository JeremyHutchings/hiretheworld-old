<div id="report" class="span-24">
  <div class="span-24 prepend-top">
    <? if($selected == 'selected' ): ?>
      <p>These contests have been selected fo use in marketing. You can change their niche, select the thumbnail to use when displaying them on the front page or remove them from the list of marketing contests.</p>
    <? elseif($selected == 'rejected' ): ?>
      <p>These contests were marked as not suitable for use in marketing.</p>
    <? elseif($selected == 'waiting' ): ?>
      <p>These contests haven't been reviewed for their suitability for use in marketing yet. Go through them and choose yes or no for each one and choose a niche that the contest falls into.</p>
    <? endif ?>
  </div>
    <div class="pagination right append-top prepend-bottom"><?= $this->pagination->create_links(); ?></div>
    <table>
      <thead>
        <tr>
          <th class="first span-2">Select</th>
          <th class="span-6">Top Entries</th>
          <th class="span-4">Contest</th>
          <th class="span-3">Download Images</th>
        </tr>
      </thead>
      <tbody>
      <? foreach( $projects as $project ): $project = $projectObject->load($project) ?>
        <tr>
          <td class="first">
            <?= form_checkbox('project-'.$project->id, '','','class="dlcheckbox"') ?>
          </td>
          <td>
            <div class="span-10">
              <? $entries = $projectObject->getUniqueEntries(); ?>
              <? if(count($entries)<4): ?>
                <? $filter = array() ?>
                <? foreach ($entries as $value): ?>
                  <? array_push($filter, $value->id) ?>
                <? endforeach ?>
                <? $entries = array_merge($entries, $project->getMoreEntries($filter, 4-count($entries))) ?>
              <? endif ?>
              <? foreach ($entries as $key => $value): ?>
              <? $entry = $entryObject->load($value);
                  if($value->is_winner)
                  {
                    $place='winner';
                    $winner = $value->user_name;
                  }
                  else
                    $place='runner-up';
              ?>
              <? $container = $this->config->item('container_bucket'); ?>
              <? $image = $entry->file()->thumb(); ?>
              <div id="thumbnail" class="thumb">
                <a class="image_preview" href="<?= $entry->file()->link() ?>">
                  <img src="<?= $image ?>" alt="#<?= $key ?>"/>
                  <div class="<?= $place ?>">
                    <? if($place=='winner'): ?>
                      <img src="<?= site_url('mkt/images/how-it-works').'first-place-ribbon.png' ?>" alt=""/>
                    <? else: ?>
                      <img src="<?= site_url('mkt/images/how-it-works').'runner-up-ribbon.png' ?>" alt=""/>
                    <? endif ?>
                  </div>
                </a>
                <div class="image-tip hidden">
                  <img src="<?= $image ?>" alt="#<?= $entry->number ?>" />
                </div>
              </div>
              <? endforeach ?>
              <form id="imagelist" class="project-<?= $project->id ?>" method="POST" action="<?= site_url('admin/imagezip/'.$project->id) ?>" >
                  <?= form_hidden('entries-'.$project->id, json_encode($entries)) ?>
              </form>
              <br/>
              <? $leftquestions = $project->briefQuestions(0); ?>
              <? foreach( $leftquestions as $question ): ?>
                <? if( $project->getAnswer($question->id ) != null): ?>
                  <p><?= $project->_html->getAnswer($question->id) ?></p>
                <? endif?>
              <? endforeach?>
            </div>
          </td>
          <td>
            <a href="<?= createProjectURL($projectObject->id) ?>" title="View Contest"><?= $project->_html->name ?></a><br />ID: <?= $project->_html->id ?><br />
            Type: <?= $project->projectType()->_html->name ?><br />Prize: <?= money($project->combinedPrizeAmounts()) ?><br />Entries: <?= $project->numberOfEntries() ?>
          </td>
          <td>

            <a href="#" id="project-<?= $project->id ?>" class="download-images action multi-click small append-bottom" >Download Images</a>
            <a href="<?= site_url('admin/downloadAllImages/'.$project->id) ?>" id="all" class="download-all-images action multi-click small" >Download All From Contest</a>
          </td>
        </tr>
      <? endforeach ?>
      </tbody>
    </table>
    <form id="all-items" method="POST" action="<?= site_url('admin/imagezip/all') ?>" >
      <?= form_hidden('all', '0') ?>
    </form>
    <div class="pagination right append-top prepend-bottom"><?= $this->pagination->create_links(); ?></div>
  </div>
</div>

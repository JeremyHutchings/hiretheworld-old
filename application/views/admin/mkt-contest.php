<div id="report" class="span-24">
  <div class="span-24">
    <? if($selected == 'selected' ): ?>
      <p>These contests have been selected fo use in marketing. You can change their niche, select the thumbnail to use when displaying them on the front page or remove them from the list of marketing contests.</p>
    <? elseif($selected == 'rejected' ): ?>
      <p>These contests were marked as not suitable for use in marketing.</p>
    <? elseif($selected == 'waiting' ): ?>
      <p>These contests haven't been reviewed for their suitability for use in marketing yet. Go through them and choose yes or no for each one and choose a niche that the contest falls into.</p>
    <? endif ?>
  </div>
    <div class="pagination right"><?= $this->pagination->create_links(); ?></div>
    <table>
      <thead>
        <tr>
          <th class="first span-6">Top Entries</th>
          <th class="span-4">Contest</th>
          <th class="span-2">Niche</th>
          <th class="span-3">Flag for Marketing?</th>
        </tr>
      </thead>
      <tbody>
      <? foreach( $projects as $project ): $project = $projectObject->load($project) ?>
        <tr>
          <td class="first">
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
                <a class="image_preview" href="<?= createProjectURL($projectObject->id) ?>">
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
            <a href="<?= createProjectURL($projectObject->id) ?>" title="View Contest"><?= $project->_html->name ?></a> ID: <?= $project->_html->id ?><br />
            Type: <?= $project->projectType()->_html->name ?><br />Prize: <?= money($project->combinedPrizeAmounts()) ?><br />Entries: <?= $project->numberOfEntries() ?>
          </td>
          <td>
            <?= form_open('admin/updateContestNiches', array('class' => 'niche-form')) ?>
            <?= form_hidden('contest-id', $project->id) ?>
            <?= form_multiselect('niches[]',$niches, $project->getNiches(), 'class="niche-list" style="margin-top: 20px;"') ?>
            <?= form_close() ?>
          </td>
          <td>
            <?= form_open('admin/updateMktMaterial', array('class' => 'flag-mkt-form')) ?>
            <?= form_checkbox(array('name' => 'first-page', 'value' => true, 'checked' => $project->onFirstPage(), 'id' => 'first-page[]')) ?>
            <?= form_label('First Page', 'first-page[]') ?>
            <?= form_hidden('contest-id', $project->id) ?>
            <?= form_hidden('url', $url.'/'.$nicheFilter) ?>
            <? if($selected == 'waiting'): ?>
              <?= form_submit('Yes', 'Yes') ?>
              <?= form_submit('No', 'No') ?>
            <? elseif($selected == 'rejected'): ?>
              <?= form_submit('Yes', 'Yes') ?>
            <? else: ?>
              <?= form_submit('Update', 'Update') ?>
              <?= form_submit('Remove', 'Remove') ?>
            <? endif ?>
            <?= form_close() ?>
            </form>
            <? if($selected == 'selected'): ?>
              <?= form_open('admin/create_contest_thumb') ?>
              <?= form_hidden('contest_id', $project->id) ?>
              <? if($thumbs[$project->id]): ?>
                <?= form_submit('Create_Thumb', 'Update Thumb') ?>
              <? else: ?>
                <?= form_submit('Create_Thumb', 'Create Thumb') ?>
              <? endif ?>
              <?= form_close() ?>
            <? endif ?>
           </td>
        </tr>
      <? endforeach ?>
      </tbody>
    </table>
    <div class="pagination right append-top prepend-bottom"><?= $this->pagination->create_links(); ?></div>
  </div>
</div>

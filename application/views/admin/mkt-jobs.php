<div id="report" class="span-24">
  <div class="span-24 prepend-top">
    <? if($selected == 'selected' ): ?>
      <p>These projects have been selected fo use in marketing. You can change their niche or remove them from the list of marketing contests.</p>
    <? elseif($selected == 'rejected' ): ?>
      <p>These projects were marked as not suitable for use in marketing.</p>
    <? elseif($selected == 'waiting' ): ?>
      <p>These projects haven't been reviewed for their suitability for use in marketing yet. Go through them and choose yes or no for each one and choose a niche that the contest falls into.</p>
    <? endif ?>
  </div>
  <table>
    <thead>
      <tr>
        <th class="first span-1" rowspan=2><a href="#" class="sort" id="id">Id</a></th>
        <th class="span-5" rowspan=2><a href="#" class="sort" id="title">Job</a></th>
        <th class="span-1" rowspan=2><a href="#" class="sort" id="type">Status</a></th>
        <th class="span-4" rowspan=2>Posted By</th>
        <th class="span-1" rowspan=2>Candidates</th>
        <th class="span-1" rowspan=2>Niche</th>
        <th class="span-2" rowspan=2>Flag for Marketing?</th>
      </tr>
    </thead>
    <tbody>
    <? $jobTotal= count($jobs) ?>
    <? for($i=0; $i<$jobTotal; $i++): $job = $jobObject->load($jobs[$i]) ?>
      <? 
        if(!empty($jobs[$i]->user_name))
        {
          $candidates = array($jobs[$i]->user_name.'|'.$jobs[$i]->total_earned => $jobs[$i]->user_name.' - $'.$jobs[$i]->total_earned);
          $skip =$i;
          while($skip+1<$jobTotal && $jobs[$skip+1]->id == $job->id){
           $candidates[$jobs[$skip+1]->user_name.'|'.$jobs[$skip+1]->total_earned] = $jobs[$skip+1]->user_name.' - $'.$jobs[$skip+1]->total_earned;
            $skip++;
          }
          $i=$skip; 
        }?>
      <tr>
        <td class="first">
          <a href="<?= site_url('/freelance/jobs/'.$job->id) ?>" title="View Job"><?= $job->_html->id ?></a>
        </td>
        <td>
          <a href="<?= site_url('/freelance/jobs/'.$job->id) ?>" title="View Job"><?= $job->_html->title ?></a><br />
          Category: <?= $job->subcategory()->category()->_html->name ?> &raquo; <?= $job->subcategory()->_html->name ?><br />
        </td>
        <td>
          <?= $job->status() ?><br />
          <?= $job->type() ?><br />
          <nobr>( <?=money($job->budget) ?> )</nobr>
        </td>
        <td>
          <a href="<?= site_url('admin/loginAs/'.$job->owner_id.'/') ?>" target="_blank" title="Login as User">
            <?= $job->owner()->_html->user_name ?>
          </a><br />
          <?= $job->owner()->_html->first_name.' '.$job->owner()->_html->last_name ?><br />
          <?= $job->owner()->_html->email_address ?><br />
          <?= $job->owner()->address()->phone_number ?><br />
        </td>
        <td>
          <?= form_open('admin/updateMktMaterial/') ?>
          <? if(!empty($jobs[$i]->user_name)): ?>
            <?= form_dropdown('candidates',$candidates) ?>
          <? else: ?>
            No applicants available.
          <? endif ?>
        </td>
        <td>
            <?= form_multiselect('niches[]',$niches, $job->getNiches()) ?>
          </td>
          <td>
            <?= form_hidden('job-id', $job->id) ?>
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
           </td>
      </tr>
    <? endfor ?>
    </tbody>
  </table>
</div>

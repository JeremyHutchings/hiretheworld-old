<div id="browse-results">
  <? // DYNAMIC FILTERS ?>
    <div id="filter" class="portalBlock span-6">
      <form id="filter-form" method="post" action="<?= site_url('users/browse/(NULL)/(NULL)/1/true/') ?>">
        <?= form_hidden('page_number',$page_number) ?>
        <?= form_hidden('last-page-number',$pagination->last_page_number()) ?>
        <?= form_hidden('search',$filter_parameters['search']) ?>
        <div class="portalHeaderEdit span-6">
          <h3>&nbsp;Filters</h3>
        </div>
        <? $this->load->view('users/browse-provider-filters') ?>
      </form>
    </div>
  <? // RESULT LIST ?>
  <div class="span-18 last pull-border">
    <? if($pagination->total_rows > 1): ?>

      <?
        // manually create the dropdown list here because we want to exclude users who have withdrawn
        $filteredJobs = array();
        foreach ($openJobs as $k => $v)
        {
          if ( !isset($openRestrictedJobs[$k]) )
          {
            $filteredJobs[$k] = $v;
          }
          elseif ( !in_array($user->id, $openRestrictedJobs[$k]) )
          {
            if ( !isset($openRestrictedJobs[$k]) )
            {
              $filteredJobs[$k] = $v;
            }
            elseif ( !in_array($user->id, $openRestrictedJobs[$k]) )
            {
              $filteredJobs[$k] = $v;
            }
          }
        }
      ?>
      <? if(count($filteredJobs) > 1): ?>
      <div class="span-17 box container" id="jobSelector">
        <h3 class="span-17">Invite to Existing Project</h3>
        <hr class="dark" />
        <?= form_label('Selected Project', 'job_id', array('class'=>'prepend-top span-4')) ?>
        <?= form_dropdown('job_id', $filteredJobs, '', 'class="prepend-top span-8"') ?>
      </div>
      <div class="span-17 box hidden container" id="invite-box">
        <h3 class="span-17">Invite <?= $displayName ?> to work</h3>
        <hr class="dark" />
        <div class="span-14 prepend-top">
          <?= form_hidden('candidate_id',$user->id) ?>
          <div>
            <?= form_label('Message (Optional)', 'invite_msg', array('class'=>'span-4')) ?>
            <?= form_textarea('invite_msg','','class = "span-8 append"') ?>
          </div>

          <div class = "span-4 prepend-top align-center right">
            <div class = "span-3">
              <a href = "#" class = "action multi-click send-invitation">Invite</a>
            </div>
          </div>
        </div>
        <div class = "prepend-3 span-7 hidden red" id = "disabled-tooltip">You can only invite contractors once the project is approved.</div>
      </div>
      <? endif ?>

    <div class="span-18 align-right last pagination append-bottom">
      <div class="right">
        <?= $pagination->create_links() ?>
      </div>
    </div>
    <? endif ?>
    <? $this->load->view('users/browse-provider-result') ?>
    <div class="span-18 align-right last pagination">
      <div class="right">
        <?= $pagination->create_links() ?>
      </div>
    </div>
  </div>
</div>

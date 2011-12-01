<div id="dashboard" class="container prepend-top">
  <div class="span-5">
    <? $this->load->view('includes/sidebar', $sidebar); ?>
  </div>
  <div class="span-19 contests last align-center">
    <div class="span-19 contests last">
      <div class="span-19 frame grey align-center last">
        <hr class="space" />
        <div class="text-padding">
          <h4 class="prepend-top">Thanks for verifying your email address!<br/> You are now ready to start your career at HiretheWorld!</h4>
          <? $s = ''; ?>
          <? if( count($applications) > 1 ) $s = 's'; ?>
          Your have <?= count($applications) ?> draft application<?= $s ?> for:<br/>
          <ul>
          <? foreach( $applications as $application): $application = $applicationObject->read($application->id) ?>
            <li><a href="<?= site_url('freelance/applications/create/').$application->job_id ?>"><?= $application->job()->title ?></a></li>
          <? endforeach ?>
          </ul>
          <h4>Would you like to submit your job application<?= $s ?> now?</h4>
        </div>
        <a class="action" href="<?= site_url('freelance/applications/releaseDrafts') ?>" title="Continue to the dashboard">Yes! Send <?= ($s)?'them to employers':'it to the employer' ?>!</a>
        <a class="action link" href="<?= site_url('freelance/applications/keepDrafts') ?>" title="Continue to the dashboard">No. I want to keep <?= ($s)?'them as drafts':'it as a draft' ?>.</a>
        <hr class="space" />
      </div>
    </div>
  </div>
</div>
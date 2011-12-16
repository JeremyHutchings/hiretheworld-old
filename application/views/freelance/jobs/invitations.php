<div id="content" class="container">
  <? $this->load->view('jobs/header') ?>

  <div class="white-background span-22 last">
    <? if (empty( $candidates )): ?>
    <div class="box span-23 candidate append-bottom">
      There are currently no invitations for this job
    </div>
    <? endif; ?>

    <? foreach( $candidates as $candidate ): ?>
    <?
      $application->load($candidate);
      $candidate = $application->provider();
    ?>

    <div class = "span-24 last bg-dark-grey candidate-header append-bottom">
      <div class="span-2 last align-center" id = "avatar-container">
        <a href="<?= site_url('profile/'.$candidate->_uri->user_name.'/') ?>" class="font-blue">
          <img width = "60px" src="<?= $candidate->avatar() ?>" />
        </a>
        <? $badge = $candidate->htwApproved(); ?>
        <? if ($badge): ?>
          <div class="approval_badge_container">
            <img src="<?= $badge->url(); ?>" class="approval_badge">
            <div class="approval_badge_tooltip"><?= $badge->_html->description ?></div>
          </div>
        <? endif ?>
      </div>

      <div class="span-22 last">
        <div class = "span-19 header-lg last">
          <a href="<?= site_url('profile/'.$candidate->user_name) ?>" title="view candidate"><strong><?= $candidate->_html->displayName(false) ?></strong></a>,
          <?= $candidate->_html->title ?>
        </div>

        <div class = "span-19 last">
          <div class="span-1 last">
            <? $country = $candidate->address()->country() ?>
            <img src="<?= site_url('application/images/flags/'.$country->_uri->flag()) ?>" alt="flag of <?= $country->_html->name ?>" title="<?= $country->_html->name ?>" />
          </div>
          <div class="span-3 header-sm"><?= $country->_html->name ?></div>

          <? if( $page == 'invited' ): ?>
            <? if( $application->is('invited') or $application->is('withdrawn') ): ?>
            <span class = "icon-invitation">Your Invitation Has Been Sent</span>
            <? // @todo: invitation is declined ?>

            <? else: ?>
            <div class = "span-6 last icon-invitation-applied">
              <? if( $application->is('hired') ): ?>
                <?= $candidate->_html->displayName(false) . ' Is Hired. ' ?>
              <? elseif( $application->is('pending') ): ?>
                 Job Offer Sent.
              <? elseif( $application->is('applied') ): ?>
                <?= $candidate->_html->displayName(false) . ' Has Applied. ' ?>
                <a href = "<?= site_url('freelance/jobs/applicants/'.$job->id).'#'.$job->title.$application->id ?>" >View Application</a>
              <? endif ?>
            </div>
            <? endif ?>
          <? endif ?>
          </div>

      <? if( $application->is('rejected') ): ?>
        <a href="<?= site_url('freelance/applications/restore/'.$application->id) ?>" class="action align-right">Restore</a>
      <? endif ?>
      </div>
    </div>
  <? endforeach ?>

  </div>
</div>

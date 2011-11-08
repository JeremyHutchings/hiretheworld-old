<div id="content" class="container">
  <? $this->load->view('jobs/header') ?>

  <div class="white-background span-22 last">
    <? if (empty( $candidates )): ?>
    <div class="box span-23 candidate append-bottom">
      There are currently no candidates in this section.
    </div>
    <? endif; ?>
    <? foreach( $candidates as $candidate ): ?>
    <?
      $application->load($candidate);
      $candidate = $application->provider();
    ?>

    <div class="span-24 candidate append-bottom" id = "candidate">
      <div id = "candidate-header" class = "span-24 last grey-background">
        <div class="span-3 last container align-center" id = "avatar-container">
          <a href="<?= site_url('profile/'.$candidate->_uri->user_name.'/') ?>" class="font-blue">
            <img width = "60px" src="<?= $candidate->avatar() ?>" />
          </a>
          <? $badge = $candidate->htwApproved(); ?>
          <? if ($badge): ?>
            <div class="approval_badge_container">
              <img src="<?= $badge->url(); ?>" class="approval_badge">
            </div>
          <? endif ?>
        </div>
        <div class="span-22 last container" id = "title-container">
          <div class="span-10 last" id = "user-title">
            <div class = "span-10 header-lg last">
              <? if( !$application->is('hired') ):  ?>
                <a href="<?= site_url('profile/'.$candidate->user_name) ?>" title="view candidate"><strong><?= $candidate->_html->displayName(false) ?></strong></a>,
              <? else: ?>
                <a href="<?= site_url('profile/'.$candidate->user_name) ?>" title="view candidate"><strong><?= $candidate->_html->displayName(false) ?></strong></a>,
              <? endif ?>

              <?= $candidate->_html->title ?>
            </div>
            <div class = "span-18">
              <div class="span-1 last"><img src="<?= site_url('application/images/flags/'.$candidate->address()->country()->_uri->flag()) ?>" alt="flag of <?= $candidate->address()->country()->_html->name ?>" title="<?= $candidate->address()->country()->_html->name ?>" /></div>
                <div class="span-3 header-sm"><?= $candidate->address()->country()->_html->name ?></div>
              <? if($page == 'invited'): ?>
                <? if( $application->is('invited') or $application->is('withdrawn') ): ?>
                <div class = "span-6 last icon-invitation">Your Invitation Has Been Sent
                </div>
                <? // @todo: invitation is declined ?>

                <? else: ?>
                <div class = "span-6 last icon-invitation-applied">
                  <? if ($application->is('hired')): ?>
                    <?=$candidate->_html->displayName(false) . ' Is Hired. ' ?>
                  <? elseif ($application->is('pending')): ?>
                     Job Offer Sent.
                  <? elseif ($application->is('applied')): ?>
                    <?=$candidate->_html->displayName(false) . ' Has Applied. ' ?>
                    <a href = "<?= site_url('freelance/jobs/applicants/'.$job->id).'#'.$job->title.$application->id ?>" >View Application</a>
                  <? endif ?>
                </div>

                <? endif ?>
              <? endif ?>
              </div>
              <? if( $badge ): ?>
                <div class="approval_badge_tooltip"><?= $badge->_html->description ?></div>
              <? endif ?>
            </div>

        <? if( $application->is('rejected') ): ?>
        <div class = "span-3 last prepend-top1 prepend-8">
          <a href="<?= site_url('freelance/applications/restore/'.$application->id) ?>" class="action-tab span-3 align-right first">Restore</a>
        </div>
        <? endif ?>

        </div>
      </div>
    </div>
  <? endforeach ?>

  </div>
</div>

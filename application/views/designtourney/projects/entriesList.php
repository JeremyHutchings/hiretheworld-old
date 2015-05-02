<div class="row">
  <div class="span-full">
    <div class="pagination pull-right space-above">
      <?= $this->pagination->create_links() ?>
    </div>
  </div>
</div>
<div class="row">
  <div class="span-full entries-list">
    <? if ( isset( $designer ) ): ?>
      <input type="hidden" name="designer_id" value="<?= $designer->id ?>" />
    <? endif ?>
    <? if ( $this->auth_user->owns($project) and !$project->status('Moderation') and $project->ended() and !$project->winnersSelected() and !$project->refunded ): ?>
      <?
        $end_date = strtotime($project->end_date().' + 7 days');
        $end_date = dbtime($end_date);
        $date = diff( $end_date );
      ?>
      <div class="span-24 prepend-top">
        <img src="<?= site_url('application/images/wrapup-progressbar-client-step1.png') ?>" alt="Step 1" class="wrapup-progress" />
      </div>
      <div class="important prepend-top append-bottom span-full">
        <h3>Pick a Winner</h3>
        <p>Select your winning entries and award the appropriate prize(s). A notification will then be sent to the winning designer(s) asking them to upload the files you requested in your brief.</p>
        <? if ((!$project->systemProject()->project_has_unverified_funds) && $project->fileUploaded()): ?>
          <p>A winner has uploaded files. You can check them out on the <a href= <?= site_url('designtourney/projects/wrapup/'.$this->project->id) ?>>wrap-up</a> page</p>
        <? endif ?>
        <? if ( $date ): ?>
          <div class="deadline">
            <strong>
              <p class="text-warning">You have <?= $date->days ?> days, <?= $date->hours ?> hours and <?= $date->minutes ?> minutes to select the winning designs.</p>
            </strong>
          </div>
        <? endif ?>
      </div>

      <? if ($project->systemProject()->project_has_unverified_funds): ?>
        <div id="notification-messages" class="span-24">
          <div class="notification-message-container notification-class-warn">
            <div class="notification-message-content">
              Please <a href="<?= site_url('/financials/payments/') ?>">finish verifying your payment method</a> before selecting a winner. To learn more about verification, please click <a href="http://help.hiretheworld.com/entries/21134383-payment-method-verification">here</a>. If you require assistance please contact us via phone (1-888-771-9675) or <a href="<?= site_url('contact-us') ?>">email</a>.
            </div>
          </div>
        </div>
      <? endif ?>

    <? endif ?>
  </div>
</div>
<div class="row">
  <div id="entries" class="span-full pad-imagesDivider"></div>
</div>

<? // RESULT LIST ?>
<div class="span-17 last">
  <? if( isset( $error ) ): ?>
  <div class="span-17 last">
    <div class="error text-center">
      <?= $error ?>
    </div>
  </div>
  <? endif ?>
  <? foreach($jobs as $job): $job = $jobObject->load($job) ?>
  <div class="box span-17">
    <div class="span-17 last">
      <div class="span-12 header-lg">
        <a href="<?= HTW.'freelance/jobs/view/'.$job->id ?>" title="view job summary"><strong><?= $job->_html->title ?></strong></a>
      </div>
      <div class="span-5 align-right append-bottom last">
        <?
          if (
              ((!$job->applicationStatus($this->auth_user)) or ($job->applicationStatus($this->auth_user) == 6)) &&
              ($this->auth_user->id != $job->owner_id)
             )
          {
        ?>
            <a href="<?= HTW.'freelance/applications/create/'.$job->id ?>" class="apply action">Apply</a>
        <?
          }
        ?>
      </div>
    </div>
    <div class="span-12">
      <div class="span-4"><strong><?= $job->type() ?>:</strong></div>
      <div class="span-8 last">&nbsp;<?= money($job->budget,true) ?><? if($job->isHourly()) echo ' / hr'; ?></div>
      <div class="span-4"><strong>Estimated End Date:</strong></div>
      <div class="span-8 last">&nbsp;<?= dateShort($job->estimated_end_date) ?></div>
      <div class="span-4"><strong>Listed In:</strong></div>
      <div class="span-8 last">&nbsp;<?= $job->subcategory()->category()->_html->name ?> &raquo; <?= $job->subcategory()->_html->name ?></div>
      <div class="span-4"><strong>Skills:</strong></div>
      <div class="span-8 last">&nbsp;<?= commaDelimit( $job->skills(),'name' ) ?></div>
      <div class="span-12 prepend-top"><?= nl2br($job->_html->description) ?></div>
    </div>
    <div class="span-5 last ">
      <div class="span-5 last">
        <strong class="header-sm">Posted by:&nbsp;<a href="<?= HTW.'employer-profile/'.$job->owner()->_html->user_name ?>" ><?= $job->owner()->_html->displayName() ?></a></strong>
      </div>
      <div class="span-5 last"><?= starRating(round($job->owner()->feedbackScore('client'),0)) ?></div>
      <div class="span-5 last">Spent:&nbsp;<strong>&nbsp;<?= money($job->owner()->totalSpent()) ?></strong></div>
      <div class="span-5 last">
        <strong>
        <? if( $job->owner()->primaryPaymentMethod()->is('active') ): ?>
          <span class="green">Verified payment method</span>
        <? elseif( $job->owner()->primaryPaymentMethod()->is('inProgress') ): ?>
          <span class="blue">Payment method verification in progress</span>
        <? else: ?>
          <span class="red">No payment method</span>
        <? endif ?>
        </strong>
      </div>
    </div>
  </div>
  <? endforeach ?>
</div>

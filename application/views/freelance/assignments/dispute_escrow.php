<div id="contract-terms" class="span-18 prepend-1 append-bottom">
  <form id="dispute-form" action="<?= site_url("freelance/assignments/processDisputeEscrow/{$assignment->id}") ?>" method="post">
    <!--<span class="span-12 last header-lg">
      Withdraw Escrow
    </span>-->

    <span class="span-16 last">
      <? if ($this->auth_user->owns($assignment->job())): ?>
        In the space below, describe the situation and reason for withdrawing the funds deposited in escrow. HiretheWorld staff will review the request and alert the freelancer to the pending withdrawal. Please ensure you have made an effort to inform the freelancer about the withdrawal and the reasoning behind it. The freelancer may dispute the withdrawal if they feel it has not been made in good faith.
      <? else: ?>
        In the space below, describe the situation and reason for withdrawing the funds deposited in escrow. HiretheWorld staff will review the request and alert the employer to the pending withdrawal. The employer may dispute the withdrawal if they feel that the work has not been completed.
      <? endif ?>
    </span>

    <div class="span-12 last">
      <?= form_textarea('note', '', 'class="dispute-note required"') ?>
    </div>

    <div class="span-10 prepend-top append-bottom">
      <a class="action small last right" href="#" id="btn-submit">Submit</a>
      <a class="action small silver right" href="<?= site_url('freelance/assignments/payments/' . $assignment->id) ?>">Cancel</a>
    </div>
  </form>
</div>

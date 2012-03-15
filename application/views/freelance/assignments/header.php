<? if ($application->is('completed') && ($this->auth_user->id == $assignment->provider_id)): ?>
  <div class="notification-message-container notification-class-general">
    <div class="notification-message-content">
      <strong>Your contract is completed!</strong>
      <? if ($final_payment > 0): ?>
        <? if ($assignment->client()->hasVerifiedPaymentMethod()): ?>
          The final payment of <?= money($final_payment) ?> will be transferred to your account after giving the employer <a href="<?= site_url('freelance/assignments/feedback/' . $assignment->id) ?>">feedback</a>.
        <? else: ?>
          The final payment for this contract is <?= money($final_payment) ?>, but your employer does NOT have a verified payment method yet.  You will not receive the final payment until the payment method is verified.
        <? endif ?>
      <? else: ?>
        Please give <a href="<?= site_url('freelance/assignments/feedback/' . $assignment->id) ?>">feedback</a> to your employer.
      <? endif ?>
    </div>
  </div>
<? endif ?>

<? $user = ($this->auth_user->owns($job)) ? $candidate : $job->owner(); ?>

<? // STATUS-BAR ?>
<div id="status-bar" class="frame toolbar grey span-24 last append-bottom">
  <? // Avatar and badges ?>
  <div id="avatar-container" class="span-2 last container align-center">
    <a href="<?= site_url('profile/'.$user->_uri->user_name.'/') ?>" class="font-blue">
      <img src="<?= $user->avatar(60) ?>" width = '60px' id = "<?= $job->title . $application->id ?>"/>
    </a>
    <? $badge = $user->getBadge('htw-approved'); ?>
    <? if ($badge): ?>
      <img src="<?= $badge->url(); ?>" class="badge">
      <div class="help-content hidden"><?= $badge->_html->description ?></div>
    <? endif ?>
  </div>

  <? // User's name and other header text ?>
  <div class="span-18 last prepend-small">
    <span class = "header-xlg last">
      <?= $user->_html->displayName(false) ?>
    </span>

    <? $country = $user->address()->country(); ?>

    <div class = "span-18 row">
      <img src="<?= site_url('application/images/flags/'.$country->_uri->flag()) ?>" alt="flag of <?= $country->_html->name ?>" title="<?= $country->_html->name ?>" />
      <span class="header-sm"><?= $user->address()->country()->_html->name ?></span>

      <span class="divider">&nbsp;</span>
      <a href="<?= site_url('profile/'.$user->_uri->user_name.'/') ?>">View Profile</a>

      <span class="divider">&nbsp;</span>
      <? if ($this->auth_user->owns($job)): ?>
        <a href = "<?= site_url('profile/'.$user->_uri->user_name).'#portfolio' ?>">View Portfolio</a>
        <? if ($application->invited): ?>
          <span class="divider">&nbsp;</span>
          <span class = "icon-invitation-applied">Invited Freelancer</span>
        <? endif ?>
      <? else: ?>
        <strong>
        <? if( $job->owner()->primaryPaymentMethod()->is('active') ): ?>
          <span class="green">Verified payment method</span>
        <? elseif( $job->owner()->primaryPaymentMethod()->is('inProgress') ): ?>
          <span class="blue">Payment method verification in progress</span>
        <? else: ?>
          <span class="red">No payment method</span>
        <? endif ?>
        </strong>
      <? endif ?>

    </div>
  </div>

  <?
    // Toolbar

    // in escrow amount
    $in_escrow = $ledger->summary->raw + $ledger->pending->raw;
  ?>
  <ul class="links">
    <li><a href="<?= site_url('freelance/assignments/discussion/' . $assignment->id) ?>" class="icon-messages">Send a Message</a></li>

    <? if ($this->auth_user->owns($job)): ?>
      <? if ($assignment->isActive()): ?>
        <? if ($in_escrow > 0): ?>
          <li><a href="<?= site_url('freelance/assignments/makePayment/' . $assignment->id) ?>" class="icon-payments">Release Escrow</a></li>
        <? else: ?>
          <li><a href="<?= site_url('freelance/assignments/fundEscrow/' . $assignment->id) ?>" class="icon-payments">Fund Escrow</a></li>
        <? endif ?>
        <li>
          <? if (isset($ledger->pending_escrow) && ($ledger->pending_escrow->total > 0)): ?>
            Pending Escrow Deposit
            <?= zenhelp('ending', 'A contract may not end while an escrow deposit is pending.') ?>
          <? else: ?>
            <a href="<?= site_url('freelance/assignments/ending/' . $assignment->id) ?>" class="icon-delete">End Contract</a>
            <?= zenhelp('ending', 'Ending the contract allows you to make a final payment and end the project. You will also be asked to provide feedback on your freelancer\'s performance.') ?>
          <? endif ?>
        </li>
      <? endif ?>
    <? else: ?>
      <? if ($assignment->isActive()): ?>
        <li><a href="<?= site_url('freelance/assignments/requestEscrow/' . $assignment->id) ?>" class="icon-payments">Request Escrow</a></li>
        <? if ($in_escrow > 0): ?>
          <li><a href="<?= site_url('freelance/assignments/requestPayment/' . $assignment->id) ?>" class="icon-payments">Request Release</a></li>
        <? endif ?>
      <? elseif ($application->is('completed')): ?>
        <li><a href="<?= site_url('freelance/assignments/feedback/' . $assignment->id) ?>" class="icon-colleagues">Provide Feedback</a></li>
      <? endif ?>
    <? endif ?>
  </ul>

</div>

<? // WORKROOM HEADER BAR ?>
<div class="section-header">
  <h4>Workroom:&nbsp;<?= $application->_html->title() ?></h4>
  <? if ($assignment->isActive()): ?>
    <span class="contract-status icon-status-green icon-right">Contract is active</span>
  <? else: ?>
    <span class="contract-status icon-status-red icon-right">Contract is completed</span>
  <? endif ?>
</div>

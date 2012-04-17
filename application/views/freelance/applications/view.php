<div id="content" class="container">
  <? $this->load->view('jobs/header') ?>

  <div class="span-24 application-form" >
    <div class="left-col">
      <div class="span-12 last" id = "application-header">
        <div class="span-12 last">
          <div class="header-xsm span-5 last">Estimated End Date:</div>
          <div class="header-xsm span-3 last">Bid:</div>
        </div>

        <div class="span-12 last">
          <div class="header span-5 last" id="view-delivery"><?= $application->delivery() ?></div>
          <? $increment = $job->isHourly() ? ' / hr' : ($job->isPerUnit() ? ' / '.(empty($job->unit_name) ? 'unit' : $job->unit_name) : '') ?>
          <div class="header span-3 last" id="view-bid"><?= money($application->bid(), false).$increment ?></div>
          <div id="job-type" class="hidden"><?= $job->type ?></div>
          <?= form_hidden('initial_bid', $application->terms()->bid()) ?>
          <?= form_hidden('bid-increment', $increment); ?>
          <?= form_hidden('view-upfront-percent', $application->upfrontPaymentPercent()) ?>
          <?= form_hidden('view-bid', $application->terms()->bid()) ?>
          <?= form_hidden('view-upfront-payment', $application->terms()->upfront_payment) ?>
          <? if (false): ?>
            <div class="warning span-11">
              <span class="span-5 last">Note: this is after the employer's estimated end date.</span>
            </div>
          <? endif ?>
        </div>

        <div class="span-12 prepend-top last">
          <div class="header-xsm span-5 last">&nbsp;</div>
          <div class="header-xsm span-7 last">
            Initial Escrow Deposit:
            <?= zenhelp('escrow', 'This escrow deposit will be funded immediately upon being hired. <a href="http://hiretheworld.zendesk.com/entries/20957086-how-to-use-escrow-step-by-step-guide" target="_blank">More about escrow</a>.') ?>
          </div>
        </div>

        <div class="span-12 last">
          <div class="header span-5 last">&nbsp;</div>
          <div class="header span-7 last" id="view-upfront-payment"><?= $application->upfrontPayment() ?></div>
        </div>

        <div class="span-11">
        <? if (count($application->files())): ?>
          <div class="span-11 last header-lg prepend-top">Files:</div>
          <? foreach ($application->files() as $file): $file = $fileObj->load( $file ) ?>
            <a href="<?= $file->link() ?>" id = "application-attachment" class="span-11"><?= $file->name ?></a>
          <? endforeach ?>
        <? endif ?>
        </div>

        <div class="span-11 last header-lg prepend-top">Cover Letter:</div>
      </div>
      <div class="span-11 last header-sm append-bottom" id = "coverletter-content"><?= auto_link(nl2br($application->_html->cover_letter),'url',true) ?></div>

      <a href = "#" id = "read-more" class="span-11 hidden">Read More</a>
    </div>

    <div class="right-col">
      <?
        $hired = ($application->is('hired') or $application->is('completed') or $application->is('finalized'));
        $message = ($application->allowMessage($this->auth_user) && !$hired);
        $bidChange = $application->allowBidChange();
        $interview_height = '';
        $withdrawn = $application->is('withdrawn');
        $rejected = $application->is('rejected');
        if ($hired) $interview_height = 'full';
        elseif( $withdrawn or $rejected ) $interview_height = 'tall';
        elseif( $bidChange and !$message ) $interview_height = 'tall';
        else
        {
          if( $message ) $interview_height .= ' message';
          if( $bidChange )
          {
            if ($job->isFixed()) $interview_height .= ' bid fixed';
            else $interview_height .= ' bid';
          }
        }
      ?>
      <div class="span-12 last interview <?= $interview_height ?>">
        <div class="interview-thread">
        <?
          $comments = $this->comment->application( $application );

          if (count($comments) != 0)
            $this->load->view('chat/comment-thread');

          elseif (!$message)
            if ($this->auth_user->id == $application->provider_id)
              echo '<b>If the Employer decides to initiate contact, their message will show here.</b>';
            elseif ($this->auth_user->isAdministrator())
              echo '<b>The freelancer\'s application status has been changed, and they cannot currently send messages</b>';

          elseif (!$application->is(array('hired', 'completed', 'finalized')))
            if ($this->auth_user->id == $application->provider_id)
              echo '<b>You have not sent any messages. Enter your message below to initiate a conversation.</b>';
            elseif ($this->auth_user->isAdministrator())
              echo '<b>There has been no messages sent</b>';
        ?>

        <? if( $application->is(array('hired', 'completed', 'finalized')) ): ?>
          <? if( $this->auth_user->id == $application->provider_id ): ?>
            <b>You can continue to send messages in the <a href = "<?= site_url('freelance/assignments/discussion/'.$application->assignment()->id.'/') ?>">workroom</a></b>
          <? elseif ($this->auth_user->isAdministrator()): ?>
            <b><a href = "<?= site_url('freelance/assignments/discussion/'.$application->assignment()->id.'/') ?>">View workroom</a></b>
          <? endif ?>
        <? endif ?>
        </div>

        <div id="ajax-loader-local" class="noprint hidden">
          <img src="<?= site_url('application/images/ajax.gif?vers=1.0', true) ?>" alt="ajax-loader" />
        </div>
      </div>

      <? if( $message ): ?>
      <form id="message-box" name="message-box" action="<?= site_url('freelance/applications/interviewReply') ?>" method="post" enctype="multipart/form-data">
        <?= form_hidden('job_id', $job->id) ?>
        <?= form_hidden('application_id', $application->id) ?>
        <?= form_hidden('htw-fee-percent', $assignment->feeRateNow()) ?>
        <div class="bg-dark-grey message-box">
          <div class="span-12 last red bold <?= $message? '' : 'hidden'?>" id = "error-box">&nbsp</div>

          <? if ($message): ?>
            <div class="span-10">
              <?= form_textarea('body', set_value('body'), 'class="send-message body"') ?>
            </div>
          <? endif ?>

          <? if ($bidChange): ?>
            <div class="span-12 last">
              <?= form_label('Change your bid? (optional)' . zenhelp('bid', 'Enter a new bid and press the “Send” button to change your bid for this project.'), 'bid', array('class' => 'span-6 last prepend-small')) ?>
              <?= form_input('bid', $application->bid(), 'class="number span-4"') ?>
            </div>

            <div class="span-12 last">
              <?= form_label('Change escrow deposit? (optional)' . zenhelp('escrow-change', 'An escrow deposit protects you by ensuring the employer is willing and able to pay for the project before you do any work. <a href="http://hiretheworld.zendesk.com/entries/20957086-how-to-use-escrow-step-by-step-guide" target="_blank">More about escrow</a>.'), 'upfront_payment', array('class' => 'span-6 last prepend-small')) ?>
              <? if ($job->isFixed()): ?>
                <?= form_input('upfront_percent', $application->upfrontPaymentPercent(), 'class="digits flipIt"') ?>
                <span class="signs">% or $</span>
              <? else: ?>
                <?= form_hidden('upfront_percent', 0) ?>
              <? endif ?>
              <?= form_input('upfront_payment', $application->terms()->upfront_payment, 'class="number"') ?>
            </div>

            <div class="span-12 last">
              <?= form_label('Change delivery date? (optional)' . zenhelp('delivery', 'Enter a new delivery date and press the “Send” button to change your delivery date for this project.'), 'delivery', array('class' => 'span-6 last prepend-small')) ?>
              <?= form_dropdown('delivery', $deliveries, $application->terms()->delivery, 'class="span-4"') ?>
            </div>
          <? endif ?>

          <div class="span-10 last fileinputs">
            <input name="attachment" type="file" class="file <?= $message?'':'hidden'?>" />
            <? if ($message): ?>
            <div class="fakefile span-10 last">
              <span class="freelancer-attachment icon-attachment span-3 last">
                <span class="bold">Attachment</span> <span class="hint">(Max 50MB)</span>
              </span>
              <span class="span-1 last hidden" id = "delete-file-icon">
                <img src="<?= site_url('application/images/icon/list-item-delete.png') ?>">
              </span>
              <span class="span-5 last" id = "upload-file-name"></span>
            </div>
            <? endif ?>
          </div>
          <div class="span-2 last right"><a class="btn-submit action multi-click small" href="#" >Send</a></div>
        </div>
      </form>

      <? elseif( $bidChange ): ?>
      <div class="span-12 bg-dark-grey message-box short align-center ">
        <h3 id = "red"><?= $application->lastActivity() ?></h3>
        <a href="<?= site_url('freelance/applications/create/'.$job->id) ?>" class="btn-reaply action small right">Edit Application</a>
      </div>

      <? elseif( $withdrawn ): ?>
      <div class="span-12 bg-dark-grey message-box short align-center ">
        <h3 id = "red">Application <?= $application->lastActivity() ?></h3>
        <a href="<?= site_url('freelance/applications/create/'.$job->id) ?>" class="btn-reaply action multi-click small right">Re-apply</a>
      </div>

      <? elseif ($rejected): ?>
        <div class="span-12 bg-dark-grey message-box short align-center ">
        <h3 id = "red">Application <?= $application->lastActivity() ?></h3>
      </div>
      <? endif ?>
    </div>
  </div>
  <?= $this->load->view('jobs/discussion-board') ?>
</div>

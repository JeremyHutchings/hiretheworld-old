<div id="content" class="container">
  <? $this->load->view('jobs/header') ?>

  <div class = "span-24 application-form" >
    <div id="left-col" class = "left-col last">
      <div class = "span-12 last" id = "application-header">
        <div class = "span-12 last">
        <div class = "title span-5 last">Estimated End Date:</div>
        <div class = "title span-3 last">Bid:</div>
        <? if($job->isFixed()): ?>
        <div class = "title span-3 last">Upfront Payment:</div>
        <? endif ?>
        </div>
        <div class = "header span-5 last" id="view-delivery"><?= $application->delivery() ?></div>
        <? $increment = $job->isHourly() ? ' / hr' : ($job->isPerUnit() ? ' / '.(empty($job->unit_name) ? 'unit' : $job->unit_name) : '') ?>
        <div class = "header span-3 last" id="view-bid"><?= money($application->bid(), false).$increment ?></div>
        <? if($job->isFixed()): ?>
        <div class = "header span-3 last" id="view-upfront-payment"><?= $application->upfrontPayment() ?></div>
        <? endif ?>
        <?= form_hidden('bid-increment', $increment); ?>
        <?= form_hidden('view-upfront-percent', $application->upfrontPaymentPercent()) ?>
        <?= form_hidden('view-bid', $application->terms()->bid()) ?>
        <?= form_hidden('view-upfront-payment', $application->terms()->upfront_payment) ?>
        <? if( false ): ?>
          <div class = "warning span-11">
            <span class = "span-5 last">Note: this is after the employer's estimated end date.</span>
          </div>
        <? endif ?>

        <div class = "span-11">
        <? if( count( $application->files() ) ): ?>
          <div class="span-11 last header-lg prepend-top">Files:</div>
          <? foreach( $application->files() as $file ): $file = $fileObj->load( $file ) ?>
            <a href="<?= $file->link() ?>" id = "application-attachment" class = "span-11"><?= $file->name ?></a>
          <? endforeach ?>
        <? endif ?>
        </div>

        <div class="span-11 last header-lg prepend-top">Cover Letter:</div>
      </div>
      <div class="span-11 last header-sm append-bottom" id = "coverletter-content"><?= auto_link(nl2br($application->_html->cover_letter)) ?></div>

      <a href = "#" id = "read-more" class="span-11 hidden">Read More</a>
    </div>

    <div class = "right-col span-12 last">
      <?
        $message = $application->allowMessage($this->auth_user);
        $bidChange = $application->allowBidChange();
        $interview_height = '';
        $message_box = '';
        $withdrawn = $application->is('withdrawn');
        $rejected = $application->is('rejected');
        if( !$message and !$bidChange and !$withdrawn and !$rejected)
        {
          $interview_height = 'full';
        }
        elseif( !($message and $bidChange) )
        {
          $interview_height = 'tall';
          $message_box = 'short';
        }
      ?>
      <div class = "span-12 last interview <?= $interview_height ?>">
        <? $this->load->view('jobs/interview-thread'); ?>
      </div>

      <? if( $message or $bidChange ): ?>
      <form id="message-box" name="message-box" action="<?= site_url('freelance/applications/interviewReply') ?>" method="post" enctype="multipart/form-data">
        <?= form_hidden('job_id', $job->id) ?>
        <?= form_hidden('application_id', $application->id) ?>
        <?= form_hidden('htw-fee-percent', $assignment->feeRate()) ?>
        <div class="span-12 grey-background message-box <?= $message_box ?>">
          <div class = "span-12 red bold <?= $message? '' : 'hidden'?>" id = "error-box">&nbsp</div>

          <? if( $message ): ?>
            <div class = "span-10">
              <?= form_textarea('body', set_value('body'), 'class="send-message body"') ?>
            </div>
          <? endif ?>

          <div class = "span-2 last float-right"><a class="btn-submit action small last" href="#" >Send</a></div>

          <? if( $bidChange ): ?>
            <div class = "span-11">
              <?= form_label('Change your bid? (optional)', 'bid', array('class' => 'span-6 last prepend-small')) ?>
              <?= form_input('bid', '', 'class="number span-4"') ?>
              <div id="bid-help" class="zenhelp">
                <img src=<?=site_url('application/images/icon/help.png') ?> alt="Help!"/>
                <div class="hidden zenhelp-content">Enter a new bid and press the “Send” button to change your bid for this job.</div>
              </div>
            </div>

            <? if($job->isFixed()): ?>
            <div class = "span-11">
              <?= form_label('Change upfront payment? (optional)', 'upfront_payment', array('class' => 'span-6 last prepend-small')) ?>
              <?= form_input('upfront_percent', '', 'class="digits span-4 flipIt"') ?><div class="signs">%
              or $</div>
              <?= form_input('upfront_payment', '', 'class="number span-4"') ?>
            </div>
            <? endif ?>

            <div class = "span-11">
              <?= form_label('Change delivery date? (optional)', 'delivery', array('class' => 'span-6 last prepend-small')) ?>
              <?= form_dropdown('delivery', $deliveries, '', 'class="span-4"') ?>
              <div id="bid-help" class="zenhelp">
                <img src=<?=site_url('application/images/icon/help.png') ?> alt="Help!"/>
                <div class="hidden zenhelp-content">Enter a new delivery date and press the “Send” button to change your delivery date for this job.</div>
              </div>
            </div>
          <? endif ?>

          <div class="span-12 last fileinputs">
            <input name = "attachment" type="file" class="file <?= $message?'':'hidden'?>" />
            <? if( $message ): ?>
            <div class="fakefile span-12 last">
              <span class = "freelancer-attachment icon-attachment span-3 last">
                <span class = "bold">Attachment</span> <span class="hint">(Max 50MB)</span>
              </span>
              <span class = "span-1 last hidden" id = "delete-file-icon">
                <img src = "/application/images/icon/list-item-delete.png">
              </span>
              <span class = "span-5 last" id = "upload-file-name"></span>
            </div>
            <? endif ?>
          </div>
        </div>
      </form>

      <? elseif( $withdrawn ): ?>
      <div class="span-12 grey-background message-box short align-center ">
        <h3 id = "red">Application <?= $application->lastActivity() ?></h3>
        <a href="<?= site_url('freelance/applications/create/'.$job->id) ?>" class="btn-reaply action small right">Re-apply</a>
      </div>
      <? elseif ($rejected): ?>
        <div class="span-12 grey-background message-box short align-center ">
        <h3 id = "red">Application <?= $application->lastActivity() ?></h3>
      </div>
      <? endif ?>
    </div>
  </div>
</div>

<?
  if( $this->auth_user->owns($job) )
    $respondent = $application->provider();
  else
    $respondent = $application->job()->owner();
?>
<div class = "span-24 application-form" >
  <div id="left-col" class = "left-col last">
  
    <div class = "title span-5 last">Estimated End Date:</div>
    <div class = "title span-2 last">Bid:</div>
    <div class = "title span-4 last">Upfront Payment:</div>

    <div class = "header span-5 last"><?= $application->delivery() ?></div>
    <div class = "header span-2 last"><?= money($application->bid(), true) ?></div>
    <div class = "header span-4 last"><?= ($application->upfront_payment == 0) ? '(0%)' : $application->upfrontPayment()?></div>
  <div id = "application-page" class = "span-11">
    <? if (false): ?>
      <div class = "warning span-11">
        <span class = "span-5 last">Note: this is after the employer's estimated end date.</span>
      </div>
    <? endif ?>

    
    <? if( $application->file()->exists() ): ?>
      <div class="span-11 header-lg last prepend-top" id = "application-attachment">Attachment:</div>
      <div class="span-11 last header-sm ">
        <a href="<?= $application->file()->link() ?>" title="file">
          <?= $application->file()->name ?>
        </a>
      </div>
    <? endif ?>
    
    <div class="span-11 last header-lg prepend-top">Cover Letter:</div>
    
    <div class="span-11 last header-sm append-bottom" id = "coverletter-content"><?= nl2br($application->_html->cover_letter) ?></div>
  </div>
  <a href = "#" id = "read-more" class="span-11 hidden prepend-top">Read More</a>
  
  </div>

  

  <div class = "right-col span-12 last">
    <? if( count($comments) == 0 ): ?>
      <div class="span-12 prepend-small2">
      <b>If the Employer decides to initiate contact, their message will show here.</b>
      </div>
    <? endif ?>
    
    <?
      $message = $application->allowMessage($this->auth_user);
      $bidChange = true or $application->allowBidChange();
      $interview_height = '';
      $message_box = '';
      if (!($message or $bidChange))
      {
        $interview_height = 'full';

      }
      elseif ($message and $bidChange)
      {
        
      }
      else
      {
        $interview_height = 'tall';
        $message_box = 'short';
      }
    ?>
    <div class = "span-12 last interview <?= $interview_height ?>">
      <? $this->load->view('jobs/interview-thread2'); ?>
    </div>

    <? if ($message or $bidChange): ?>
    <form id="bid-change" name="bid-change" action="<?= site_url('freelance/applications/changeBidSubmit/'.$job->id) ?>" method="post" enctype="multipart/form-data">  
      <?= form_hidden('job_id',$job->id) ?>
      <?= form_hidden('provider_id',$application->id) ?>
      <?= form_hidden('upfront_payment','','class="forget"') ?>
      <?= form_hidden('htw-fee-percent',$assignment->feeRate()) ?> 
        <div class="span-12 grey-background message-box <?= $message_box ?>">
        
        <? if ($message): ?>
          
            <div class = "span-10"><?= form_textarea('body',set_value('body'),'class="send-message"') ?>
            </div>
        <? endif ?>
        <? if($message or $bidChange): ?>
          <div class = "span-2 last float-right"><a class="btn-submit action small" href="#" >Send</a>
          </div>
        <? endif ?>
        <? if( $bidChange ): ?>
          
          <div class = "span-10">
            <span class = "span-6 last prepend-small"> Change your bid? (optional) </span>
            <span class = "span-4 last"> <?= form_input('bid','','class="number"') ?></span>
          </div>

          <div class = "span-10">
            <span class = "span-6 last prepend-small"> Change upfront payment? (optional) </span>
            <span class = "span-4 last"> <?= form_input('upfront_payment','','class="digits"') ?></span>
          </div>

          <div class = "span-10">
            <span class = "span-6 last prepend-small"> Change estimated end date? </span>
            <span class = "span-4 last"> <?=form_input()?></span>
          </div>
        <? endif ?>
        
        <? if ($message): ?>
        <div class = "span-12 last">
          <span class="span-4 font-dark">
            <?= form_label('Attachment','attachment') ?>
          </span>
          <span class="input-box last">
            <?= form_upload('attachment') ?>
          </span>
        </div>
        <? endif ?>
        
      
      </div>
    </form>
    <? endif ?>
  </div>
</div>

<?
  if( $this->auth_user->owns($job) )
    $respondent = $application->provider();
  else
    $respondent = $application->job()->owner();
?>
<table class = "span-24 last application-form" >
  <tr>
    <td class = "left-col span-11 last left ">
      <table class = "sub-table">
        <thead>
          <th class = "header-lg span-4">Estimated End Date:</td>
          <th class = "header-lg span-2">Bid:</td>
          <th class = "header-lg span-3">Upfront Payment:</td>
        </thead>
        <tr >
          <td class = "header"><?= date('M d, g:sa', strtotime($job->estimated_end_date)) ?></td>
          <td class = "header"><?= money($application->bid(), true) ?></td>
          <td class = "header"><?= ($application->upfront_payment == 0) ? '(0%)' : money($application->upfrontPayment(), true)?>
          </td>
        </tr>
        <tr>
          <td class = "warning">Note: this is after the employer's estimated end date.</td>
          <td></td>
          <td></td>
        </tr>
        <tr>
          <td colspan = '3'>
          <div class="span-11 last header-lg  prepend-top">Cover Letter:</div>
          <div class="span-11 last header-sm"><?= nl2br($application->_html->cover_letter) ?></div>

        </tr>
        <? if( $application->file()->exists() ): ?>
          <tr>
            <td colspan = '3'>
              <div class="span-11 header-lg last prepend-top">Attachment:</div>
              <div class="span-11 last header-sm">
                <a href="<?= $application->file()->link() ?>" title="file">
                  <?= $application->file()->name ?>
                </a>
              </div>
                
            </td>
          </tr>
        <? endif ?>
      </table>
    </td>
    <td class = "span-13 right-col">
      <table class = "sub-table" >
        <thead>
          <tr>
            <th colspan = '2'>
            <div class="span-12 append-bottom">
              <? if( count($comments) > 0 ): ?>
                <b>Conversation between you and <?= $respondent->_html->displayName() ?></b>
              <? else : ?>
                <hb>If the Employer decides to initiate contact, their message will show here.</b>
              <? endif ?>
            </div>
            </th>
          </tr>
        </thead>
        <tr>
          <td class = "ainterview" colspan = '2'>
            <div class = "interview append-bottom">
            <? $this->load->view('jobs/interview-thread2'); ?>
            </div>
          </td>
        </tr>
        <tr>
        <form id="message-form" action="<?= site_url('freelance/applications/interview') ?>" method="post" enctype="multipart/form-data">
      
          <td class = "textarea">
            <div class="span-10">
            <?= form_textarea('body',set_value('body'),'class="grey-background required"') ?>
            <?= form_hidden('job_id',$job->id) ?>
            <?= form_hidden('provider_id',$application->provider_id) ?>
            </div>
            <div class="span-4 font-dark">
              <?= form_label('Attachment','attachment') ?>
            </div>
            <div class="span-11 last">
              <?= form_upload('attachment') ?>
            <br /><br />&nbsp;Files may not be over the size of 4 MB
            </div>
          </td>
          <td>
            <a class="btn-send action small" href="#" >Send</a>
            
          </td>
        </form>
        </tr>
        <tr>
          <td colspan = '2'>
            <? if( $application->allowBidChange() ): ?>
              <? $this->load->view('freelance/applications/form-bid') ?>
            <? endif ?>
          </td>
        </tr>
        <tr>
          <td>
          
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>









<div class="span-24 last header-xlg"><strong>Your Application</strong></div>
<div class="span-23 box last prepend-top">
  <div id="applicationCover" class="span-16">
    <div class="span-16 header-lg">Cover Letter:</div>
    <div class="span-16 header-sm"><?= nl2br($application->_html->cover_letter) ?></div>
    <? if( !isNull($application->file) ): ?>
    <div class="span-16 last header-sm">
      <a href="<?= get_link($this->config->item('container_bucket'),candidate::$_FILE_BUCKET.'/'.$application->file) ?>" title="file">
        <?= $application->file ?>
      </a>
    </div>
    <? endif ?>
  </div>
  <div class="span-6 right last note">
    <div class="span-6 header-lg"><strong>Estimated Delivery:</strong></div>
    <div class="span-6 header-xlg append-bottom"><?= $application->delivery() ?></div>
    <div class="span-6 header-lg">Your Bid:&nbsp;&nbsp;<strong class="header-xlg"><?= $application->bid('short') ?></strong></div>
    <div class="span-6 header-sm append-bottom"><strong>Paid to you:&nbsp;&nbsp;<?= money($application->paidToContractor()) ?> USD</strong></div>
    <? if ($job->isFixed()): ?>
      <div class="span-4 header-lg"><strong>Upfront Payment:</strong></div>
      <div class="span-4 big-text header-xlg"><?= $application->upfrontPayment() ?></div>
    <? endif ?>
  </div>
</div>
<? if( $application->allowMessage($this->auth_user) ): ?>
  <? $this->load->view('freelance/jobs/interview-thread') ?>
<? endif ?>
<? if( $application->allowBidChange() ): ?>
  <div class="span-24 header-lg">If the employer and you have proposed new terms, please change it here:</div>
  <? $this->load->view('freelance/applications/form-bid') ?>
<? endif ?>
    
 </div>
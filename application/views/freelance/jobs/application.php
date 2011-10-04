
<table class = "span-24 last application-form" >
  <tr>
    <td class = "left-col sub-table">
      <table class = "span-12 last left">
        <thead>
          <th class = "header-lg span-7">Estimated End Date:</td>
          <th class = "header-lg">Bid:</td>
          <th class = "header-lg">Upfront Payment:</td>
        </thead>
        <tr>
          <td class = "header"><?= date('M d, g:sa', strtotime($job->estimated_end_date)) ?></td>
          <td class = "header"><?= money($application->bid()) ?></td>
          <td class = "header"><?= money($application->upfrontPayment())?>
          </td>
        </tr>
        <tr>
          <td>Note: this is after the employer's estimated end date.</td>
          <td></td>
          <td></td>
        </tr>
        <tr>
          <td colspan = '3'>
          <div class="span-13 header-lg">Cover Letter:</div>
          <div class="span-13 header-sm"><?= nl2br($application->_html->cover_letter) ?></div>

        </tr>
        <? if( $application->file()->exists() ): ?>
          <tr>
            <td colspan = '3'>
              <div class="span-13 header-lg">Attachment:</div>
                <div class="span-16 last header-sm">
                  <a href="<?= $application->file()->link() ?>" title="file">
                    <?= $application->file()->name ?>
                  </a>
                </div>
                
            </td>
          </tr>
        <? endif ?>
      </table>
    </td>
    <td  class = "span-11 last sub-table">
      <table>
        <tr>
          <td>
            
            <b> If the Employer decides to initiate contact, their message will show here</b>
            
          </td>
        </tr>
        <tr class = "grey-background">
          <td>
            <?= form_textarea('body',set_value('body'),'class="span-10 grey-background required"', 'rows = "5"') ?>
          </td>
          <td>
            <a class = "action small" href = "#">Send</a>
          </td>
        </tr>
        <tr>
          <td>
            <div class = "span-8">
            <span class = "span-6 aligh-right"> Change your bid? (optional) </span>
            <div> </div>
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
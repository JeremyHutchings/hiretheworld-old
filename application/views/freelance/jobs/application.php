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
          <td class = "header"><?= $application->delivery() ?></td>
          <td class = "header"><?= money($application->bid(), true) ?></td>
          <td class = "header"><?= ($application->upfront_payment == 0) ? '(0%)' : $application->upfrontPayment()?>
          </td>
        </tr>
        
        <tr>
          <td class = "warning">Note: this is after the employer's estimated end date.</td>
          <td></td>
          <td></td>
        </tr>
        <tr>
        <? if( $application->file()->exists() ): ?>
          <td colspan = '3'>
            <div class="span-11 header-lg last prepend-top">Attachment:</div>
            <div class="span-11 last header-sm  append-bottom">
              <a href="<?= $application->file()->link() ?>" title="file">
                <?= $application->file()->name ?>
              </a>
            </div>
          </td>
        </tr>
        <? endif ?>
          <tr>
            <td colspan = '3'>
              <div class="span-11 last header-lg ">Cover Letter:</div>
              <div class="span-11 last header-sm append-bottom"><?= nl2br($application->_html->cover_letter) ?></div>
            </td>
          </tr>
      </table>
    </td>
    <td class = "span-13 right-col">
      <table class = "sub-table" >
        <thead>
          <tr>
            <th colspan = '2'>
            <div class="span-12 prepend-small2">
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
            <td colspan = '2' class = "prepend-small2">
              <div class = "interview">
              <? $this->load->view('jobs/interview-thread2'); ?>
              </div>
            </td>
          </tr>
            
            <tr  class = "grey-background">
              <td id = "padding-adjust">
                <table>
                <form id = "bid-change" name = "bid-change" action="<?= site_url('freelance/applications/changeBidSubmit/'.$job->id) ?>" method="post" enctype="multipart/form-data">
                 <tr>
                  <td class = "textarea">
                    <?
                      $message = $application->allowMessage($this->auth_user);
                    ?>
                    <? if ($message): ?>
                      <div class="span-10">
                        <?= form_textarea('body',set_value('body'),'class="required"') ?>
                        <?= form_hidden('job_id',$job->id) ?>
                        <?= form_hidden('provider_id',$application->provider_id) ?>
                      </div>
                    <? endif ?>
                    <? if( $application->allowBidChange() ): ?>
                      <div class = "input-box last">
                      <?= form_hidden('job_id',$job->id) ?>
                      <?= form_hidden('provider_id',$application->id) ?>
                      <?= form_hidden('upfront_payment','','class="forget"') ?>
                      <?= form_hidden('htw-fee-percent',$assignment->feeRate()) ?>
                      </div>
                      <div class = "input-box last">
                      <span class = "span-6"> Change your bid? (optional) </span>
                      <span class = "align-right"> <?= form_input('bid','','class="number"') ?></span>
                      </div>

                      <div class = "input-box last">
                      <span class = "span-6"> Change your upfront payment? (optional) </span>
                      <span class = "align-right"> <?= form_input('upfront_percent','','class="digits"') ?></span>
                      </div>

                      <div class = "input-box last">
                      <span class = "span-6"> Change estimated end date? </span>
                      <span class = "align-right"> <?=form_input()?></span>
                      </div>
                    <? endif ?>
                    <? if ($message): ?>
                    <div class="span-4 font-dark">
                      <?= form_label('Attachment','attachment') ?>
                    </div>
                    <div class="input-box last">
                      <?= form_upload('attachment') ?>
                    </div>
                    </div>
                    <? endif ?>
                  </td>
                  <td>
                    <a class="btn-submit action small" href="#" >Send</a>
                  </td>
                </tr>
            </form>
            </table>
            </td>
          </tr>
        </form>
      </table>
    </td>
  </tr>
</table>
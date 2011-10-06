<div id="content" class="container">
<? $this->load->view('freelance/jobs/header'); ?>
  <div class="header-xlg">
    <?echo 'Your Application to '?>
    <a href="<?= HTW.'freelance/jobs/view/'.$job->id ?>"><?echo $job->_html->title?></a>:
  </div>
  <br/>
  <div class="span-6 align-right header-xlg">
    <?echo 'Job Posting: '?>
  </div>
  <div class="span-7 append-bottom jobPostingDesc last">
      <?= nl2br(excerpt($job->_html->description,300)) ?> ...
      <a href="<?= HTW.'freelance/jobs/view/'.$job->id ?>">more</a>
  </div>
  <div class="span-24 prepend-top last"></div>
  <div class="span-24 prepend-top">
    <form id="application" name="application" action="<?= HTW.'freelance/applications/add/'.$job->id ?>" method="post" enctype="multipart/form-data">
      <?= form_hidden('job_id',$job->id) ?>
      <?= form_hidden('upfront_payment','','class="forget"') ?>
      <?= form_hidden('htw-fee-percent',$assignment->feeRate()) ?>
      <div class="span-24 last append-bottom">
        <div class="span-6 align-right header-xlg">
          <? if ($job->isFixed()) echo form_label('Your Bid:','bid');
            else echo form_label('Your Hourly Rate:', $this->auth_user->hourly_rate); ?>
        </div>
        <div class="span-7 last align-left bid-inputPositioning">
            <div class="dollar-sign-hack">$</div>&nbsp;<?= form_input('bid',format_number($job->budget,2),'class="span-3 required number"') ?>
        </div>
      </div>
      <div class="span-24 last">
        <div class="span-6 align-right htw-normalText" >
         <?= form_label('+ HiretheWorld fee:') ?>
        </div>
        <div class="span-3" id="htw-fee"><?= money(0) ?></div>
      </div>
      <div class="span-24 last">
        <div class="span-8 hr-formStyle">
          <hr/>
        </div>
      </div>
      <div class="span-24 last append-bottom">
        <div class="span-6 align-right htw-normalText" >
          <?= form_label('Charged to employer:') ?>
        </div>
        <div class="span-3 htw-charged" id="paid-to-contractor">
          <?= money(0) ?>
        </div>
      </div>
      <? if ($job->isFixed() ): ?>
        <div class="span-24 last append-bottom prepend-top">
          <div class="span-6 align-right header-xlg">
            <?= form_label('Upfront Payment:','upfront_payment') ?>
            <span class="header-xlg">
              (optional)
            </span>
          </div>
          <div class="span-6 last upfront-inputPositioning" >
            <?= form_input('upfront_percent','','class="span-3 append-3 digits"') ?>
            <strong>
              %
            </strong>
            <br />
            <span class="span-6 last hint">
              You can limit your risk by requiring an upfront payment. <a href="#" class="noDecor">What is an upfront payment?</a>
            </span>
          </div>
          <div class="span-3" id="upfront-amount">
            <?= money(0) ?>
          </div>
        </div>
      <? endif ?>
      <div class="span-24 last append-bottom">
        <div class="span-6 align-right header-xlg">
          <?= form_label('Estimated Delivery:','delivery') ?>
        </div>
        <div class="span-10 last htw-delivery">
          <?= form_input('delivery','','class="span-3 append-3 digits"') ?>
        </div>
      </div>

      <div class="span-24 last append-bottom">
        <div class="span-6 align-right header-xlg ">
          <?= form_label('Cover Letter:<br/><span class="char-count textAreaLabelFont">200</span><span class="textAreaLabelFont"> characters left</span>','cover_letter') ?><br/>

          <? if ($this->application->is('invited')): ?>
          <br /><span class="hint">(optional)</span>
          <? endif ?>
        </div>
        <div class="span-10 last coverLetterTAPos">
          <?= form_textarea('cover_letter','','class="span-8 last required char-count help" maxlength="200"') ?>
        </div>
        <div class="tooltip">
          <ul>
            <li>Answer any specific questions given by the employer</li>
            <li>Be professional and concise. There is no room for spelling mistakes.</li>
            <li>Do not use a template cover letter this usually will not lead to an interview.</li>
            <li>Do not include your contact information (email address, chat ID etc.) This violates HiretheWorld's user policy and you can transfer contact info during the interview phase</li>
          </ul>
        </div>
      </div>

      <div class="span-24 last append-bottom">
        <div class="span-6 align-right header-xlg">
          <?= form_label('Attachment:','attachment') ?>
        </div>
        <div class="span-10 last">
          <?= form_upload('attachment') ?>
          <span class="hint span-7">
            File size should be less than 4MB. Include any documents of samples that will support your application. Do not attach your resume as your profile is automatically forwarded to your potential employer.
          </span>
        </div>
      </div>
      <div class="span-19 align-left last append-bottom append-5">
        <a class="btn-submit action" href="#">Apply to this Job</a>
      </div>
    </form>
  </div>
</div>

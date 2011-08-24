<? $this->load->view('freelance/jobs/summary-header'); ?>
<div id="content" class="container">
  <div class="span-23 prepend-top last">
    <?= nl2br(excerpt($job->_html->description,300)) ?> ...
    <a href="<?= HTW.'freelance/jobs/view/'.$job->id ?>">( view job posting )</a>
  </div>
  <div class="span-24 prepend-top last"><hr /></div>
  <div class="span-24 prepend-top">
    <form id="application" name="application" action="<?= HTW.'freelance/applications/add/'.$job->id ?>" method="post" enctype="multipart/form-data">
      <?= form_hidden('job_id',$job->id) ?>
      <?= form_hidden('upfront_payment','','class="forget"') ?>
      <?= form_hidden('htw-fee-percent',$assignment->feeRate()) ?>
      <div class="span-24 last append-bottom">
        <div class="span-4 align-right header-lg">
          <? if ($job->isFixed()) echo form_label('Your Bid $','bid');
            else echo form_label('Your Hourly Rate $', $this->auth_user->hourly_rate); ?>
        </div>
        <div class="span-5 append-7 last">
          <?= form_input('bid',format_number($job->budget,2),'class="span-3 required number"') ?>
        </div>
      </div>
      <div class="span-24 last">
        <div class="span-4 align-right">
         <?= form_label('- HiretheWorld fee (15%)') ?>
        </div>
        <div class="span-3" id="htw-fee"><?= money(0) ?></div>
      </div>
      <div class="span-24 last">
        <div class="span-8">
          <hr />
        </div>
      </div>
      <div class="span-24 last append-bottom">
        <div class="span-4 align-right">
          <?= form_label('Paid to You') ?>
        </div>
        <div class="span-3" id="paid-to-contractor">
          <?= money(0) ?>
        </div>
      </div>
      <? if ($job->isFixed() ): ?>
        <div class="span-24 last append-bottom prepend-top">
          <div class="span-4 align-right header-lg">
            <?= form_label('Upfront Payment','upfront_payment') ?>
            <span class="hint">
              (optional)
            </span>
          </div>
          <div class="span-6 last">
            <?= form_input('upfront_percent','','class="span-3 append-3 digits"') ?>
            <strong>
              %
            </strong>
            <br />
            <span class="span-6 last hint">
              You can limit your risk by requiring an upfront payment.
            </span>
          </div>
          <div class="span-3" id="upfront-amount">
            <?= money(0) ?>
          </div>
        </div>
      <? endif ?>
      <div class="span-24 last append-bottom">
        <div class="span-4 align-right header-sm">
          <?= form_label('Estimated Delivery','delivery') ?>
        </div>
        <div class="span-10 last">
          <?= form_dropdown('delivery',$deliveries,'','class="span-7 last required"') ?>
        </div>
      </div>

      <div class="span-24 last append-bottom">
        <div class="span-4 align-right header-lg">
          <?= form_label('Cover Letter','cover_letter') ?>
          <? if ($this->candidate->isInvited($this->job)): ?>
					<br /><span class="hint">(optional)</span>
          <? endif ?>
        </div>
        <div class="span-10 last">
          <?= form_textarea('cover_letter','','class="span-15 last help"') ?>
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
        <div class="span-4 align-right header-sm">
          <?= form_label('Attachment:','attachment') ?>
        </div>
        <div class="span-10 last">
        <?  if (false): //if( isset($job->file) ): ?>
          <div class="span-10 last" id="file-container">
            <div class="span-9">
              <a href="<?= get_link($this->config->item('container_bucket'),job::$_FILE_BUCKET.'/'.$job->file) ?>" title="file"><?= $job->file ?></a>
            </div>
            <div class="span-1 last">
              <a href="<?= HTW.'freelance/jobs/deleteFile/'.$job->id ?>" title="delete file" id="delete-file">delete</a>
            </div>
          </div>
        <? endif ?>
          <?= form_upload('attachment') ?>
          <span class="hint span-7">
            File size should be less than 4MB. Include any documents of samples that will support your application. Do not attach your resume as your profile is automatically forwarded to your potential employer.
          </span>
        </div>
      </div>
      <div class="span-19 align-right last append-bottom append-5">
        <a class="btn-submit action large" href="#">Apply to this Job</a>
      </div>
    </form>
  </div>
</div>

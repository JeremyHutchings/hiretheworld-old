<div id="content" class="container">
  <? $this->load->view('jobs/header') ?>

  <div class="white-background span-22 last">
    <? if (empty( $candidates )): ?>
    <div class="box span-23 candidate append-bottom">
      There are currently no candidates in this section.
    </div>
    <? endif; ?>
    <? foreach( $candidates as $candidate ): ?>
    <? $application->load($candidate); $candidate = $application->provider() ?>

    <div class="span-24 candidate">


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
        
        <div class = "span-12 last interview">
          <? $this->load->view('jobs/interview-thread2'); ?>
        </div>
        

       
        <form id="bid-change" name="bid-change" action="<?= site_url('freelance/applications/changeBidSubmit/'.$job->id) ?>" method="post" enctype="multipart/form-data">  
          <?= form_hidden('job_id',$job->id) ?>
          <?= form_hidden('provider_id',$application->id) ?>
          <div class="span-12 grey-background message-box ">
          <div class = "span-10"><?= form_textarea('body',set_value('body'),'class="send-message"') ?>
            </div>
            <div class = "span-2 last float-right"><a class="btn-submit action small" href="#" >Send</a>
            </div>
            <div class = "span-12 last">
              <span class="span-4 font-dark">
                <?= form_label('Attachment','attachment') ?>
              </span>
              <span class="input-box last">
                <?= form_upload('attachment') ?>
              </span>
            </div>
          </div>
        </form>
      </div>

      <div class="span-3 last container">
        <div class="span-3 last">
          <img src="<?= $candidate->avatar() ?>" />&nbsp;
          <? $badge = $candidate->htwApproved(); ?>
          <? if ($badge): ?>
            <div class="approval_badge_container">
              <img src="<?= $badge->url(); ?>" class="approval_badge"/>
              <span class="approval_badge_tooltip"><?= $badge->_html->description ?></span>
            </div>
          <? endif ?>
        </div>
      </div>
      <div class="span-20 last container">
        <div class="span-12 last header-lg">
        <? if( !$application->is('hired') ):  ?>
          <a href="<?= site_url('freelance/applications/view/'.$job->id.'/'.$candidate->id) ?>" title="view candidate"><strong><?= $candidate->_html->displayName(false) ?></strong></a>,
        <? else: ?>
          <a href="<?= site_url('freelance/assignments/view/'.$application->assignment()->id) ?>" title="view candidate"><strong><?= $candidate->_html->displayName(false) ?></strong></a>,
        <? endif ?>
          <strong class="header-sm"><?= $candidate->_html->title ?></strong>
        </div>
        <div class="span-8 last align-right header-lg">
          <?= $application->status() ?>
        </div>
        <div class="span-12 last prepend-top">
          <?= form_label('Bid') ?>: <?= $application->bidDescription() ?>
        </div>
        <div class="span-8 align-right prepend-top last">
          <a href="<?= site_url('freelance/applications/view/'.$job->id.'/'.$candidate->id).'/#message-form' ?>" title="interview candidate" class="preface action small">Send Message</a>
        <? if( !$application->is('hired') and !$application->is('invited') and !$application->isArchived() ): ?>
          <a href="<?= site_url('freelance/applications/hire/'.$job->id.'/'.$application->provider_id).'/#hire-form-div' ?>" title="hire candidate" class="action small">Hire</a>
          <a href="<?= site_url('freelance/applications/reject/'.$application->id) ?>" title="reject application" class="action rejectApplication small">Reject</a>
          <?= form_hidden('candidate_name',$candidate->displayName()) ?>
          <?= form_hidden('candidate_id',$application->id) ?>
        <? elseif( $application->is('hired') ): ?>
          <a href="<?= site_url('freelance/assignments/view/'.$application->assignment()->id.'/') ?>" title="View Contract" class="action small">View Contract</a>
        <? endif ?>
        </div>
        <div class="span-12 prepend-top last">
          <?= form_label('Cover Letter') ?>: <?= nl2br($application->_html->previewCoverLetter()) ?>
          <a href="<?= site_url('freelance/applications/view/'.$job->id.'/'.$candidate->id) ?>" title="view candidate">more</a>
        </div>
      </div>
    </div>
    <? endforeach ?>
  </div>
</div>

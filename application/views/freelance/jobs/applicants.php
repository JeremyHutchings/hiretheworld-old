<div id="content" class="container">
  <? $this->load->view('jobs/header') ?>

  <div class="white-background span-22 last">
    <? if (empty( $candidates )): ?>
    <div class="box span-23 candidate append-bottom">
      There are currently no candidates in this section.
    </div>
    <? endif; ?>
    <? foreach( $candidates as $candidate ): ?>
    <? 
      $application->load($candidate); 
      $candidate = $application->provider();
      $acceptable = ( !$application->is('hired') and !$application->is('invited') and !$application->isArchived() );
      $hired = $application->is('hired');
      $pending = $application->is('pending');
      
    ?>

    <div class="span-24 candidate append-bottom" id = "candidate">
      <div id = "candidate-header" class = "span-24 last grey-background">
        <div class="span-3 last container align-center">
          <img src="<?= $candidate->avatar() ?>" />&nbsp;
          <? $badge = $candidate->htwApproved(); ?>
          <? if ($badge): ?>
            <div class="approval_badge_container">
              <img src="<?= $badge->url(); ?>" class="approval_badge">
              
            </div>
          <? endif ?>
        </div>
        <div class="span-21 last container" id = "title-container">
          <div class="span-10 header-lg last" id = "user-title">
            
            <a href="<?= site_url('profile/'.$candidate->user_name) ?>" title="view candidate"><strong><?= $candidate->_html->displayName(false) ?></strong></a>,
            
            <?= $candidate->_html->title ?>
            <div class = "span-18">
              <div class="span-1 last"><img src="<?= site_url('application/images/flags/'.$job->owner()->address()->country()->_html->flag()) ?>" alt="flag of <?= $job->owner()->address()->country()->_html->name ?>" title="<?= $job->owner()->address()->country()->_html->name ?>" /></div>
              <div class="span-3 header-sm"><?= $job->owner()->address()->country()->_html->name ?></div>
            </div>
          </div>
          
          <div class="span-11 last"> 
            <div class = "span-8 last align-right">
            &nbsp;
              <span class = "bold hidden">Rate this applicant(optional): 
                <? for ( $k = 1; $k <= 5; $k++ ): ?>
                  <?= form_radio('', $k, '', 'class="star"') ?>
                <? endfor ?>
              </span>
            
                <? if( $acceptable and !$pending): ?>
                  <a href="<?= site_url('freelance/applications/reject/'.$application->id) ?>" title="Decline application" id = "decline-link" class = "span-3-5">Decline Application</a>
                <? endif ?>
            </div>
          
            <? if( $acceptable and !$pending ) : ?>
              <div class = "span-3 last">
              <a href="#" title="hire candidate" class="action-tab span-3 align-right" id = "hire-button">Hire</a>
              </div>
              
            <? elseif( $hired ): ?>
              <div class = "span-3 last hired-sign prepend-quarter">Hired</div>
              <div class = "span-11 prepend-4">
              <a href = "<?= site_url('freelance/assignments/view/'.$application->assignment()->id.'/') ?>" id = "head">View Contract </a>| <a href = "#"id = "head" class = "collapse">View Full Application
              <span class = "toggler span-2">
              </span>
              </a>
              </div>
            <? elseif( $pending ): ?>
              <div class = "span-3 last header-xlg prepend-quarter">Offer Sent</div>
              <div class = "span-7 prepend-4 red">
              Your job offer has been sent to <?= $candidate->_html->displayName(false) ?>
              </div>
            <? endif ?>
          </div>
        </div>
      </div>

      <div class = "span-24 last <?= $hired ? 'hidden':'' ?>" id = "collapse">


      <div id="left-col" class = "left-col last">
        <div class = "span-11 last" id = "coverletter">
          <div class = "span-11 last" id="application-header">
            <div class = "title span-5 last">Estimated End Date:</div>
            <div class = "title span-2 last">Bid:</div>
            <div class = "title span-4 last">Upfront Payment:</div>

          <div class = "header span-5 last"><?= $application->delivery() ?></div>
          <div class = "header span-2 last"><?= money($application->bid(), true) ?></div>
          <div class = "header span-4 last"><?= $application->upfrontPayment() ?></div>
          <? if( false ): ?>
            <div class = "warning span-11">
              <span class = "span-5 last">Note: this is after the employer's estimated end date.</span>
            </div>
          <? endif ?>
          <? if( count( $application->files() ) ): ?>
            <div class="span-11 last header-lg prepend-top">Attachment:</div>
            <? foreach( $application->files() as $file ): $file = $fileObj->load( $file ) ?>
              <a href="<?= $file->link() ?>" id = "application-attachment"><?= $file->name ?></a>
            <? endforeach ?>
          <? endif ?>
            <div class="span-11 last header-lg prepend-top">Cover Letter:</div>
          </div>

          <div class="span-11 last header-sm append-bottom" id = "coverletter-content"><?= nl2br($application->_html->cover_letter) ?></div>
          <a href = "#" id = "read-more" class="span-11 hidden">Read More</a>
          </div>

          <form class = "span-11 last hidden" id = "hire-page" action = "<?= site_url('freelance/applications/hireSubmit') ?>" method="post" enctype="multipart/form-data">
          <?= form_hidden('job_id', $job->id) ?>
          <?= form_hidden('application_id', $application->id) ?>
          <div class = "span-11 last append-bottom">
            <h3>Hire <?= $candidate->first_name. ' '.$candidate->last_name .' ('.$candidate->user_name.')?'?></h3>
          </div>
          <div class = "span-11 last bold">
          What is the Position Title you would like to give for this job?
          </div>
          <div class = "span-11 last">
          <?= form_input('provider_title',$job->_html->title,'class = "span-7 required"') ?>
          </div>
          <div class = "span-11 last append-bottom">
          Ex. Art Director, Junior Writer, Data Entry Assistant
          </div>
          <div class = "span-11 last prepend-top bold append-bottom1">
          Would you like to keep this job open to accet more applicants or close the job posting? (You can always repost it later)
          </div>
          <div class = "span-11 last bold">
          <?= form_radio(array('name'=>'accept_applications', 'value'=>'1', 'checked'=>true)) ?>
          <label for="job-open">Keep job posting open</label>
          
          </div>
          <div class = "span-11 last bold">
          <?= form_radio(array('name'=>'accept_applications', 'value'=>'0')) ?>
          <label for="job-close">Close job posting</label>
        
          </div>
          <div class = "span-11 last prepend-top bold">
          Review the following terms and if they are correct, click Start Contract to notify First name Last Name you wish to begin this job.
          </div>
          <div class = "span-11 last" id = "term">

          <?
            $amount = $application->terms()->bid;
            $tax = $application->terms()->tax();
            $total = $amount + $tax;
          ?>
            <div class = "span-11 last">
              <span class = "span-4 align-right prepend-top1 last">Total Amount:</span>
              <span class = "span-2 align-right" id = "money"><?= money($amount) ?></span>
            </div>
            <div class = "span-11 last">
              <span class = "span-4 align-right prepend-top1 last">+ Tax:</span>
              <span class = "span-2 align-right" id = "money"><?= money($tax) ?></span>
            </div>
            <div class = "span-6 last bold append-bottom" id = "sub-total">
              <span class = "span-4 header-sm align-right prepend-top1 last">Charged to You:</span> 
              <span class = "span-2 align-right" id = "money"><?= money($total) ?></span>
            </div>

            <div class = "span-11 last prepend-top">
              <span class = "span-4 align-right prepend-top1 last">Upfront Payment:</span>
              <span class = "span-2 align-right" id = "money"><?= money($amount * $application->upfrontpaymentPercent() /100) ?></span>
            </div>
            <div class = "span-11 last">
              <span class = "span-4 align-right prepend-top1 last">+ Tax:</span>
              <span class = "span-2 align-right" id = "money"><?= money($tax * $application->upfrontpaymentPercent() /100) ?></span>
            </div>
            <div class = "span-6 last bold" id = "sub-total">
              <span class = "span-4 header-sm align-right prepend-top1 last">Upfront Total:</span> 
              <span class = "span-2 align-right" id = "money"><?= money($total * $application->upfrontpaymentPercent() /100) ?></span>
            </div>
          </div>
          <div class = "span-11 last header-sm bold prepend-top">
          Estimated End Date:
          </div>
          <div class = "span-11 last header-xlg">
          <?= $application->delivery() ?>
          </div>


          
        </form>
      </div>

      


      <div class = "right-col span-12 last" id = "right-col">
        <div class = "span-12 last interview <?= $acceptable ? '':'tall'?>">
          <? $this->load->view('jobs/interview-thread'); ?>
        </div>
        <? if($acceptable): ?>
          <form id="message-box" name="message-box" action="<?= site_url('freelance/applications/interview') ?>" method="post" enctype="multipart/form-data">  
            <?= form_hidden('job_id', $job->id) ?>
            <?= form_hidden('application_id', $application->id) ?>
            <div class="span-12 grey-background message-box short" id = "message-iputbox">
              <div class = "span-10"><?= form_textarea('body', set_value('body'), 'class="body"') ?>
              </div>
              <div class = "span-2 last float-right"><a class="btn-send action small" href="#" >Send</a>
              </div>
              <div class="span-12 last fileinputs">
                <input name = "attachment" type="file" class="file" />
                <div class="fakefile span-12 last">
                  <span class = "icon-attachment bold">
                  Attachment
                  </span>
                  <span class = "span-1 last hidden" id = "delete-file-icon">
                  <img src = "/application/images/icon/list-item-delete.png">
                  </span>
                  <span class = "span-5 last" id = "upload-file-name">
                  </span>
                </div>
              </div>
              <div class = "span-12 prepend-top align-right hidden" id = "hire-action">
              <a class = "cancel-hire-button action medium" href = "#">Cancel</a>
              <a class = "offer-contract-button action medium" href = "#">Offer Contract</a>
              </div>
            </div>
          </form>
        <? endif ?>
      </div>
    </div>
    </div>
    <? endforeach ?>
  </div>
</div>

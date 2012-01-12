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
      $acceptable = ( !$application->is('hired') and !$application->is('invited') and !$application->is('archived') );
      $hired = ($application->is('hired') or $application->is('completed') or $application->is('finalized'));
      $pending = $application->is('pending');
    ?>
    <div class="span-24 candidate append-bottom" id = "candidate">
      <div id = "candidate-header" class = "span-24 last grey-background">
        <div class="span-3 last container align-center"  id = "avatar-container">
          <a href="<?= site_url('profile/'.$candidate->_uri->user_name.'/') ?>" class="font-blue">
            <img src="<?= $candidate->avatar() ?>" width = '60px' id = "<?= $job->title . $application->id ?>" alt ="&nbsp"/>
          </a>
          <? $badge = $candidate->htwApproved(); ?>
          <? if( $badge ): ?>
            <img src="<?= $badge->url(); ?>" class="approval_badge" alt="">
            <div class="approval_badge_tooltip"><?= $badge->_html->description ?></div>
          <? endif ?>
        </div>
        <div class="span-22 last container" id = "title-container">
          <div class="span-10 last" id = "user-title">
            <div class = "span-10 header-lg last">
            <a href="<?= site_url('profile/'.$candidate->user_name) ?>" title="view candidate"><strong><?= $candidate->_html->displayName(false) ?></strong></a>,

            <?= $candidate->_html->title ?>
            </div>
            <div class = "span-18">
              <div class="span-1 last"><img src="<?= site_url('application/images/flags/'.$candidate->address()->country()->_uri->flag()) ?>" alt="flag of <?= $candidate->address()->country()->_html->name ?>" title="<?= $candidate->address()->country()->_html->name ?>" /></div>
              <div class="span-3 header-sm"><?= $candidate->address()->country()->_html->name ?></div>
                <? if( $application->invited ): ?>
                  <div class = "span-6 last icon-invitation-applied">
                    <? if( $application->is('hired') ): ?>
                    <?=$candidate->_html->displayName(false) . ' Is Hired. ' ?>
                    <? elseif($application->is('pending')): ?>
                    <?= 'Job Offer Sent.'?>
                    <? else: ?>
                    <?=$candidate->_html->displayName(false) . ' Has Applied. ' ?>
                    <? endif ?>
                  </div>
                <? endif ?>
              </div>
            </div>

            <div class="span-11 last prepend-top1">
      <? // @todo : normalize spans ?>
              <div class = "span-<?= ( $application->is('completed') or $application->is('finalized') ) ? '5' : '8' ?> last align-right" id = "rating-container">
              &nbsp;
                <div class = "bold span-5 last hidden" id = "width-180">Rate this applicant(optional):
                </div>
                <div id = "ratings" class = "span-5 last hidden">
                  <? for ( $k = 1; $k <= 5; $k++ ): ?>
                    <?= form_radio('', $k, '', 'class="star"') ?>
                  <? endfor ?>
                </div>

                  <? if( $acceptable and !$pending and !$hired ): ?>
                    <a href="<?= site_url('freelance/applications/reject/'.$application->id) ?>" title="Decline application" id = "decline-link" class = "span-3-5">Decline Application</a>
                  <? endif ?>
              </div>

              <? if( $acceptable and !$pending and !$hired ) : ?>
                <div class = "span-3 last">
                <a href="#" title="hire candidate" class="action-tab span-3 align-right" id = "hire-button">Hire</a>
                </div>

              <? elseif( $hired ): ?>
                <? if( $application->is('hired') ): ?>
                <div class = "span-3 last header-xlg align-right" id = "offer-container">Hired</div>
                <? elseif( $application->is('completed') or $application->is('finalized') ): ?>
                <div class = "span-6 last header-xlg align-right" id = "offer-container">Work Completed</div>
                <? endif ?>
                <div class = "span-11" id = "hired-actions">
                  <a href = "<?= site_url('freelance/assignments/view/'.$application->assignment()->id.'/') ?>" id = "head">View Contract </a>
                  <span id = "divider"></span>
                  <div class = "span-6" id = "expand-collapse">
                    <div class = "span-4"><a href = "#" id = "head">Expand Full Application</a></div>
                    <div class = "toggler span-2">
                    </div>
                  </div>
                </div>
              <? elseif( $pending ): ?>
                <div class = "span-3 last header-xlg align-right" id = "offer-container">Pending</div>
                <div class = "span-13 align-right" id = "pending-text">
                Your job offer has been sent, please wait for <a href="<?= site_url('profile/'.$candidate->user_name) ?>" title="view candidate"><?= $candidate->_html->displayName(false) ?></a> to respond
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
              <? if( $job->isFixed() ): ?>
              <div class = "title span-4 last">Upfront Payment:</div>
              <? endif ?>
              <div class = "header span-5 last"><?= $application->delivery() ?></div>
              <? $increment = $job->isHourly() ? ' / hr' : ($job->isPerUnit() ? ' / '.(empty($job->unit_name) ? 'unit' : $job->unit_name) : '') ?>
              <div class = "header span-3 last"><?= money($application->bid(), true).$increment ?></div>
              <? if( $job->isFixed() ): ?>
              <div class = "title span-3 last"><?= $application->upfrontPayment() ?></div>
              <? endif ?>
              <? if( false ): ?>
                <div class = "warning span-11">
                  <span class = "span-5 last">Note: this is after the employer's estimated end date.</span>
                </div>
              <? endif ?>
              <? if( count( $application->files() ) ): ?>
                <div class="span-11 last header-lg prepend-top">Attachment:</div>
                <? foreach( $application->files() as $file ): $file = $fileObj->load( $file ) ?>
                  <a href="<?= $file->link() ?>" id = "application-attachment" class = "span-11"><?= $file->name ?></a>
                <? endforeach ?>
              <? endif ?>
              <div class="span-11 last header-lg prepend-top">Cover Letter:</div>
            </div>
            <div class="span-11 last header-sm append-bottom" id = "coverletter-content read-more"><?= auto_link(nl2br($application->_html->cover_letter)) ?></div>

          </div>

          <form class = "span-11 last hidden" id = "hire-page" action = "<?= site_url('freelance/applications/hireSubmit') ?>" method="post" enctype="multipart/form-data">
          <?= form_hidden('job_id', $job->id) ?>
          <?= form_hidden('application_id', $application->id) ?>
          <div class = "span-11 last">
            <h3>Hire <?= $candidate->_html->displayName(true) ?></h3>
            <div id="position-help" class="zenhelp">
              <img src=<?=site_url('application/images/icon/help.png') ?> alt="Help!"/>
              <div class="hidden zenhelp-content">
                <ul>
                  <li>A descriptive position title will help you keep track of multiple jobs. </li>
                  <li>If you select “I want more applicants” your job will remain public.</li>
                </ul>
              </div>
            </div>
          </div>
          <div class = "span-11 last bold prepend-top2">
          What is the Position Title you would like to give for this job?
          </div>
          <div class = "span-11 last">
          <?= form_input('provider_title',$job->title,'class = "span-7" maxlength = "100"') ?>
          </div>
          <div class = "span-11 last">

          </div>
          <div class = "span-11 last bold prepend-top2">
          Review the following terms and if they are correct, click Offer Contract to notify <?= $candidate->_html->displayName(true) ?> you wish to begin this job.
          </div>
          <div class = "span-11 last prepend-top1">
            <div class = "span-5" id = "term">
              <?
                $amount = $application->terms()->bid;
                $tax = $application->terms()->tax();
                $total = $amount + $tax;
              ?>
              <div class = "span-5 last">
                <span class = "span-3 align-right last">Total Amount:</span>
                <span class = "span-2 align-right last" id = "money"><?= money($amount) ?></span>
              </div>
              <div class = "span-5 last">
                <span class = "span-3 align-right last">+ Tax:</span>
                <span class = "span-2 align-right last" id = "money"><?= money($tax) ?></span>
              </div>
              <div class = "span-5 last bold" id = "sub-total">
                <span class = "span-3 header-sm align-right last">Charged to You:</span>
                <span class = "span-2 align-right last" id = "money"><?= money($total) ?></span>
              </div>
            </div>
            <? if($job->isFixed()): ?>
              <div class = "span-5 last" id = "term">
                <?
                  $up_amount = $application->terms()->upfront_payment ;
                  $up_amount = $up_amount == '' ? 0 : $up_amount;
                  $up_tax = $tax * $application->upfrontpaymentPercent() /100;
                  $up_total = $up_amount + $up_tax;
                ?>
                <div class = "span-5 last">
                  <span class = "span-3 align-right last">Upfront Payment:</span>
                  <span class = "span-2 align-right" id = "money"><?= money($up_amount) ?></span>
                </div>
                <div class = "span-5 last">
                  <span class = "span-3 align-right last">+ Tax:</span>
                  <span class = "span-2 align-right" id = "money"><?= money($up_tax)?></span>
                </div>
                <div class = "span-5 last bold" id = "sub-total">
                  <span class = "span-3 header-sm align-right last">Upfront Total:</span>
                  <span class = "span-2 align-right" id = "money"><?= money($up_total) ?></span>
                </div>
              </div>
            <? endif ?>
          </div>
          <div class = "span-11 prepend-top2">
            <div class = "span-4 last header-sm">
              Estimated End Date:
            </div>
            <div class = "span-7 last header-sm bold">
              <?= $application->delivery() ?>
            </div>
          </div>
          <div class = "span-11 last prepend-top2">
          Would you like to keep this job open to accept more applicants or close the job posting? (You can always repost it later)
          </div>
          <div class = "span-5 last">
            <?= form_radio(array('name'=>'accept_applications', 'id'=>'job-open'.$candidate->id, 'value'=>'1')) ?>
            <?= form_label('I want more applicants', 'job-open'.$candidate->id) ?><br />
            <?= form_radio( array('id'=>'job-close'.$candidate->id,'name'=>'accept_applications'), '0', true); ?>
            <?= form_label('I have enough applicants', 'job-close'.$candidate->id) ?>
          </div>
          <div class = "span-5 last">

          </div>
          <div class = "span-6 prepend-top align-right" id = "hire-action">
            <a class = "cancel-hire-button action small" href = "#">Cancel</a>
            <a class = "offer-contract-button action small" href = "#">Offer Contract</a>
          </div>
          </form>
        </div>

        <div class = "right-col span-12 last" id = "right-col">
          <div class = "span-12 last interview <?= ($acceptable and !$hired) ? '':'tall'?>">
            <? $this->load->view('jobs/interview-thread'); ?>
          </div>
          <? if( $acceptable and !$hired ): ?>
            <form id="message-box" name="message-box" action="<?= site_url('freelance/applications/interview') ?>" method="post" enctype="multipart/form-data">
              <?= form_hidden('job_id', $job->id) ?>
              <?= form_hidden('application_id', $application->id) ?>
              <div class="span-12 grey-background message-box" id = "message-iputbox">
                <div class = "span-12 red bold" id = "error-box">&nbsp</div>
                <div class = "span-10"><?= form_textarea('body', set_value('body'), 'class="body textarea2"') ?>
                </div>

                <div class="span-10 last fileinputs">
                  <input name = "attachment" type="file" class="file" />
                  <div class="fakefile span-10 last">
                    <span class = "client-attachement icon-attachment"><span class = "bold">Attachment</span> <span class="hint">(Max 50MB)</span> </span>
                      <br/>
                      <span class = "span-1 last hidden" id = "delete-file-icon">
                        <img src = "/application/images/icon/list-item-delete.png">
                      </span>
                      <span class = "span-5 last" id = "upload-file-name"></span>
                  </div>
                </div>
                <div class = "span-2 last float-right" id = "send-butt"><a class="btn-send action small" href="#" >Send</a></div>
              </div>
            </form>
          <? endif ?>
        </div>
      </div>
    </div>
    <? endforeach ?>
  </div>
</div>

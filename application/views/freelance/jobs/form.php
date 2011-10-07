<div id="header-yellow">
<div id="header-yellow"></div>
<div id="post-a-job">
  <div class="container">
    <h1>Job Posting</h1>
  </div>
</div>
<div id="content" class="container">
  <div class="span-24 prepend-top">
    <?= form_hidden('all_skills',json_encode($skills) ) ?>
    <div class="span-22 prepend-1 append-1 append-bottom last">
      <form id="job" id="job-form" action="<?= HTW.'freelance/jobs/add' ?>" method="post" enctype="multipart/form-data">
        <div class="span-22 prepend-1 append-1 last append-bottom">
          <div class="span-4 align-right header-lg">
          <?= form_label('Job Title:','title') ?>
          </div>
          <div class="span-10 last">
          <?= form_input('title',set_value('title',$job->title),'class="span-10 required help" maxlength="60"') ?>
          </div>
          <div class="tooltip">
            The job title is the first thing that contractors see when looking at your job posting. Try to be as specific as possible.
          </div>
        </div>

        <div class="span-22 prepend-1 append-1 last append-bottom">
          <div class="span-4 align-right header-lg">
          <?= form_label('Job Category:','category_id') ?>
          </div>
          <div class="span-10 last">
          <?= form_dropdown('category_id',$categories,set_value('category_id',$job->subcategory()->category()->id),'class="required"') ?>
          </div>
        </div>

        <div class="span-22 prepend-1 append-1 last append-bottom">
          <div class="span-4 align-right header-sm">
          <?= form_label('Sub Category:','subcategory_id') ?>
          </div>
          <div class="span-10 last">
          <?= form_hidden('selected_subcategory_id',set_value('subcategory_id',$job->subcategory_id)) ?>
          <select name="subcategory_id" class="required">
            <option>Select One</option>
          </select>
          </div>
        </div>

        <div class="span-22 prepend-1 append-1 last append-bottom">
          <div class="span-4 align-right header-lg">
          <?= form_label('Job Description:','description') ?>
          </div>
          <div class="span-10 last">
          <?= form_textarea('description',set_value('description',$job->description),'class="help" id="description"') ?>
          </div>
          <div class="tooltip">
            <ul>
              <li>Be clear and concise about what kind of help you're looking for.</li>
              <li>Specify detailed job responsibilities.</li>
              <li>Ask for portfolios and other work samples.</li>
              <li>Do not post your contact information.</li>
            </ul>
            <p>
            <strong>Job description template (example)</strong><br/><br/>
            This job's needs and requirements are: ...<br/><br/>
            Other scope or requirements that contractors will need to know include: ...<br/><br/>
            The specific expertise that I require for this project to be a success is/are: ...<br/><br/>
            My expected timeframe for delivery is: ...
            </p>
          </div>
        </div>

        <div class="span-22 prepend-1 append-1 last append-bottom">
          <div class="span-4 align-right header-lg">
          <?= form_label('Skills Required:','skills') ?>
          </div>
          <div class="span-10 last long-field">
          <?= form_input('skills',set_value('skills',commaDelimit($job->skills(),'name'))) ?>
          <br/><span class="hint">Separate with commas.<br/>Ex.: Programming, Photoshop, HTML</span>
          </div>
        </div>

        <div class="span-22 prepend-1 append-1 last append-bottom">
          <div class="span-4 align-right header-lg">
          <?= form_label('Payment Type:', 'type') ?>
          </div>
          <div class="span-10 last align-left">
            <?= form_dropdown('type', $job_types, $job->type, 'id="job_type_dropdown"') ?>
          </div>
        </div>

        <div class="span-22 prepend-1 append-1 last append-bottom">
          <div class="span-4 align-right header-lg">
          <label for="budget" id="budget_label">Estimated Budget:</label>
          </div>
          <div class="span-10 last align-left">
            <strong>$</strong>&nbsp;<?= form_input('budget',set_value('budget', format_number($job->budget, 2)), 'id="budget_input"') ?> <strong>USD</strong>
          </div>
        </div>

        <div class="span-22 prepend-1 append-1 last append-bottom hidden hourly_form">
          <div class="span-4 align-right header-lg">
          <?= form_label('Estimated Delivery:', 'duration') ?>
          </div>
          <div class="span-10 last align-left">
            <?= form_dropdown('duration', $duration_types, $job->duration) ?>
          </div>
        </div>

        <div class="span-22 prepend-1 append-1 last append-bottom hidden hourly_form">
          <div class="span-4 align-right header-lg">
          <?= form_label('Estimated Workload:', 'workload') ?>
          </div>
          <div class="span-10 last align-left">
            <?= form_dropdown('workload', $workload_types, $job->workload) ?>
          </div>
        </div>

        <div class="span-22 prepend-1 append-1 last append-bottom fixed_form">
          <div class="span-4 align-right header-lg">
             <?= form_label('Estimated Duration:','duration') ?>
          </div>
          <div class="span-10 last dependancy align-right">
            <div class="span-3 align-right header-sm">
            <?= form_label('Start Date:&nbsp;','estimated_start_date') ?>
            </div>
            <div class="span-6 last align-left">
            <?= form_input('estimated_start_date',set_value('estimated_start_date',format($job->estimated_start_date,'Y-m-d')),'class="dateISO estimated_start_date"') ?>
            </div>
            <div class="span-3 append-bottom align-right header-sm">
            <?= form_label('End Date:&nbsp;','estimated_end_date') ?>
            </div>
            <div class="span-6 last append-bottom align-left">
            <?= form_input('estimated_end_date',set_value('estimated_end_date',format($job->estimated_end_date,'Y-m-d')),'class="dateISO estimated_end_date"') ?>
            </div>
          </div>
        </div>

        <div class="span-22 prepend-1 append-1 last append-bottom align-right header-sm">
          <div class="span-4">
          <?= form_label('Make job posting private:','private') ?>
          </div>
          <div class="span-10 last">
          <?= form_checkbox(array('name'=>'private', 'id'=>'private','value'=>'1','checked'=>set_checkbox('private','1',$job->isPrivate()))) ?>
          <label for="private" class="hint" style="font-weight:normal">When checked, only contractors you invite can view the job posting</label>
          </div>
        </div>

        <div class="span-22 prepend-1 append-1 last append-bottom">
          <div class="span-4 align-right header-sm">
          <?= form_label('Attachment:','attachment') ?>
          </div>
          <div class="span-10 last">
          <? if( isset($job->file) ): ?>
            <div class="span-11 last" id="file-container">
              <div class="span-9">
                <a href="<?= get_link($this->config->item('container_bucket'),job::$_FILE_BUCKET.'/'.$job->file) ?>" title="file"><?= $job->file ?></a>
              </div>
              <div class="span-2 last">
                <a href="<?= HTW.'freelance/jobs/deleteFile/'.$job->id ?>" title="delete file" id="delete-file">delete</a>
              </div>
            </div>
          <? endif ?>
          <?= form_upload('attachment') ?>
          <span class="hint">&nbsp;Must be less than 4MB</span>
          </div>
        </div>

        <? if ( !$this->auth_user->hasHeardSource() ): ?>
          <div class="span-22 prepend-1 append-1 last append-bottom">
            <div class="span-4 align-right header-sm">
              <?= form_label('How did you hear about HireTheWorld?','heard-about-us') ?>
            </div>
            <div class="span-10 last">
            <div class="span-5 heard-about-us"><?= form_dropdown( 'heard-about-us', $heard_about_us ); ?></div>
            </div>
          </div>
        <? endif ?>

        <?= form_hidden('publish_date') ?>
        <?= form_hidden('id',$job->id) ?>
        <?= form_hidden('draft') ?>
        <div class="align-right append-1 last append-bottom">
          
          <a class = "btn-cancel action" href="<?= site_url() ?>">Cancel</a>
          <? if( $job->exists()) :?>
            <a class = "btn-delete action" href="<?= site_url('freelance/jobs/delete/'.$job->id) ?>" class="delete">Delete</a>
          <? endif ?>
          <? if( !$job->exists() or $job->is('draft') ): ?>
            <a class="btn-save action" href="#">Save for Later</a>
          <? endif ?>
          <a class="btn-submit action" href="#">Publish</a>
        </div>
      </form>
    </div>
    <div class="span-24">
      <ul id="tabs" class="steps">
        <?
          for( $i = 1 ; $i <= 3; $i++ ) {
            if( $step == $i )
              $class[$i] = 'current';
            elseif( $step > $i )
              $class[$i] = 'past';
            else
              $class[$i] = 'future';
          }
        ?>
        <li class="<?= $class[1] ?>"><a href="<?= site_url('freelance/jobs/create/?step=1', true) ?>" id="step1"><span>1</span>Job Description</a></li>
        <li class="<?= $class[2] ?>"><a href="<?= site_url('freelance/jobs/create/?step=2', true) ?>" id="step2"><span>2</span>Select Posting Type</a></li>
        <li class="<?= $class[3] ?>"><a href="<?= site_url('freelance/jobs/create/?step=3', true) ?>" id="step3"><span>3</span>Account Information</a></li>
      </ul>
    </div>

    <?= form_hidden('all_skills',json_encode($skills) ) ?>
    <form id="job-form" action="<?= HTW.'freelance/jobs/add' ?>" method="post" enctype="multipart/form-data">
      <? if( $step == 1 ): ?>
        <? $this->load->view('freelance/jobs/job-description'); ?>
      <? elseif( $step == 2 ): ?>
        <? $this->load->view('freelance/jobs/posting-type'); ?>
      <? elseif( $step == 3 ): ?>
        <? $this->load->view('freelance/jobs/account-information'); ?>
      <? endif ?>
      <?= form_hidden('budget', $job->budget) ?>
      <?= form_hidden('estimated_start_date', $job->estimated_start_date) ?>
      <?= form_hidden('publish_date') ?>
      <?= form_hidden('id', $job->id) ?>
      <?= form_hidden('draft') ?>
      <?= form_hidden('step', $step) ?>
    </form>
  </div>
</div>

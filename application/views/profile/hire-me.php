<?
  // manually create the dropdown list here because we want to exclude users who have withdrawn
  $filteredJobs = array();
  $filteredJobs[0] = "Start a New Project";
  foreach ($openJobs as $k => $v)
  {
    if ( !isset($openRestrictedJobs[$k]) )
    {
      $filteredJobs[$k] = $v;
    }
    elseif ( !in_array($user->id, $openRestrictedJobs[$k]) )
    {
      if ( !isset($openRestrictedJobs[$k]) )
      {
        $filteredJobs[$k] = $v;
      }
      elseif ( !in_array($user->id, $openRestrictedJobs[$k]) )
      {
        $filteredJobs[$k] = $v;
      }
    }
  }
?>
<?= (!$loadJob && $hasDraft) ? form_hidden('showFallr', 'true') : form_hidden('showFallr', 'false') ?>
<? if(!$loadJob && count($filteredJobs) > 2): ?>
<div class="span-23 box container" id="jobSelector">
  <h3 class="span-23">Invite or Start New Project</h3>
  <hr class="dark" />
  <?= form_label('Job Opening', 'job_id', array('class'=>'prepend-top span-4')) ?>
  <?= form_dropdown('job_id', $filteredJobs, '', 'class="prepend-top span-8"') ?>
</div>
<div class="span-23 box hidden container" id="invite-box">
  <h3 class="span-23">Invite <?= $displayName ?> to work</h3>
  <hr class="dark" />
  <div class="span-14 prepend-top">
    <?= form_hidden('candidate_id',$user->id) ?>
    <div>
      <?= form_label('Message (Optional)', 'invite_msg', array('class'=>'span-4')) ?>
      <?= form_textarea('invite_msg','','class = "span-8 append"') ?>
    </div>

    <div class = "span-4 prepend-top align-center right">
      <div class = "span-3">
        <a href = "#" class = "action multi-click send-invitation">Invite</a>
      </div>
    </div>
  </div>
  <div class = "prepend-3 span-7 hidden red" id = "disabled-tooltip">You can only invite contractors once the job is approved.</div>
</div>
<? endif ?>

<div class="span-23 box container <?= (!$loadJob && count($filteredJobs) > 2) ? 'hidden' : '' ?>" id="post-a-job">
  <h3> Offer a Project to <?= $displayName ?>:</h3>

  <? if( !$this->auth_user->loggedIn()): ?>
  <div>
    <div class="prepend-top append-bottom user-form" >
      <?= form_radio(array('name' => 'existing_user', 'value' => 'register', 'checked' => TRUE)) ?>
      <?= form_label('I am a new user', 'existing_user') ?>

      <?= form_radio(array('name' => 'existing_user', 'value' => 'login', 'checked' => FALSE)) ?>
      <?= form_label('I am a returning user', 'existing_user') ?>
    </div>

    <div class="prepend-top append-bottom hidden" >
      <?= $this->load->view('forms/login') ?>
    </div>
    <div class="prepend-top append-bottom" >
      <form id="registration-form" method="post" >
        <?= $this->load->view('forms/registration') ?>
      </form>
    </div>
  </div>
  <? endif ?>

  <div id="job-info">
    <hr class="dark" />

    <?= form_hidden('all_skills',json_encode($skills) ) ?>
    <form id="job-form" action="<?= site_url('freelance/jobs/save') ?>" method="post" enctype="multipart/form-data">
      <div class="append-bottom span-13 append-10">
        <?= form_label('Project Title:', 'title') ?>
        <a href="#" id="title-help" class="zenhelp" title="The project title is the first thing that contractors see when looking at your posting. Try to be as specific as possible."></a>
        <?= form_input( array('id' => 'title', 'name' => 'title', 'class' => 'required description_field jesusbig', 'maxlength' => 60), $job->title ) ?>
      </div>
      <div class="append-bottom span-13 append-10">
        <?= form_label('Project Category:', 'category_id') ?>
        <a href="#" id="category-help" class="zenhelp" title="Choosing the proper category allows contractors to find your project more easily."></a>
        <?= form_dropdown('category_id', $categories, $category_id, 'id="category_id" class="required description_field"') ?>
      </div>
      <div class="append-bottom span-13 append-10">
        <?= form_hidden('selected_subcategory_id', $job->subcategory_id) ?>
        <?= form_label('Project Subcategory:', 'subcategory_id') ?>
        <select id="subcategory_id" name="subcategory_id" class="required description_field">
          <option>Select One</option>
        </select>
      </div>

      <div class="prepend-top append-bottom span-13 append-6">
        <?= form_label('Specify the detailed project requirements. Be clear and concise about what kind of help you’re looking for:','description') ?>
        <a href="#" id="description-help" class="zenhelp" title="What does the task involve? Describe:<ul><li>Detailed project responsibilities and requirements</li><li>Your expected timeline </li><li>What portfolio items or work samples you’re looking for</li></ul><p>Click <a href='http://hiretheworld.zendesk.com/entries/20296186-writing-an-effective-job-title'>here</a> for more information</p><p>Note: To protect you from spam we ask that project postings not include any form of contact information</p>"></a>
        <?= form_textarea( array('id' => 'description','name' => 'description','class' => 'required jesusbig'), $job->description ) ?>
      </div>
      <div class="append-bottom span-13 append-6">
        <?= form_label('Describe what the end deliverables are for your project:','deliverables') ?>
        <a href="#" id="deliverables-help" class="zenhelp" title="When the project is finished, what will it be? Describe:<ul><li>File type</li><li>Functionality</li><li>Other relevant characteristics</li></ul>Click <a href='http://hiretheworld.zendesk.com/entries/20296186-writing-an-effective-job-title'>here</a> for more information"></a>
        <?= form_textarea(array('id' => 'deliverables', 'name' => 'deliverables', 'class' => 'required jesusbig'), $job->deliverables) ?>
      </div>
      <div class="append-bottom span-13 append-10">
        <?= form_label('Skills Required:', 'skills') ?>
        <?= zenhelp('skills', 'Describe the skills you are looking for in a successful applicant. Separate them with a comma “,” to ensure they display properly.') ?>
        <div>E.g. Programming, Photoshop, HTML</div>
        <? $job_skills = extract_subelements_from_array($job->skills(), 'name') ?>
        <?= form_hidden('job_skills', json_encode($job_skills)) ?>
        <? $skills = extract_subelements_from_array($skills, 'name') ?>
        <? $skills = array_unique(array_merge($skills, $job_skills)) ?>
        <select id="skills" class="skills-dropdown" multiple="multiple" name="skills[]" data-placeholder="Choose Skills">
          <? foreach($skills as $skill) : ?>
            <option value="<?= $skill ?>" <?= ( in_array($skill, $job_skills) ) ? 'selected' : '' ?> ><?= $skill ?></option>
          <? endforeach ?>
        </select>
      </div>
      <div class="files span-13 append-10 last prepend-top append-bottom">
        <?= form_label('Upload File(s):') ?>
        <a href="#" class="zenhelp" title="Upload any files you think would be useful for applicants."></a><br /></span>

        <div id="files-container">
        <? foreach($job->files() as $file): ?>
          <div class="span-11 last file">
            <a href="<?= site_url('files/get/').$file->id ?>" class="file" target="_blank"><?= $file->name ?></a>&nbsp;
            <a href="#" class="file-remover" id="<?= $file->id?>">(-) Remove file</a>
          </div>
        <? endforeach  ?>
        </div>
        <?= form_upload('attachment', '', 'class="nosave"') ?><br />
        <span class="hint">File size should be less than 50MB.</span>
      </div>

      <hr />

      <div id="job_types" class="span-23 prepend-top append-bottom">
        <div class="span-23 append-bottom">
          <h2>How would you like to pay?</h2>
        </div>

        <div class="span-7">
          <?= form_dropdown('type', $job_types, $job->type, 'id="choose_job_type" class="required"') ?><span class="required-star">*</span>

          <div class="hourly job_type hidden last span-7">
            <?= form_label('How long will your project last?', 'duration', array('class'=>'lite')) ?>
            <?= form_dropdown('duration', $durations, ($job->isHourly() ? $job->duration : ''), 'id="duration" class="job_type '.($job->isHourly() ? 'required' : '').'"') ?>

            <?= form_label('How many hours a week?', 'workload', array('class'=>'lite')) ?>
            <?= form_dropdown('workload', $workloads, ($job->isHourly() ? $job->workload : ''), 'id="workload" class="job_type '.($job->isHourly() ? 'required' : '').'"') ?>
          </div>
          <div class="per_unit job_type hidden last span-7">
            <?= form_label('Please provide a brief definition of your unit:', 'unit_name', array('class'=>'lite')) ?>
            <?= form_input('unit_name_general', $job->unit_name, 'id="unit_name" maxlength="10"') ?>
          </div>
          <div class="price hidden span-7">
            <?= form_label('What is your '.$pricing_text, 'budget_general', array('class'=>'lite')) ?>
            <span class="dollar">$</span>&nbsp;<?= form_input('budget_general', format_number($job->budget, 2), 'id="budget_general" class="currency price required"') ?> <span>USD</span>
          </div>
        </div>
        <ul class="span-7 append-bottom">
          <li class="job_type fixed span-7">
            <?= form_label('Fixed Budget', 'fixed') ?>
            <p class="hint">Works best if you have a well defined project. Pay in a lump sum or use milestone payments to set a compensation schedule.</p>
          </li>

          <li class="job_type hourly span-7 prepend-top">
            <?= form_label('Hourly Pricing', 'hourly') ?>
            <p class="hint">Perfect for ongoing work and projects with an evolving scope.</p>
          </li>

          <li class="job_type per_unit span-7 prepend-top">
            <?= form_label('Per Unit', 'per_unit') ?>
            <p class="hint">If you have a large amount of repetitive work and want it done fast, this is for you!</p>
          </li>
        </ul>
      </div>
      <span class="hint"><strong>Important: </strong>All fixed budget projects must be a minimum of $10.  Hourly and per-unit rates must be a minimum of $5.</span>

      <hr class="bottom"/>

      <div class="span-23 append-bottom">
        <h2><a href="#" id="advanced_options_toggle">Advanced Options</a></h2>
        <div id="advanced_options" class="hidden">
          <div class="prepend-top span-12 append-10">
            <h3>Start Date:</h3>

            <div class="span-12 append-bottom">
              <?= form_radio( array('id' => 'immediate', 'name'=>'now_or_later', 'value'=>1, 'checked'=> $job->startsImmediately() ) ); ?>
              <?= form_label('Immediately after hiring.', 'immediate') ?>
            </div>

            <div>
              <?= form_radio( array('id' => 'choose', 'name'=>'now_or_later', 'value'=>2, 'checked'=> !$job->startsImmediately() ) ); ?>
              <?= form_label('Choose start date.', 'choose') ?>
              <a href="#" class="zenhelp" title="Use this to give your applicants an idea of when they will be expected to begin working."></a>
              <?= form_input( array('name' => 'chosen_start_date','id' => 'chosen_start_date','value' => format($job->estimated_start_date,'Y-m-d'), 'class' => 'dateISO') ) ?>
            </div>
          </div>
        </div>
      </div>
      <?= form_hidden('cookie_name', $cookie_name, array('class' => 'nosave')) ?>

      <input type="hidden" name="estimated_start_date" value="" class="nosave">
      <input type="hidden" name="unit_name" value="" class="nosave">
      <input type="hidden" name="amount" value="0" class="nosave">
      <? if(count( $this->auth_user->paymentMethods('active') ) === 0 && count( $this->auth_user->paymentMethods('inProgress') ) === 0): ?>
        <input type="hidden" name="budget_type_id" value="" class="nosave">
      <? else: ?>
        <input type="hidden" name="budget_type_id" value="8" class="nosave">
      <? endif ?>
      <input type="hidden" name="budget" value="" class="nosave">
      <input type="hidden" name="private" value="1" class="nosave">
      <input type="hidden" name="hire_me_user_to_invite" value="<?= $user->user_name ?>" class="nosave">
    </form>

    <hr class="dark" />

    <form id="payment-form" action="<?= site_url('freelance/jobs/save') ?>" method="post" enctype="multipart/form-data">
      <? if(count( $this->auth_user->paymentMethods('active') ) === 0 && count( $this->auth_user->paymentMethods('inProgress') ) === 0): ?>
        <div id="payment prepend-top append-bottom">
          <h3>How Shall We Post Your Project?</h3>

          <div class="prepend-1 prepend-top append-bottom" >
            <div class="span-10 append-bottom">
              <?= form_radio(array('name' => 'budget_type', 'value' => '7', 'checked' => TRUE)) ?>
              <?= form_label('Basic (Free)', 'price') ?>
              <div class="prepend-25px hint">A basic posting will pass through a moderation process to ensure it meets our quality standards. You'll need to add a verified payment method before hiring a contractor.</div>
            </div>
            <div class="span-10 append-bottom">
              <?= form_radio(array('name' => 'budget_type', 'value' => '8')) ?>
              <?= form_label('Verified ($10 Deposit towards your project)', 'price') ?>
              <div class="prepend-25px hint">A verified posting uses the $10 deposit to verify your payment method immediately. It also means your project will skip the moderation process, allowing you get your project started sooner.</div>
            </div>
          </div>
        </div>

        <div id="payment-methods" class="hidden container">
          <?= $this->load->view('forms/payment_methods') ?>
        </div>

        <div id="total" class="span-12 append-bottom hidden">
          <h2 class="span-5 last">Total: <span class="total"><?= money( 10 ) ?></span></h2>
        </div>
      <? endif ?>
      <div class="span-16">
        By inviting this contractor, you agree to the HiretheWorld <a href="#">terms of service</a>.
      </div>
      <?= form_hidden('cookie_name', $cookie_name) ?>
    </form>
    <div class="span-24 align-left prepend-top append-bottom">
      <a href="#" class="action multi-click save silver" id="save-for-later">Save for later</a>
      <a href="#" id="hire-me-submit" class="action multi-click">Continue</a>
      <span>Don't worry: You can always edit this stuff later.</span>
    </div>
  </div>
</div>

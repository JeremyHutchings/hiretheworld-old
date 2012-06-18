<div id="job-desc">
  <div class="span-24 frame border container">
    <div class="boxContent">

      <div class="span-22 append-bottom">

        <div class="append-bottom span-13 append-10">
          <?= form_label('Project Title:', 'title') ?>
          <?= zenhelp('title', 'The project title is the first thing that freelancers see when looking at your posting. Try to be as specific as possible.') ?>
          <?= form_input( array(
            'id' => 'title',
            'name' => 'title',
            'class' => 'required description_field jesusbig',
            'maxlength' => 60
          ), $job->title ) ?>
        </div>

        <div class="append-bottom span-13 append-10">
          <?= form_label('Project Category:', 'category_id') ?>
          <?= zenhelp('category', 'Choosing the proper category allows freelancers to find your project more easily.') ?>
          <?= form_dropdown('category_id', $categories, $category_id, 'id="category_id" class="required description_field"') ?>
          <? if( $job->published() ): ?>
            <strong><a href="/designtourney/projects/new/" id="consider-contest" >Consider creating a Design Contest!</a></strong>
          <? endif ?>
        </div>

        <? if( !$job->published() ): ?>
          <div class="notification-message-container notification-class-general span-21 " id="consider-contest">
            <div class="notification-message-content">
              <img src="<?= site_url('application/images/starting-from-265_03.png') ?>" alt="Starting From $265" title="" />
              <h2>Consider starting a Design Contest!</h2>
              <p>Have thousands of designers compete to create your perfect design</p>
              <ul class="ticks">
                <li>See your design concepts within hours</li>
                <li>The average contest receives 100+ unique designs</li>
                <li>Only pay for your favourite design</li>
              </ul>
              <strong><a href="<?= site_url('how-it-works/contests-employers') ?>">Learn more about Design Contests</a></strong>
              <div class="right prepend-top">
                  <a href="#" id="close">No, thanks! I wish to continue posting my design project.</a>
                <a href="<?= site_url('designtourney/projects/new') ?>" class="action">Get Started Now</a>
              </div>
            </div>
          </div>
        <? endif ?>

        <div class="append-bottom span-13 append-10">
          <?= form_hidden('selected_subcategory_id', $job->subcategory_id) ?>
          <?= form_label('Project Subcategory:', 'subcategory_id') ?>
          <select id="subcategory_id" name="subcategory_id" class="required description_field">
            <option>Select One</option>
          </select>
        </div>

        <div class="prepend-top append-bottom span-17 append-6">
          <?= form_label('Specify the detailed project requirements. Be clear and concise about what kind of help you\'re looking for:','description') ?>
          <?= zenhelp('description', 'What does the task involve? Describe:
            <ul><li>Detailed project responsibilities and requirements</li>
                <li>Your expected timeline </li>
                <li>What portfolio items or work samples you\'re looking for</li></ul>
            <p>Click <a href="http://hiretheworld.zendesk.com/entries/20296186-writing-an-effective-job-title">here</a> for more information</p>
            <p>Note: To protect you from spam we ask that project postings not include any form of contact information</p>') ?>
          <?= form_textarea( array(
            'id' => 'description',
            'name' => 'description',
            'class' => 'required jesusbig'
          ), $job->description ) ?>
        </div>

        <div class="append-bottom span-17 append-6">
          <?= form_label('Describe what the end deliverables are for your project:','deliverables') ?>
          <?= zenhelp('deliverables', 'When the project is finished, what will it be? Describe:
              <ul><li>File type</li>
                <li>Functionality</li>
                <li>Other relevant characteristics</li></ul>
              Click <a href="http://hiretheworld.zendesk.com/entries/20296186-writing-an-effective-job-title">here</a> for more information') ?>
          <?= form_textarea( array(
            'id' => 'deliverables',
            'name' => 'deliverables',
            'class' => 'required jesusbig'
          ), $job->deliverables) ?>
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
          <?= zenhelp(false, 'Upload any files you think would be useful for applicants.') ?>
          <br /></span>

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
      </div>

      <hr />

      <div id="job_types" class="span-23 prepend-top append-bottom">

        <div class="span-23 append-bottom">
          <h2>How would you like to pay?</h2>
        </div>

        <div class="span-7">
          <?= form_dropdown('type', $job_types, $job->type, 'id="choose_job_type" class="required"') ?><span class="required-star">*</span>

          <div class="hourly job_type hidden">
            <?= form_label('How long will your project last?', 'duration', array('class'=>'lite')) ?>
            <?= form_dropdown('duration', $duration_types, ($job->isHourly() ? $job->duration : ''), 'id="duration" class="job_type '.($job->isHourly() ? 'required' : '').'"') ?>
          </div>
          <div class="per_unit job_type hidden">
            <?= form_label('Please provide a brief definition of your unit:', 'unit_name', array('class'=>'lite')) ?>
            <?= form_input('unit_name_general', $job->unit_name, 'id="unit_name" maxlength="30"') ?>
          <br />
          </div>


          <?
          $pricing_text = 'budget?';
          switch($job->type)
          {
            case Job::$_FIXED_BUDGET_TYPE:
              $pricing_text = 'total budget?';
              break;
            case Job::$_HOURLY_TYPE:
              $pricing_text = 'rate per hour?';
              break;
            case Job::$_PER_UNIT_TYPE:
              $pricing_text = 'per-unit price?';
              break;
            default:
              $pricing_text = 'budget?';
              break;
          }
          ?>

          <div class="price hidden">
            <?= form_label('What is your '.$pricing_text, 'budget_general', array('class'=>'lite')) ?>
            <div class="clear">
              <?= form_radio('flexible', 'n', $job->budget != null || empty($job->id), 'class="left"') ?><span class="dollar">$</span>&nbsp;<?= form_input('budget_general', format_number($job->budget, 2), 'id="budget_general" class="budget_general currency price required left"') ?> <span class="left">USD</span>
            </div>
            <div class="clear">
              <?= form_radio('flexible', 'y', $job->budget == null && !empty($job->id) , 'id="flexible_y" class="left not-required"') ?><?= form_label("I'm flexible", 'flexible_y', array('class'=>'left not-required radio')) ?>
            </div>
          </div>
        </div>

        <ul class="span-7 append-bottom">
          <li class="job_type fixed span-7">
            <?= form_label('Fixed Budget', 'fixed', array('class'=>'not-required')) ?>
            <p class="hint">Works best if you have a well defined project. Pay in a lump sum or use milestone payments to set a compensation schedule.</p>
          </li>

          <li class="job_type hourly span-7 prepend-top">
            <?= form_label('Hourly Pricing', 'hourly', array('class'=>'not-required')) ?>
            <p class="hint">Allows you to review regular screenshots of your freelancer's work. Perfect for ongoing work and projects with an evolving scope.</p>
          </li>

          <li class="job_type per_unit span-7 prepend-top">
            <?= form_label('Per Unit', 'per_unit', array('class'=>'not-required')) ?>
            <p class="hint">If you have a large amount of repetitive work and want it done fast, this is for you!</p>
          </li>
        </ul>

      </div>
      <? // job_types ?>
      <span class="hint"><strong>Important: </strong>All fixed budget projects must be a minimum of $10.  Hourly and per-unit rates must be a minimum of $5.</span>
      <hr />

      <div class="span-23 append-bottom">

        <h2><a href="#" id="advanced_options_toggle">Advanced Options</a></h2><? // TODO show/hide triangle ?>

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
              <?= zenhelp(false, 'Use this to give your applicants an idea of when they will be expected to begin working.') ?>
              <?= form_input( array(
                'name' => 'chosen_start_date',
                'id' => 'chosen_start_date',
                'value' => format($job->estimated_start_date,'Y-m-d'),
                'class' => 'dateISO') ) ?>
            </div>
          </div>

          <div class="prepend-top span-12 append-10">
            <h3>Project Visibility:</h3>
            <div class="span-12 append-bottom">
              <?= form_radio( array('id' => 'public', 'name'=>'private', 'value'=>0, 'checked'=> !$job->private) ); ?>
              <?= form_label('Public', 'public') ?>
              <?= zenhelp(false, 'Public projects are visible to applicants and search engines. You can hide your project from search engines if you\'d like to minimize your exposure.') ?>
              <br/>
              <? $sej = $job->feature('sej', true); ?>
              <?= form_label('Don\'t allow search engines to view?', 'feature['.$sej->code.']', array('id' => "no_search")) ?>
              <?= form_checkbox(array(
                'name'=>'feature['.$sej->code.']',
                'id'=>'feature['.$sej->code.']',
                'value'=>$sej->id,
                'checked'=> $job->has('sej')
              )) // TODO set this to find no_search ?>
            </div>

            <div class="clear">
              <?= form_radio( array('id' => 'private', 'name'=>'private', 'value'=>1, 'checked'=> $job->private) ); ?>
              <?= form_label('Private', 'private') ?>
              <?= zenhelp(false, 'Private projects do not appear in the browse page and are only visible to freelancers you personally invite to apply to your posting.') ?>
            </div>
          </div>

          <div class="hourly job_type workload hidden prepend-top span-12 append-10">
            <h3>Maximum hours per week:</h3>
              <div class="span-12 append-bottom">
              <?= form_radio('workload_setting', 1, true, 'id="workload_unlimited" class="not-required" ' . ($job->workload == 0 || empty($job->workload) ? 'checked' : '')) ?>
              <?= form_label('Unlimited', 'workload_unlimited', array('class'=>'radio not-required')) ?>
              <br />
              <?= form_radio('workload_setting', 2, false, 'id="workload_limited" class="not-required" ' .  ($job->workload > 0 ? 'checked' : '') ) ?>
              <?= form_label('Limited', 'workload_limited', array('class'=>'radio not-required')) ?>
              <input type="text" name="workload" value="<?= $job->workload > 0 ? $job->workload : '' ?>" class="workload_hours" id="workload_hours" /><?= form_label('hours/week', 'workload_hours', array('class'=>'radio not-required')) ?>
            </div>
          </div>
          <?
          /*
           * Forcing Autobilling to standard settings for hourly jobs
           *
          <div class="prepend-top span-12 append-10 <?= ($job->project_timeline == 0) ? 'hidden' : '' ?>"  id="autobilling-container">
            <h3>Auto-Billing</h3>
            <div class="span-12 append-bottom">
              <?= form_label('Do you want to activate Auto billing?', 'autobill', array('class'=>'lite not-required')) ?>
              <?= form_checkbox('autobill', 1, true, 'class="nosave"'); ?>
              <? // HIDING AUTO-BILLING SETTINGS FOR NOW // ?>
              <div id="autobilling-settings" class="hidden">
                <div class="clear">
                  <? foreach( contract_terms::$_TIMELINE_SETTINGS as $setting=>$title) : ?>
                    <? if( $setting != 0 ) : ?>
                      <? $checked = ( ($job->project_timeline == 0 && $setting == 1) || $job->project_timeline == $setting) ?>
                      <?= form_radio( array('id' => 'timeline_' . $setting, 'name'=>'project_timeline', 'value'=>$setting, 'checked'=> $checked) ); ?>
                      <?= form_label($title, 'timeline_' . $setting) ?>
                    <? endif ?>
                  <? endforeach ?>
                </div>
                <?= form_label('Interval (minutes)', 'interval', array('class'=> 'lite')) ?>
                <?= form_input('interval', '10', 'maxlength = 3') ?>
                <?= zenhelp(false, 'Frequency of updates required.') ?>
              </div>
            </div>
          </div>
          */ ?>
        </div>
      </div>
      <hr class="hidden" />
      <? // advanced_options ?>

      <div class="span-24 align-left prepend-top append-bottom">
        <? if( !$job->published() ): ?>
          <a href="#" class="action multi-click save silver" id="save-for-later">Save for later</a>
        <? endif ?>
        <a href="#" id="from-job-description" class="action confirm">Continue</a>
        <span>Don't worry: You can always edit this stuff later.</span>
      </div>

    </div>

  </div>
</div>

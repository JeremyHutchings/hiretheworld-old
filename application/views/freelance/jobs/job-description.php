<div id="job-desc">
  <div class="span-24 box container">
    <div class="boxContent">

      <div class="span-22 append-bottom">

        <div class="append-bottom span-13 append-10">
          <?= form_label('Job Title:', 'title') ?>
          <?= form_input( array(
            'id' => 'title',
            'name' => 'title',
            'class' => 'required help description_field jesusbig',
            'maxlength' => 60
          ), $job->title ) ?>

          <div class="hidden help-content">
            <p>The job title is the first thing that contractors see when looking at your job posting. Try to be as specific as possible.</p>
          </div>
        </div>

        <div class="append-bottom span-13 append-10">
          <?= form_label('Category:', 'category_id') ?>
          <?= form_dropdown('category_id', $categories, $job->subcategory()->category()->id, 'id="category_id" class="required description_field"') ?>
          <? if( $job->published() ): ?>
            <strong><a href="/designtourney/projects/new/" id="consider-contest" >Consider creating a Design Contest!</a></strong>
          <? endif ?>
        </div>

        <? if( !$job->published() ): ?>
          <div class="notification-message-container notification-class-general span-21 " id="consider-contest">
            <div class="notification-message-content">
              <img src="<?= site_url('mkt/images/satisfaction-guarantee.png') ?>" alt="Satisfaction Guaranteed" title="" />
              <h2>Consider creating a Design Contest!</h2>
              <p>Have thousands of designers compete to create your perfect design</p>
              <ul class="ticks">
                <li>See your design concepts within hours</li>
                <li>The average contest receives 100+ unique designs</li>
                <li>Only pay for your favourite design</li>
                <li>Starting from only $265</li>
              </ul>
              <div class="right">
                <strong>
                  <a href="#" id="close">No, thanks! I wish to continue posting my design job.</a>
                </strong>
                <a href="<?= site_url('designtourney/projects/new') ?>" class="action">Get Started Now</a>
              </div>
            </div>
          </div>
        <? endif ?>

        <div class="append-bottom span-13 append-10">
          <?= form_hidden('selected_subcategory_id', $job->subcategory_id) ?>
          <?= form_label('Subcategory:', 'subcategory_id') ?>
          <select id="subcategory_id" name="subcategory_id" class="required description_field">
            <option>Select One</option>
          </select>
        </div>

        <div class="prepend-top append-bottom span-17 append-6">
          <?= form_label('Specify the detailed job requirements. Be clear and concise about what kind of help you\'re looking for:','description') ?>
          <?= form_textarea( array(
            'id' => 'description',
            'name' => 'description',
            'class' => 'required jesusbig help'
          ), $job->description ) ?>

          <div class="hidden help-content">
            <ul>
              <li>Be clear and concise about what kind of help you're looking for.</li>
              <li>Specify detailed job responsibilities.</li>
              <li>Ask for portfolios and other work samples.</li>
              <li>Do not post your contact information.</li>
            </ul>
            <p><strong>Job description template (example)</strong></p>
            <p>This job's needs and requirements are: ...</p>
            <p>Other scope or requirements that contractors will need to know include: ...</p>
            <p>The specific expertise that I require for this project to be a success is/are: ...</p>
            <p>My expected timeframe for delivery is: ...</p>
          </div>
        </div>

        <div class="append-bottom span-17 append-6">
          <?= form_label('Describe what the end deliverables are for your job:','deliverables') ?>
          <?= form_textarea( array(
            'id' => 'deliverables',
            'name' => 'deliverables',
            'class' => 'required jesusbig'
          ), $job->deliverables) ?>
        </div>

        <div class="append-bottom span-13 append-10">
          <?= form_label('Skills Required:', 'skills') ?>
          <div>Separate with commas. E.g. Programming, Photoshop, HTML</div>
          <?= form_input('skills', commaDelimit($job->skills(), 'name'), 'class="description_field" id="skills"') ?>
        </div>

        <div class="files span-13 append-10 last prepend-top append-bottom">
          <?= form_label('Upload File(s)') ?>
          <span>Upload any files you think would help your job posting.<br /></span>
          <? foreach($job->files() as $file): $file = $fileObj->load($file) ?>
            <a href="<?= $file->link() ?>" class="file" name="<?= $file->id ?>" target="_blank"><?= $file->name ?></a>
            <a href="#" class="file-remover" name="<?= $file->id?>">(-) Remove file</a>
            <hr />
          <? endforeach  ?>
          <?= form_upload('file_1', '', 'class="nosave"') ?><br />
          <span class="hint">File size should be less than 50MB.</span>
        </div>
      </div>

      <hr />

      <div id="job_types" class="span-23 prepend-top append-bottom">

        <div class="span-23 append-bottom">
          <h2>Choose your job type:</h2>
        </div>

        <div class="span-7">
          <?= form_dropdown('type', $job_types, $job->type, 'id="choose_job_type" class="required"') ?>

          <div class="hourly job_type <?= $job->isHourly() ? '' : 'hidden' ?>">
            <?= form_label('How long will your job last?', 'duration', array('class'=>'lite')) ?>
            <?= form_dropdown('duration', $duration_types, $job->duration, 'id="duration" class="job_type '.($job->isHourly() ? 'required' : '').'"') ?>

            <?= form_label('How many hours a week?', 'workload', array('class'=>'lite')) ?>
            <?= form_dropdown('workload', $workload_types, $job->workload, 'id="workload" class="job_type '.($job->isHourly() ? 'required' : '').'"') ?>
          </div>
          <div class="per_unit job_type <?= $job->isPerUnit() ? '' : 'hidden' ?>">
            <?= form_label('Please provide a brief definition of your unit:', 'unit_name', array('class'=>'lite')) ?>
            <?= form_input('unit_name', $job->unit_name, 'id="unit_name" maxlength="10"') ?>
          <br />
          </div>


          <?
          $pricing_text = 'money';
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
              $pricing_text = 'money?';
              break;
          }
          ?>

          <div class="price <?= $job->isUnknown() ? 'hidden' : '' ?>">
            <?= form_label('What is your '.$pricing_text, 'budget', array('class'=>'lite')) ?>
            <span class="dollar">$</span>&nbsp;<?= form_input('budget_general', format_number($job->budget, 2), 'id="budget_general" class="currency price required"') ?> <span>USD</span>
          </div>
        </div>

        <ul class="span-7 append-bottom">
          <li class="job_type fixed span-7">
            <?= form_label('Fixed Budget', 'fixed', array('class' => ($job->isFixed() and !$job->isUnknown() ? '' : 'hint'))) ?>
            <p class="hint">Works best if you have a well defined project. Pay in a lump sum or use milestone payments to set a compensation schedule.</p>
          </li>

          <li class="job_type hourly span-7 prepend-top">
            <?= form_label('Hourly Pricing', 'hourly', array('class' => ($job->isHourly() and !$job->isUnknown() ? '' : 'hint'))) ?>
            <p class="hint">Perfect for ongoing work and jobs with an evolving scope.</p>
          </li>

          <li class="job_type per_unit span-7 prepend-top">
            <?= form_label('Per Unit', 'per_unit', array('class' => ($job->isPerUnit() and !$job->isUnknown() ? '' : 'hint'))) ?>
            <p class="hint">If you have a large amount of repetitive work and want it done fast, this is for you!</p>
          </li>
        </ul>

      </div>
      <? // job_types ?>
      <span class="hint"><strong>Important: </strong>All jobs must be a minimum of $5</span>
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
              <?= form_input( array(
                'name' => 'chosen_start_date',
                'id' => 'chosen_start_date',
                'value' => format($job->estimated_start_date,'Y-m-d'),
                'class' => 'dateISO') ) ?>
            </div>
          </div>

          <div class="prepend-top span-12 append-10">
            <h3>Job Visibility:</h3>
            <div class="span-12 append-bottom">
              <?= form_radio( array('id' => 'public', 'name'=>'private', 'value'=>0, 'checked'=> !$job->private) ); ?>
              <?= form_label('Public', 'public') ?>
              <p class="hint">Everyone and search engines can see the posting.</p>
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
              <p class="hint">Only contractors you invite to this job will see the posting.</p>
            </div>
          </div>

        </div>
      </div>
      <hr class="hidden" />
      <? // advanced_options ?>

      <div class="span-24 align-left prepend-top append-bottom">
        <? if( !$job->published() ): ?>
          <a href="#" class="action save silver" id="save-for-later">Save for later</a>
        <? endif ?>
        <a href="#" id="from-job-description" class="action confirm">Continue</a>
        <span>Don't worry: You can always edit this stuff later.</span>
      </div>

    </div>

  </div>
</div>

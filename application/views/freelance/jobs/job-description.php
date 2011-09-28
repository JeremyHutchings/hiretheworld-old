
<div id="job-description" class="container">
  <div class="span-24 box">
    <div class="boxContent">

      <div class="span-22 append-bottom">

        <div class="append-bottom span-13 append-10">
          <?= form_label('Job Title:', 'title') ?>
          <?= form_input( array(
            'id' => 'title',
            'name' => 'title',
            'class' => 'required description_field tip',
            'maxlength' => 60,
            'title' => 'The job title is the first thing that contractors see when looking at your job posting. Try to be as specific as possible.'
          ), $job->title ) ?>
        </div>

        <div class="append-bottom span-13 append-10">
          <?= form_label('Category:', 'category_id') ?>
          <?= form_dropdown('category_id', $categories, set_value('category_id', $job->subcategory()->category()->id), 'class="required"') ?>
        </div>

        <div class="append-bottom span-13 append-10">
          <?= form_label('Subcategory:', 'subcategory_id') ?>
          <?= form_hidden('selected_subcategory_id', set_value('subcategory_id', $job->subcategory_id)) ?>
          <select name="subcategory_id" class="required">
            <option>Select One</option>
          </select>
        </div>

        <div class="prepend-top append-bottom span-17 append-6">
          <?= form_label('Specify the detailed job requirements. Be clear and concise about what kind of help you\'re looking for:','description') ?>
          <?= form_textarea( array(
            'id' => 'description',
            'name' => 'description',
            'class' => 'tip',
            'title' => '
            <ul>
              <li>Be clear and concise about what kind of help you\'re looking for.</li>
              <li>Specify detailed job responsibilities.</li>
              <li>Ask for portfolios and other work samples.</li>
              <li>Do not post your contact information.</li>
            </ul>
            <p>
            <strong>Job description template (example)</strong><br/><br/>
            This job\'s needs and requirements are: ...<br/><br/>
            Other scope or requirements that contractors will need to know include: ...<br/><br/>
            The specific expertise that I require for this project to be a success is/are: ...<br/><br/>
            My expected timeframe for delivery is: ...
            </p>'
          ), $job->description ) ?>
        </div>

        <div class="append-bottom span-17 append-6">
          <?= form_label('Describe what the end deliverables are for your job:','deliverable') ?>
          <?= form_textarea( array(
            'id' => 'deliverable',
            'name' => 'deliverable'
          ), $job->description ) // TODO need to create new field ?>
        </div>

        <div class="append-bottom span-13 append-10">
          <?= form_label('Skills Required:', 'skills') ?>
          <span>Separate with commas. E.g. Programming, Photoshop, HTML</span>
          <?= form_input('skills', set_value('skills', commaDelimit($job->skills(), 'name'))) ?>
        </div>

        <div class="files span-13 append-10 last prepend-top append-bottom">
          <?= form_label('Upload File(s)') ?>
          <span>Upload any files you think would help your job posting.</span>
          <? /* foreach($job->files() as $file): $file = $fileObj->load($file) ?>
            <a href="<?= $file->link() ?>" class="file" name="<?= $file->id ?>" target="_blank"><?= $file->name ?></a>
            <a href="#" class="file-remover" name="<?= $file->id?>">(-) Remove file</a>
            <hr />
          <? endforeach */ ?>
          <?= form_upload('file_1', '', '') ?>
          <div>
            <a href="#">Add more</a>
          </div>
        </div>
      </div>

      <hr />

      <div id="job_types" class="span-22 prepend-top append-bottom">

        <div class="span-22 append-bottom">
          <h2>Choose your job type:</h2>
        </div>

        <ul class="job_types span-23 append-bottom">
          <li class="span-7">
            <?= form_radio( array(
              'id' => 'hourly',
              'name'=>'type'
            ), '1' ); ?>
            <?= form_label('Hourly Pricing', 'hourly') ?>
            <p class="hint">Perfect for ongoing work and jobs with an evolving scope.</p>

            <?= form_label('How long will your job last?', 'duration', array('class'=>'lite')) ?>
            <?= form_dropdown('duration', $duration_types, $job->duration) ?>

            <?= form_label('How many hours a week?', 'workload', array('class'=>'lite')) ?>
            <?= form_dropdown('workload', $workload_types, $job->workload) ?>

            <?= form_label('What is the rate per hour?', 'budget_input', array('class'=>'lite')) ?>
            <span class="dollar">$</span>&nbsp;<?= form_input('budget',set_value('budget', format_number($job->budget, 2)), 'id="budget_input" class="price"') ?> <span>USD</span>
            <? // TODO rating bar ?>
          </li>

          <li class="span-7">
            <?= form_radio( array('id' => 'fixed', 'name'=>'type'), '0' ); ?>
            <?= form_label('Fixed Budget', 'fixed') ?>
            <p class="hint">Works best if you have a well defined project. Pay in a lump sum or use milestone payments to set a compensation schedule.</p>

            <?= form_label('What is your total budget?', 'budget_input', array('class'=>'lite')) ?>
            <span class="dollar">$</span>&nbsp;<?= form_input('budget',set_value('budget', format_number($job->budget, 2)), 'id="budget_input" class="price"') ?> <span>USD</span>
          </li>

          <li class="span-7 last">
            <?= form_radio( array('id' => 'per_unit','name'=>'type'), '0' ); ?>
            <?= form_label('Per Unit', 'per_unit') ?>
            <p class="hint">If you have a large amount of repetitive work and want it done fast, this is for you!</p>

            <?= form_label('What is your per-unit price?', 'budget_input', array('class'=>'lite')) ?>
            <span class="dollar">$</span>&nbsp;<?= form_input('budget',set_value('budget', format_number($job->budget, 2)), 'id="budget_input" class="price"') ?> <span>USD</span>
          </li>
        </ul>
      </div>
      <? // job_types ?>

      <hr />

      <div id="advanced_options">

        <a href="#"><h2 id="advanced_options_toggle">Advanced Options</h2></a> <? // TODO show/hide triangle ?>

        <div>

          <div class="prepend-top append-bottom span-12 append-10">
            <h3>Start Date:</h3>

            <?= form_radio( array('id' => 'immediate', 'name'=>'now_or_later'), '1' ); ?>
            <?= form_label('Immediately after hiring', 'immediate') ?>

            <?= form_radio( array('id' => 'choose', 'name'=>'now_or_later'), '0' ); ?>
            <?= form_label('Choose start date.', 'choose') ?>
            <?= form_input( array(
              'id' => 'estimated_start_date', 
              'value' => set_value('estimated_start_date', format($job->estimated_start_date,'Y-m-d')),
              'extra' => 'class="dateISO"') ) ?>
          </div>

          <div class="append-bottom span-12 append-10">
            <h3>Job Visibility:</h3>

            <?= form_radio( array('id' => 'public', 'name'=>'visibility'), '1' ); ?>
            <?= form_label('Public', 'immediate') ?>
            <p class="hint">Everyone and search engines can see the posting.</p>
            <?= form_label('Don\'t allow search engines to view?', 'no_search') ?>
            <?= form_checkbox(array(
              'name'=>'no_search', 
              'id'=>'no_search',
              'value'=>'1',
              'checked'=>set_checkbox('no_search','1',$job->isPrivate()))) // TODO set this to find no_search ?>

            <?= form_radio( array('id' => 'private', 'name'=>'start_date'), '0' ); ?>
            <?= form_label('Private', 'choose') ?>
            <p class="hint">Only contractors you invite to this job will see the posting.</p>
          </div>
        </div>

      </div>

    </div>
    <? // advanced_options ?>

  </div>
</div>

<div id="job-desc">
  <div class="span-24 frame border container">
    <div class="boxContent">

      <div class="span-23">

        <h2>1. Describe your project</h2>

        <div class="span-20 last">
          <?= zenhelp('title', 'The project title is the first thing that freelancers see when looking at your posting. Try to be as specific as possible.') ?>
          <?= form_input( array(
            'id' => 'title',
            'name' => 'title',
            'class' => 'required description_field jesusbig has_counter',
            'maxlength' => 60,
            'placeholder' => 'Project Name'
          ), $job->title ) ?>
        </div>

        <div class="span-20 last">
          <?= zenhelp('description', 'What does the task involve? Describe:
            <ul><li>Detailed project responsibilities and requirements</li>
                <li>Your expected timeline</li>
                <li>What portfolio items or work samples you\'re looking for</li></ul>
            <p>Click <a href="http://hiretheworld.zendesk.com/entries/20296186-writing-an-effective-job-title">here</a> for more information</p>
            <p>Note: To protect you from spam we ask that project postings not include any form of contact information</p>') ?>
          <?= form_textarea( array(
            'id' => 'description',
            'name' => 'description',
            'class' => 'required jesusbig',
            'placeholder' => 'Specify the detailed project requirements. Be clear and concise about what kind of help you\'re looking for.'
          ), $job->description ) ?>
        </div>

        <div class="prepend-top append-bottom span-17">
          <?= form_checkbox( array('id' => 'private', 'name'=>'private', 'value'=>1, 'checked'=> $job->private) ); ?>
          <?= form_label('Private Project', 'private') ?>
          <?= zenhelp('private', 'Private projects do not appear in the browse page and are only visible to freelancers you personally invite to apply to your posting.') ?>
        </div>

        <div class="append-bottom span-13">
          <?= form_label('Project Category:', 'category_id') ?>
          <?= zenhelp('category', 'Choosing the proper category allows freelancers to find your project more easily.') ?>
          <?= form_dropdown('category_id', $categories, $category_id, 'id="category_id" class="required description_field"') ?>
          <? if( $job->published() ): ?>
            <strong><a href="/designtourney/projects/new/" id="consider-contest" >Consider creating a Design Contest!</a></strong>
          <? endif ?>
        </div>

        <div class="append-bottom span-13">
          <?= form_label('Skills Required:', 'skills') ?>
          <?= zenhelp('skills', 'Describe the skills you\'re looking for in a successful applicant.') ?>
          <div>E.g. Programming, Photoshop, HTML</div>
          <? $job_skills = extract_subelements_from_array($job->skills(), 'name') ?>
          <?= form_hidden('job_skills', json_encode($job_skills)) ?>
          <? $skills = extract_subelements_from_array($skills, 'name') ?>
          <? $skills = array_unique(array_merge($skills, $job_skills)) ?>
          <select id="skills" class="skills-dropdown jesusbig" multiple="multiple" name="skills[]" data-placeholder="Choose Skills">
            <? foreach($skills as $skill) : ?>
              <option value="<?= $skill ?>" <?= ( in_array($skill, $job_skills) ) ? 'selected' : '' ?> ><?= $skill ?></option>
            <? endforeach ?>
          </select>
        </div>
      </div>


      <div id="job_types" class="span-23">

        <h2>2. How would you like to pay?</h2>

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
            <span class="dollar">$</span>&nbsp;<?= form_input('budget_general', format_number($job->budget, 2), 'id="budget_general" class="currency price required"') ?> <span>USD</span>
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

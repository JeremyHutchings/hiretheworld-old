<div id="job-desc">
  <div class="span-24 frame border container">
    <div class="boxContent">

      <fieldset id="job_description_field">
        <legend>1. Describe your project</legend>

        <ul>
          <li class="fieldrow">
            <?= zenhelp('title', 'The project title is the first thing that freelancers see when looking at your posting. Try to be as specific as possible.') ?>
            <?= form_input( array(
              'id' => 'title',
              'name' => 'title',
              'class' => 'required description_field jesusbig has_counter',
              'maxlength' => 60,
              'placeholder' => 'Give your project a name'
            ), $job->title ) ?>
          </li>

          <li class="fieldrow">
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
              'placeholder' => 'Tell our freelance community what you need. Specify the detailed project requirements. Be clear and concise about what kind of help you\'re looking for.'
            ), $job->description ) ?>
          </li>

          <li class="fieldrow flip">
            <?= form_checkbox( array('id' => 'private', 'name'=>'private', 'value'=>1, 'checked'=> $job->private) ); ?>
            <?= form_label('My Project is Private', 'private' ) ?>
            <?= zenhelp('private', 'Private projects do not appear in the browse page and are only visible to freelancers you personally invite to apply to your posting.') ?>
          </li>

          <li class="fieldrow" id="category_field">
            <?= form_label('Project Category:', 'category_id') ?>
            <?= zenhelp('category', 'Choosing the proper category allows freelancers to find your project more easily.') ?>
            <?= form_dropdown('category_id', $categories, $category_id, 'id="category_id" class="required description_field jesusbig"') ?>
            <? if( $job->published() ): ?>
              <strong><a href="/designtourney/projects/new/" id="consider-contest" >Consider creating a Design Contest!</a></strong>
            <? endif ?>
          </li>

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

          <li class="fieldrow" id="skills_field">
            <?= form_label('Skills Required:', 'skills') ?>
            <?= zenhelp('skills', 'Choose the skills you\'re looking for in a successful applicant.') ?>
            <? $job_skills = extract_subelements_from_array($job->skills(), 'name') ?>
            <?= form_hidden('job_skills', json_encode($job_skills)) ?>
            <? $skills = extract_subelements_from_array($skills, 'name') ?>
            <? $skills = array_unique(array_merge($skills, $job_skills)) ?>
            <select id="skills" class="skills-dropdown jesusbig" multiple="multiple" name="skills[]" data-placeholder="Choose skills, so the right people find your project" style="width: 451px;">
              <? foreach($skills as $skill) : ?>
                <option value="<?= $skill ?>" <?= ( in_array($skill, $job_skills) ) ? 'selected' : '' ?> ><?= $skill ?></option>
              <? endforeach ?>
            </select>
            <p class="hint">E.g. Programming, Photoshop, HTML</p>
          </li>
        </ul>
      </fieldset>

      <fieldset id="job_types">
        <legend>2. Choose a fixed budget, or pay hourly</legend>
        <ul>
          <li class="hidden fieldrow flip" id="job_type_hourly_field">
            <?= form_radio( array('id' => 'job_type_hourly', 'name'=>'job_type', 'value'=>1, 'checked'=> $job->type == Job::$_HOURLY_TYPE) ); ?>
            <?= form_label('Pay by the hour <span>$</span>', 'job_type_hourly', array('class'=>'')); ?>
            <?= form_input( array(
              'id' => 'hourly_rate',
              'name' => 'hourly_rate',
              'class' => 'price currency jesusbig',
              'maxlength' => 5,
              'placeholder' => '0'
            ), $job->budget ) ?>
            <p class="hint">Allows you to review regular screenshots of your freelancer's work. Perfect for ongoing work and projects with an evolving scope.</p>
          </li>

          <li class="hidden fieldrow flip">
            <?= form_radio( array('id' => 'job_type_fixed', 'name'=>'job_type', 'value'=>1, 'checked'=> $job->type == Job::$_FIXED_BUDGET_TYPE) ); ?>
            <?= form_label('Fixed budget <span>$</span>', 'job_type_fixed', array('class'=>'')); ?>
            <?= form_input( array(
              'id' => 'fixed_budget',
              'name' => 'fixed_budget',
              'class' => 'price currency jesusbig',
              'maxlength' => 5,
              'placeholder' => '0'
            ), $job->budget ) ?>
            <p class="hint">Works best if you have a well defined project. Pay in a lump sum or use milestone payments to set a compensation schedule.</p>
          </li>
          <li class="fieldrow">
            <div style="float: left; width: 40%;">
              <select name="type" id="choose_job_type" class="required jesusbig ok">
                <option value="h" selected="selected">Pay by the Hour</option>
                <option value="f">Fixed Budget</option>
              </select>
            </div>
            <div style="float: left; width: 60%;">
              <p id="job_type_budget_label">What's your maximum budget?<span id="job-amount" style="float: right;"></span></p>

              <div id="slider"></div>
              <br />
            </div>
            <p id="fixed_budget_hint" class="hint hidden">Works best if you have a well defined project. Pay in a lump sum or use milestone payments to set a compensation schedule.</p>
            <p id="hourly_budget_hint" class="hint hidden">Allows you to review regular screenshots of your freelancer's work. Perfect for ongoing work and projects with an evolving scope.</p>
          </li>
        </ul>
      </fieldset>

      <? $this->load->view('freelance/jobs/new_job_posting-type'); ?>

    </div>
  </div>
</div>

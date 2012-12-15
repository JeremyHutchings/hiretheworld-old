<div id="content" class="hire-container">
  <div class="container">

    <div class="row">
      <div class="page-header">
        <h1 class="span12">Hire <?= $user->displayName() ?></h1>
      </div>
    </div>

    <div class="row">
      <div class="span12">
        <div class="well well-white">

          <form id="hire-form" action="<?= site_url("freelance/jobs/hire_post/{$freelancer_id}/{$project_id}") ?>" method="post">

            <div class="row">
              <div class="span12">
                <legend>1. Describe your project</legend>
              </div>
            </div>

            <div class="row">
              <div class="span12">
                <?= form_input(array('name' => 'title', 'class' => 'span11 required', 'placeholder' => "Give your project a name")) ?>
              </div>
            </div>

            <div class="row">
              <div class="span12">
                <?= form_textarea(array('name' => 'description', 'class' => 'span11 required', 'placeholder' => "Tell the designer what you need. Specify the detailed project requirements. Be clear and concise about what kind of help you're looking for.")) ?>
              </div>
            </div>

            <div class="row">
              <div class="span12">
                <?= form_hidden('job_skills', '') ?>
                <? $skills = extract_subelements_from_array($skills, 'name') ?>
                <select id="skills" class="skills-dropdown span11 validate-hidden" minlength=1 multiple="multiple" name="skills[]" data-placeholder="Which skills will the designer require?">
                  <? foreach ($skills as $skill): ?>
                    <option value="<?= $skill ?>"><?= $skill ?></option>
                  <? endforeach ?>
                </select>
                <p class="hint">E.g. Logo Design, Photoshop, Illustration</p>
              </div>
            </div>



            <div class="row">
              <div class="span12">
                <legend>2. Choose a budget</legend>

                <div style="float: left; width: 40%;">
                  <?= form_hidden('budget', 'NULL') ?>
                  <?= form_hidden('flexible', 'y') ?>

                  <?= form_dropdown('type', array('h' => 'Pay by the Hour', 'f' => 'Fixed Budget'), 'f', ' id="choose_job_type" class="hidden required jesusbig ok" tabindex="6"') ?>
                </div>
                <div style="float: left; width: 50%; padding-right: 10%;">
                  <p id="job_type_budget_label">What's your maximum budget?<span id="job-amount" style="float: right;"></span></p>
                  <div id="slider" tabindex="7"></div>
                  <br />
                  <p class="hint">This is your initial offer to the designer and is subject to negotiation.</p>

                  <p id="fixed_budget_hint" class="hidden hint">Works best if you have a well defined project. Pay in a lump sum or use milestone payments to set a compensation schedule.</p>
                  <p id="hourly_budget_hint" class="hidden hint">Allows you to review regular screenshots of your designer's work. Perfect for ongoing work and projects with an evolving scope.</p>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="span12">
                <legend>3. Invite <?= $user->displayName() ?> to work</legend>
              </div>
            </div>

            <div class="row">
              <div class="span3">
                <button type="submit" class="btn btn-primary btn-large" id="hire-link">Send Invitation</button>
              </div>
            </div>

            <?= form_submit('submit_button','','class="hidden"') ?>
          </form>

        </div>
      </div>
    </div>

  </div>
</div>

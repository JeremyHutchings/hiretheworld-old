  <div class="span-full space-above">
    <strong>Before you submit your design make sure to:</strong>
    <ul>
      <li>Read the design brief</li>
      <li>Review the project discussion and previous entries</li>
      <li>Read the feedback on your previous entries</li>
    </ul>
  </div>

  <div class="span">
    <form id="entry-form" action="<?= site_url('designtourney/entries/process') ?>" method="post" enctype="multipart/form-data">
      <?= form_hidden('contact-complete', (int)$this->auth_user->hasCompleted('contact')) ?>
      <div class="row">
        <div class="span">
          <label class="space-above"><strong>Upload your entry</strong></label>
          <?= form_upload('upload','','class="required"') ?><br />
          <small class="hint">File size should be less than 50MB. Files must be .gif, .jpg, or .png format.</small>
        </div>
      </div>
      <div class="row">
        <div class="span space-above">
          <?= form_label('<strong>Description</strong> ' . zenhelp('description', 'Add a note for the contest holder under your design') . '<br />( <span class="char-count">500</span> characters remaining )', 'description') ?>
          <br />
          <?= form_textarea( array('name' => 'description', 'value' => set_value('description'), 'class' => 'char-count help input-xxlarge', 'maxlength' => '500', 'rows' => 3, 'placeholder' => 'Describe your entry') ) ?>
        </div>
      </div>

      <div class="row">
        <div class="span">
          <?= form_hidden('tags', '') ?>
          <select id="tags" class="tags-dropdown span11 validate-hidden" minlength=1 multiple="multiple" name="tags[]" data-placeholder="Tag your entry">
            <? foreach ($tags as $key => $tag): ?>
              <option value="<?= $tag ?>" <?= (isset($last_tags[$key])) ? 'selected' : '' ?>><?= $tag ?></option>
            <? endforeach ?>
          </select>
          <p class="hint">Add tags to your entry to make it searchable in the logo store <?= zenhelp('tag-entry', 'A tag is a single descriptive word, but you may add as many tags as you like.') ?></p>
        </div>
      </div>

      <? if(!empty($numberOfEntriesToday) && !$this->project->inLastDay() && !$this->project->extended): ?>
        <div class="row">
          <p class="span">You have made <?= $numberOfEntriesToday ?> entr<?= $numberOfEntriesToday > 1 ? 'ies' : 'y'?> today. You may make another <?= 10 - $numberOfEntriesToday ?> entr<?= (10 - $numberOfEntriesToday) > 1 ? 'ies' : 'y'?> to this contest today.</p>
        </div>
      <? endif ?>

      <? // For logo contests, remove the radio button to choose stock images, and replace with 2 checkboxes
         // one for originality and one for no stock images ?>
      <? if (strtolower($project->projectType()->name) == 'logo' ): ?>
        <div class="row">
          <p class="span space-above">
            <strong>No clipart or stock images may be used in logo design entries. <a href="http://help.hiretheworld.com/entries/472469-can-i-use-stock-art-or-other-peoples-royalty-free-designs-in-my-design">Learn More</a></strong>
          </p>
        </div>
        <div class="row">
          <p class="span space-above">
            <strong>Please confirm the following:</strong>
          </p>
        </div>
        <div class="row">
          <div class="span">
            <label class="checkbox">
              <?= form_checkbox(array('name'=>'originality','id'=>'originality','value'=>'original','checked'=>false,'class'=>'required')) ?>
              My Entry is 100% original
              <?= zenhelp('originality', 'HiretheWorld is committed to maintaining the integrity of the creative process. Any designs found to violate copyright will be removed and their owners may face suspension.') ?>
            </label>
          </div>
        </div>
        <div class="row">
          <div class="span">
            <label class="checkbox">
              <?= form_checkbox(array('name'=>'no_stock_photos','id'=>'no_stock_photos','value'=>'original','checked'=>false,'class'=>'required')) ?>
              My Entry does not use stock photos
              <?= zenhelp('stock', 'Stock photos cannot be used in logo design contests under any circumstance. Any designs found to violate this will be removed and their owners may face suspension.') ?>
            </label>
          </div>
        </div>

      <? // Non logo contests use the normal setup ?>
      <? else: ?>
        <div class="row">
          <p class="span">
            <strong>Any stock images or clipart must be declared and licenses checked.</strong>
          </p>
        </div>
        <div class="row">
          <p class="span">
            <strong>Please confirm the following:</strong>
          </p>
        </div>
        <div class="row">
          <div class="span">
            <label class="checkbox">
              <?= form_radio(array('name'=>'originality', 'id'=>'originality', 'value'=>'original', 'checked'=>false, 'class'=>'required')) ?>
              My Entry is 100% original
            </label>
          </div>
        </div>
        <div class="row">
          <div class="span">
            <label class="checkbox">
              <?= form_radio(array('name'=>'originality', 'id'=>'originalitynot', 'value'=>'clip-stock', 'checked'=>false, 'class'=>'required')) ?>
              Entry contains images that are not my own
            </label>
          </div>
        </div>
        <div class="row hidden append-bottom" id="clipart">
          <div class="span" id="add-more-div">
            <a href="#" id="add_more">Add another URL</a>
          </div>
        </div>

        <? // Contests that involve materials which get printed have a checkbox to indicate the file is designed for 300 DPI printing and fits a CMYK gamut ?>
        <? if ($project->projectType()->isPrintedType()): ?>
          <div class="row">
            <div class="span">
              <label class="checkbox">
                <?= form_checkbox(array('name'=>'printer_safe', 'id'=>'printer_safe', 'value'=>'printer_safe', 'checked'=>false, 'class'=>'required')) ?>
                My entry is made at 300 DPI and is visible in CMYK
              </label>
            </div>
          </div>
        <? endif ?>
      <? endif ?>
      <div class="row">
        <div class="span">
          <label class="checkbox">
            <?= form_checkbox(array('name'=>'design_brief', 'id'=>'design_brief', 'value'=>'design_brief', 'checked'=>false, 'class'=>'required')) ?>
            I have read the design brief
            <?= zenhelp('brief', 'Reading the design brief is the best way to get a sense of what the contest holder is looking for and is mandatory if you hope to compete for the top prize.') ?>
          </label>
        </div>
      </div>
      <div class="row">
        <div class="span">
          <label class="checkbox">
            <?= form_checkbox(array('name'=>'user_agreement', 'id'=>'user_agreement', 'value'=>1, 'checked'=>false, 'class'=>'required')) ?>
            I agree with the terms of the HiretheWorld.com <a href="https://<?= $this->config->item('container_bucket') ?>.s3.amazonaws.com/user_agreement.pdf" target="_blank">User agreement</a>
            <?= zenhelp('agreement', 'Please read the User Agreement to ensure you understand the rules and regulations of the contest.') ?>
          </label>
        </div>
      </div>

      <? // Agree to follow Code of Conduct ?>
      <? if( !$this->auth_user->hasAgreedCodeOfConduct('designtourney') ): ?>
      <div class="row">
        <div class="span">
          <label class="checkbox">
            <?= form_checkbox(array('name'=>'code_of_conduct', 'id'=>'code_of_conduct', 'value'=>'code_of_conduct', 'checked'=>false, 'class'=>'required')) ?>
            I have read and accepted the HiretheWorld.com <a href="http://hiretheworld.zendesk.com/entries/20247661-contractor-code-of-conduct" target="_blank">Code of Conduct</a>
          </label>
        </div>
      </div>
      <? endif ?>
      <?= form_hidden('disclaimer') ?>
      <?= form_hidden('project_id', $project->id) ?>
      <?= form_hidden('designer_id', $this->auth_user->id) ?>
      <? if( $project->has('see') ): ?>
        <?= form_hidden('private', '1') ?>
      <? else: ?>
        <?= form_hidden('private', '0') ?>
      <? endif ?>

      <? if( !$this->auth_user->hasCompleted('contact') ): ?>
        <div class="row">
          <div class="span space-above">
            <h3>We need a little extra information since this is your first contest entry.</h3>
            <? if( !$this->auth_user->loggedIn() ): ?>
              <br/><h3>Already have a HiretheWorld account? <a href="<?= site_url('/users/login') ?>">Login here.</a></h3>
            <? endif ?>

            <? $this->load->view('forms/registration'); ?>

            This information will only be used by HiretheWorld staff and will not be shared with third parties. Click to view our <a href="http://hiretheworld.zendesk.com/entries/20691726-what-is-hiretheworld-s-privacy-policy" target="_blank">Privacy Policy</a>.
          </div>
        </div>
      <? endif ?>
    </form>
  </div>

  <div class="span-full">
    <a href="#" class="action btn btn-xlarge btn-primary" id="submit-entry">Submit</a>
  </div>

  <div class="span">
    <small class="hint"><b>Note</b>: An entry may be deleted within one hour of being submitted. After that, it may only be <a href="http://hiretheworld.zendesk.com/entries/20777253-withdrawn-versus-deleted-contest-entries" target="_blank">withdrawn</a>.</small>
  </div>

  <div class="row hidden source">
    <div class="span-3">
      <?= form_label('Source URL', 'url[]') ?>
    </div>
    <div class="span-7 text-left">
      <?= form_input('url[]', '', 'class="url required"') ?>
    </div>
    <div class="span-1 text-left">
      <?= form_checkbox(array('name'=>'must_purchase[0]', 'id'=>'must_purchase[0]', 'value'=>0)) ?>
    </div>
    <div class="span-3">
      <?= form_label('Must Purchase', 'must_purchase[0]') ?>
    </div>
    <div class="span-6 text-left hidden price">
      <?= form_dropdown('munit[]', array('$' => '$', 'Credits' => 'Credits'), '$') ?>
      <?= form_input('price[]', '', 'class="required digits price-box"') ?>
    </div>
    <div class="span-2 last">
      <a href="#" class="remove">remove</a>
    </div>
  </div>

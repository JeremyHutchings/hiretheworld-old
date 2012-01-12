<div class="span-22 prepend-1 append-1 prepend-top append-bottom last">
  <div class="span-22 last append-bottom">
    <strong>Before you submit your design make sure to:</strong>
    <ul>
      <li>Read the <a href="<?= site_url('designtourney/project/'.url_title($project->name).'/brief/').$project->id ?>">design brief</a></li>
      <li>Review the project discussion</li>
      <li>Read the feedback on your previous entries</li>
    </ul>
  </div>
  <div class="span-22 last">
    <form id="entry-form" action="<?= site_url('designtourney/entries/process') ?>" method="post" enctype="multipart/form-data">
      <?= form_hidden('contact-complete', (int)$this->auth_user->hasCompleted('contact')) ?>
      <div class="span-22 last append-bottom">
        <div class="span-9">
          <?= form_label('Upload your entry') ?><br />
          <?= form_upload('upload','','class="required"') ?><br />
          <span class="hint">File size should be less than 50MB and a 1:1 pixel ratio. Files must be .gif, .jpg, or .png format.</span>
        </div>
        <div id="upload-help" class="zenhelp">
          <img src=<?=site_url('application/images/icon/help.png') ?> alt="Help!"/>
          <div class="hidden zenhelp-content">Ensure your entry is square (1:1 pixel ratio) or your entry will not display properly.</div>
        </div>
      </div>
      <div class="span-22 last append-bottom">
        <div class="span-9">
          <?= form_label('Description<br />( <span class="char-count">500</span> characters remaining )', 'description') ?><br />
          <?= form_textarea('description',set_value('description'),'class="char-count help" maxlength="500"') ?>
        </div>
        <div id="description-help" class="zenhelp">
          <img src=<?=site_url('application/images/icon/help.png') ?> alt="Help!"/>
          <div class="hidden zenhelp-content">Add a note for the contest holder under your design</div>
        </div>
      </div>

      <? // For logo contests, remove the radio button to choose stock images, and replace with 2 checkboxes
         // one for originality and one for no stock images ?>
      <? if (strtolower($project->projectType()->name) == 'logo' ): ?>
        <div class="span-22 last append-bottom">
          <strong>Please confirm the following:</strong>
        </div>
        <div class="span-22 last">
          <div class="span-1">
            <?= form_checkbox(array('name'=>'originality','id'=>'originality','value'=>'original','checked'=>false,'class'=>'required')) ?>
          </div>
          <div class="span-21 last">
            <?= form_label('My Entry is 100% original','originality') ?>
          </div>
          <div id="originality-help" class="zenhelp">
            <img src=<?=site_url('application/images/icon/help.png') ?> alt="Help!"/>
            <div class="hidden zenhelp-content">HiretheWorld is committed to maintaining the integrity of the creative process. Any designs found to violate copyright will be removed and their owners may face suspension.</div>
          </div>
        </div>
        <div class="span-22 last">
          <div class="span-1">
            <?= form_checkbox(array('name'=>'no_stock_photos','id'=>'no_stock_photos','value'=>'original','checked'=>false,'class'=>'required')) ?>
          </div>
          <div class="span-21 last">
            <?= form_label('My Entry does not use stock photos','no_stock_photos') ?>
          </div>
          <div id="stock-help" class="zenhelp">
            <img src=<?=site_url('application/images/icon/help.png') ?> alt="Help!"/>
            <div class="hidden zenhelp-content">Stock photos cannot be used in logo design contests under any circumstance. Any designs found to violate this will be removed and their owners may face suspension.</div>
          </div>
        </div>

      <? // Non logo contests use the normal setup ?>
      <? else: ?>
        <div class="span-22 last append-bottom">
          <strong>Any stock images or clipart must be declared to the project leader</strong>
        </div>
        <div class="span-22 last append-bottom">
          <strong>Please confirm the following:</strong>
        </div>
        <div class="span-22 last">
          <div class="span-1">
            <?= form_radio(array('name'=>'originality', 'id'=>'originality', 'value'=>'original', 'checked'=>false, 'class'=>'required')) ?>
          </div>
          <div class="span-21 last">
            <?= form_label('My Entry is 100% original', 'originality') ?>
          </div>
        </div>
        <div class="span-22 last append-bottom">
          <div class="span-1">
            <?= form_radio(array('name'=>'originality', 'id'=>'originalitynot', 'value'=>'clip-stock', 'checked'=>false, 'class'=>'required')) ?>
          </div>
          <div class="span-21 last">
            <?= form_label('Entry contains images that are not my own', 'originalitynot') ?>
          </div>
        </div>
        <div class="span-22 last hidden append-bottom" id="clipart">
          <div class="span-22 last" id="add-more-div">
            <a href="#" id="add_more">Add another URL</a>
          </div>
        </div>

        <? // Contests that involve materials which get printed have a checkbox to indicate the file is designed for 300 DPI printing and fits a CMYK gamut ?>
        <? if ($project->projectType()->isPrintedType()): ?>
          <div class="span-22 last">
            <div class="span-1">
              <?= form_checkbox(array('name'=>'printer_safe', 'id'=>'printer_safe', 'value'=>'printer_safe', 'checked'=>false, 'class'=>'required')) ?>
            </div>
            <div class="span-21 last">
              <?= form_label('My entry is made at 300 DPI and is visible in CMYK', 'printer_safe') ?>
            </div>
          </div>
        <? endif ?>
      <? endif ?>
      <div class="span-22 last">
        <div class="span-1">
          <?= form_checkbox(array('name'=>'design_brief', 'id'=>'design_brief', 'value'=>'design_brief', 'checked'=>false, 'class'=>'required')) ?>
        </div>
        <div class="span-21 last">
          <?= form_label('I have read the design brief', 'design_brief') ?>
        </div>
        <div id="brief-help" class="zenhelp">
            <img src=<?=site_url('application/images/icon/help.png') ?> alt="Help!"/>
            <div class="hidden zenhelp-content">Reading the design brief is the best way to get a sense of what the contest holder is looking for and is mandatory if you hope to compete for the top prize.</div>
        </div>
      </div>
      <div class="span-22 last">
        <div class="span-1">
          <?= form_checkbox(array('name'=>'user_agreement', 'id'=>'user_agreement', 'value'=>1, 'checked'=>false, 'class'=>'required')) ?>
        </div>
        <div class="span-21 last">
          <label for="user_agreement">I agree with the terms of the HiretheWorld.com <a href="https://<?= $this->config->item('container_bucket') ?>.s3.amazonaws.com/user_agreement.pdf" target="_blank">User agreement</a></label>
        </div>
        <div id="brief-help" class="zenhelp">
            <img src=<?=site_url('application/images/icon/help.png') ?> alt="Help!"/>
            <div class="hidden zenhelp-content">Please read the User Agreement to ensure you understand the rules and regulations of the contest.</div>
        </div>
      </div>

      <? // Agree to follow Code of Conduct ?>
      <? if( !$this->auth_user->hasAgreedCodeOfConduct('designtourney') ): ?>
      <div class="span-22 last">
        <div class="span-1">
          <?= form_checkbox(array('name'=>'code_of_conduct', 'id'=>'code_of_conduct', 'value'=>'code_of_conduct', 'checked'=>false, 'class'=>'required')) ?>
        </div>
        <div class="span-21 last">
          <label for="code_of_conduct">I have read accepted HiretheWorld.com <a href="http://hiretheworld.zendesk.com/entries/20247661-contractor-code-of-conduct" target="_blank">Code of Conduct</a></label>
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
        <div class="span-18 last prepend-top frame grey align-center">
          <div class="span-16">
            <h3>We need a little extra information since this is your first contest entry.</h3>
            <? if( !$this->auth_user->loggedIn() ): ?>
              <br/><h3>Already have a HiretheWorld account? <a href="<?= site_url('/users/login') ?>">Login here.</a></h3>
            <? endif ?>
          </div>
          <? $this->load->view('users/registration-widget'); ?>

          <div class="hint span-16 append-bottom">
            This information will only be used by HiretheWorld staff and will not be shared with third parties. Click to view our <a href="http://hiretheworld.zendesk.com/entries/20691726-what-is-hiretheworld-s-privacy-policy" target="_blank">Privacy Policy</a>.
          </div>
        </div>
      <? endif ?>
    </form>
  </div>

  <div class="span-3 append-19 prepend-top last">
    <a href="#" class="action" id="submit-entry">Submit</a>
  </div>

  <div class="span-22 prepend-top last">
    <span class="hint"><b>Note</b>: An entry may be deleted within one hour of being submitted. After that, it may only be <a href="http://hiretheworld.zendesk.com/entries/20777253-withdrawn-versus-deleted-contest-entries" target="_blank">withdrawn</a>.</span>
  </div>

  <div class="span-22 last hidden source">
    <div class="span-3">
      <?= form_label('Source URL', 'url[]') ?>
    </div>
    <div class="span-7 text-left">
      <?= form_input('url[]', '', 'class="required"') ?>
    </div>
    <div class="span-1 text-left">
      <?= form_checkbox(array('name'=>'must_purchase[0]', 'id'=>'must_purchase[0]', 'value'=>0)) ?>
    </div>
    <div class="span-3">
      <?= form_label('Must Purchase', 'must_purchase[0]') ?>
    </div>
    <div class="span-6 text-left hidden price">
      $<?= form_input('price[]', '', 'class="digits"') ?>
    </div>
    <div class="span-2 last">
      <a href="#" class="remove">remove</a>
    </div>
  </div>
</div>

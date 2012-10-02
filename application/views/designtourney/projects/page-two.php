<div id="start-new-contest">
  <div class="container">
    <!--- Page Header Starts -->
    <div class="page-header">
      <div class="row">
        <h1 class="span10">Post Your <?= $project_type_name ?> Design Contest</h1>
        <div class="span2 text-right guarantee-badge">
          <img src="https://ddx0up2kmekjw.cloudfront.net/images/new-wrapper/money-back.png" alt="100% Money Back Guarantee" />
        </div>

      </div>
    </div>

    <!-- Progress Steps Start -->
    <div class="row" id="steps">
      <div class="inactive span first">
        <span class="step">1</span>
        What Do You Need?
      </div>
      <div class="active span">
        <span class="step">2</span>
        Design Brief
      </div>
      <div class="inactive span">
        <span class="step">3</span>
        Review &amp; Finalize
      </div>
    </div>

    <div class="row" id="project-brief-step-two">
      <div class="span12">
        <div class="well well-white" id="brief-data">
          <div class="row">
            <p class="span5 return">
              <a href="<?= site_url('start-a-design-contest/'.$project_type_url_name.'/'.$project->id.'/') ?>"><i class="icon-back"></i> Want to change the project name or type?</a>
            </p>
          </div>

          <!-- Project name -->
          <div class="row">
            <form class="span11" id="step-two-form" method="post" action="<?= site_url('designtourney/projects/uploadFile') ?>" enctype="multipart/form-data">
              <?
                if( $project_type_url_name == 'book-cover' )
                  $org_book_name = 'book';
                else
                  $org_book_name = 'organization';
              ?>
              <?= form_label('Tell us a little bit about your '.$org_book_name, 'question_38') ?>
              <span class="help-block">Help text for this goes here</span>
              <?= form_textarea( array('name'=>'question_38', 'id'=>'question_38', 'class'=>'span9 session required save-field', 'rows'=>2, 'value'=>$project->getAnswer(38)) ) ?>

              <? $project_industries = extract_subelements_from_array($project->industries(), 'niche_name') ?>
              <?= form_hidden('project_industries', json_encode($project_industries)) ?>
              <? $industries = extract_subelements_from_array($industries, 'niche_name') ?>
              <? $industries = array_unique(array_merge($industries, $project_industries)) ?>

              <?
                if( $project_type_url_name == 'book-cover' )
                  $org_book_industry = 'In what genre would you classify your book?';
                else
                  $org_book_industry = 'In which industry does your organization operate?';
              ?>
              <?= form_label($org_book_industry, 'industries') ?>
              <span class="help-block">Help text for this goes here</span>
              <select id="industries" class="industries-dropdown save-field required" multiple="multiple" name="industries[]" data-placeholder=" " style="width:882px;">
                <? foreach($industries as $industry) : ?>
                  <option value="<?= $industry ?>" <?= ( in_array($industry, $project_industries) ) ? 'selected' : '' ?> ><?= $industry ?></option>
                <? endforeach ?>
              </select>

              <?= form_label('Who is your target audience', 'question_39') ?>
              <span class="help-block">Help text for this goes here</span>
              <?= form_textarea( array('name'=>'question_39', 'id'=>'question_39', 'class'=>'span9 session required save-field', 'rows'=>2, 'value'=>$project->getAnswer(39)) ) ?>

              <?= form_label('What values should your design communicate?', 'slider_questions') ?>
              <? foreach( $sliderQuestions as $slider ): $label = explode ( ', ', $slider->question_text ); ?>
                <?
                  $slider_val = $project->getAnswer($slider->id);
                  if ( empty($slider_val) ) $slider_val = 50;
                ?>

                <div class="row slider-questions">
                  <div class="span1 slider-label"><?=$label[0]?></div>
                  <div class="span7">
                    <div id="question_<?= $slider->id ?>" class="value-slider"></div>
                  </div>
                  <div class="span1 slider-label"><?=$label[1]?></div>
                </div>
                <input type="hidden" name="question_<?= $slider->id ?>" value="<?= $slider_val ?>" class="required">
              <? endforeach ?>

              <div class="row">
                <div class="modal hide" id="progress-modal">
                  <div class="modal-body">
                    <p class="bold status">Preparing to upload your file!</p>
                    <div class="progress progress-striped">
                      <div class="bar"></div>
                    </div>
                  </div>
                </div>
                <div id="upload-file-box" class="span9 <?= count($project->files())? '' : 'hide' ?>">
                  <p>Drag a file here or <a href="#" id="file-open-link">select from a folder</a>
                  <input type="file" id="upload_button" class="hide" />
                <div id="file-list">
                  <? foreach( $project->files() as $file ): $file = $fileObj->load( $file ) ?>
                    <p>
                      <a href="<?= $file->link() ?>" target="_blank"><?= $file->name ?></a> [ <a href="<?= site_url('files/delete/'.$file->id) ?>" class="delete-file">delete</a> ]
                    </p>
                  <? endforeach ?>
                </div>
                </div>
              </div>

              <div id="customer-experience-box" class="<?= $project->getAnswer(42) != ''? '' : 'hide' ?>">
                <?= form_label('Desired impression on audience', 'question_42') ?>
                <span class="help-block">What would you want to hear from someone that sees your <?= strtolower($project_type_name) ?></span>
                <?= form_textarea( array('name'=>'question_42', 'id'=>'question_42', 'class'=>'span9 save-field', 'rows'=>2, 'value'=>$project->getAnswer(42)) ) ?>
              </div>

              <div id="example-links-box" class="<?= $project->getAnswer(380) != ''? '' : 'hide' ?>">
                <?= form_label('Provide some links to examples you like', 'question_380') ?>
                <span class="help-block">Lilnks to examples you like</span>
                <?= form_textarea( array('name'=>'question_380', 'id'=>'question_380', 'class'=>'span9 save-field', 'rows'=>2, 'value'=>$project->getAnswer(380)) ) ?>
              </div>

              <div id="logo-style-box" class="<?= $project->hasStylePrefs()? '' : 'hide' ?>">
                <?= form_label('What style(s) of logo would you like?') ?>
                <? for( $i = 0; $i < count($logo_styles); $i++ ): $style = $logo_styles[$i]; ?>
                  <? if( $i%2 == 0 ): ?>
                    <div class="row">
                  <? endif ?>
                  <div class="span5">
                    <label>
                      <?= form_checkbox(array('name'=>'style_id[]', 'id'=>'style_id_'.$style->id, 'value'=>$style->id, 'class'=>'save-field', 'checked'=>( $project->hasStyle( $style ) || !$project->hasStylePrefs() ))); ?>
                      <?= $style->name ?>
                      <br />
                      <small><?= $style->description ?></small>
                      <br />
                      <img src="<?= site_url('application/images/projects/'. $style->image_name) ?>"/>
                    </label>
                  </div>
                  <? if( $i%2 == 1 ): ?>
                    </div>
                  <? endif ?>
                <? endfor ?>
              </div>

              <div id="must-haves-box" class="<?= $project->getAnswer(44) != ''? '' : 'hide' ?>">
                <?= form_label('Must-have Design elements', 'question_44') ?>
                <span class="help-block">help text</span>
                <?= form_textarea( array('name'=>'question_44', 'id'=>'question_44', 'class'=>'span9 save-field', 'rows'=>2, 'value'=>$project->getAnswer(45)) ) ?>
              </div>

              <div id="additional-comments-box" class="<?= $project->getAnswer(45) != ''? '' : 'hide' ?>">
                <?= form_label('Do you have any addtional comments for our designers', 'question_45') ?>
                <span class="help-block">Additional comments you'd like to tell our designers</span>
                <?= form_textarea( array('name'=>'question_45', 'id'=>'question_45', 'class'=>'span9 save-field', 'rows'=>2, 'value'=>$project->getAnswer(45)) ) ?>
              </div>

              <div class="row">
                <hr />
                <div id="more-project-details" class="span11">
                  <h3>More Project Details</h3>
                  <div class="row">
                    <label class="span3 checkbox">
                      <?= form_checkbox( array('name'=>'upload-files', 'id'=>'upload-files', 'checked'=>count($project->files()) > 0 ) ) ?> Upload files
                    </label>
                    <label class="span3 checkbox">
                      <?= form_checkbox( array('name'=>'customer-experience', 'class'=>'save-field', 'id'=>'customer-experience', 'data-for'=>'question_42', 'checked'=>$project->getAnswer(42) != '') ) ?>Desired impression on audience
                    </label>
                    <label class="span3 checkbox">
                      <?= form_checkbox( array('name'=>'example-links', 'class'=>'save-field', 'id'=>'example-links', 'data-for'=>'question_380', 'checked'=>$project->getAnswer(380) != '') ) ?>Links to examples you like
                    </label>
                  </div>
                  <div class="row">
                    <label class="span3 checkbox">
                      <?= form_checkbox( array('name'=>'logo-styles', 'id'=>'logo-styles', 'class'=>'save-field', 'data-for'=>'style_id[]', 'checked'=>$project->hasStylePrefs() ) ) ?>Logo styles
                    </label>
                    <label class="span3 checkbox">
                      <?= form_checkbox( array('name'=>'must-haves', 'id'=>'must-haves', 'class'=>'save-field', 'data-for'=>'question_44', 'checked'=>$project->getAnswer(380) != '' ) ) ?>Must-have design elements
                    </label>
                    <label class="span3 checkbox">
                      <?= form_checkbox( array('name'=>'additional-comments', 'data-for'=>'question_45', 'class'=>'save-field', 'id'=>'additional-comments', 'checked'=>$project->getAnswer(45) != '') ) ?>Add more info
                    </label>
                  </div>
                </div>
              </div>
              <?= form_hidden('project_type_id', $project_type_id) ?>
              <?= form_hidden('project_id', $project->id) ?>
            </form>
          </div>

          <div class="row">
            <div class="pull-right">
              <a href="<?= site_url('start-a-design-contest/'.$project_type_url_name) ?>" data-step="3" class="btn btn-success btn-xlarge save-and-continue">Save and Continue</a>
            </div>
          </div>
        </div>

        <!-- Contact Us -->
        <div class="row tips" id="contact-us">
          <p class="span2 offset3 handwriting slanted arrow-right">
                Got questions?
          <p class="phone-number span2">
            1 888 771 9675
            <br />
            <small>9am to 5pm PST</small>
          </p>
          <p class="span2 handwriting arrow-left visible-desktop">
            We're here to help!
          </p>
        </div>
      </div>
    </div>

    <!-- Just some space at the bottom -->
    <div class="span big-space"></div>
  </div>
</div>
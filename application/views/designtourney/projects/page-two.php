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
          <? if( !$editing ): ?>
            <div class="row">
              <p class="span11 return">
                <a href="<?= site_url('start-a-design-contest/'.$project_type_url_name.'/'.$project->id.'/') ?>" id="return-link"><i class="icon-back"></i> Want to change the project name or type?</a>
              </p>
            </div>
          <? endif ?>

          <!-- Project name -->
          <div class="row">
            <form class="span11" id="step-two-form" method="post" action="<?= site_url('designtourney/projects/uploadFile') ?>" enctype="multipart/form-data">
              <?
                if( $project_type_url_name == 'book-cover' )
                  $org_book_name = 'book';
                else
                  $org_book_name = 'organization';
              ?>
              <? $question = $project->question('organization_description'); ?>
              <?= form_label('Tell us a little bit about your '.$org_book_name, 'question_'.$question->id) ?>
              <?= form_textarea( array('name'=>'question_'.$question->id, 'id'=>'question_'.$question->id, 'class'=>'span9 session required save-field', 'rows'=>2, 'value'=>$project->getAnswer($question->id), 'maxlength'=>$question->max_length) ) ?>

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

              <hr />
              <?= form_label($org_book_industry, 'industries') ?>
              <select id="industries" class="industries-dropdown save-field required desktop-hidden" multiple="multiple" name="industries[]" data-placeholder="Start typing" style="width:882px;">
                <? foreach($industries as $industry) : ?>
                  <option value="<?= $industry ?>" <?= ( in_array($industry, $project_industries) ) ? 'selected' : '' ?> ><?= $industry ?></option>
                <? endforeach ?>
              </select>

              <hr />

              <? $question = $project->question('audience_description'); ?>
              <?= form_label('Who is your target audience?', 'question_'.$question->id) ?>
              <?= form_textarea( array('name'=>'question_'.$question->id, 'id'=>'question_'.$question->id, 'class'=>'span9 session required save-field', 'rows'=>2, 'value'=>$project->getAnswer($question->id), 'maxlength'=>$question->max_length) ) ?>

              <hr />

              <?= form_label('What values should your design communicate?', 'slider_questions') ?>
              <? $first = 'first'; ?>
              <? foreach( $sliderQuestions as $slider ): $label = explode ( ', ', $slider->question_text ); ?>
                <?
                  $slider_val = $project->getAnswer($slider->id);
                  if ( empty($slider_val) ) $slider_val = 50;
                ?>

                <div class="row slider-questions <?= $first ?>">
                  <div class="span1 slider-label"><?=$label[0]?></div>
                  <div class="span7">
                    <div id="question_<?= $slider->id ?>" class="value-slider"></div>
                  </div>
                  <div class="span1 slider-label"><?=$label[1]?></div>
                </div>
                <input type="hidden" name="question_<?= $slider->id ?>" value="<?= $slider_val ?>" class="required">
                <? $first = ''; ?>
              <? endforeach ?>

              <? if( $project_type_url_name == 'website' ): ?>
                <hr />
                <?= form_label('How many pages do you need designed?', 'question_103') ?>
                <p class="help-block">Designers will compete on the homepage, then provide additional pages in wrap up</p>
                <?
                  $num_pages = $project->question( 'number_of_pages' );
                  $options = (object) json_decode( $num_pages->options );
                ?>
                <div id="num-pages">
                  <? foreach( $options as $option ): ?>
                    <label>
                      <?= form_radio( array('name'=>'question_'.$num_pages->id, 'id'=>'option_'.$option->value, 'class'=>'required save-field', 'value'=>$option->value, 'checked'=>( $project->getAnswer( $num_pages->id ) == $option->value )) ) ?>
                      <?= $option->text ?>
                    </label>
                  <? endforeach ?>
                </div>
              <? elseif( $project_type_url_name == 'book-cover'): ?>
                <hr />
                <? $question = $project->question('dimensions'); ?>
                <?= form_label('What are the dimensions of your book cover?', 'question_'.$question->id) ?>
                <?= form_textarea( array('name'=>'question_'.$question->id, 'id'=>'question_'.$question->id, 'class'=>'span9 save-field required', 'rows'=>2, 'value'=>$project->getAnswer($question->id), 'maxlength'=>$question->max_length) ) ?>
              <? elseif( $project_type_url_name == 'business-card' ): ?>
                <hr />
                <? $question = $project->question('information'); ?>
                <?= form_label('What information would you like displayed on your business card?', 'question_'.$question->id) ?>
                <?= form_textarea( array('name'=>'question_'.$question->id, 'id'=>'question_'.$question->id, 'class'=>'span9 save-field required', 'rows'=>2, 'value'=>$project->getAnswer($question->id), 'maxlength'=>$question->max_length) ) ?>
                <hr />
                <? $question = $project->question('dimensions'); ?>
                <?= form_label('What are the dimensions of your business card?', 'question_'.$question->id) ?>
                <?= form_textarea( array('name'=>'question_'.$question->id, 'id'=>'question_'.$question->id, 'class'=>'span9 save-field required', 'rows'=>2, 'value'=>$project->getAnswer($question->id), 'maxlength'=>$question->max_length) ) ?>
              <? elseif( $project_type_url_name == 'packaging' ): ?>
                <hr />
                <? $question = $project->question('dimensions'); ?>
                <?= form_label('What are the dimensions of your packaging?', 'question_'.$question->id) ?>
                <?= form_textarea( array('name'=>'question_'.$question->id, 'id'=>'question_'.$question->id, 'class'=>'span9 save-field required', 'rows'=>2, 'value'=>$project->getAnswer($question->id), 'maxlength'=>$question->max_length) ) ?>
              <? endif ?>
              <div class="row">
                <div class="modal hide" id="progress-modal">
                  <div class="modal-body">
                    <p class="bold status">Preparing to upload your file!</p>
                    <div class="progress progress-striped">
                      <div class="bar"></div>
                    </div>
                  </div>
                </div>


                <div class="span11 <?= count($project->files())? '' : 'hide' ?>">
                  <hr />
                  <a class="pull-right close-button" href="#" data-target="#upload-files">
                    <img src="https://ddx0up2kmekjw.cloudfront.net/images/new-wrapper/cancel-button.png" alt="close button" />
                  </a>
                  <label>Do you have any files you want to share with our designers?</label>
                </div>

                <div id="upload-file-box" class="span9 <?= count($project->files())? '' : 'hide' ?>">
                  <p class="text-center"><a href="#" id="file-open-link"><img src="https://ddx0up2kmekjw.cloudfront.net/images/new-wrapper/arrow-down-big.png" alt="arrow down" /> Click here to Upload a File</a>
                  <input type="file" id="upload_button" class="hide" name="file" multiple="true" />
                <div id="file-list">
                  <? foreach( $project->files() as $file ): $file = $fileObj->load( $file ) ?>
                    <p>
                      <a href="<?= $file->link() ?>" target="_blank"><?= $file->name ?></a> [ <a href="<?= site_url('files/delete/'.$file->id) ?>" class="delete-file">delete</a> ]
                    </p>
                  <? endforeach ?>
                </div>
                </div>
              </div>

              <? $question = $project->question('audience_comment') ?>
              <div id="customer-experience-box" class="<?= $project->getAnswer($question->id) != ''? '' : 'hide' ?>">
                <hr />
                <a class="pull-right close-button" href="#" data-target="#customer-experience">
                  <img src="https://ddx0up2kmekjw.cloudfront.net/images/new-wrapper/cancel-button.png" alt="close button" />
                </a>
                <?= form_label('Desired impression on audience', 'question_'.$question->id) ?>
                <?= form_textarea( array('name'=>'question_'.$question->id, 'id'=>'question_'.$question->id, 'class'=>'span9 save-field', 'rows'=>2, 'value'=>$project->getAnswer($question->id), 'maxlength'=>$question->max_length) ) ?>
              </div>

              <? $question = $project->question('example_links') ?>
              <div id="example-links-box" class="<?= $project->getAnswer($question->id) != ''? '' : 'hide' ?>">
                <hr />
                <a class="pull-right close-button" href="#" data-target="#example-links">
                  <img src="https://ddx0up2kmekjw.cloudfront.net/images/new-wrapper/cancel-button.png" alt="close button" />
                </a>
                <?= form_label('Provide some links to examples you like', 'question_'.$question->id) ?>
                <?= form_textarea( array('name'=>'question_'.$question->id, 'id'=>'question_'.$question->id, 'class'=>'span9 save-field', 'rows'=>2, 'value'=>$project->getAnswer($question->id), 'maxlength'=>$question->max_length) ) ?>
              </div>

              <? if( $project_type_url_name == 'logo' ): ?>
                <div id="logo-style-box" class="<?= $project->hasStylePrefs()? '' : 'hide' ?>">
                  <hr />
                  <a class="pull-right close-button" href="#" data-target="#logo-styles">
                    <img src="https://ddx0up2kmekjw.cloudfront.net/images/new-wrapper/cancel-button.png" alt="close button" />
                  </a>
                  <?= form_label('What style(s) of logo would you like?') ?>
                  <div id="logo-style-rows">
                    <? for( $i = 0; $i < count($logo_styles); $i++ ): $style = $logo_styles[$i]; ?>
                      <? if( $i%2 == 0 ): ?>
                        <div class="row">
                      <? endif ?>
                      <div class="span5">
                        <label>
                          <?= form_checkbox(array('name'=>'style_id[]', 'id'=>'style_id_'.$style->id, 'value'=>$style->id, 'class'=>'save-field', 'checked'=>( $project->hasStyle( $style ) || !$project->hasStylePrefs() ))); ?>
                          <?= $style->name ?>
                          <small><p><?= $style->description ?></p></small>
                          <img src="<?= site_url('application/images/projects/'. $style->image_name) ?>"/>
                        </label>
                      </div>
                      <? if( $i%2 == 1 ): ?>
                        </div>
                      <? endif ?>
                    <? endfor ?>
                  </div>
                </div>
              <? endif ?>

              <? $question = $project->question('specific_request') ?>
              <div id="must-haves-box" class="<?= $project->getAnswer($question->id) != ''? '' : 'hide' ?>">
                <hr />
                <a class="pull-right close-button" href="#" data-target="#must-haves">
                  <img src="https://ddx0up2kmekjw.cloudfront.net/images/new-wrapper/cancel-button.png" alt="close button" />
                </a>
                <?= form_label('Must-have Design elements', 'question_'.$question->id) ?>
                <?= form_textarea( array('name'=>'question_'.$question->id, 'id'=>'question_'.$question->id, 'class'=>'span9 save-field', 'rows'=>2, 'value'=>$project->getAnswer($question->id), 'maxlength'=>$question->max_length) ) ?>
              </div>

              <? $question = $project->question('additional_comments') ?>
              <div id="additional-comments-box" class="<?= $project->getAnswer($question->id) != ''? '' : 'hide' ?>">
                <hr />
                <a class="pull-right close-button" href="#" data-target="#additional-comments">
                  <img src="https://ddx0up2kmekjw.cloudfront.net/images/new-wrapper/cancel-button.png" alt="close button" />
                </a>
                <?= form_label('Do you have any addtional comments for our designers', 'question_'.$question->id) ?>
                <?= form_textarea( array('name'=>'question_'.$question->id, 'id'=>'question_'.$question->id, 'class'=>'span9 save-field', 'rows'=>2, 'value'=>$project->getAnswer($question->id), 'maxlength'=>$question->max_length) ) ?>
              </div>

              <? if( $project_type_url_name == 'logo' ): ?>
                <? $question = $project->question('tagline') ?>
                <div id="tagline-box" class="<?= $project->getAnswer($question->id) != ''? '' : 'hide' ?>">
                  <hr />
                  <a class="pull-right close-button" href="#" data-target="#tagline">
                    <img src="https://ddx0up2kmekjw.cloudfront.net/images/new-wrapper/cancel-button.png" alt="close button" />
                  </a>
                  <?= form_label('What is your ogranization\'s tagline?', 'question_'.$question->id) ?>
                  <?= form_textarea( array('name'=>'question_'.$question->id, 'id'=>'question_'.$question->id, 'class'=>'span9 save-field', 'rows'=>2, 'value'=>$project->getAnswer($question->id), 'maxlength'=>$question->max_length) ) ?>
                </div>
              <? endif ?>

              <div class="row">
                <hr />
                <div id="more-project-details" class="span11">
                  <h3>More Project Details</h3>
                  <div class="row">
                    <label class="span3">
                      <?= form_checkbox( array('name'=>'upload-files', 'id'=>'upload-files', 'checked'=>count($project->files()) > 0 ) ) ?> Upload files
                    </label>
                    <label class="span4">
                      <? $question = $project->question('audience_comment') ?>
                      <?= form_checkbox( array('name'=>'customer-experience', 'class'=>'save-field', 'id'=>'customer-experience', 'data-for'=>'question_'.$question->id, 'checked'=>$project->getAnswer($question->id) != '') ) ?>Desired impression on audience
                    </label>
                    <label class="span4">
                      <? $question = $project->question('example_links') ?>
                      <?= form_checkbox( array('name'=>'example-links', 'class'=>'save-field', 'id'=>'example-links', 'data-for'=>'question_'.$question->id, 'checked'=>$project->getAnswer($question->id) != '') ) ?>Links to examples you like
                    </label>
                  </div>
                  <div class="row">
                    <? if( $project_type_url_name == 'logo' ): ?>
                      <label class="span3">
                        <?= form_checkbox( array('name'=>'logo-styles', 'id'=>'logo-styles', 'class'=>'save-field', 'data-for'=>'style_id[]', 'checked'=>$project->hasStylePrefs() ) ) ?>Logo styles
                      </label>
                      <label class="span4">
                        <? $question = $project->question('specific_request') ?>
                        <?= form_checkbox( array('name'=>'must-haves', 'id'=>'must-haves', 'class'=>'save-field', 'data-for'=>'question_'.$question->id, 'checked'=>$project->getAnswer($question->id) != '' ) ) ?>Must-have design elements
                      </label>
                    <? else: ?>
                      <label class="span3">
                        <? $question = $project->question('specific_request') ?>
                        <?= form_checkbox( array('name'=>'must-haves', 'id'=>'must-haves', 'class'=>'save-field', 'data-for'=>'question_'.$question->id, 'checked'=>$project->getAnswer($question->id) != '' ) ) ?>Must-have design elements
                      </label>
                    <? endif ?>
                    <label class="span4">
                      <? $question = $project->question('additional_comments') ?>
                      <?= form_checkbox( array('name'=>'additional-comments', 'data-for'=>'question_'.$question->id, 'class'=>'save-field', 'id'=>'additional-comments', 'checked'=>$project->getAnswer($question->id) != '') ) ?>Add more info
                    </label>
                  </div>
                  <? if( $project_type_url_name == 'logo' ): ?>
                    <? $question = $project->question('tagline') ?>
                    <div class="row">
                      <label class="span3">
                        <?= form_checkbox( array('name'=>'tagline', 'id'=>'tagline', 'class'=>'save-field', 'data-for'=>'question_'.$question->id, 'checked'=> $project->getAnswer($question->id) != '') ) ?>Tagline
                      </label>
                    </div>
                  <? endif ?>
                </div>
              </div>
              <?= form_hidden('project_type_id', $project_type_id) ?>
              <?= form_hidden('project_id', $project->id) ?>
            </form>
          </div>

          <div class="row">
            <div class="span3 hidden-phone">
              <img src="https://ddx0up2kmekjw.cloudfront.net/images/new-wrapper/money-back-gray.png" alt="100% Money Back Guarantee" />
            </div>
            <div class="pull-right tips">
              <p class="span5 text-right handwriting dark visible-desktop space">
                Don't worry you can change details later
                <img src="https://ddx0up2kmekjw.cloudfront.net/images/new-wrapper/arrow-right-down.png" alt="arrow-right" />
              </p>
              <a href="<?= site_url('start-a-design-contest/'.$project_type_url_name) ?>" data-step="3" class="btn btn-success btn-xlarge save-and-continue">Save and Continue</a>
            </div>
          </div>
        </div>

        <!-- Contact Us -->
        <div class="row tips" id="contact-us">
          <p class="span2 offset3 handwriting slanted arrow-right-on-bb visible-desktop">
                Got questions?
          <p class="phone-number span3">
            1 888 771 9675
            <br />
            <small>9am to 5pm PST</small>
          </p>
          <p class="span2 handwriting arrow-left-on-bb text-center visible-desktop">
            We're here to help!
          </p>
        </div>
      </div>
    </div>

    <!-- Just some space at the bottom -->
    <div class="span big-space"></div>
  </div>
</div>
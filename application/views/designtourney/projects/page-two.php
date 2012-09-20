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
      <div class="inactive span">
        <span class="step first">1</span>
        What Do You Want?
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
        <div class="well well-white">
          <div class="row">
            <p class="span5 first return">
              <a href="<?= site_url('start-a-design-contest/'.$project_type_url_name.'/'.$project->id.'/') ?>"><i class="icon-back"></i> Want to change the project name or type?</a>
            </p>
          </div>

          <!-- Project name -->
          <div class="row">
            <form class="first span10" id="step-two-form">

              <?= form_label('What does your organization or brand do', 'question_38') ?>
              <span class="help-block">Help text for this goes here</span>
              <?= form_textarea( array('name'=>'question_38', 'id'=>'question_38', 'class'=>'input-xxlarge session required', 'value'=>$project->getAnswer(38)) ) ?>

              <? $project_industries = extract_subelements_from_array($project->industries(), 'niche_name') ?>
              <?= form_hidden('project_industries', json_encode($project_industries)) ?>
              <? $industries = extract_subelements_from_array($industries, 'niche_name') ?>
              <? $industries = array_unique(array_merge($industries, $project_industries)) ?>

              <?= form_label('What industry is your ogranization in?', 'industries') ?>
              <span class="help-block">Help text for this goes here</span>
              <select id="industries" class="industries-dropdown" multiple="multiple" name="industries[]" data-placeholder="Chose any that apply, to guide designers" style="width:420px">
                <? foreach($industries as $industry) : ?>
                  <option value="<?= $industry ?>" <?= ( in_array($industry, $project_industries) ) ? 'selected' : '' ?> ><?= $industry ?></option>
                <? endforeach ?>
              </select>

              <?= form_label('Describe the target audience for your organization', 'question_39') ?>
              <span class="help-block">Help text for this goes here</span>
              <?= form_textarea( array('name'=>'question_39', 'id'=>'question_39', 'class'=>'input-xxlarge session required', 'value'=>$project->getAnswer(39)) ) ?>

              <?= form_label('What values should you '.$project_type_name.' communicate?', 'slider_questions') ?>
              <? foreach( $sliderQuestions as $slider ): $label = explode ( ', ', $slider->question_text ); ?>
              <?
                $slider_val = $project->getAnswer($slider->id);
                if ( empty($slider_val) ) $slider_val = 50;
              ?>

                <div class="row">
                  <div class="span1"><?=$label[0]?></div>
                  <div class="span7">
                    <div id="question_<?= $slider->id ?>" class="value-slider"></div>
                  </div>
                  <div class="span1"><?=$label[1]?></div>
                </div>
                <input type="hidden" name="question_<?= $slider->id ?>" value="<?= $slider_val ?>">
            <? endforeach ?>

              <?= form_hidden('project_type_id', $project_type_id) ?>
              <?= form_hidden('project_id', $project->id) ?>
            </form>
          </div>

          <!-- Sign up -->
          <? if( !$this->auth_user->loggedIn() ): ?>
            <hr />
            <div class="row" id="signup">
              <h3 class="text-center">
                Sign up before you continue
              </h3>
              <div class="row tips">
                <p class="span3 handwriting arrow-right slanted text-right visible-desktop">
                  We don't post to your account
                </p>
                <p class="span signup-options">
                  <a class="btn btn-large btn-fb fb-login" href="<?= site_url('users/fbLogin') ?>"><i class="icon-fb"></i> Sign Up with Facebook</a>
                  <br />
                  <small>Or <a href="#" id="signup-link">Sign up with your email address</a></small>
                </p>
                <p class="span3 handwriting slanted arrow-down visible-desktop">
                  Sign up to save your project
                </p>
              </div>
              <div class="row">
                <form class="span4 offset4 big-space text-center hide" id="signup-form" method="post" action="<?= site_url('users/add') ?>">
                  <?= form_input( array('name'=>'first_name', 'id'=>'first_name', 'class'=>'input-large required', 'placeholder'=>'First Name') ) ?>
                  <br />
                  <?= form_input( array('name'=>'last_name', 'id'=>'last_name', 'class'=>'input-large required', 'placeholder'=>'Last Name') ) ?>
                  <br />
                  <?= form_input( array('name'=>'email_address', 'id'=>'email_address', 'class'=>'input-large required email', 'placeholder'=>'Email Address') ) ?>
                  <br />
                  <?= form_hidden('user_type_id', htw_user::$_USER_TYPES['Client']) ?>
                  <?= form_hidden('return_url', current_url()) ?>
                  <button type="submit" class="btn btn-success btn-xlarge">Sign Up &amp; Continue</button>
                </form>
              </div>
            </div>

            <!-- Log in box -->
            <div class="row big-space">
              <div class="span4" id="login-box">
                <div class="well text-center">
                  <strong>
                    Already have an account?
                    <a href="#" class="login-link">Log In Now</a>
                  </strong>
                </div>
              </div>
            </div>
          <? else: ?>
            <div class="row">
              <div class="pull-right">
                <a href="<?= site_url('start-a-design-contest/'.$project_type_url_name) ?>" data-step="2" class="btn btn-success btn-xlarge save-and-continue">Save and Continue</a>
              </div>
            </div>
          <? endif ?>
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
            Need help?
            <br />
            We're friendly!
          </p>
        </div>
      </div>
    </div>

    <!-- Just some space at the bottom -->
    <div class="span big-space"></div>
  </div>
</div>
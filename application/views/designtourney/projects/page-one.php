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
      <div class="active span">
        <span class="step first">1</span>
        What Do You Need?
      </div>
      <div class="inactive span">
        <span class="step">2</span>
        Design Brief
      </div>
      <div class="inactive span">
        <span class="step">3</span>
        Review &amp; Finalize
      </div>
    </div>

    <div class="row" id="project-brief-step-one">
      <div class="span12">
        <div class="well well-white" id="brief-data">
          <div class="row">
            <p class="span11 return">
              <a href="<?= site_url('start-a-design-contest').'?project_id='.$project->id ?>"><i class="icon-arrow-left" id="return-link"></i> Want to change the project type?</a>
            </p>
          </div>

          <!-- Organization name -->
          <div class="row">
            <form class="span10" id="step-one-form">
              <?
                if( $project_type_url_name == 'book-cover' )
                  $org_book_name = 'book';
                else
                  $org_book_name = 'organization';
              ?>
              <?= form_label('What is the name of your '.$org_book_name.'?', 'organization_name') ?>
              <?= form_input( array('name'=>'organization_name', 'id'=>'organization_name', 'class'=>'input-xxlarge session required', 'value'=>$project->organization_name, 'maxlength'=>50) ) ?>
              <label class="checkbox" id="privacy-checkbox" title="Stealth Mode" data-content="For a $49 fee, you can hide your project from search engines and require designers to sign an NDA before viewing your project details." data-placement="bottom">
                Make this project completely private
                <?= form_checkbox( array('name'=>'private', 'id'=>'private', 'class'=>'session', 'checked'=>( $project->has('see') || $project->has('nda') ), 'value'=>1) ) ?>
                <i class="icon-lock icon-large"></i>
              </label>
              <?= form_hidden('project_id', $project->id) ?>
              <?= form_hidden('project_type_id', $project_type_id) ?>
            </form>
          </div>

          <!-- Sign up -->
          <? if( !$this->auth_user->loggedIn() ): ?>
            <hr />
            <div id="signup">
              <div class="span9 horiz-center" id="signup">
                <h3 class="text-center">
                  Sign up to Complete your Project!
                </h3>
              </div>
              <div class="row">
                <div class="span11 tips">
                    <!-- <p class="span3 handwriting arrow-right text-right visible-desktop">
                      We don't post to your account
                    </p> -->
                  <div class="row">
                    <p class="offset4 span3 signup-options text-center">
                      <a class="btn btn-large btn-fb fb-login text-center" href="<?= site_url('users/fbLogin') ?>"><i class="icon-fb"></i> Sign Up with Facebook</a>
                      <br />
                      <small>Or <a href="#" id="signup-link">Sign up with your email address</a></small>
                    </p>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="span11 text-center">
                  <form class="hide" id="signup-form" method="post" action="<?= site_url('users/add') ?>">
                    <?= form_input( array('name'=>'first_name', 'id'=>'first_name', 'class'=>'span3 required', 'placeholder'=>'First Name') ) ?>
                    <br />
                    <?= form_input( array('name'=>'last_name', 'id'=>'last_name', 'class'=>'span3 required', 'placeholder'=>'Last Name') ) ?>
                    <br />
                    <?= form_input( array('name'=>'email_address', 'id'=>'email_address', 'class'=>'span3 required email', 'placeholder'=>'Email Address') ) ?>
                    <br />
                    <?= form_password( array('name'=>'password', 'id'=>'reg-password', 'class'=>'span3 required', 'placeholder'=>'Password') ) ?>
                    <br />
                    <?= form_hidden('user_type_id', htw_user::$_USER_TYPES['Client']) ?>
                    <?= form_hidden('return_url', current_url()) ?>
                    <button type="submit" class="btn btn-success btn-xlarge" id="signup-button">Sign Up &amp; Continue</button>
                    <br />
                    <small>We take privacy seriously, your details are never shared with any 3rd parties. <a href="http://hiretheworld.zendesk.com/entries/20691726-what-is-hiretheworld-s-privacy-policy" title="View our Privacy Policy" target="_blank">view privacy policy</a></small>
                  </form>
                </div>
              </div>
            </div>

            <!-- Log in box -->
            <div class="span4 horiz-center big-space" id="login-box">
              <div class="well text-center">
                <strong>
                  Already have an account?
                  <a href="#" id="login-link">Log In Now</a>
                </strong>
              </div>
            </div>
            <div class="row">
              <div class="span11 text-center">
                <form class="hide" id="login-form" method="post" action="<?= site_url('users/processLogin') ?>">
                  <?= form_input( array('name'=>'user_name', 'id'=>'user_name', 'class'=>'span4 required', 'placeholder'=>'User Name or Email Address') ) ?>
                  <br />
                  <?= form_password( array('name'=>'password', 'id'=>'password', 'class'=>'span4 required', 'placeholder'=>'Password') ) ?>
                  <br />
                  <?= form_hidden('return_url', current_url()) ?>
                  <button type="submit" class="btn btn-success btn-xlarge" id="login-button">Log In &amp; Continue</button>
                </form>
              </div>
            </div>
          <? else: ?>
            <div class="row">
              <div class="span3 hidden-phone">
                <img src="https://ddx0up2kmekjw.cloudfront.net/images/new-wrapper/money-back-gray.png" alt="100% Money Back Guarantee" />
              </div>
              <div class="pull-right tips">
                <p class="span5 text-right handwriting dark visible-desktop save-tip">
                  Don't worry: you can always<br /> change things later :)
                </p>
                <a href="<?= site_url('start-a-design-contest/'.$project_type_url_name) ?>" data-step="2" class="btn btn-success btn-xlarge save-and-continue">Save and Continue</a>
              </div>
            </div>
          <? endif ?>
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
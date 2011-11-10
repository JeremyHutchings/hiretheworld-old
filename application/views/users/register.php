<div class="container" id="content">
  <div class="span-24 append-1 prepend-top prepend-3 append-bottom last">
    <form id="register-form" action="<?= site_url('users/add') ?>" method="post">
      <div class="span-18">
        <div class="register-box hidden">
          <div class="span-3">
            <legend>Select Your Account</legend>
          </div>
          <div class="span-1 last">
            <? if( $selected_user_type == htw_user::$_USER_TYPES['Client']) $checked = true; else $checked = false; ?>
            <?= form_radio(array('name'=>'user_type_id', 'id'=>'user_type_id_1', 'value'=>htw_user::$_USER_TYPES['Client'], 'checked'=>$checked)); ?>
          </div>
          <div class="span-6 last">
            <label for="user_type_id_1">Employer<br /> I want to post a job or start a contest</label>
          </div>
          <div class="span-1 last">
            <? if( $selected_user_type == htw_user::$_USER_TYPES['Provider']) $checked = true; else $checked = false; ?>
            <?= form_radio(array('name'=>'user_type_id', 'id'=>'user_type_id_2', 'value'=>htw_user::$_USER_TYPES['Provider'], 'checked'=>$checked)); ?>
          </div>
          <div class="span-6">
            <label for="user_type_id_2">Contractor<br /> I want to work or compete in a contest</label>
          </div>
        </div>
         
        <div class="register-header span-19">
          <h1>Sign Up for a Free Account in Seconds!</h1>
          <h2>Get ready to change the way you work.</h2>  
        </div>
         
        <div class="register-box ">
          
          <div class="clear prepend-top">
            <div class="span-5 prepend-2 append-bottom text-align-right">
              <?= form_label('Username:', 'user_name', array('class'=>'font-dark')) ?>
            </div>
            <div class="span-6 append-bottom last">
              <?= form_input(array('name'=>'user_name', 'value'=>set_value('user_name',$user_name), 'class'=>'register-input jesusbig required', 'id'=>'user_name', 'maxlength'=>20, 'placeholder'=>"Create a username")) ?>
            </div>
          </div>
          
          <div class="clear">
            <div class="span-5 prepend-2 append-bottom text-align-right">
              <?= form_label('Email:','email_address', array('class'=>'font-dark')) ?>
            </div>
            <div class="span-6 append-bottom last">
              <?= form_input(array('name'=>'email_address', 'value'=>set_value('email_address',$email_address), 'class'=>'register-input jesusbig required email', 'id'=>'email_address', 'placeholder'=>"Enter your email")) ?>
            </div>
          </div>

          <div class="clear">
            <div class="span-5 prepend-2 append-bottom text-align-right">
              <?= form_label('Password:', 'password', array('class'=>'font-dark')) ?>
            </div>
            <div class="span-6 append-bottom last">
              <?= form_password(array('name'=>'password', 'value'=>'', 'class'=>'register-input jesusbig required', 'id'=>'password', 'placeholder'=>"Create a password")) ?>
            </div>
          </div>

          <div class="clear">
            <div class="span-6 prepend-1 append-bottom text-align-right">
              <?= form_label('Confirm Password:', 'confirm_password', array('class'=>'font-dark')) ?>
            </div>
            <div class="span-6 append-bottom last">
              <?= form_password(array('name'=>'confirm_password', 'value'=>'', 'class'=>'register-input jesusbig required', 'id'=>'confirm_password', 'placeholder'=>"Reenter the password")) ?>
            </div>
          </div>
          
          <div class="span-10 prepend-7 margin-bottom-small">
            <div class="span-1">
              <?= form_checkbox(array('name'=>'newsletter', 'id'=>'newsletter', 'checked'=>'checked', 'value'=>'1')); ?>
            </div>
            <div class="span-8">
              <label for="newsletter">Send me the HiretheWorld newsletter!</label>
            </div>
          </div>
          
          <div class="span-10 prepend-7 append-bottom">
            <div class="span-1">
              <?= form_checkbox(array('name'=>'user_agreement', 'id'=>'user_agreement', 'value'=>0, 'class'=>'required')); ?>
            </div>
            <div class="span-8">
              <label for="user_agreement">I agree to HiretheWorld's User Agreement.<br /> <a href="https://<?= $this->config->item('container_bucket') ?>.s3.amazonaws.com/user_agreement.pdf" target="_blank">Preview User Agreement</a></label>
            </div>
          </div>
          <div id="social-connect" class="span-8 prepend-7 append-bottom ">
            <p>Be more socialable, connect to these networks:</p>
            <? if( !$this->facebook->logged_in() ): ?>
              <a href="<?= $this->facebook->login_url() ?>" class="connect">
                <img src="<?= site_url('application/images/facebook-connect-mini.png') ?>" alt="Connect with Facebook" />
              </a>
            <? else: ?>
              <p class="connect">
                Connected as <?= $this->facebook->user()->name ?><img src="<?= facebook_picture() ?>" alt="avatar" />
                <br />
                <a href="<?= site_url('users/register?facebook_logout=1') ?>">Disconnect from Facebook</a>
              </p>
            <? endif ?>
            <? if( !$this->tweet->logged_in() ): ?>
              <a href="<?= $this->tweet->login_url() ?>" class="connect last">
                <img src="<?= site_url('application/images/twitter-connect-mini.png') ?>" alt="Connect with Twitter" />
              </a>
            <? else: ?>
              <p class="connect">
                Connected as <?= $this->tweet->user()->name ?><img src="<?= twitter_picture() ?>" alt="avatar" />
                <br />
                <a href="<?= site_url('users/register?twitter_logout=1') ?>">Disconnect from Twitter</a>
              </p>
            <? endif ?>
          </div>
          <div class="span-15 last">
            <a class="btn-submit action-right medium right" href="#">Register</a>
          </div>
          <div class="login-link span-15 text-align-right">
            <p>Already have an account? <a href="<?= site_url('users/login') ?>">Login here</a></p>
          </div>  
        </div>
        <?= form_hidden('confirmed','0') ?>
        <?= form_hidden('selected_product',$selected_product) ?>
      </div>
      <div class="span-6 last right hidden" id="contractor-banner">
        <div class="span-2"><img src="<?= site_url('application/images/Contractor-Register-Copy-icons-world.png') ?>" /></div>
        <div class="span-4 last append-bottom large bold">HiretheWorld connects you with clients from around the world.</div>
        <div class="span-2"><img src="<?= site_url('application/images/Contractor-Register-Copy-icons-clock.png') ?>" /></div>
        <div class="span-4 last append-bottom large bold">Do your work at the time that best fits YOUR schedule.</div>
        <div class="span-2"><img src="<?= site_url('application/images/Contractor-Register-Copy-icons-piggybank.png') ?>" /></div>
        <div class="span-4 last append-bottom large bold">Earn money on YOUR terms.</div>
      </div>
    </form>
  </div>
</div>

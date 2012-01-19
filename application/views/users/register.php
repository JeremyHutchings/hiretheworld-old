<div class="container" id="content">
  <div class="span-24 prepend-top append-bottom">
    <div class="span-18">
      <form id="register-form" action="<?= site_url('users/add') ?>" method="post">
        <div class="register-header span-19">
          <h1>Sign Up for a Free Account in Seconds!</h1>
          <h2>Get ready to change the way you work.</h2>  
        </div>
         
        <div class="register-box">
          <fieldset>
            <ul>
              <li class="fieldrow">
                <?= form_label('Username:', 'user_name', array('class'=>'font-dark')) ?>
                <?= form_input(array('name'=>'user_name', 'value'=>set_value('user_name',$user_name), 'class'=>'register-input jesusbig required', 'id'=>'user_name', 'maxlength'=>20, 'placeholder'=>"Create a username")) ?>
              </li>  
              <li class="fieldrow">
                <?= form_label('Email:','email_address', array('class'=>'font-dark')) ?>
                <?= form_input(array('name'=>'email_address', 'value'=>set_value('email_address',$email_address), 'class'=>'register-input jesusbig required email', 'id'=>'email_address', 'placeholder'=>"Enter your email")) ?>
              </li>
              <li class="fieldrow">
                <?= form_label('Password:', 'password', array('class'=>'font-dark')) ?>
                <?= form_password(array('name'=>'password', 'value'=>'', 'class'=>'register-input jesusbig required', 'id'=>'password', 'placeholder'=>"Create a password")) ?>
              </li>
              <li class="fieldrow">
                <?= form_label('Confirm Password:', 'confirm_password', array('class'=>'font-dark')) ?>
                <?= form_password(array('name'=>'confirm_password', 'value'=>'', 'class'=>'register-input jesusbig required', 'id'=>'confirm_password', 'placeholder'=>"Reenter the password")) ?>
              </li>
            </ul>
          </fieldset>  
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
          <div class="span-15 last">
            <a class="btn-submit action-right medium right" href="#">Register</a>
          </div>
          <div class="login-link span-15 text-align-right">
            <p>Already have an account? <a href="<?= site_url('users/login') ?>">Login here</a></p>
          </div>  
        </div>
        <?= form_hidden('confirmed','0') ?>
        <?= form_hidden('selected_product',$selected_product) ?>
      </form>
    </div>
    <div class="span-6 last" id="social-login">
      <? if( !$this->facebook->logged_in() ): ?>
        <h3>Are you a Facebook User?</h3><br />
        <div class="span-5">
          Skip registering for an account and singin with Facebook!<br />
          <a href="<?= site_url('users/fbLogin') ?>" class="fb-login">&nbsp;</a>
        </div>
        <iframe src="//www.facebook.com/plugins/facepile.php?href=http%3A%2F%2Ffacebook.com%2Fhiretheworld&amp;size=small&amp;width=230&amp;max_rows=2&amp;colorscheme=light&amp;appId=212001708841924" scrolling="no" frameborder="0" style="border:none; overflow:hidden; width:230px;" allowTransparency="true"></iframe>
      <? endif ?>
    </div>
  </div>
</div>

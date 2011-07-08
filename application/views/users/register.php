<? $this->load->view('users/login-register-filter') ?>
<div class="container" id="content">
  <div class="span-24 prepend-top">
    <? if( !$this->facebook->logged_in() ): ?>
      <a href="<?= $this->facebook->login_url() ?>" class="connect">
        <img src="<?= site_url('application/images/facebook-connect.png') ?>" alt="Connect with Facebook" />
      </a>
    <? else: ?>
      <p class="connect">
        Connected as <?= $this->facebook->user()->name ?><img src="<?= facebook_picture() ?>" alt="avatar" />
        <br />
        <a href="<?= site_url('users/register?facebook_logout=1') ?>">Disconnect from Facebook</a>
      </p>
    <? endif ?>
    <? if( !$this->tweet->logged_in() ): ?>
      <a href="<?= $this->tweet->login_url() ?>" class="connect">
        <img src="<?= site_url('application/images/twitter-connect.png') ?>" alt="Connect with Twitter" />
      </a>
    <? else: ?>
      <p class="connect">
        Connected as <?= $this->tweet->user()->name ?><img src="<?= twitter_picture() ?>" alt="avatar" />
        <br />
        <a href="<?= site_url('users/register?twitter_logout=1') ?>">Disconnect from Twitter</a>
      </p>
    <? endif ?>
  </div>
  <div class="span-24 append-1 prepend-top append-bottom last">
    <form id="register-form" action="<?= HTW.'users/add' ?>" method="post">
      <div class="span-18">
        <? if (!$hide_user_type): ?>
        <div class="register-box">
        <? else: ?>
        <div class="register-box hidden">
        <? endif ?>
          <div class="span-3">
            <legend>Select Your Account</legend>
          </div>
          <div class="span-1 last">
            <? if( $selected_user_type == htw_user::$_USER_TYPES['Client'] ) $checked = 'checked="checked"'; else $checked = ''; ?>
            <input type="radio" name="user_type_id" id="user_type_id_1" <?= $checked ?> value="<?= htw_user::$_USER_TYPES['Client'] ?>" id="client_type" class="required" />
          </div>
          <div class="span-6 last">
            <label for="user_type_id_1">Employer<br /> I want to post a job or start a contest</label>
          </div>
          <div class="span-1 last">
            <? if( $selected_user_type == htw_user::$_USER_TYPES['Provider'] ) $checked = 'checked="checked"'; else $checked = ''; ?>
            <input type="radio" name="user_type_id" id="user_type_id_2" <?= $checked ?> value="<?= htw_user::$_USER_TYPES['Provider'] ?>" class="required" />
          </div>
          <div class="span-6">
            <label for="user_type_id_2">Freelancer<br /> I want to work or compete in a contest</label>
          </div>
        </div>

        <div class="register-box prepend-top">
          
          <div class="span-9 append-bottom">
            <?= form_label('Email:','email_address', array('class'=>'font-dark')) ?>
          </div>
          <div class="span-7 append-bottom last">
            <?= form_input('email_address',set_value('email_address',$email_address),'class="register-input required email"') ?>
          </div>

          <div class="span-9 append-bottom">
            <?= form_label('User Name:','user_name', array('class'=>'font-dark')) ?>
          </div>
          <div class="span-7 append-bottom last">
            <?= form_input('user_name',set_value('user_name',$user_name),'class="register-input required"') ?>
          </div>

          <div class="span-9 append-bottom">
            <?= form_label('Password:','password', array('class'=>'font-dark')) ?>
          </div>
          <div class="span-7 append-bottom last">
            <?= form_password('password','','class="register-input required"') ?>
          </div>

          <div class="span-9 append-bottom">
            <?= form_label('Confirm Password','confirm_password', array('class'=>'font-dark')) ?>
          </div>
          <div class="span-7 append-bottom last">
            <?= form_password('confirm_password','','class="register-input required"') ?>
          </div>
					
					<div class="span-10 prepend-9 append-bottom">
						<div class="span-1" style="margin-top: 5px;">
							<input type="checkbox" name="newsletter" id="newsletter" value="1" checked="checked"/>
						</div>
						<div class="span-8">
							<label for="newsletter">Send me the HireTheWorld Newsletter!</label>
						</div>
					</div>

          <div class="span-10 prepend-9 append-bottom">
          <div class="span-1" style="margin-top: 5px;">
            <input type="checkbox" name="user_agreement" id="user_agreement" value="0" class="required" />
          </div>
          <div class="span-8">
            <label for="user_agreement">I agree to HiretheWorld's User Agreement<br /> <a href="https://<?= $this->config->item('container_bucket') ?>.s3.amazonaws.com/user_agreement.pdf" target="_blank">Preview User Agreement</a></label>
          </div>
          </div>
          <div class="span-16 append-bottom last">
            <a class="btn-submit action-right large right" href="#">Register</a>
          </div>
        </div>
        <?= form_hidden('confirmed','0') ?>
        <?= form_hidden('selected_product',$selected_product) ?>
      </div>
      <div class="span-6 last right">
        <? if( $selected_product == 'video' ): ?>
          <img src="<?= site_url('application/images/register-benefits-video.png') ?>" alt="Why register for Video Contests" />
        <? else: ?>
          <img src="<?= site_url('application/images/register-benefits.png') ?>" alt="Why register with HiretheWorld" />
        <? endif ?>
      </div>
    </form>
  </div>
</div>

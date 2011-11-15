<form class = "span-19 last" id = "setting-form" action = "<?= site_url('settings/saveSetting') ?>" method="post" enctype="multipart/form-data">
<?= form_hidden('user_id', $this->auth_user->id) ?>
 <div class="span-19 header-xlg">Personal Information</div>
 <div class = "span-19">
 	HiretheWorld will not share your personal information. Read our <a href = "#">Privacy Policy.</a>
	</div>
	<? if ( $this->auth_user->hasRole('Client') ): ?>
	<div class = "span-19 last prepend-top ">
		<div class = "prepend-third span-5 align-right prepend-top1">
			<span class="bold">Company Name</span><span id='optional'> (Optional):</span>
		</div>
		<?= form_input('company_name', $this->auth_user->company_name, 'class="span-8" maxlength = "50"') ?>
	</div>
	<? endif ?>
	<div class = "span-19 last prepend-top">
		<div class = "prepend-third span-5 align-right bold prepend-top1">First Name:
		</div>
		<?= form_input('first_name', $this->auth_user->first_name, 'class="span-8" maxlength = "50"') ?>
	</div>
	<div class = "span-19 last prepend-top">
		<div class = "prepend-third span-5 align-right bold prepend-top1">Last Name:
		</div>
		<?= form_input('last_name', $this->auth_user->last_name, 'class="span-8" maxlength = "50"') ?>
	</div>
	<div class = "span-19 last prepend-top">
		<div class = "prepend-third span-5 align-right bold prepend-top1">Country:
		</div>
		<?= form_dropdown('country_id', $countries, $this->auth_user->address()->country_id, 'class="required span-5"') ?>
	</div>
	
	<div class = "span-19 last prepend-top" id = "state-div">
		<div class = "prepend-third span-5 align-right bold prepend-top1" >
			State / Province
		</div>
		<? if ( $this->auth_user->address()->country()->exists() ): ?>
			<? if ( $this->auth_user->address()->country()->code == 'CA' or $this->auth_user->address()->country()->code == 'US' ): ?>
      <?= form_dropdown('state', $provinces, $this->auth_user->address()->_html->state, 'class="required span-5"') ?>
		  <? else: ?>
		   <?= form_input('state', $this->auth_user->address()->state, 'class="span-5"') ?>
		  <? endif ?>
		<? else: ?>
			<?= form_dropdown('state', array('Select One ...'), null, 'class="required span-5"') ?>
	  <? endif ?>
	</div>
	
	<div class = "span-19 last prepend-top">
		<div class = "prepend-third span-5 align-right bold prepend-top1">Phone Number:
		</div>
		<?= form_input('country_code', $this->auth_user->address()->countryCode(), 'class="country-code required digits"') ?>
    <?= form_input('area_code', $this->auth_user->address()->areaCode(), 'class="area-code required digits"') ?>
    <?= form_input('number', $this->auth_user->address()->phoneNumber(), 'class="local-number required digits"') ?>
    <?= form_hidden('phone_number', $this->auth_user->address()->phone_number) ?>
	</div>
	<div class = "span-14 last prepend-5">
		<div class="span-3 last hint prepend-third" id = "tooltip">(Country Code)</div>
    <div class="span-2 last hint" id = "tooltip">(Area Code)</div>
    <div class="span-4 hint" id = "tooltip">(Dialing Number)</div>
	</div>

	<hr class="span-14 prepend-1 prepend-top" />

	<div class="span-19 header-xlg">Account Settings</div>
  <? if ( $this->auth_user->confirmed ): ?>
  	<div class = "span-19 last prepend-top">
			<div class = "prepend-third span-5 align-right bold">Your Email Address:
			</div>
			<div class = "span-8">
			<?= $this->auth_user->email_address?>
			</div>
		</div>
		<div class = "span-19 last prepend-top">
			<div class = "prepend-third span-5 align-right bold prepend-top1">Change Email Address to:
			</div>
			<?= form_input('email_addr', null, 'class="span-8"') ?>
		</div>
		<div class = "span-19 last prepend-top">
			<div class = "prepend-third span-5 align-right bold prepend-top1">Your HiretheWorld password:
			</div>
			<?= form_password('passw', null, 'class="span-8"') ?>
		</div>
		<hr class = "span-11 push-4 prepend-top">
	<? endif ?>
	

	<div class = "avatar-container span-19 last prepend-top append-bottom"> 
		<div class = "prepend-third span-5 align-right bold">Avatar:</div>
		<div class = "span-13 last">
		<img src = "<?= $this->auth_user->avatar() ?>" ><br />
		<?= form_upload('image') ?><br />
		<div class = "hint">Hint: Uploading square images will look best!</div>
		</div>
	</div>

	<hr class = "span-11 push-4">

	<div class = "span-19 last">
		<div class = "prepend-third span-5 align-right bold">Private Setting:
		</div>
		<div class = "span-13">
		<?= form_checkbox(array( 'id' => 'private', 'name' => 'private', 'checked' => (bool)$this->auth_user->isPrivate(), 'value' => '1' )) ?>

		<?= form_label('Don\'t show my profile in Browse','private',array('class'=>'normal')) ?>
		</div>
	</div>

	<hr class="span-14 prepend-1 prepend-top" />

	<div class="span-19 header-xlg">Twitter and Facebook Accounts</div>
	<div class="span-19 prepend-top">
		<span class = "span-7">
		<? if( $this->auth_user->isConnected('facebook') ): ?>
      Connected as <?= $this->facebook->user( $this->auth_user )->name ?><img src="<?= facebook_picture() ?>" alt="avatar" />
      <br />
      <a href="<?= site_url('notifications/settings/?facebook_logout=1') ?>">Disconnect from Facebook</a>
	  <? else: ?>
	  	<a href="<?= $this->facebook->login_url() ?>">
				<img src="<?= site_url('/application/images/facebook-connect.png')?>">
			</a>
		<? endif ?>
		</span>
		<span class = "span-7">
		<? if( $this->auth_user->isConnected('twitter') ): ?>
      Connected as <?= $this->tweet->user( $this->auth_user )->name ?><img src="<?= twitter_picture() ?>" alt="avatar" />
      <br />
      <a href="<?= site_url('notifications/settings/?twitter_logout=1') ?>">Disconnect from Twitter</a>
	  <? else: ?>
	    <a href="<?= $this->tweet->login_url() ?>">
	      <img src="<?= site_url('application/images/twitter-connect.png') ?>" alt="Connect to Twitter" />
	    </a>
	  <? endif ?>
		</span>
	</div>
	<div class = "span-19 last prepend-top">
		<div class = "prepend-third span-5 align-right bold">Auto-share the following actions:
		</div>
		<div class = "span-13" id = "connect">
			<div class = "span-13">
			<?= form_checkbox(array('id' => 'pick_winner', 'name' => 'connect[]', 'checked' => 'checked')) ?>
			<?= form_label('I picked a winner for my contest', 'pick_winner') ?>
			</div>
			<div class = "span-13">
			<?= form_checkbox(array('id' => 'hire', 'name' => 'connect[]', 'checked' => 'checked')) ?>
			<?= form_label('I hired somebody', 'hire') ?>
			</div>
			<div class = "span-13">
			<?= form_checkbox(array('id' => 'won', 'name' => 'connect[]', 'checked' => 'checked')) ?>
			<?= form_label('My entry won a contest', 'won') ?>
			</div>
			<div class = "span-13">
			<?= form_checkbox(array('id' => 'hired', 'name' => 'connect[]', 'checked' => 'checked')) ?>
			<?= form_label('I got hired for a job', 'hired') ?>
			</div>
		</div>
	</div>

	<hr class="span-14 prepend-1 prepend-top" />

	<a href="#" class="action-tab medium first span-4" id = "btn-setting-save">Save Settings</a>
</form>
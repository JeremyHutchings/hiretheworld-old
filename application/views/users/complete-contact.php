<p>Before applying to a job or competing in a contest, please fill out your contact information so the employer can know who you are.<p />

<?= form_open(site_url('users/processBasicContact'), array('id'=>'complete-contact-form'), array('user_id'=>$this->auth_user->id)) ?>
  <?= form_label('First Name', 'first_name', array('class' => 'span-10')) ?>
  <?= form_input('first_name', $this->auth_user->first_name, 'class="span-7"') ?>
   <?= form_label('Last Name', 'last_name', array('class' => 'span-10')) ?>
  <?= form_input('last_name', $this->auth_user->last_name, 'class="span-7"') ?>
  <?= form_label('Country', 'country', array('class' => 'span-10')) ?>
  <?= form_dropdown('country_id', $countries, $this->auth_user->address()->country_id, 'class="required"') ?>
  <div id = "state-div">
  <? if ( $this->auth_user->address()->country()->exists() ): ?>
    <?= form_label('State / Province', 'province', array('class' => 'span-10')) ?>
    <? if ( $this->auth_user->address()->country()->code == 'CA' or $this->auth_user->address()->country()->code == 'US' ): ?>
      <?= form_dropdown('state', $provinces, $this->auth_user->address()->_html->state, 'class="required span-7"') ?>
    <? else: ?>
      <?= form_input('state', $this->auth_user->address()->state, 'class="span-7"') ?>
    <? endif ?>
  <? endif ?>
  </div>
    
  <?= form_label('Email', 'email_address', array('class' => 'span-10')) ?>
  <?= form_input('email_address', $this->auth_user->email_address, 'class="required email"') ?>
  <?= form_label('Phone Number', 'phone_number', array('class' => 'span-10')) ?>
  <div id="phone-tooltip">
    <?= form_input('country_code', $this->auth_user->address()->countryCode(), 'class="country-code required digits"') ?>
    <?= form_input('area_code', $this->auth_user->address()->areaCode(), 'class="area-code required digits"') ?>
    <?= form_input('number', $this->auth_user->address()->phoneNumber(), 'class="local-number required digits"') ?>
    <?= form_hidden('phone_number', $this->auth_user->address()->phone_number) ?>
  </div>
  <p>HiretheWorld values your privacy and will never share any personal information without your consent.</p>

<?= form_close() ?>

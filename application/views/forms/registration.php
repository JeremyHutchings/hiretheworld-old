<div class="registration-form span-12">
  <div class="span-12 prepend-top append-bottom">
    <?= form_label('First Name', 'first_name') ?>
    <?= form_input( array('name'=>'first_name', 'value' => set_value('first_name', $this->auth_user->first_name), 'class'=>'required account-info nosave') ) ?>
  </div>
  <div class="span-12 append-bottom">
    <?= form_label('Last Name', 'last_name') ?>
    <?= form_input( array('name'=>'last_name', 'value' => set_value('last_name', $this->auth_user->first_name), 'class'=>'required account-info nosave') ) ?>
  </div>

  <? if( !$this->auth_user->loggedIn()) : ?>
    <div class="span-12 append-bottom">
      <?= form_label('Email', 'email') ?>
      <?= form_input( array('name'=>'email', 'class'=>'required account-info email nosave', 'id'=>'email') ) ?>
    </div>

    <div class="span-12 append-bottom">
      <?= form_label('Username', 'user_name') ?>
      <?= form_input('user_name', '', 'class="required account-info nosave" id="user_name" maxlength="20"') ?>
    </div>

    <div class="span-12 append-bottom">
      <?= form_label('Password', 'password') ?>
      <?= form_password('password', '', 'class="required account-info nosave forget"') ?>
    </div>

    <div class="span-12 append-bottom">
      <?= form_label('Retype Password', 'confirm_password') ?>
      <?= form_password('confirm_password', '', 'class="required nosave forget"') ?>
    </div>
  <? endif ?>

  <? if( !$this->auth_user->address()->country()->exists() ): ?>
    <div class="span-12 append-bottom">
      <?= form_label('Country', 'countryCode') ?>
      <?= form_dropdown_with_separator( 'countryCode', $countries, '', 'class="required nosave account-info cc-info" id="countryCode"') ?>
    </div>
    <div class="span-12 append-bottom hidden" id="province">
      <?= form_label('State / Province', 'provinceCode') ?>
      <select name="provinceCode" id="provinceCode" class="nosave account-info needed cc-info"></select>
    </div>
  <? endif ?>

  <? if(empty($this->auth_user->address()->phone_number)): ?>
    <div class="span-12 append-bottom">
      <div class="span-4 left first">
        <?= form_label('Phone Number', 'country_code') ?></th>
      </div>
      <div class="span-8 left last">
        <?= form_input('country_code', set_value('country_code'), 'class="needed country-code digits" id="country_code"') ?>
        <?= form_input('area_code', set_value('area_code'), 'class="needed area-code digits" id="area_code"') ?>
        <?= form_input('number', set_value('number'), 'class="needed local-number digits" id="number"') ?>
        <div class="country-code hint">(Country Code)</div>
        <div class="area-code hint">(Area Code)</div>
        <div class="local-number hint">(Dialing Number)</div>
      </div>
      <?= form_hidden('phone', '') ?>
    </div>
  <? endif ?>
</div>

<div id="header-yellow">
  <div class="container">
    <h1>Fill Out Your Personal Information</h1>
  </div>
</div>
<div id="content" class="container">
  <? if ( $this->auth_user->confirmed ): ?>
    <div class="portalBlock span-24">
      <div class="portalHeader">
        <h3>Email Address</h3>
      </div>
      <div class="portalContent">
        <?= form_open(site_url('users/changeEmail'), array('id'=>'email')) ?>
          <table class="information">
            <tr>
              <th>Current confirmed email:</th>
              <td><?= $this->auth_user->email_address ?></td>
            </tr>
            <tr>
              <th>Change your email:</th>
              <td><?= form_input('email_address', $this->auth_user->email_address, 'class="span-7"') ?></td>
            </tr>
            <tr>
              <th>Your HiretheWorld password:</th>
              <td><?= form_password('password', null, 'class="span-7"') ?></td>
            </tr>
          </table>
          <a href="#" class="action right append-bottom">Change Email</a>
        <?= form_close() ?>
      </div>
    </div>
  <? endif ?>
  <?= form_open(site_url('users/processContact'), array('id'=>'contact-form')) ?>
    <div class="align-right append-bottom">
      <a class="action" href="<?= site_url('users/profile/'.$this->auth_user->_html->user_name) ?>">Cancel</a>
      <a class="btn-submit action" href="#">Save</a>
    </div>
    <div class="portalBlock span-24">
      <div class="portalHeader">
        <h3>Personal Information</h3>
      </div>
      <div class="portalContent">
        <table class="information">
          <? if ( $this->auth_user->hasRole('Client') ): ?>
            <tr>
              <th>Company Name:</th>
              <td>
                <?= form_input('company_name', $this->auth_user->company_name, 'class="required help span-7"'); ?>
                <div class="tooltip">If you do not have a company, please use your name.</div>
              </td>
            </tr>
          <? endif ?>
          <tr>
            <th>First Name:</th>
            <td><?= form_input('first_name', $this->auth_user->first_name, 'class="span-7"') ?></td>
          </tr>
          <tr>
            <th>Last Name:</th>
            <td><?= form_input('last_name', $this->auth_user->last_name, 'class="span-7"') ?></td>
          </tr>
          <tr>
            <th>Country:</th>
            <td><?= form_dropdown('country_id', $countries, $this->auth_user->address()->country_id, 'class="required span-7"') ?></td>
          </tr>
          <tr>
            <th>Address:</th>
            <td><?= form_input('street', $this->auth_user->address()->street, 'class="required span-7"') ?></td>
          </tr>
          <tr>
            <th>City:</th>
            <td><?= form_input('city', $this->auth_user->address()->city, 'class="required span-7"') ?></td>
          </tr>
          <tr>
            <th>Zip / Postal Code:</th>
            <td><?= form_input('zip_code', $this->auth_user->address()->zip_code, 'class="required span-7"') ?></td>
          </tr>
          <tr>
            <th>State / Province:</th>
            <td id="state-div">
              <? if ( $this->auth_user->address()->country()->code == 'CA' or $this->auth_user->address()->country()->code == 'US' ): ?>
                <?= form_dropdown('state', $provinces, $this->auth_user->address()->_html->state, 'class="required span-7"') ?>
              <? else: ?>
                <?= form_input('state', $this->auth_user->address()->state, 'class="span-7"') ?>
              <? endif ?>
            </td>
          </tr>
          <tr>
            <th>Phone Number:</th>
            <td id="phone-tooltip">
              <?= form_input('country_code', $this->auth_user->address()->countryCode(), 'class="country-code required digits"') ?>
              <?= form_input('area_code', $this->auth_user->address()->areaCode(), 'class="area-code required digits"') ?>
              <?= form_input('number', $this->auth_user->address()->phoneNumber(), 'class="local-number required digits"') ?>
              <?= form_hidden('phone_number', $this->auth_user->address()->phone_number) ?>
            </td>
          </tr>
          <tr id="phone-desc">
            <th></th>
            <td class="country-code">(Country Code)</td> 
            <td class="area-code">(Area Code)</td>
            <td class="local-number">(Dialing Number)</td>
          </tr>
          <tr id="privacy">
          <th></th>
          <td>HiretheWorld will not share your personal information. <br /> <a href="https://<?= $this->config->item('container_bucket') ?>.s3.amazonaws.com/static/privacy_policy.pdf" target="_blank">Preview Privacy Policy</a><td>
          </tr>
        </table>
      </div>
    </div>
    <div class="align-right append-bottom">
      <a class="action" href="<?= site_url('users/profile/'.$this->auth_user->_html->user_name) ?>">Cancel</a>
      <a class="btn-submit action" href="#">Save</a>
    </div>
    <?= form_hidden('redirect', $redirect) ?>
    <?= form_hidden('user_id', $this->auth_user->id) ?>
		<?= form_hidden('email_addr', $this->auth_user->email_address) ?>
  <?= form_close() ?>
</div>

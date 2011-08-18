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
              <td><?= form_input('email', $this->auth_user->email_address, 'class="span-7"') ?></td>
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
  <form id="contact-form" method="post" action="<?= site_url('users/processContact') ?>">
    <div class="span-24 append-1 align-right last prepend-top">
      <a class="action large" href="<?= HTW.'users/profile/'.$this->auth_user->_html->user_name ?>">Cancel</a>
      <a class="btn-submit action large" href="#">Save</a>
    </div>
    <div class="portalBlock span-24 prepend-top">
      <div class="portalHeader span-24">
        <h3>Personal Information</h3>
      </div>
      <div class="portalContent container span-24">
			
        <? if ( $this->auth_user->hasRole('Client') ): ?>
          <div class="span-24 prepend-1 append-1">
            <div class="span-8 align-right header-lg">
              <?= form_label('Company Name:','company_name') ?>
            </div>
            <div class="span-16 last">
              <?= form_input('company_name',$this->auth_user->company_name,'class="required help span-4"'); ?>
            </div>
            <div class="tooltip">
              If you do not have a company, please use your name.
            </div>
          </div>
        <? endif ?>
				
        <div class="span-24 prepend-1 append-1 <?= $this->auth_user->hasRole('Client') ? 'prepend-top' : ''; ?>">
          <div class="span-8 align-right header-lg">
						Email:
					</div>
          <div class="span-16 last">
            <strong class="header-lg">
			  <?= $this->auth_user->_html->email_address ?>
            </strong>
          </div>
        </div>

        <div class="span-24 prepend-1 append-1 prepend-top">
          <div class="span-8 align-right header-lg">First Name:</div>
          <div class="span-9 last">
            <?= form_input('first_name',$this->auth_user->first_name,'class="required span-4"') ?>
          </div>
        </div>

        <div class="span-24 prepend-1 append-1 prepend-top">
          <div class="span-8 align-right header-lg">Last Name:</div>
          <div class="span-7 last">
            <?= form_input('last_name',$this->auth_user->last_name,'class="required span-4"') ?>
          </div>
        </div>
        
        <div class="span-22 prepend-1 append-1 prepend-top">
          <div class="span-8 align-right header-lg">
            <?= form_label('Country:','country_id', array('class'=>'font-dark')) ?>
          </div>
          <div class="span-7 last">
            <?= form_dropdown('country_id',$countries,$this->auth_user->address()->country_id,'class="required span-8"') ?>
          </div>
        </div>
      
        <div class="span-22 prepend-1 append-1  prepend-top">
          <div class="span-8 align-right header-lg">
            <?= form_label('Address:','street', array('class'=>'font-dark')) ?>
          </div>
          <div class="span-14 last">
            <?= form_input('street',$this->auth_user->address()->street,'class="required span-8"') ?>
          </div>
        </div>
      
        <div class="span-22 prepend-1 append-1  prepend-top">
          <div class="span-8 align-right header-lg">
            <?= form_label('City:','city', array('class'=>'font-dark')) ?>
          </div>
          <div class="span-14 last">
            <?= form_input('city',$this->auth_user->address()->city,'class="required span-8"') ?>
          </div>
        </div>
      
        <div class="span-22 prepend-1 append-1  prepend-top">
          <div class="span-8 align-right header-lg">
            <?= form_label('Zip / Postal Code:','zip_code', array('class'=>'font-dark')) ?>
          </div>
          <div class="span-14 last">
            <?= form_input('zip_code',$this->auth_user->address()->zip_code,'class="required span-4"') ?>
          </div>
        </div>
      
        <div class="span-22 prepend-1 append-1  prepend-top">
          <div class="span-8 align-right header-lg">
            <?= form_label('State / Province:','state', array('class'=>'font-dark')) ?>
          </div>
          <div class="span-14 last" id="state-div">
            <? if( $this->auth_user->address()->country()->code == 'CA' or $this->auth_user->address()->country()->code == 'US' ): ?>
              <?= form_dropdown('state',$provinces,$this->auth_user->address()->_html->state,'class="required span-8"') ?>
            <? else: ?>
              <?= form_input('state',$this->auth_user->address()->state,'class="required span-4"') ?>
            <? endif ?>
          </div>
        </div>
        
        <div class="span-22 prepend-1 append-1  prepend-top">
          <div class="span-8 align-right header-lg">
          <?= form_label('Phone Number:','phone', array('class'=>'font-dark')) ?>
          </div>
          <div class="span-14 last">
            <div class="span-14 last" id="phone-tooltip">
              <div class="left">+&nbsp;</div>
              <?= form_input('country_code',$this->auth_user->address()->countryCode(),'class="span-1 required digits"') ?>
              <?= form_input('area_code',$this->auth_user->address()->areaCode(),'class="span-2 required digits"') ?>
              <?= form_input('number',$this->auth_user->address()->phoneNumber(),'class="span-5 required digits"') ?>
              <?= form_hidden('phone_number',$this->auth_user->address()->phone_number) ?>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="span-24 align-right last prepend-top">
      <a class="action large" href="<?= HTW.'users/profile/'.$this->auth_user->_html->user_name ?>">Cancel</a>
      <a class="btn-submit action large" href="#">Save</a>
    </div>
    <?= form_hidden('redirect', $redirect) ?>
    <?= form_hidden('user_id',$this->auth_user->id) ?>
		<?= form_hidden('email_addr', $this->auth_user->email_address) ?>
  </form>
</div>

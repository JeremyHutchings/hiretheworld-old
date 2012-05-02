<div class="container" id="contact-us">
  <div class="container" id="content">
    <div id="contact-us-header">
      <h1>How can we help you?</h1>
      <div id="telephone" class="span-4 last">
        <div class="span-4">
            <div class="span-1">
                <img src="<?=HTW?>application/images/contact-bar-phone.png" alt="Phone Us: "/>
            </div>
            <div class="span-3 last">
                <p style="display:inline;font:bold 10pt Arial">1-888-771-9675</p><br />
                <p style="display:inline;font:8pt Arial">9am - 5pm PST</p>
            </div>
        </div>
      </div>
    </div>

    <div class="contact-box">
      <form action=<?= site_url('home/contactUsSubmit') ?> method="post" id="ticket_submission">
        <fieldset>
          <ul>
            <li class="fieldrow">
              <?= form_label('Question:', 'question', '<span style="color: red;"> *</span>') ?>
              <?= form_input(array('name'=>'question', 'value'=>set_value('question'), 'class'=>'jesusbig required', 'id'=>'question', 'placeholder'=>"Briefly describe your question")) ?>
            </li>
            <li class="fieldrow">
              <?= form_label('Details:', 'question_details', '<span style="color: red;"> *</span>') ?>
              <?= form_textarea(array('name'=>'question_details', 'value'=>set_value('question_details'), 'class'=>'jesusbig required', 'id'=>'question_details', 'placeholder'=>"Fill in the details here. Please try to be as specific as possible")) ?>
            </li>
            <li class="fieldrow">
            <? $this->auth_user->loggedIn()? $full_name = $this->auth_user->first_name." ".$this->auth_user->last_name : $full_name = '' ?>
              <?= form_label('Full Name:', 'full_name', '<span style="color: red;"> *</span>') ?>
              <?= form_input(array('name'=>'full_name', 'value'=>set_value('full_name', $full_name), 'class'=>'jesusbig required', 'id'=>'full_name', 'placeholder'=>"Enter your full name")) ?>
            </li>
            <li class="fieldrow">
              <? $this->auth_user->loggedIn()? $username = $this->auth_user->user_name : $username = '' ?>
              <?= form_label('Username:', 'user_name') ?>
              <?= form_input(array('name'=>'user_name', 'value'=>set_value('user_name', $username), 'class'=>'jesusbig', 'id'=>'user_name', 'placeholder'=>"Enter your HiretheWorld username (optional)")) ?>
            </li>
            <li class="fieldrow">
              <? $this->auth_user->loggedIn()? $email_address = $this->auth_user->email_address : $email_address = ''?>
              <?= form_label('Email:', 'email_address', '<span style="color: red;"> *</span>') ?>
              <?= form_input(array('name'=>'email_address', 'value'=>set_value('email_address', $email_address), 'class'=>' email jesusbig required', 'id'=>'email_address', 'placeholder'=>"Enter your email")) ?>
            </li>
          </ul>
        </fieldset>

        <? if (!$this->auth_user->loggedIn()): ?>
          <div class="recaptcha">
            <?= $captcha ?>
          </div>
        <? endif ?>
        <div class="span-17 prepend-half last">
          <a class="btn-submit action multi-click align-right medium right" href="#">Ask Us!</a>

        </div>
      </form>
    </div>
    <footer class='span-21 powered_by'>
      <a href="http://www.zendesk.com?source=dropbox" target="_new">Help Desk Software</a>
      by Zendesk
    </footer>
  </div>
</div>
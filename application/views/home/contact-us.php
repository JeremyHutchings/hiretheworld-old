<div id="content" class="contact-us-container">
  <div class="container">

    <div class="row">
      <div class="page-header">
        <h1 class="span12">Request a Design Consultation</h1>
      </div>
    </div>

    <div class="row">
      <div class="span12">
        <div class="well well-white">

          <form action=<?= site_url('home/contactUsSubmit') ?> method="post" id="ticket_submission">

            <div class="row">
              <div class="span5 offset2-5 text-center">
                <h2>Our design experts are ready to help!</h2>
              </div>
            </div>

            <div class="row">
              <div class="span2-5">
                <p class="interested">I'm interested in:</p>
              </div>
              <div class="span5">
                <?= form_input(array('name'=>'comment', 'value'=>set_value('user_name'), 'class'=>'span5 required', 'placeholder'=>"Email")) ?>
              </div>
            </div>

            <div class="row">
              <div class="span5 offset2-5">
                <?= form_textarea(array('name'=>'question_details', 'value'=>set_value('question_details'), 'class'=>'span5 required', 'id'=>'question_details', 'placeholder'=>"Fill in the details here. Please try to be as specific as possible")) ?>
              </div>
            </div>

            <div class="row">
              <div class="span5 offset2-5">
                <? $full_name = $this->auth_user->loggedIn() ? $this->auth_user->first_name . " " . $this->auth_user->last_name : '' ?>
                <?= form_input(array('name'=>'full_name', 'value'=>set_value('full_name', $full_name), 'class'=>'span5 required', 'id'=>'full_name', 'placeholder'=>"Your Name")) ?>
              </div>
            </div>

            <div class="row">
              <div class="span5 offset2-5">
                <? $email_address = $this->auth_user->loggedIn() ? $this->auth_user->email_address : '' ?>
                <?= form_input(array('name'=>'email_address', 'value'=>set_value('email_address', $email_address), 'class'=>'span5 email required', 'id'=>'email_address', 'placeholder'=>"Email Address")) ?>
              </div>
            </div>

            <div class="row">
              <div class="span5 offset2-5">
                <?= form_input(array('name'=>'user_name', 'value'=>set_value('user_name'), 'class'=>'span5', 'placeholder'=>"Phone Number")) ?>
              </div>
            </div>

            <div class="row">
              <div class="span4 offset2-5">
                <button type="submit" class="btn btn-primary btn-xlarge">Request a consultation</button>
              </div>
            </div>

          </form>

          <div class="row tips">
            <div class="span3 offset3-5 slanted handwriting arrow-right-down visible-desktop">
              This is free with no obligation!
            </div>
            <div class="span2 money-back-guarantee">
              <img src="https://ddx0up2kmekjw.cloudfront.net/images/new-wrapper/money-back-gray.png" alt="100% Money Back Guarantee" />
            </div>
          </div>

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
          <p class="span2 handwriting arrow-left-on-bb visible-desktop">
            Need help?<br>We're friendly!
          </p>
        </div>

      </div>
    </div>

  </div>
</div>

<!--
<div class="container" id="contact-us">
  <div class="container" id="content">
    <div id="contact-us-header">
      <h1>How can we help you?</h1>
      <div id="telephone" class="span-4 last">
        <div class="last right contact-us">
            <div class="span-1">
                <img src="<?=HTW?>application/images/contact-bar-phone.png" alt="Phone Us: "/>
            </div>
            <div class="span-3 last">
                <p class="first">1-888-771-9675</p><br />
                <p class="second">9am - 5pm PST</p>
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
    <div class='span-21 powered_by'>
      <a href="http://www.zendesk.com?source=dropbox" target="_new">Help Desk Software</a>
      by Zendesk
    </div>
  </div>
</div>
-->
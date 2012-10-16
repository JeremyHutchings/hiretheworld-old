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
              <div class="span5-5 offset3 text-center">
                <h2>Our design experts are ready to help!</h2>
              </div>
            </div>

            <div class="row">
              <div class="span3">
                <p class="interested">I'm interested in:</p>
              </div>
              <div class="span5-5">
                <?= form_dropdown('question', $interested, '', 'class="required" id="question"') ?>
              </div>
            </div>

            <div class="row">
              <div class="span5-5 offset3">
                <?= form_textarea(array('name'=>'question_details', 'value'=>set_value('question_details'), 'class'=>'span5 required', 'id'=>'question_details', 'placeholder'=>"Fill in the details here. Please try to be as specific as possible")) ?>
              </div>
            </div>

            <div class="row">
              <div class="span5-5 offset3">
                <? $full_name = $this->auth_user->loggedIn() ? $this->auth_user->first_name . " " . $this->auth_user->last_name : '' ?>
                <?= form_input(array('name'=>'full_name', 'value'=>set_value('full_name', $full_name), 'class'=>'span5 required', 'id'=>'full_name', 'placeholder'=>"Your Name")) ?>
              </div>
            </div>

            <div class="row">
              <div class="span5-5 offset3">
                <? $email_address = $this->auth_user->loggedIn() ? $this->auth_user->email_address : '' ?>
                <?= form_input(array('name'=>'email_address', 'value'=>set_value('email_address', $email_address), 'class'=>'span5 email required', 'id'=>'email_address', 'placeholder'=>"Email Address")) ?>
              </div>
            </div>

            <div class="row">
              <div class="span5-5 offset3">
                <?= form_input(array('name'=>'phone', 'value'=>set_value('user_name'), 'class'=>'span5', 'placeholder'=>"Phone Number")) ?>
              </div>
            </div>

            <div class="row">
              <div class="span5-5 offset3">
                <button type="submit" class="btn btn-primary btn-xlarge btn-submit">Request a consultation</button>
              </div>
            </div>

            <?= form_hidden('user_name', $this->auth_user->user_name) ?>

            <? // js_active should be set by javascript ?>
            <?= form_hidden('js_active', '') ?>
          </form>

          <div class="row tips">
            <div class="span4 offset3 no-obligation slanted handwriting arrow-right-down visible-desktop">
              This is free with no obligation!
            </div>
            <div class="span2 money-back-guarantee visible-desktop">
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

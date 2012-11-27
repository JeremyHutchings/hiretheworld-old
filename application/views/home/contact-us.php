<div id="content" class="contact-us-container">
  <div class="container">

    <div class="row">
      <div class="page-header">
        <h1 class="span12">Contact Us</h1>
      </div>
    </div>

    <div class="row">
      <div class="span12">
        <div class="well well-white">

          <form action=<?= site_url('home/contactUsSubmit') ?> method="post" id="ticket_submission" enctype="multipart/form-data">

            <div class="row">
              <div class="span3">
                <p class="interested">How can we help?</p>
              </div>
              <div class="span5-5">
                <?= form_dropdown('question', $interested, '', 'class="required" id="question"') ?>
              </div>
            </div>

            <div class="row">
              <div class="span5-5 offset3">
                <?= form_input(array('name'=>'subject', 'value'=>set_value('subject'), 'class'=>'span5 required', 'id'=>'subject', 'placeholder'=>"Subject")) ?>
              </div>
            </div>

            <div class="row">
              <div class="span5-5 offset3">
                <?= form_textarea(array('name'=>'question_details', 'value'=>set_value('question_details'), 'class'=>'span5 required', 'id'=>'question_details', 'placeholder'=>"Fill in the details here. Please try to be as specific as possible")) ?>
              </div>
            </div>

            <div class="row">
              <div class="span5-5 offset3">
                <div class="row">
                  <div class="span3">
                    <?= form_upload( array('name'=>'attachment', 'id'=>'attachment') ) ?>
                  </div>
                  <div class="optional span1">(optional)</div>
                </div>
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
                <button type="submit" class="btn btn-primary btn-xlarge btn-submit">Submit</button>
              </div>
            </div>

            <?= form_hidden('user_name', $this->auth_user->user_name) ?>

            <? // js_active should be set by javascript ?>
            <?= form_hidden('js_active', '') ?>
          </form>

        </div>

      </div>
    </div>

  </div>
</div>

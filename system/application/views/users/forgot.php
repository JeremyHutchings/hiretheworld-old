<div id="header-yellow">
  <div class="container">
    <h1>Did you forget your password?</h1>
  </div>
</div>
<div id="content">
  <div class="container">
    <div class="span-24 last prepend-top">
      Please enter your email. If we find the record in our database, we will reset your password and send you a confirmation email.
    </div>
    <form action="<?= site_url('/users/reset') ?>" method="post" id="forgot-form">
      <div class="span-24 prepend-top last">
        <div class="span-2">
          <?= form_label('Email:','email_address', array('class'=>'font-dark')) ?>
        </div>
        <div class="span-20 last">
          <?= form_input('email_address', set_value('email_address')) ?>
        </div>
      </div>
      <div class="span-3 prepend-17 append-2">
        <a class="action large" href="#" title="Submit">Submit</a>
      </div>
    </form>
  </div>
</div>

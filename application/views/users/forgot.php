<div id="content" class="login-forgot-container">
  <div class="container">

    <div class="row">
      <div class="page-header">
        <h1 class="span12">Did you forget your password?</h1>
      </div>
    </div>

    <div class="row">
      <div class="span12">
        <div class="well well-white">

          <form id="forgot-form" action="<?= site_url('users/reset') ?>" method="post">

            <div class="row blurb">
              <div class="span5 offset3">
                <p>
                  Please enter your email. If we find the record in our database, we will reset your password and send you a confirmation email.
                </p>
              </div>
            </div>

            <div class="row">
              <div class="span5 offset3">
                <?= form_input('email_address', set_value('email_address'), 'class="span5 required" placeholder="Email"') ?>
              </div>
            </div>

            <div class="row">
              <div class="span5 offset3">
                <button type="submit" class="btn btn-primary btn-large pull-right">Submit</button>
              </div>
            </div>

          </form>

        </div>
      </div>
    </div>

  </div>
</div>

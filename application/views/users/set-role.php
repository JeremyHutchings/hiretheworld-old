<div class="text-center" style="width: 100%; background-color: #dcdcdc; padding: 20px 0;">
  <img src="<?= site_url('mkt/images/new-wrapper/logo.png') ?>" alt="HiretheWorld" />
</div>
<div style="margin-top: 50px; margin-left: 200px; margin-right: 100px; margin-bottom: 40px;">
  <p>
    Hi <?= $this->auth_user->first_name ?>,
  </p>
  <p>
    Thanks for visiting HiretheWorld.
  </p>
  <p>
    To help us give you the best possible experience,
  </p>
  <p>
    please tell us what you need:
  </p>
</div>
<p class="text-center">
  <a href="<?= site_url('users/setRole/1') ?>" class="btn btn-primary btn-xlarge">I need something Designed</a>
  <a href="<?= site_url('users/setRole/2') ?>" class="btn btn-primary btn-xlarge" style="margin-left: 20px;">I'm a Designer</a>
</p>
<div class="tips" style="margin-top: 30px;">
  <p class="text-center handwriting">
    ( Don't worry, you can change your mind later )
  </p>
</div>
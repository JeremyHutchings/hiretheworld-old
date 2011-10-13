<? $dt_user = $this->auth_user->childModel('dt_user'); ?>
<? $fr_user = $this->auth_user->childModel('fr_user'); ?>
<? $finished_part_1 = ($this->auth_user->hasCompleted('contact') and $this->auth_user->hasCompleted('email')) ?>
<? $finished_part_2 = $this->auth_user->minProfileCompleteness() ?>

<h2 class="center last">HiretheWorld allows you to work <strong>when</strong> you want,<br/><strong>where</strong> you want and <strong>how</strong> you want.</h2>
<h4 class="align-center last">Two great ways to work:</h4>

<div class="span-19 contests append-bottom last">
  <div class="span-8 frame grey align-center">
    <h2 class="center"><em>Apply Now</em></h2>
    <img src="<?= site_url('/application/images/activate-contractor-images-1-short.png') ?>" />
    <h3 class="prepend-top">Look through the 1000s of dollars worth of contracts that are available online right now, <strong>apply - and start earning</strong>.</h3>
  </div>
  <div class="span-8 frame grey align-center">
    <h2 class="center"><em>Subscribe &amp; Earn</em></h2>
    <img src="<?= site_url('/application/images/activate-contractor-images-2-short.png') ?>" />
    <h3 class="prepend-top">Don’t see a job that fits you? Use our job filter to subscribe to your ideal contract and <strong>we’ll alert you</strong> when jobs are available.</h3>
  </div>
</div>

<? // FREELANCER AFTER-REGISTRATION DASHBOARD ?>
<? if( !$finished_part_1 or !$finished_part_2 ): ?>
<hr />
<div class="span-18 last">
  <h2>Complete your profile to start working</h2>
  <div class="span-18">
    <p class="align-center prepend-2 append-1">Complete Steps 1 and 2 to compete in creative contests. Complete Step 3 to earn money on an hourly or contract basis.</p>
    <div class="part">
      <ul class="checklist span-10">
        <li class="<?= $this->auth_user->hasCompleted('contact') ? 'done' : 'new' ?>">
          <a href="<?= site_url('users/contact-information/home') ?>">Step 1: Fill out your personal information.</a>
        </li>
        <li class="<?= $this->auth_user->confirmed ? 'done' : 'new' ?>">
          <a href="#" id="confirm-email">Step 2: Confirm your email address.</a>
        </li>
      </ul>
      <a href="<?= $finished_part_1 ? site_url('browse/Design-Contests~(DESIGN)'): '#' ?>" class="action right <?= $finished_part_1 ? '' : 'disabled' ?>">Compete in Contests</a>
    </div>
    <hr />
    <div class="part">
      <ul class="checklist">
        <li class="<?= $this->auth_user->minProfileCompleteness() ? 'done' : 'new' ?>">
          <a href="<?= site_url('freelancer-profile/'.$this->auth_user->user_name) ?>">Step 3: Create an attractive profile to work with the best employers.</a>
        </li>
      </ul>
      <div class="span-6 prepend-1">
        <div class="completeness-bar thin">
          <div class="completeness-progress" style="width: <?= $this->auth_user->profileCompleteness() * 100 ?>%"></div>
        </div>
        <div class="small">
          Your current profile completeness is <?= $this->auth_user->profileCompleteness() * 100 ?>%. A minimum of 75% is required to earn money on an hourly or contract basis.
        </div>
      </div>
      <a href="<?= $finished_part_2 ? site_url('browse/Freelance-Jobs~(FREELANCE)/') : '#' ?>" class="right action <?= $finished_part_2 ? '' : 'disabled' ?>">Find Work</a>
    </div>
  </div>
</div>
<? else: ?>
<div class="span-19 align-center prepend-top last">
  <a class="action medium center" href="<?= site_url('/browse/OPEN') ?>" title="Browse Jobs and Contests">Browse Jobs and Contests</a>
</div>
<? endif ?>

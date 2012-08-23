<div id="contest-contest" class="container prepend-top">
  <div id="top"></div>

  <? if (!$this->auth_user->loggedIn()): ?>
  <div id="signup" class="span-18 center yellow">
    <div id="signup-form" class="container">
      <h1>Free Book Cover Contest Brief</h1>
      <form id="project-info" action="<?= site_url('designtourney/projects/saveBrief') ?>" method="post">
        <?= form_input('organization_name', '', 'class="span-17 signup-form center required" placeholder="Title of your Book"') ?>
        <?= form_textarea('question_62', '', 'class="span-17 signup-form center required" placeholder="Describe your book in one or two sentences"') ?>
        <?= form_hidden('project_type_id', '15'); ?>
        <?= form_hidden('save-brief', '1'); ?>
        <?= form_hidden('step', '2'); ?>
      </form>
      <form id="register" action="<?= site_url('users/add') ?>" method="post">
        <div class="double">
          <?= form_input('user_name', '', 'class="span-8 signup-form first required" placeholder="Username"') ?>
          <?= form_input('email_address', '', 'id="email_address" class="span-8 signup-form required" placeholder="Email"') ?>
        </div>
        <div class="double">
          <?= form_password('password', '', 'class="span-8 signup-form first required" placeholder="Password"') ?>
          <?= form_password('confirm_password', '', 'class="span-8 signup-form" placeholder="Re-enter Password"') ?>
          <?= form_hidden('user_agreement', '1') ?>
          <?= form_hidden('confirmed', '0') ?>
          <?= form_hidden('selected_product', '0') ?>
          <?= form_hidden('newsletter', '0') ?>
          <?= form_hidden('contest-ballot', '1') ?>
        </div>
      </form>
      <a href="#" id="submit-button" class="action signup-form multi-click">Submit my Entry!</a>
    </div>
    <div id="success" class="hidden">
      <h1>Thanks for your entry!</h1>
      <div id="social-stuff"></div>
      <p><b id="username">(Username)</b>, here is your <b>Referral URL</b>.</p>
      <p id="url" class="code">http://www.hiretheworld.com/referral/woot-woot-woot</p>
      <p>This will track how many people you refer.  Every person who enters their book details through your link gives you an <b>extra ballot</b>.  If you can't wait to start your book cover contest, feel free to proceed.  It is saved as a draft project on the <a href="<?= site_url() ?>"><b>dashboard</b></a>.</p>
    </div>
  </div>
  <div id="ribbon"></div>
  <? else: ?>
    <div id="ribbon-lin"></div>
  <? endif ?>

  <div id="disclaimer">
      <div id="text">
      <p>Self publishing is tough so we’d like to make it a little easier. We’re giving away a <b>FREE pro book cover design</b> contests to authors (a <b>$1195 value</b>).</p>
      <ul class="numeric">
        <li><b>Submit your story</b> a quick description of your book is all that‘s necessary to create a draft contest. This earns you one ballot for the random draw. Limit one story per author.</li>
        <li><b>Share the contest</b> after submitting your story you will receive a unique URL. This will earn you one extra ballot for every friend of yours who uses it to submit their story idea, giving you many more chances to win.</li>
        <li><b>Win!</b>
          <ul>
            <li><b>Book Cover Contest #1 - will be determined by a random draw from the pool of ballots.</b></li>
            <li><b>Book Cover Contest #2 - will be awarded to the individual who refers the most authors.</b></li>
          </ul>
        </li>
      </ul>
      <p>The contest closes <b>Sept 10</b> and the winner will be announced <b>Sept 11</b> so get your entries in asap!</p>
      <p>The design contests must be activated before Oct 30th.</p>
      <p>Click <a href="<?= site_url('how-it-works/contests-employers/') ?>">here</a> to learn more about Design Contests.</p>
      </div>
  </div>

</div>
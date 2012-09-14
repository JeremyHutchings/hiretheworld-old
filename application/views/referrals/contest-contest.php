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
      <p>Awesome <b id="username">(Username)</b>!  You are now entered into the contest!  Did you know you can get more entries if you tell your friends? By sharing your unique URL (see above) via Facebook, Twitter, email or any other method you like, you'll get one extra ballot for every author you signs up for the contest through your link.</p>
      <p id="url" class="code">YOUR REFERRAL LINK</p>
      <div id="social-stuff"></div>
      <p>You can check your progress on the <a href="<?= site_url() ?>"><b>DASHBOARD</b></a> by logging into HiretheWorld with the username and password you entered into this contest page.  Happy Sharing!</p>
    </div>
  </div>
  <div id="ribbon"></div>
  <? else: ?>
    <div id="ribbon-lin"></div>
  <? endif ?>

  <div id="disclaimer">
      <div id="text">
        <? $ci = &get_instance(); ?>
        <? $rowcount = $ci->db->where('inviter_id', $this->auth_user->id)->get('users_cc_referrals')->num_rows(); ?>
        <? if ($this->auth_user->loggedIn()): ?>
          <div id="social-stuff-li"><?= $share ?></div>

        <? endif ?>
      <p>Self publishing is tough so we’re going to make it a little easier! We’re giving away two FREE standard book cover design contests to authors with a story (total value of $1090).  Here’s how to enter:</p>
      <ul class="numeric">
        <li><b>Share your story</b> a quick description of your book is all that’s necessary to create a draft contest. This earns you one ballot for the random draw. Limit one story per author.</li>
        <li><b>Share the contest</b> after submitting your story you will receive a unique URL. This URL will earn you 1 extra ballot for every friend of yours who uses it to submit their story idea, giving you many more chances to win.
        <? if ($this->auth_user->loggedIn()): ?>
          <br /><br /><p>Your Unique URL: <b><?=$this->auth_user->getReferralLink().'cc/' ?></b></p>
        <? endif ?>
        </li>
        <li><b>Win!</b>
          <ul>
            <li><b>Book Cover Contest #1 - Random draw from pool of ballots (Drawn Sept 24)</b></li>
            <li><b>Book Cover Contest #2 - Awarded to the individual who refers the most authors (Drawn Oct 24)</b></li>
          </ul>
        </li>
      </ul>
      <p>The design contests must be activated before Nov 30th.</p>
      <p>Click <a href="<?= site_url('how-it-works/contests-employers/') ?>">here</a> to learn more about Design Contests.</p>
      </div>
  </div>

</div>
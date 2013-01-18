<div id="content" class="container prepend-top">
  <? // SIDEBAR ?>
  <div class="span-5">
    <? $this->load->view('includes/sidebar'); ?>
  </div>
  <div id="page-content" class="getting-started span-16 last">
    <h2>Welcome to HiretheWorld's Design Community!</h2>
    <h3>We are excited to have you!</h3>
    <p class="title">To get started:</p>
    <div class="getting-started-step completed">
      <a href="<?= site_url('profile/'.$username) ?>" class="title">1. Create your public profile</a><br/>
      <a href="<?= site_url('profile/'.$username) ?>">Upload a professional avatar and write a short bio that will impress your clients</a><br/>
    </div>
    <div class="getting-started-step <?= $guy->hasCompleted('copyright_infringement') ? 'completed' : '' ?>">
      <a href="<?= site_url('copyright-policy') ?>" class="title">2. Copying is not cool!</a><br/>
      <a href="<?= site_url('copyright-policy') ?>">Understand our rules and definitions on copying</a><br/>
    </div>
    <div class="getting-started-step <?= $guy->hasCompleted('code_of_conduct') ? 'completed' : '' ?>">
      <a href="<?= site_url('code-of-conduct') ?>" class="title">3. Read and accept our code of conduct</a><br/>
      <a href="<?= site_url('code-of-conduct') ?>">Understanding the rules will help you be successful</a><br/>
    </div>
    <div class="getting-started-step <?= $guy->hasCompleted('portfolio') ? 'completed' : '' ?>">
      <a href="<?= site_url('profile/'.$username.'/portfolio') ?>" class="title">4. Create a beautiful portfolio</a><br/>
      <a href="<?= site_url('profile/'.$username.'/portfolio') ?>">Attract out top clients by showing off your creativityby uploading previous prjects that you have designed!</a><br/>
      <a href="<?= site_url('profile/'.$username.'/portfolio') ?>" class="hint">(Upload at least one image to your portfolio to complete this task)</a><br/>
    </div>
    <div class="getting-started-step <?= $guy->hasCompleted('entry') ? 'completed' : '' ?>">
      <a href="<?= site_url('browse/projects/DESIGN') ?>" class="title">5. Submit your first design to a contest</a><br/>
      <a href="<?= site_url('browse/projects/DESIGN') ?>">Start earning money and attracting new clients by showing the world your talent.</a><br/>
      <a href="<?= site_url('browse/projects/DESIGN') ?>" class="hint">(Upload one design to a contest to complete this task)</a><br/>
    </div>
  </div>
</div>

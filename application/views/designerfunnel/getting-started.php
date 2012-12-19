<div id="content" class="container prepend-top">
  <? // SIDEBAR ?>
  <div class="span-5">
    <? $this->load->view('includes/sidebar'); ?>
  </div>
  <div id="page-content" class="span-18 last">
    <h1>Welcome to HiretheWorld's Design Community!</h1>
    <p>We are excited to have you!</p>

    <p>To get started:</p>

    <div class="task <?= ($guy->hasCompleted('profile'))?' completed':'' ?>">
      <h2>1. Create your public profile</h2>
      <p>Upload a professional avatar and write a short bio that will impress your clients</p>
    </div>

    <div class="task <?= ($guy->hasCompleted('copyright_infringement'))?' completed':'' ?>">
      <h2>2. Copying is not cool!</h2>
      <p><a href="<?= site_url('copyright-policy') ?>">Understand our rules and definitions on copying</a></p>
    </div>

    <div class="task <?= ($guy->hasCompleted('code_of_conduct'))?' completed':'' ?>">
      <h2>3. Read and accept our code of conduct</h2>
      <p><a href="<?= site_url('code-of-conduct') ?>">Understanding the rules will help you be successful</a></p>
    </div>

    <div class="task <?= ($guy->hasCompleted('portfolio'))?' completed':'' ?>">
      <h2>4. Create a beautiful portfolio</h2>
      <p>Attract our top clients by showing off your creativity -- upload previous projects that you have designed! (Upload one image to your portfolio to complete this task)</p>
    </div>

    <div class="task <?= ($guy->hasCompleted('entry'))?' completed':'' ?>">
      <h2>5. Submit your first design to a contest</h2>
      <p>Start earning money and attracting new clients by showing the world your talent (Upload one design to a contest to complete this task)</p>
    </div>
  </div>
</div>

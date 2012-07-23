<div id="dashboard" class="container prepend-top">
  <div class="span-5">
    <? $this->load->view('includes/sidebar', $sidebar); ?>
  </div>

  <div class="span-19 last align-center">
    <h1 class="last">Welcome to HiretheWorld</h1>
    <h2 class="align-center">Your shiny new HiretheWorld account lets you work with talented people around the world.</h2>
    <hr class="space">
    <h3 class="align-center">To get started, tell us a little bit more about yourself.</h3>
    <hr class="space">
    <hr class="space" />

    <div class="align-center span-19 last append-bottom">
      <a id="employer-select" href="#" class="span-5 frame grey selector">I'm an Employer</a>
      <a id="designer-select" href="#" class="span-5 frame grey selector">I'm a Designer</a>
      <a id="both-select" href="#" class="span-5 frame grey last selector">I'm Both</a>
    </div>

    <div id="display-frame" class="span-19 last append-bottom frame grey hidden">
      <form id="info-form" action="/users/infoSubmit" method="post">
      <?= form_hidden('type', 'none') ?>
      <div id="freelance-frame" class="padding hidden"><? $this->load->view('users/home-choose-fl'); ?></div>
      <div id="employer-frame" class="padding hidden"><? $this->load->view('users/home-choose-em'); ?></div>
    </div>
  </form>
  </div>
</div>
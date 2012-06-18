<div id="account_information" class="container">
  <div class="span-24 prepend-top append-bottom">
    <div class="span-16">
      <?= form_open('freelance/jobs/save') ?>
        <?= $this->load->view('forms/new_job_payment_methods') ?>
        <?= $this->load->view('forms/new_job_registration') ?>
      <?= form_close() ?>
    </div>
  </div>
</div>
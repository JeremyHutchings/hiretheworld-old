<div id="account_information" class="container">
  <div class="span-24 prepend-top append-bottom">
    <div class="span-10 prepend-7">
      <?= form_open('freelance/jobs/save') ?>
      	<div class="span-10">
        	<?= $this->load->view('forms/new_job_payment_methods') ?>
        </div>
        <div class="span-10">
        	<?= $this->load->view('forms/new_job_registration') ?>
        </div>
        <div class="span-10 prepend-top prepend-5">
    	    <input type="submit" value="Post My Project" class="action"/> 
	    </div>
      <?= form_close() ?>
    </div>
  </div>
</div>
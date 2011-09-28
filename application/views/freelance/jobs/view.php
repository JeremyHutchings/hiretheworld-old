<? $this->load->view('freelance/jobs/summary-header') ?>
  
<div id="content" class="container">
  <div class="span-24 prepend-top append-bottom last"><hr /></div>
    <div class="span-24">
    <? if($filter == 'description') :?>
      <? $this->load->view('freelance/jobs/description') ?>
    <? endif ?>
    <? if ($this->auth_user->isAdministrator() or $job->allowInterview($this->auth_user) ): ?>
      
      <? if($filter == 'applicants') :?>
      <? $this->load->view('freelance/jobs/candidates') ?>
      <? endif ?>

      <? if($filter == 'workroom') :?>
      <? $this->load->view('freelance/jobs/workroom') ?>
      <? endif ?>

    <? // FREELANCER APPLICATION VIEW ?>
    <? elseif( $this->auth_user->hasApplied($job) ): ?>
      <? if($filter == 'application') :?>
        <? $this->load->view('freelance/jobs/application') ?>
      <? endif ?>
    <? endif ?>

  </div>
</div>

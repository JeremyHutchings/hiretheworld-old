<div id="content" class="container prepend-top workroom">
  <div class="span-24">
    <? $this->load->view('freelance/assignments/header'); ?>
  </div>

  <div class="span-5 last">
    <? $this->load->view('freelance/assignments/sidebar'); ?>
  </div>

  <div id= "workroom-content" class="span-19 last append-bottom">
        <div id="tab-header" class="span-17 prepend-top prepend-1 append-1">
          <span class="header-xlg span-11"><?= $tab_header ?></span>
          <? if( $this->assignment->isEnded() ): ?>
             <span class="header-lg span-11 prepend-top">
              <?= $reasons[$this->assignment->reason_id] ?>
            </span>
          <? endif ?>
          <a href="<?= site_url('freelance/jobs/view/'.$job->id) ?>">
            View original job posting and application
          </a>
          <hr />
        </div>

    <? $this->load->view('freelance/assignments/'.$page); ?>
  </div>
</div>

<div id="header-yellow"></div>
<div class="start-a-contest">
  <div class="container">
    <div class="span-24 start-a-design append-bottom prepend-top">
      <div class="span-14">
        <h1>Start a Design Contest</h1>
      </div>
      <div class="span-8 last right button-container silver contact-us">
        <div class="span-4">
          <div class="span-1">
            <img src="<?=HTW?>application/images/contact-bar-phone.png"/>
          </div>
          <div class="span-3 last center">
            <b>1-888-771-9675
            9am - 5pm PST</b>
          </div>
        </div>
        <div class="span-1 quiet last">
          OR
        </div>
        <a href="<?=HTW?>contact-us/">
        <div class="span-3 last">
          <div class="span-2 center">
            <b>Contact us Anytime</b>
          </div>
          <div class="span-1 last">
            <img src="<?=HTW?>application/images/contact-bar-mail.png"/>
          </div>
        </div>
        </a>
      </div>
    </div>
    <div class="span-24">
      <div class="span-24">
        <ul id="tabs" class="steps">
          <?
            if( !$step = $this->input->get('continue') )
              $step = 1;
            for( $i = 1 ; $i <= 4; $i++ ) {
              if( $step == $i )
                $class[$i] = 'current';
              elseif( $step > $i )
                $class[$i] = 'past';
              else
                $class[$i] = 'future';
            }
          ?>
          <li class="<?= $class[1] ?>"><a href="#project-type" id="tab1"><span>1</span>Design Project Type</a></li>
          <li class="<?= $class[2] ?>"><a href="#create-brief" id="tab2"><span>2</span>Design Brief</a></li>
          <li class="<?= $class[3] ?>"><a href="#contest-details" id="tab3"><span>3</span>Design Contest Details</a></li>
          <li class="<?= $class[4] ?>"><a href="#start-contest" id="tab4" class="action right">Start Your Contest</a></li>
        <ul>
      </div>
    
    </div>

    <form id="brief-form" action="<?= HTW.'designtourney/projects/saveBrief' ?>" method="post" enctype="multipart/form-data">
      <div class="tabContent step-1" id="project-type">
        <? $this->load->view('designtourney/projects/project-types'); ?>
      </div>
      <div class="step-2" id="create-brief">
        <? if( $this->input->get('continue') >= 2 ): ?>
          <? $this->load->view('designtourney/projects/create-brief'); ?>
        <? endif ?>
      </div>
      <div class="step-3" id="contest-details">
        <? if( $this->input->get('continue') >= 3 ): ?>
          <? $this->load->view('designtourney/projects/contest-details'); ?>
        <? endif ?>
      </div>
      <div class="step-4" id="start-contest">
        <? if( $this->input->get('continue') >= 4 ): ?>
          <? $this->load->view('designtourney/projects/start-contest'); ?>
        <? endif ?>
      </div>
      <? if( $step = $this->input->get('continue') ): ?>
        <?= form_hidden('step', $step) ?>
      <? else: ?>
        <?= form_hidden('step', 1) ?>
      <? endif ?>
    </form>
    <?= ( isset($paypal_form) )? $paypal_form : '' ?>
    <? if( !$this->auth_user->loggedIn() ): ?>
      <form id="new-user-form" action="<?= site_url('ajax/autoRegister') ?>" method="post" />
    <? endif ?>
  </div>
</div>

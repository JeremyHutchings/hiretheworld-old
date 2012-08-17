<div id="header-yellow"></div>
<div class="hidden" id="save-content">
  <? if( $this->auth_user->loggedIn() ): ?>
    Your contest has been saved.
  <? else: ?>
    Your contest has been saved. Remember that without a <a href="<?= site_url('users/signup') ?>">username</a> you can only retrieve your contest by using the same computer and the same browser. You can always <a href="<?= site_url('users/signup') ?>">create an account here</a>.
  <? endif ?>
</div>
<div id="start-a-contest">
  <div class="container">
    <div class="span-24 start-a-design append-bottom prepend-top">
      <div class="span-14">
        <h1>Start a Design Contest</h1>
      </div>
      <? $this->load->view('includes/contact-us'); ?>
    </div>
    <div class="span-24">
      <ul id="tabs" class="steps">
        <?
          if( !$step = $this->input->get('step') )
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
        <li class="<?= $class[1] ?>"><a href="<?= site_url('designtourney/projects/new?step=1', true) ?>" id="tab1"><span>1</span>Design Project Type</a></li>
        <? if( is_numeric( $project->project_type_id ) ): ?>
          <li class="<?= $class[2] ?>"><a href="<?= site_url('designtourney/projects/new/?pti='.$project->project_type_id.'&step=2', true) ?>" id="tab2"><span>2</span>Design Brief</a></li>
          <li class="<?= $class[3] ?>"><a href="<?= site_url('designtourney/projects/new/?pti='.$project->project_type_id.'&step=3', true) ?>" id="tab3"><span>3</span>Design Contest Details</a></li>
          <li class="<?= $class[4] ?> hidden right"><a href="<?= site_url('designtourney/projects/new/?pti='.$project->project_type_id.'&step=4', true) ?>" id="tab4">Pay &amp; Start Your Contest</a></li>
        <? else: ?>
          <li class="future"><a href="#" id="tab2"><span>2</span>Design Brief</a></li>
          <li class="future"><a href="#" id="tab3"><span>3</span>Design Contest Details</a></li>
        <? endif ?>
      </ul>
    </div>

    <form id="brief-form" action="<?= site_url('designtourney/projects/saveBrief') ?>" method="post" enctype="multipart/form-data">
      <div class="tabContent step-1" id="project-type">
      </div>
      <div>
        <? if( !$this->input->get('step') or $this->input->get('step') == 1 ): ?>
          <? $this->load->view('designtourney/projects/project-types'); ?>
        <? elseif( $this->input->get('step') == 2 ): ?>
          <? $this->load->view('designtourney/projects/create-brief'); ?>
        <? elseif( $this->input->get('step') == 3 ): ?>
          <? $this->load->view('designtourney/projects/contest-details'); ?>
        <? elseif( $this->input->get('step') == 4 ): ?>
          <? $this->load->view('designtourney/projects/start-contest'); ?>
        <? endif ?>
      </div>
      <? if( $step = $this->input->get('step') ): ?>
        <?= form_hidden('step', $step) ?>
      <? else: ?>
        <?= form_hidden('step', 1) ?>
      <? endif ?>

      <? // FOR COUPON CODES ?>
      <? if( $this->input->get('coupon') ): ?>
        <?= form_hidden('coupon', $this->input->get('coupon')) ?>
      <? elseif ( $this->input->cookie('project-coupon') ): ?>
        <?= form_hidden('coupon', $this->input->cookie('project-coupon')) ?>
      <? else: ?>
        <?= form_hidden('coupon', '') ?>
      <? endif ?>

    </form>
    <? if( !$this->auth_user->loggedIn() ): ?>
      <form id="new-user-form" action="<?= site_url('ajax/autoRegister') ?>" method="post" />
    <? endif ?>
  </div>
</div>

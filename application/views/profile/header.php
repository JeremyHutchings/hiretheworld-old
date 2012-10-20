<? // PAGE HEADER ?>
<div id="page-header" class="span-24">
  <div class="first span-17 append-bottom" id="left-header" itemscope="itemscope" itemtype="http://schema.org/Person">
    <div class="span-2 relative" id="avatar-container">
      <img itemprop="image" class="avatar img-rounded" src="<?= $this->user->avatar(120) ?>" alt ="" />
      <? $badge=$user->getBadge('htw-approved'); ?>
      <? if( $badge ): ?>
        <img src="<?= $badge->url(); ?>" class="approval_badge" alt="" />
        <span class="approval_badge_tooltip hidden">HiretheWorld Approved Freelancer</span>
      <? endif ?>
    </div>
    <div class ="span-13 prepend-top prepend-quarter last">
      <h1 class="span-13 last header-xlg" id="name" itemprop="name">
        <?= $user->displayName(false) ?>
      </h1>
      <div class="span-13">
        <div class="country" itemprop="nationality" itemscope="itemscope" itemtype="Country">
          <? if(!empty($user->address()->country()->_html->name)): ?>
            <span class="editable" itemprop="name" id="country"><?= $user->address()->country()->_html->name ?></span>
          <? else: ?>
            <span id="country">Enter your location...</span>
          <? endif ?>
        </div>
        <div class="company" itemprop="worksFor" itemscope="itemscope" itemtype="">
          <? if(!empty($user->company_name)): ?>
            <span class="editable" itemprop="name" id="company">@ <?= $user->company_name ?></span>
          <? endif ?>
        </div>
      </div>
      <?= $this->load->view_escaped('profile/about-section'); ?>
      <?= $this->load->view_escaped('profile/keywords-section'); ?>
      <?
        if( !$user->private )
        {
          $data['assets']['share_ref']='profile-page';
          $data['assets']['share_link']=share_url( $user );
          $this->session->set_userdata('social_ref', 'profile-page');
          $this->load->view_escaped('includes/social-widgets/social-widget-hor', $data);
        }
      ?>
    </div>
  </div>

  <div class="last span-7">
    <?= $this->load->view_escaped('profile/feedback-header', array("user" => $user)) ?>
  </div>
</div>


<? // PAGE HEADER ?>
<div id="page-header" class="span-24">
  <div class = "frame grey table span-24">
    <div class="table-row">
      <div class="table-cell first header-cell span-16">
        <div class = "append-bottom" id="left-header" itemscope="itemscope" itemtype="http://schema.org/Person">
          <div class = "span-2 relative" id = "avatar-container">
            <? if($edit): ?>
              <a href = "#"><img itemprop="image" class="avatar" src="<?= $this->user->avatar(120) ?>" alt =""/></a>
            <? else: ?>
              <img itemprop="image" class="avatar" src="<?= $this->user->avatar(120) ?>" alt ="" />
            <? endif ?>
            <? $badge = $user->getBadge('htw-approved'); ?>
            <? if( $badge ): ?>
              <img src="<?= $badge->url(); ?>" class="approval_badge" alt="" />
              <span class = "approval_badge_tooltip hidden">HiretheWorld Approved Freelancer</span>
            <? endif ?>
          </div>
          <div class ="span-13 prepend-quarter last">
            <h1 class = "span-13 last header-xlg" itemprop="name">
              <?= $user->displayName(false) ?>
            </h1>
            <div class="span-13" id="country_span">
              <div class = "country" itemprop="nationality" itemscope="itemscope" itemtype="Country">
                <? if(!empty($user->address()->country()->_html->name)): ?>
                  <? if($edit): ?>
                    <a id="settings-link" href="<?= site_url('settings') ?>">
                  <? else: ?>
                    <a id="country-link" href="<?= site_url('browse/people/'.str_replace(' ', '-', $user->address()->country()->name)) ?>">
                  <? endif ?>
                    <img itemprop="image" class="flag" src="<?= site_url('application/images/flags/'.$user->address()->country()->_uri->flag()) ?>" alt="" title="<?= $user->address()->country()->_html->name ?>" />
                    <span itemprop="name"><?= $user->address()->country()->_html->name ?></span>
                  </a>
                <? endif ?>
              </div>
            <?
              $ci = &get_instance();
              $freelancer = $ci->load->model_temp('fr_user');
              $freelancer->read($user->id);
            ?>
            <? if ( $freelancer->numberOfJobs(array('closed', 'open')) > 0 ): ?>
              </div>
              <div class="span-13 absolute" id="country_span">
                <span class="span-5 last">
                  <? if( $user->primaryPaymentMethod()->is('active') ): ?>
                    <img src="<?= site_url('application/images/badges/PV-badge.png') ?>" alt="Verified" title="Payment Method Verified" style="padding-right: 5px; vertical-align: middle; height: 17px" class="payment-verified-icon" />
                    <span class="green" style="vertical-align: middle">Verified payment method</span>
                  <? elseif( $user->primaryPaymentMethod()->is('inProgress') ): ?>
                    <span class="blue">Payment verification in progress</span>
                  <? else: ?>
                    <span class="red">No payment method</span>
                  <? endif ?>
                </span>
                <?= $this->load->view_escaped('profile/hourly-rate-section'); ?>
              </div>
            <? else: ?>
              <?= $this->load->view_escaped('profile/hourly-rate-section'); ?>
              </div>
            <? endif ?>
            <hr id="country_span_spacer">
            <?= $this->load->view_escaped('profile/keywords-section'); ?>
          </div>
          <? if($edit or (!empty($featuredSkills) and $user->sectionVisible('skills')) ): ?>
            <h3 class = "span-15 header-lg">FEATURED SKILLS &#38; SERVICES</h3>
            <div id="featured-skills-container">
              <input type="hidden" name="section_name" value="featured_skills" />
              <? if(empty($featuredSkills)): ?>
                <a href = "#" id="add-featured-skill">+Highlight your top skills by featuring them in Skills section</a>
              <? else: ?>
                <? foreach($featuredSkills as $skill): ?>
                  <div class="featured-skill" id = "body">
                    <?= form_hidden('skill_id', $skill->id) ?>
                    <a <? if (!$edit): ?>href="<?= site_url('browse/people/'.$skill->skill_url) ?>"<? endif ?> class = "action yellow narrow small append-bottom1"><?= htmlentities($skill->name) ?></a>
                  </div>
                <? endforeach ?>
              <? endif ?>
            </div>
          <? endif ?>
        </div>
      </div>
      <div class="table-cell header-cell last span-7">
        <? if($owns && $edit): ?>
          <div id="preview-link">
            <a href="<?= site_url('profile/'.$user->user_name.'/true') ?>">Preview Your Profile</a>
          </div>
          <? elseif($owns && !$edit): ?>
          <div id="preview-link">
            <a href="<?= site_url('profile/'.$user->user_name) ?>">Edit Your Profile</a>
          </div>
        <? endif ?>
        <?= $this->load->view_escaped('profile/feedback-header', array("user" => $user)) ?>
      </div>
    </div>
  </div>
</div>
<?
  if( !$user->private )
  {
    $data['assets']['share_ref'] = 'profile-page';
    $data['assets']['share_link'] = share_url( $user );
    $this->session->set_userdata('social_ref', 'profile-page');
    $this->load->view_escaped('includes/social-widgets/social-widget-vert', $data);
  }
?>


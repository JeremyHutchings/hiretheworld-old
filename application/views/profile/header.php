<? if($owns): $edit = "editable"; endif ?>
<? // PROFILE HEADER ?>
<div class="row" id="profile-header" itemscope="itemscope" itemtype="http://schema.org/Person">

  <div class="span9" id="profile-details-container">

    <div id="avatar-container">
      <img itemprop="image" class="avatar img-rounded" src="<?= $this->user->avatar(120) ?>" alt ="" />
      <? $badge=$user->getBadge('htw-approved'); ?>
      <? if( $badge ): ?>
        <img src="<?= $badge->url(); ?>" class="approval_badge" alt="" />
        <span class="approval_badge_tooltip hidden">HiretheWorld Approved Freelancer</span>
      <? endif ?>
    </div>

    <div id="profile-details">
      <h1 id="name" itemprop="name">
        <?= $user->displayName(false) ?>
      </h1>
      <div>
        <div class="" itemprop="address" itemscope="itemscope" itemtype="http://schema.org/PostalAddress">
          <? if(!empty($user->address()->city)): ?>
            <span itemprop="addressLocality" itemscope="itemscope" class="<?= $edit ?>" itemprop="name" id="city"><?= $user->address()->country()->_html->name ?></span>
          <? elseif($owns): ?>
            <span class="unfilled <?= $edit ?>" id="city">City</span>
          <? endif ?>
          
          
          <? if(!empty($user->address()->state)): ?>
            <span itemprop="addressRegion" itemscope="itemscope" class="<?= $edit ?>" itemprop="name" id="state"><?= $user->address()->country()->_html->name ?></span>
          <? elseif($owns): ?>
            <span class="unfilled <?= $edit ?>" id="state">State</span>
          <? endif ?>

          <? if(!empty($user->address()->country()->_html->name)): ?>
            <span itemprop="nationality" itemscope="itemscope" itemtype="Country" class="<?= $edit ?>" itemprop="name" id="country"><?= $user->address()->country()->_html->name ?></span>
          <? elseif($owns): ?>
            <span class="unfilled <?= $edit ?>" id="country">Country</span>
          <? endif ?>
        </div>
        <? if(!empty($user->company_name)): ?>
          <span itemprop="worksFor" itemscope="itemscope" itemtype="Organization" class="<?= $edit ?>" itemprop="name" id="company">@ <?= $user->company_name ?></span>
        <? elseif ($owns): ?>
          <span class="unfilled <?= $edit ?>" id="company">Company or School</span>
        <? endif ?>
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

    <div class="span3">
      <?= $this->load->view_escaped('profile/feedback-header', array("user" => $user)) ?>

      <p id="last-seen">Last Seen: <abbr class="timeago" title="<?= $user->last_active ?>"><?= $user->last_active ?></abbr></p>
      <p id="member-since">Member Since: <?= dateShort($user->registration_date) ?></p>
    </div>

  </div>


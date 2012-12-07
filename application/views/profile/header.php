<? $edit = ($owns) ? "editable" : ""; ?>
<? // PROFILE HEADER ?>
<div class="row" id="profile-header" itemscope="itemscope" itemtype="http://schema.org/Person">

  <div class="span2" id="avatar-container">
    <img itemprop="image" class="avatar img-rounded" src="<?= $this->user->avatar(120) ?>" alt ="" />
    <? $badge=$user->getBadge('htw-approved'); ?>
    <? if ($badge): ?>
      <img src="<?= $badge->url(); ?>" class="approval_badge" alt="" />
      <span class="approval_badge_tooltip hidden">HiretheWorld Approved Freelancer</span>
    <? endif ?>

    <? if ($owns): ?>
      <a href="#avatar-modal" class="btn btn-primary btn-mini btn-block avatar-modal" data-toggle="modal"><i class="icon-upload-alt"></i> Upload New Picture</a>
    <? endif ?>

    <div class="project-stats">
      <div class="left clearfix views-loves">
        <a class="count-views <?= $viewed ? 'count-viewed' : '' ?> view-btn nolink" href="#" id="<?= "count:view:{$project_global_id}" ?>"><div class="icon-eye-open"></div><div class="count-count"><?= $view_count ?></div></a>
        <a class="count-loves <?= $loved ? 'count-loved' : '' ?> love-btn" href="#" id="<?= "count:love:{$project_global_id}:{$loved}" ?>"><div class="icon-heart"></div><div class="count-count"><?= $love_count ?></div></a>
      </div>
    </div>

  </div>

  <? if ($owns): ?>
    <div id="avatar-modal" class="modal hide fade" tabindex="-1" role="dialog" data-remote="<?= site_url('/users/avatarUpload') ?>" aria-labelledby="myModalLabel" aria-hidden="true">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h3 id="myModalLabel">Upload New Picture</h3>
      </div>
      <div class="modal-body">
      </div>
      <div class="modal-footer">
        <button class="btn" data-dismiss="modal" aria-hidden="true">Cancel</button>
        <button class="btn btn-primary" type="submit" id="avatar-submit">Save</button>
      </div>
    </div>
  <? endif ?>

  <div class="span7" id="profile-details">
    <h1 id="name" itemprop="name"><?= $user->displayName(false) ?></h1>
    <div id="loc-org-container">
      <span id="location" itemprop="address" itemscope="itemscope" itemtype="http://schema.org/PostalAddress">
        <? if(!empty($user->address()->city) or $owns): ?>
          <span itemprop="addressLocality" itemscope="itemscope" class="<?= $edit ?>" id="city"><?= $user->address()->_html->city ?></span>
        <? endif ?>
        <? if ($owns): ?>
          <form method="post" id="city-form" action="<?= site_url('users/processLocation') ?>" class="autosave" style="display:none">
            <?= form_input(array('name' => 'city', 'id' => 'city', 'value' => $user->address()->_html->city, 'placeholder' => 'City/Town', 'class' => 'input-medium')); ?>
          </form>
        <? endif ?>

        <? if(!empty($user->address()->state) or $owns): ?>
          <span itemprop="addressRegion" itemscope="itemscope" class="<?= $edit ?>" id="state"><?= $user->address()->_html->state ?></span>
        <? endif ?>
        <? if ($owns): ?>
          <form method="post" id="state-form" action="<?= site_url('users/processLocation') ?>" class="autosave" style="display:none">
            <? if ( $user->address()->country()->exists() ): ?>
              <? if ( $user->address()->country()->code == 'CA' or $user->address()->country()->code == 'US' ): ?>
                <?= form_dropdown('state', $provinces, $user->address()->_html->state, 'class="input-medium"') ?>
              <? else: ?>
               <?= form_input(array('name' => 'state', 'id' => 'state', 'value' => $user->address()->state, 'placeholder' => 'State/Province', 'class' => 'input-medium')) ?>
              <? endif ?>
            <? else: ?>
              <?= form_dropdown('state', array('Select One ...'), null, 'class="input-medium"') ?>
            <? endif ?>
          </form>
        <? endif ?>

        <? if(!empty($user->address()->country()->_html->name) or $owns): ?>
          <span itemprop="nationality" itemscope="itemscope" itemtype="Country" class="<?= $edit ?>" id="country"><?= $user->address()->country()->_html->name ?></span>
        <? endif ?>
        <? if ($owns): ?>
          <form method="post" id="country-form" action="<?= site_url('users/processLocation') ?>" class="autosave" style="display:none">
             <?= form_dropdown_with_separator('country_id', $countries, $user->address()->country_id, 'class="input-medium required"') ?>
          </form>
        <? endif ?>
      </span>

      <? if(!empty($user->company_name) or $owns): ?>
        <span itemprop="worksFor" itemscope="itemscope" itemtype="Organization" class="<?= $edit ?>" id="company"><?= $user->_html->company_name ?></span>
      <? endif ?>
      <? if ($owns): ?>
        <form method="post" id="compnay-form" action="<?= site_url('users/processOrganization') ?>" class="autosave" style="display:none">
          <?= form_input(array('name' => 'company_name',
            'id' => 'company_name',
            'placeholder' => 'Company or school',
            'value' => $user->_html->company_name
          )); ?>
        </form>
      <? endif ?>

    </div>
    <?= $this->load->view_escaped('profile/about-section'); ?>
    <? //$this->load->view_escaped('profile/skills-section'); ?>
    <?
      if( !$user->private )
      {
        /* disabling on local
         */
        $data['assets']['share_ref'] = 'profile-page';
        $data['assets']['share_link'] = share_url( $user );
        $this->session->set_userdata('social_ref', 'profile-page');
        $this->load->view_escaped('includes/social-widgets/social-widget-hor', $data);
      }
    ?>
  </div>

  <div class="span3 pull-right">
    <?= $this->load->view_escaped('profile/feedback-header', array("user" => $user)) ?>

    <p id="last-seen">Last Seen: <abbr class="timeago" title="<?= $user->last_active ?>"><?= $user->last_active ?></abbr></p>
    <p id="member-since">Member Since: <?= dateShort($user->registration_date) ?></p>
  </div>

</div>

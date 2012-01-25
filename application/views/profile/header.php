<? // PAGE HEADER ?>
<div id="page-header">
  <? // top part ?>
  <div class = "span-15 frame grey last append-bottom" itemscope="itemscope" itemtype="http://schema.org/Person">
    <div class = "span-2 relative" id = "avatar-container">
      <? if($edit): ?>
        <a href = "<?= site_url('settings')?>"><img itemprop="image" class="avatar" src="<?= $this->user->avatar(120) ?>" alt =""/></a>
      <? else: ?>
        <img itemprop="image" class="avatar" src="<?= $this->user->avatar(120) ?>" alt =""/>
      <? endif ?>
      <? $badge = $user->htwApproved(); ?>
      <? if( $badge ): ?>
        <img src="<?= $badge->url(); ?>" class="approval_badge" alt="">
        <span class = "approval_badge_tooltip hidden">HiretheWorld Approvided Freelancer</span>
      <? endif ?>
    </div>
    <div class ="span-12 prepend-quarter last">
      <h1 class = "span-12 last header-xlg" itemprop="name">
        <?= $user->displayName(false) ?>
      </h1>
      <div class="span-13" id="country_span">
        <div class = "country" itemprop="nationality" itemscope="itemscope" itemtype="Country">
          <? if(!empty($user->address()->country()->_html->name)): ?>
            <? if($edit): ?>
            <a id="settings-link" href="<?= site_url('settings') ?>">
            <? endif ?>
              <img itemprop="image" class="flag" src="<?= site_url('application/images/flags/'.$user->address()->country()->_uri->flag()) ?>" alt="" title="<?= $user->address()->country()->_html->name ?>" />
              <span itemprop="name"><?= $user->address()->country()->_html->name ?></span>
            <? if($edit): ?>
            </a>
            <? endif ?>
          <? endif ?>
        </div>
        <?= $this->load->view('profile/hourly-rate-section'); ?>
      </div>
      <hr>
      <?= $this->load->view('profile/keywords-section'); ?>
    </div>

    <? if($edit or !empty($featuredSkills)): ?>
      <h3 class = "span-15 header-lg">FEATURED SKILLS &#38; SERVICES</h3>
      <div id="featured-skills-container">
      <input type="hidden" name="section_name" value="featured_skills" />
        <? if(empty($featuredSkills)): ?>
          <a href = "#add-new-featured-skill" class = "add-info">+Highlight your top skills by featuring them in Skills section</a>
        <? else: ?>
          <? foreach($featuredSkills as $skill): ?>
            <div class="featured-skill" id = "body">
              <?= form_hidden('skill_id', $skill->id) ?>
              <a <? if (!$edit): ?>href="<?= site_url('contractors/browse-by-category/featured_skill/'.$skill->id) ?>"<? endif ?> class = "action yellow narrow small append-bottom1"><?= $skill->name ?></a>
            </div>
          <? endforeach ?>
        <? endif ?>
      </div>
    <? endif ?>
  </div>


  <? // Tabs ?>
  <? $viewPublic = $edit ? '' : ($owns?'/true':'') ?>
  <ul id="tabs" class="buttons dark-grey">
    <? $tabs = array();
      if(!$user->overviewEmpty() or $edit)
        $tabs[] = "overview";
      $tabs[] = "feedback";
      if((count($portfolioObj->all($user)) > 0) or $edit)
        $tabs[] = "portfolio";

      for($i=0, $size = sizeof($tabs); $i < $size; ++$i)
      {
        if($i==0 && $size==1)
          echo '<li class="first last current" id = "' . $tabs[$i] . '">';
        elseif($i==0)
          echo '<li class="first current" id = "' . $tabs[$i] . '">';
        elseif($i==$size-1)
          echo '<li class="last" id = "' . $tabs[$i] . '">';
        else
          echo '<li class="" id = "' . $tabs[$i] . '">';
        if($tabs[$i]=='overview')
          echo '<h2><a href="#" title="Overview">Overview</a></h2>';
        elseif($tabs[$i]=='feedback')
          echo '<h2><a href="#" title="Feedback & History">Feedback &#38; History</a></h2>';
        elseif($tabs[$i]=='portfolio')
          echo '<h2><a href="#" title="Portfolio">Portfolio</a></h2>';
      }
    ?>
  </ul>
</div>


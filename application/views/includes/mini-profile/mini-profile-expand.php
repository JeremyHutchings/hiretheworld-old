<?
  $this->load->helper('text');

  // OPTIONS //
  $noDescription = isset($noDescription) ? $noDescription : false;
  $noSkills      = isset($noSkills)      ? $noSkills      : false;
  $showHireMe    = isset($showHireMe)    ? $showHireMe    : true;
  $showStats     = isset($showStats)     ? $showStats     : false;
?>
<div class="mini-profile frame expand grey small last" itemscope itemtype="http://schema.org/Person">
  <? $miniDescription = (!empty($user->keyword_description) ? $user->keyword_description : $user->about)?>
  <? $featuredSkills = $user->getFeaturedSkills() ?>
  <? $skillsCount = count($featuredSkills) ?>
  <? $badge = $user->getBadge('htw-approved') ?>
  <? $country = $user->address()->country() ?>
  <? $public = !($user->private && !$this->auth_user->loggedIn() ) ?>

  <? if( $showHireMe && ($this->auth_user->loggedIn() || !$user->isPrivate()) ) : ?>
    <a href="<?=site_url('profile').$user->user_name.'/?hire=true#hire-me' ?>" itemprop="url"<?=(!empty($target) ? ' target="'.$target.'" ' : '') ?> >
      <!--<div class="hire-me"></div>-->
    </a>
  <? endif ?>

  <div class="profile-head">
    <a href="<?=site_url('profile/'.$user->user_name) ?>" class="name avatar-link" itemprop="url"<?=(!empty($target) ? ' target="'.$target.'" ' : '') ?> >
      <div class="avatar">
        <img src="<?=$user->avatar(70) ?>" alt="" itemprop="image" />
        <? if($public): ?>
          <?=($badge ? '<img src="'.$badge->url().'" class="badge" />
          <div class="help-content hidden">'.$badge->_html->description.'</div>' : '') ?>
        <? endif ?>
      </div>
    </a>
    <div class="last stats">
      <a href="<?=site_url('profile/'.$user->user_name) ?>" class="name" itemprop="url"<?=(!empty($target) ? ' target="'.$target.'" ' : '') ?> >
        <h3 itemprop="name"><?=$user->displayName(false) ?></h3><br/>
        <? if($public): ?>
          <span><?= starRating(round($user->feedbackScore('provider'))) ?></span><br/>
          <? if(!empty($stats)): ?>
            <? foreach ($stats as $name => $value):?>
              <?= '<span>'.$name.': '.$value.'</span><br/>' ?>
            <? endforeach ?>
          <? endif ?>
          </a>
          <span itemprop="address" itemscope="" itemtype="http://schema.org/PostalAddress">
            <a href="<?=site_url('browse/people/'.str_replace(' ', '-', $country->name)) ?>" class="country"<?=(!empty($target) ? ' target="'.$target.'" ' : '') ?> itemprop="addressCountry">
              <img src="<?=site_url('application/images/flags').$country->flag() ?>" alt="" class="flag" />
              <?=$country->name ?>
            </a>
          </span>

          <? $earned = $user->totalEarned() ?>
          <? if( $showStats && $earned ) : ?>
            <? $fr_user = $this->load->model_temp('fr_user', true) ?>
            <? $fr_user->load($user) ?>
            <div class="project-stats">
              <strong><?= money($earned) ?></strong> earned, <strong><?= $user->numberOfActivities() ?></strong> projects done
            </div>
          <? endif ?>

        <? endif ?>
    </div>
  </div>

  <a href="<?=site_url('profile/'.$user->user_name) ?>" class="about" itemprop="url"<?=(!empty($target) ? ' target="'.$target.'" ' : '') ?> >
    <? if( !empty($miniDescription) && !$noDescription ) : ?>
      <div class="user-desc">
        <? if($public): ?>
          <p><?=character_limiter($miniDescription, $limit) ?></p>
        <? endif ?>
      </div>
    <? endif ?>
  </a>

  <? if( count($featuredSkills) && !$noSkills ) : ?>
    <div class="skills">
      <hr>
      <? if($public): ?>
        <? foreach ($featuredSkills as $index => $skill): ?>
          <a href="<?=(!empty($scalable_content) ? site_url('skill/'.$skill->skill_url) : site_url('browse/people/'.$skill->skill_url)) ?>" class="yellow action small<?=($index == $skillsCount-1 ? ' last' : '') ?>"<?=(!empty($target) ? ' target="'.$target.'" ' : '') ?>><?=$skill->name ?></a>
        <? endforeach ?>
      <? endif ?>
    </div>
  <? endif ?>

</div>
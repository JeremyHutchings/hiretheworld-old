<div class="mini-profile frame grey" itemscope itemtype="http://schema.org/Person">
  <a href="<?=site_url('profile').$user->user_name.'/?hire=true#hire-me' ?>" itemprop="url"<?=(!empty($target) ? ' target="'.$target.'" ' : '') ?> >
    <div class="hire-me"></div>
    <div class="avatar span-3">
      <img src="<?=$user->avatar(70) ?>" alt="" class="left" itemprop="image" />
      <? $badge = $user->getBadge('htw-approved') ?>
      <?=($badge ? '<img src="'.$badge->url().'" class="badge" />
        <div class="help-content hidden">'.$badge->_html->description.'</div>' : '') ?>
    </div>
    <div class="left">
      <h3 itemprop="name"><?=$user->displayName(false) ?></h3></a>
      <br class="clear"/>
      <span itemprop="address" itemscope="" itemtype="http://schema.org/PostalAddress">
        <? $country = $user->address()->country() ?>
        <img src="<?=site_url('application/images/flags').$country->flag() ?>" alt="" class="flag" />
        <span itemprop="addressCountry"><?=$country->name ?></span>
        <p>
          <? $statsCount = count($stats) ?>
          <? $i = 0 ?>
          <? foreach ($stats as $name => $value): $i++ ?>
            <?=$name.': '.$value ?>
            <?=($i != $statsCount ? ' | ' : '') ?>
          <? endforeach ?>
          <?=(!empty($portfolio) && ($user->countPortfolio() > 0) ? '| <span class="portfolio-link"><a href="'.profileLink($user, '#portfolio').'">View Portfolio</a></span>' : '') ?>
        </p>
      </span>
      <?= starRating(round($user->feedbackScore('provider'))) ?>
    </div>
    <? $miniDescription = (!empty($user->keyword_description) ? $user->keyword_description : $user->about);
    $miniDescription = character_limiter($miniDescription, $limit); ?>
    <p class="about left"><?=$miniDescription ?></p>
    <? if(!empty($social)): ?>
      <div class="social">
        <? set_OG_data($user, $social) ?>
        <?=$this->load->view('includes/social-widgets/social-widget-hor', $social) ?>
      </div>
    <? endif ?>
    <hr>
  </a>
  <? $featuredSkills = $user->getFeaturedSkills();
    $skillsCount = count($featuredSkills);
    $skills = '';
    foreach ($featuredSkills as $index => $skill)
    {
      $skills .='<a href="'.site_url('contractors/browse-by-category/featured_skill/'.$skill->id).'" class="action yellow small'.($index == $skillsCount-1 ? ' last' : '').'">'.$skill->name.'</a> ';
    } ?>
  <div class="skills"><?=$skills ?></div>
</div>
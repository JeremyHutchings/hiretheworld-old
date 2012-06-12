<div class="mini-profile frame grey" itemscope itemtype="http://schema.org/Person">
  <a href="<?=site_url('profile').$user_name.'/?hire=true#hire-me' ?>" itemprop="url"<?=(!empty($target) ? ' target="'.$target.'" ' : '') ?> >
    <div class="hire-me"></div>
    <div class="avatar span-3">
      <img src="<?=$avatar ?>" alt="" class="left" itemprop="image" />
      <?=($badge ? '<img src="'.$badge->url().'" class="badge" />
        <div class="help-content hidden">'.$badge->_html->description.'</div>' : '') ?>
    </div>
    <div class="left">
      <h3 itemprop="name"><?=$displayName ?></h3></a>
      <br class="clear"/>
      <span itemprop="address" itemscope="" itemtype="http://schema.org/PostalAddress">
        <img src="<?=site_url('application/images/flags').$country->flag() ?>" alt="" class="flag" />
        <span itemprop="addressCountry"><?=$country->name ?></span>
        <p>
          <? $statsCount = count($stats) ?>
          <? $i = 0 ?>
          <? foreach ($stats as $name => $value): $i++ ?>
            <?=$name.': '.$value ?>
            <?=($i != $statsCount ? ' | ' : '') ?>
          <? endforeach ?>
          <?=(!empty($portfolio) ? '| <span class="portfolio-link"><a href="'.$portfolio.'">View Portfolio</a></span>' : '') ?>
        </p>
      </span>
      <?= starRating(round($feedbackScore)) ?>
    </div>
    <p class="about left"><?=$miniDescription ?></p>
    <? if(!empty($social)): ?>
      <div class="social">
        <?=$this->load->view('includes/social-widgets/social-widget-hor', $social) ?>
      </div>
    <? endif ?>
    <hr>
  </a>
  <div class="skills"><?=$skills ?></div>
</div>
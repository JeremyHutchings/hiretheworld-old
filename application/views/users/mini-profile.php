<div class="mini-profile frame <?=(!empty($relationship) ? 'related' : 'grey') ?>" itemscope itemtype="http://schema.org/Person">
  <div class="top">
    <? if(empty($invite)): ?>
      <a href="<?=site_url('profile').$user->user_name.'/?hire=true#hire-me' ?>" itemprop="url"<?=(!empty($target) ? ' target="'.$target.'" ' : '') ?> >
        <div class="hire-me"></div>
      </a>
    <? else: ?>
      <a href="<?=site_url('profile').$user->user_name.'/?hire=true#hire-me' ?>" class="action invite-button" itemprop="url"<?=(!empty($target) ? ' target="'.$target.'" ' : '') ?> >
        Invite
      </a>
     <? endif ?>
    <a href="<?=site_url('profile/'.$user->user_name) ?>" class="name" itemprop="url"<?=(!empty($target) ? ' target="'.$target.'" ' : '') ?> >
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
        <a href="<?=site_url('users/newBrowse/'.str_replace(array(' ', '(', ')'), array('-', '[', ']'), $country->name)) ?>" class="name">
        <img src="<?=site_url('application/images/flags').$country->flag() ?>" alt="" class="flag" />
        <span itemprop="addressCountry"><?=$country->name ?></span></a>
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
  </div>
  <? $featuredSkills = $user->getFeaturedSkills();
    $skillsCount = count($featuredSkills);
    $skills = '';
    foreach ($featuredSkills as $index => $skill)
    {
      $skills.='<a href="'.(!empty($scalable_content) ? site_url('skill/'.$skill->skill_url) : site_url('users/newBrowse/'.$skill->skill_url)).'" class="action yellow small'.($index == $skillsCount-1 ? ' last' : '').'">'.$skill->name.'</a> ';
    } ?>
  <div class="skills"><?=$skills ?></div>

  <? if (!empty($relationship)):?>
    <div class="browse-provider-relationship container">
      <div class="provider-relationship-header">Your relationship with <?= $user->_html->displayName() ?>:</div>
      <div class="provider-relationship-content">
        <div class="provider-relationship-counter"><?= count( $relationship['previously_contracted'] ) ?></div>
        <img class="provider-relationship-arrow" src="<?= site_url('application/images/arrow-black-right.png') ?>" />
        Previously Contracted
        <? if (count( $relationship['previously_contracted'] )>0): ?>
          <div class="provider-content-tooltip">
            <ul class="provider-content-list container" id="horizontal-previously-contracted-tooltip">
              <? for ($i=0; $i < min(5, sizeof($relationship['previously_contracted'])); $i++): ?>
                <li>
                <a href="<?= site_url('freelance/assignments/view/'.$relationship['previously_contracted'][$i]->assignment_id) ?>">
                  <? if ( strlen(_htmltransform($relationship['previously_contracted'][$i]->title)) > 13 ): ?>
                    <?= substr(_htmltransform($relationship['previously_contracted'][$i]->title) , 0, 13)."..." ?>
                  <? else: ?>
                    <?= _htmltransform($relationship['previously_contracted'][$i]->title); ?>
                  <? endif ?>
                </a>
                </li>
              <? endfor ?>
            </ul>
          </div>
        <? endif ?>
      </div>
      <div class="provider-relationship-content">
        <div class="provider-relationship-counter"><?= count( $relationship['currently_contracted'] ) ?></div>
        <img class="provider-relationship-arrow" src="<?= site_url('application/images/arrow-black-right.png') ?>" />
        Currently Contracted
        <? if (count( $relationship['currently_contracted'] )>0): ?>
          <div class="provider-content-tooltip">
            <ul class="provider-content-list container" id="horizontal-currently-contracted-tooltip">
              <? for ($i=0; $i < min(5, sizeof($relationship['currently_contracted'])); $i++): ?>
                <li>
                <a href="<?= site_url('freelance/assignments/view/'.$relationship['currently_contracted'][$i]->assignment_id) ?>">
                  <? if ( strlen(_htmltransform($relationship['currently_contracted'][$i]->title)) > 13 ): ?>
                    <?= substr(_htmltransform($relationship['currently_contracted'][$i]->title) , 0, 13)."..." ?>
                  <? else: ?>
                    <?= _htmltransform($relationship['currently_contracted'][$i]->title); ?>
                  <? endif ?>
                </a>
                </li>
              <? endfor ?>
            </ul>
          </div>
        <? endif ?>
      </div>
      <div class="provider-relationship-content">
        <div class="provider-relationship-counter"><?= count( $relationship['invited'] ) ?></div>
        <img class="provider-relationship-arrow" src="<?= site_url('application/images/arrow-black-right.png') ?>" />
        Invited
        <? if (count( $relationship['invited'] )>0): ?>
          <div class="provider-content-tooltip">
            <ul class="provider-content-list container">
              <? for ($i=0; $i < min(5, sizeof($relationship['invited'])); $i++): ?>
                <li>
                <a href="<?= createFreelanceJobURL($relationship['invited'][$i]->job_id).'invited/' ?>">
                  <? if ( strlen( _htmltransform($relationship['invited'][$i]->title) ) > 13 ): ?>
                    <?= substr(_htmltransform($relationship['invited'][$i]->title) , 0, 13)."..." ?>
                  <? else: ?>
                    <?= _htmltransform($relationship['invited'][$i]->title); ?>
                  <? endif ?>
                </a>
                </li>
              <? endfor ?>
            </ul>
          </div>
        <? endif ?>
      </div>
    </div>
  <? endif ?>

</div>
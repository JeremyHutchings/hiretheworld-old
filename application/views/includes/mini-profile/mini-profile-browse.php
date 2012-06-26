<div class="mini-profile browse frame <?=(!empty($relationship) ? 'related' : 'grey') ?> span-18" itemscope itemtype="http://schema.org/Person">
  <? $badge = $user->getBadge('htw-approved') ?>
  <? $country = $user->address()->country() ?>
  <? $featuredSkills = $user->getFeaturedSkills() ?>
  <? $feedback = $user->feedbackScore('provider') ?>
  <? $skillsCount = count($featuredSkills) ?>
  <? $miniDescription = (!empty($user->keyword_description) ? $user->keyword_description : $user->about)?>
  <? set_OG_data($user, $social) ?>
  <? if(empty($invite)): ?>
    <a href="<?=site_url('profile').$user->user_name.'/?hire=true#hire-me' ?>" itemprop="url"<?=(!empty($target) ? ' target="'.$target.'" ' : '') ?> >
      <div class="hire-me"></div>
    </a>
  <? else: ?>
    <a href="<?=site_url('profile').$user->user_name.'/?hire=true#hire-me' ?>" class="action invite-button" itemprop="url"<?=(!empty($target) ? ' target="'.$target.'" ' : '') ?> >
      Invite
    </a>
  <? endif ?>
  <div class="profile-head span-17-5">
    <a href="<?=site_url('profile/'.$user->user_name) ?>" itemprop="url"<?=(!empty($target) ? ' target="'.$target.'" ' : '') ?> >
      <div class="avatar span-2">
        <img src="<?=$user->avatar(70) ?>" alt="" itemprop="image" />
        <? if(!($user->private && !$this->auth_user->loggedIn() )): ?>
          <?=($badge ? '<img src="'.$badge->url().'" class="badge" />
            <div class="help-content hidden">'.$badge->_html->description.'</div>' : '') ?>
        <? endif ?>
      </div>
    </a>
    <div class="stats">
      <a href="<?=site_url('profile/'.$user->user_name) ?>" class="name" itemprop="url"<?=(!empty($target) ? ' target="'.$target.'" ' : '') ?> >
        <h3 itemprop="name"><?=$user->displayName(false) ?></h3>
        <br/>
        <? if(!($user->private && !$this->auth_user->loggedIn() )): ?>
          <?= starRating(round($feedback)).' ('.round($feedback, 1).') | ' ?>
          <? if(!empty($stats)): ?>
            <? foreach ($stats as $name => $value): ?>
              <?=$name.': '.$value.' | ' ?>
            <? endforeach ?>
          <? endif ?>
        </a>
        <span itemprop="address" itemscope="" itemtype="http://schema.org/PostalAddress">
          <a href="<?=site_url('browse/people/'.str_replace(' ', '-', $country->name)) ?>" class="name" itemprop="addressCountry">
            <img src="<?=site_url('application/images/flags').$country->flag() ?>" alt="" class="flag" title="<?=$country->name ?>"/>
          </a>
        </span>
      <? endif ?>
    </div>
    <a href="<?=site_url('profile/'.$user->user_name) ?>" itemprop="url"<?=(!empty($target) ? ' target="'.$target.'" ' : '') ?> >
      <p class="about">
        <? if(!($user->private && !$this->auth_user->loggedIn() )): ?>
          <?=character_limiter($miniDescription, $limit) ?>
        <? endif ?>
      </p>
    </a>
  </div>
  <div class="skills">
    <? if(!($user->private && !$this->auth_user->loggedIn() )): ?>
      <b>Skills:</b>
      <? foreach ($featuredSkills as $index => $skill): ?>
        <a href="<?=(!empty($scalable_content) ? site_url('skill/'.$skill->skill_url) : site_url('browse/people/'.$skill->skill_url)) ?>" class="action yellow small<?=($index == $skillsCount-1 ? ' last' : '') ?>"><?=$skill->name ?></a>
      <? endforeach ?>
    <? endif ?>
  </div>
  <div class="social">
    <? if(!($user->private && !$this->auth_user->loggedIn() )): ?>
      <?=$this->load->view('includes/social-widgets/social-widget-hor', $social) ?>
    <? endif ?>
  </div>
  <? if (!empty($relationship)):?>
    <div class="browse-provider-relationship">
      <div class="provider-relationship-header">Your relationship with <?= $user->_html->displayName() ?>:</div>
      <div class="provider-relationship-content">
        <div class="provider-relationship-counter"><?= count( $relationship['previously_contracted'] ) ?></div>
        <img class="provider-relationship-arrow" src="<?= site_url('application/images/arrow-black-right.png') ?>" />
        Previously Contracted
        <? if (count( $relationship['previously_contracted'] )>0): ?>
          <div class="provider-content-tooltip">
            <ul class="provider-content-list" id="horizontal-previously-contracted-tooltip">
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
            <ul class="provider-content-list" id="horizontal-currently-contracted-tooltip">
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
            <ul class="provider-content-list">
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
<div id="content" class="container">
  <? $this->load->view('jobs/header') ?>

  <div class="white-background span-22 last">
    <? if (empty( $candidates )): ?>
    <div class="box span-23 candidate append-bottom">
      There are currently no candidates in this section.
    </div>
    <? endif; ?>
    <? foreach( $candidates as $candidate ): ?>
    <? 
      $application->load($candidate); 
      $candidate = $application->provider();
    ?>

    <div class="span-24 candidate append-bottom" id = "candidate">
      <div id = "candidate-header" class = "span-24 last grey-background">
        <div class="span-3 last container align-center">
          <img src="<?= $candidate->avatar() ?>" />&nbsp;
          <? $badge = $candidate->htwApproved(); ?>
          <? if ($badge): ?>
            <div class="approval_badge_container">
              <img src="<?= $badge->url(); ?>" class="approval_badge">
              
            </div>
          <? endif ?>
        </div>
        <div class="span-21 last container" id = "title-container">
          <div class="span-10 header-lg last" id = "user-title">
            <? if( !$application->is('hired') ):  ?>
              <a href="<?= site_url('profile/'.$candidate->user_name) ?>" title="view candidate"><strong><?= $candidate->_html->displayName(false) ?></strong></a>,
            <? else: ?>
              <a href="<?= site_url('profile/'.$candidate->user_name) ?>" title="view candidate"><strong><?= $candidate->_html->displayName(false) ?></strong></a>,
            <? endif ?>
            <?= $candidate->_html->title ?>
            
          </div>
          <div class = "span-18">
            <div class="span-1 last"><img src="<?= site_url('application/images/flags/'.$job->owner()->address()->country()->_html->flag()) ?>" alt="flag of <?= $job->owner()->address()->country()->_html->name ?>" title="<?= $job->owner()->address()->country()->_html->name ?>" /></div>
            <div class="span-3 header-sm bold"><?= $job->owner()->address()->country()->_html->name ?></div>
            <div class = "span-6 last icon-mail">Your Invitation Has Been Sent</div>
          </div>
        </div>
          
          
        </div>
      </div>

      
    </div>
    <? endforeach ?>

  </div>
</div>

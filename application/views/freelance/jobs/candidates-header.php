<div id="project-header">
  <div id="header-yellow">
    <div class="container">
      <div class="span-24">
        <h1 class="word-wrap span-16">
          <? if( $page == 'form' ): ?>
            Apply for <a href="<?= HTW.'freelance/jobs/view/'.$job->id ?>"><?= $job->_html->title ?></a>
          <? elseif( $page == 'candidates' ): ?>
            Candidates for <a href="<?= HTW.'freelance/jobs/view/'.$job->id ?>"><?= $job->_html->title ?></a>
          <? elseif( $page == 'candidate' ): ?>
            Application of <?= $candidate->_html->displayName() ?> for <a href="<?= HTW.'freelance/jobs/view/'.$job->id ?>"><?= $job->_html->title ?></a>
          <? elseif( $page == 'interview' ): ?>
            Interview <?= $candidate->_html->displayName() ?> for <a href="<?= HTW.'freelance/jobs/view/'.$job->id ?>"><?= $job->_html->title ?></a>
          <? elseif( $page == 'hire' ): ?>
            Hire <?= $candidate->_html->displayName() ?> for <a href="<?= HTW.'freelance/jobs/view/'.$job->id ?>"><?= $job->_html->title ?></a>
          <? endif ?>
          <br />
          <strong class="header-sm">Posted by:&nbsp;<a href="<?= HTW.'employer-profile/'.$job->owner()->_html->user_name ?>" ><?= $job->owner()->_html->displayName() ?></a></strong>
        </h1>
  
        <? if ($this->auth_user->owns($job) and $this->auth_user->isClient()): ?>
          <div class="links container">
            <ul class="links">
              <? if ($job->isFilled() && !$job->isClosed()): ?>
                <li><a href="<?= HTW.'freelance/jobs/close/'.$job->id ?>" class="close">Close Job</a></li>
              <? elseif ($job->isOpen()): ?>
                <li><a href="<?= HTW.'freelance/jobs/edit/'.$job->id ?>" class="update">Edit</a></li>
                <? if( $job->private ): ?>
                  <li><a href="<?= HTW.'freelance/jobs/changeVisibility/'.$job->id.'/candidates' ?>" class="private">Make Public</a></li>
                <? else: ?>
                  <li><a href="<?= HTW.'freelance/jobs/changeVisibility/'.$job->id.'/candidates' ?>" class="private">Make Private</a></li>
                <? endif ?>
                <li><a href="<?= HTW.'freelance/jobs/close/'.$job->id ?>" class="close">Close Job</a></li>
              <? elseif ($job->isDraft()): ?>
                <li><a href="<?= HTW.'freelance/jobs/edit/'.$job->id ?>" class="update">Edit</a></li>
                <li><a href="<?= HTW.'freelance/jobs/delete/'.$job->id ?>" class="delete">Delete</a></li>
              <? elseif($job->isClosed()): ?>
                <li><a href="<?= HTW.'freelance/jobs/repost/'.$job->id ?>" class="repost">Repost</a></li>
              <? endif ?>
            </ul>
          </div>
        <? endif ?>
      </div>
    </div>
  </div>
  <div class="container">
    <? if ($job->deleted): ?>
    <div class="span-17">
      <strong class="red big-text">This job is deleted</strong>
    </div>
    <? endif ?>
    <div class="span-24 prepend-top">
      <div class="span-5"><strong>Category:</strong></div>
      <div class="span-4"><strong>Visibility:</strong></div>
      <div class="span-5"><strong><?= $job->type(); ?>:</strong></div>
      <? if ($job->isHourly()): ?>
        <div class="span-5"><strong>Estimated Delivery:</strong></div>
      <? elseif ($job->isFixed()): ?>
        <div class="span-5"><strong>Estimated End Date:</strong></div>
      <? endif ?>
      <div class="span-5 last">
        <a class="a2a_dd right" href="http://www.addtoany.com/share_save">
          <img src="https://static.addtoany.com/buttons/share_save_171_16.png" width="171" height="16" alt="Share/Bookmark"/>
        </a>
      </div>
    </div>
    <div class="span-24">
      <div class="span-5">
        <?= $job->subcategory()->category()->_html->name ?>
        <br /><?= form_label('Subcategory') ?>
        <br/><?= $job->subcategory()->_html->name ?>
      </div>
      <div class="span-4"><?= $job->visibility() ?></div>
      <div class="span-5 big-text"><?= money($job->budget,true) ?></div>
      <? if ($job->isHourly()): ?>        
        <div class="span-5 append-4 last"><?= $job->duration() ?></div>
        <div class="span-5"><strong>Estimated Workload:</strong></div>
        <div class="span-5 append-4 last"><?= $job->workload() ?></div>
      <? elseif ($job->isFixed()): ?>
        <div class="span-5 append-4 last"><?= dateShort($job->estimated_end_date) ?></div>
      <? endif ?>
    </div>
    <div class="span-23 prepend-top last">
      <?= nl2br(excerpt($job->_html->description,300)) ?> ...
      <a href="<?= HTW.'freelance/jobs/view/'.$job->id ?>">( view job posting )</a>
    </div>
    <div class="span-23 prepend-top last">
      <hr />
    </div>
  </div>
</div>

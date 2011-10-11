<? // POSTING OWNER ONLY ?>
<? if( $this->auth_user->isAdministrator() or $job->allowInterview($this->auth_user) ): ?>
<div class="span-24 listFilter prepend-top append-bottom" name="applicants">
  <div class="span-4">
    <a href="<?= site_url('freelance/jobs/view/'.$job->id.'/candidates/active') . '#applicants' ?>" <?= ($filter == 'active')? 'class="current"' : '' ?>>
      Applicants<? $cnt = $job->numberOfCandidates(); if ($cnt>0) echo ' ('.$cnt.')'; ?>
    </a>
  </div>
  <div class="span-4">
    <a href="<?= site_url('freelance/jobs/view/'.$job->id.'/candidates/invited') . '#applicants' ?>" <?= ($filter == 'invited')? 'class="current"' : '' ?>>
      Invitations<? $cnt = $job->numberOfCandidates('invited'); if ($cnt>0) echo ' ('.$cnt.')'; ?>
    </a>
  </div>
  <div class="span-4">
    <a href="<?= site_url('freelance/jobs/view/'.$job->id.'/candidates/hired') . '#applicants' ?>" <?= ($filter == 'hired')? 'class="current"' : '' ?>>
      Hired<? $cnt = $job->numberOfCandidates('hired'); if ($cnt>0) echo ' ('.$cnt.')'; ?>
    </a>
  </div>
  <div class="span-4">
    <a href="<?= site_url('freelance/jobs/view/'.$job->id.'/candidates/archive') . '#applicants' ?>" <?= ($filter == 'archive')? 'class="current"' : '' ?>>
      Archive
      <? $cnt = $job->numberOfCandidates('archive'); if ($cnt>0) echo ' ('.$cnt.')'; ?>
    </a>
  </div>
</div>
<div class="white-background span-22 last">
  <? if (empty( $candidates )): ?>
  <div class="box span-23 candidate append-bottom">
    There are currently no candidates in this section.
  </div>
  <? endif; ?>
  <? foreach( $candidates as $candidate ): ?>
  <? $application->load($candidate); $candidate = $application->provider() ?>
  <div class="box span-23 candidate">
    <div class="span-3 last container">
      <div class="span-3 last">
        <img src="<?= $candidate->avatar() ?>" />&nbsp;
        <? $badge = $candidate->htwApproved(); ?>
        <? if ($badge): ?>
          <div class="approval_badge_container">
            <img src="<?= $badge->url(); ?>" class="approval_badge"/>
            <span class="approval_badge_tooltip"><?= $badge->_html->description ?></span>
          </div>
        <? endif ?>
      </div>
    </div>
    <div class="span-20 last container">
      <div class="span-12 last header-lg">
      <? if( !$application->is('hired') ):  ?>
        <a href="<?= site_url('freelance/applications/view/'.$job->id.'/'.$candidate->id) ?>" title="view candidate"><strong><?= $candidate->_html->displayName(false) ?></strong></a>,
      <? else: ?>
        <a href="<?= site_url('freelance/assignments/view/'.$application->assignment()->id) ?>" title="view candidate"><strong><?= $candidate->_html->displayName(false) ?></strong></a>,
      <? endif ?>
        <strong class="header-sm"><?= $candidate->_html->title ?></strong>
      </div>
      <div class="span-8 last align-right header-lg">
        <?= $application->status() ?>
      </div>
      <div class="span-12 last prepend-top">
        <?= form_label('Bid') ?>: <?= $application->bidDescription() ?>
      </div>
      <div class="span-8 align-right prepend-top last">
        <a href="<?= site_url('freelance/applications/view/'.$job->id.'/'.$candidate->id).'/#message-form' ?>" title="interview candidate" class="preface action small">Send Message</a>
      <? if( !$application->is('hired') and !$application->is('invited') and !$application->isArchived() ): ?>
        <a href="<?= site_url('freelance/applications/hire/'.$job->id.'/'.$application->provider_id).'/#hire-form-div' ?>" title="hire candidate" class="action small">Hire</a>
        <a href="<?= site_url('freelance/applications/reject/'.$application->id) ?>" title="reject application" class="action rejectApplication small">Reject</a>
        <?= form_hidden('candidate_name',$candidate->displayName()) ?>
        <?= form_hidden('candidate_id',$application->id) ?>
      <? elseif( $application->is('hired') ): ?>
        <a href="<?= site_url('freelance/assignments/view/'.$application->assignment()->id.'/') ?>" title="Manage Contract" class="action small">Manage Contract</a>
      <? endif ?>
      </div>
      <div class="span-12 prepend-top last">
        <?= form_label('Cover Letter') ?>: <?= nl2br($application->_html->previewCoverLetter()) ?>
        <a href="<?= site_url('freelance/applications/view/'.$job->id.'/'.$candidate->id) ?>" title="view candidate">more</a>
      </div>
    </div>
  </div>
  <? endforeach ?>
</div>
<? endif ?>

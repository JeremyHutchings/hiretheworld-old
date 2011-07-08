<? $this->load->view('freelance/jobs/candidates-header') ?>
<div id="content" class="container">
  <div class="span-24 listFilter append-bottom">
    <div class="span-3">
      <a href="<?= site_url('freelance/jobs/candidates/'.$job->id.'/applied') ?>" <?= ($filter == 'applied')? 'class="current"' : '' ?>>
        Applicants<? $cnt = $job->numberOfCandidates('applied'); if ($cnt>0) echo ' ('.$cnt.')'; ?>
      </a>
    </div>
    <div class="span-3">
      <a href="<?= site_url('freelance/jobs/candidates/'.$job->id.'/interviewing') ?>" <?= ($filter == 'interviewing')? 'class="current"' : '' ?>>
        Interview<? $cnt = $job->numberOfCandidates('interviewing'); if ($cnt>0) echo ' ('.$cnt.')'; ?>
      </a>
    </div>
    <div class="span-3">
      <a href="<?= site_url('freelance/jobs/candidates/'.$job->id.'/invited') ?>" <?= ($filter == 'invited')? 'class="current"' : '' ?>>
        Invited<? $cnt = $job->numberOfCandidates('invited'); if ($cnt>0) echo ' ('.$cnt.')'; ?>
      </a>
    </div>
    <div class="span-3">
      <a href="<?= site_url('freelance/jobs/candidates/'.$job->id.'/pending') ?>" <?= ($filter == 'pending')? 'class="current"' : '' ?>>
        Pending<? $cnt = $job->numberOfCandidates('pending'); if ($cnt>0) echo ' ('.$cnt.')'; ?>
      </a>
    </div>
    <div class="span-3">
      <a href="<?= site_url('freelance/jobs/candidates/'.$job->id.'/hired') ?>" <?= ($filter == 'hired')? 'class="current"' : '' ?>>
        Hired<? $cnt = $job->numberOfCandidates('hired'); if ($cnt>0) echo ' ('.$cnt.')'; ?>
      </a>
    </div>
    <div class="span-3">
      <a href="<?= site_url('freelance/jobs/candidates/'.$job->id.'/archive') ?>" <?= ($filter == 'archive')? 'class="current"' : '' ?>>
        Archived
        <?
          $cnt = $job->numberOfCandidates('archive'); if ($cnt>0) echo ' ('.$cnt.')';
        ?>
      </a>
    </div>
  </div>
  <div class="white-background span-22 last">
    <? foreach( $candidates as $candidate) : $candidate = $candidateObject->load($candidate) ?>
    <div class="box span-22 candidate">
      <div class="span-3 last container">
        <div class="span-3 last">
          <img src="<?= $candidate->avatar() ?>" />&nbsp;
          <? $badge = $candidate->htwApproved(); ?>
          <? if ($badge): ?>
            <img src="<?= $badge->url(); ?>" class="approval_badge"/>
            <span class="approval_badge_tooltip"><?= $badge->_html->description ?></span>
          <? endif ?>
        </div>
      </div>
      <div class="span-19 last container">
        <div class="span-10 last header-lg">
          <? if (!$candidate->isHired($job)):  ?>
          <a href="<?= site_url('freelance/applications/view/'.$job->id.'/'.$candidate->provider_id) ?>" title="view candidate"><strong><?= $candidate->_html->displayName(false) ?></strong></a>,
          <? else: ?>
          <a href="<?= site_url('freelance/assignments/view/'.$candidate->assignment()->id) ?>" title="view candidate"><strong><?= $candidate->_html->displayName(false) ?></strong></a>,
          <? endif ?>
          <strong class="header-sm"><?= $candidate->_html->title ?></strong>
        </div>
        <div class="span-9 align-right last">
          <? if( !$candidate->isHired($job) and !$candidate->isInvited($job) and !$candidate->isArchived($job) ): ?>
            <a href="<?= site_url('freelance/applications/view/'.$job->id.'/'.$candidate->provider_id) ?>" title="interview candidate" class="interview action">View Full Application</a>
            <a href="<?= site_url('freelance/applications/reject/'.$job->id.'/'.$candidate->provider_id) ?>" title="reject application" class="action reject">Reject</a>
            <?= form_hidden('candidate_name',$candidate->_html->displayName()) ?>
            <?= form_hidden('candidate_id',$candidate->id) ?>
          <? elseif( $candidate->isHired($job) ): ?>
            <a href="<?= site_url('freelance/assignments/view/'.$candidate->assignment()->id.'/') ?>" title="View Contract" class="action">View Contract</a>
          <? endif ?>
        </div>
        <div class="span-12 last prepend-top">
          <?= form_label('Bid') ?>: <?= $candidate->bid('full',$this->auth_user) ?>
        </div>
        <div class="span-12 prepend-top last">
          <?= form_label('Cover Letter') ?>: <?= nl2br($candidate->_html->previewCoverLetter()) ?>
          <a href="<?= site_url('freelance/applications/view/'.$job->id.'/'.$candidate->id) ?>" title="view candidate">more</a>
        </div>
        </div>
      </div>
    <? endforeach ?>
  </div>
</div>


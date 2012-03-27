<? if( isset( $error ) ): ?>
<div class="span-17 last"><div class="error text-center"><?= $error ?></div></div>
<? endif ?>
<? foreach($contractors as $contractor): $contractor = $contractorObject->load($contractor) ?>

<div class="provider-result-box span-18">
  <div class="provider-result-box-top-content container">
    <div class="span-3 last container">
      <div class="span-3 last">
        <a rel="author" href="<?= site_url('profile/'.$contractor->_uri->user_name) ?>" title="view complete profile">
          <img src="<?= $contractor->avatar(80) ?>" class="profile_avatar" />
        </a>
        <? $badge = $contractor->getBadge('htw-approved'); ?>
        <? if( $badge ): ?>
          <img src="<?= $badge->url(); ?>" class="badge">
          <div class="help-content hidden"><?= $badge->_html->description ?></div>
        <? endif ?>
      </div>
    </div>
    <div class="span-14 last container">
      <div class="span-14 last">
        <div class="span-11 header-lg">
          <a rel="author" href="<?= site_url('profile/'.$contractor->_uri->user_name) ?>" title="view complete profile"><b><?= $contractor->_html->displayName(false) ?></b></a>,
          <b class="header-sm"><?= $contractor->_html->title ?></b>
        </div>
        <div class="span-3 last align-right">
          <a href="#" class="help"><?= starRating(round($contractor->feedbackScore('provider'),0)) ?></a>
          <div class="tooltip">
            Freelancer has scored <?= format_number($contractor->feedbackScore('provider'),2) ?> / 5 over <br/><?= $contractor->numberOfAssignments('completed') ?> projects
            and <?= $contractor->numberOfTourneysWon(); ?> contests
          </div>
        </div>
      </div>
      <div class="span-13 append-bottom">
        <div class="span-3 last medium">$<?= format_number($contractor->hourly_rate,2) ?>/hour</div>
        <div class="span-3 last medium">Availability:<br/><?= format_number($contractor->availability,0) ?> hours/week</div>
        <div class="span-3 last medium">Last Worked:<br/><?= dateShort($contractor->last_active) ?></div>
        <div class="span-4 last medium right">Location:<br/><?= $contractor->address()->country()->_html->name ?></div>
      </div>
      <div class="span-1 last">
        <img src="<?= site_url('application/images/flags/'.$contractor->address()->country()->_uri->flag()) ?>"  title="<?= $contractor->address()->country()->_html->name ?>" />
      </div>
      <div class="span-14">
        <strong>Primary Role:&nbsp;</strong><?= $contractor->role()->_html->name ?>
      </div>
      <div class="span-14">
        <strong>Skills:&nbsp;</strong><?= commaDelimit($contractor->skills(),'name') ?>
      </div>
      <div class="span-14">
        <strong>About:&nbsp;</strong><?= $contractor->_html->about ?>
      </div>
    </div>
    <div class="invite-button span-17 last">
      <a href="<?= site_url('profile/'.$contractor->_uri->user_name) ?>#hire-me" class="invitation action right">Hire</a>
    </div>
  </div>

  <? // Relationship Display ?>
  <? if ($contractor->hasRelationship()):?>
    <? $relationship = $contractor->relationship(); ?>
    <div class="browse-provider-relationship container">
      <div class="provider-relationship-header">Your relationship with <?= $contractor->_html->displayName() ?>:</div>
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
                <a href="<?= site_url('freelance/jobs/view/'.$relationship['invited'][$i]->job_id).'invited/' ?>">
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


<? endforeach ?>

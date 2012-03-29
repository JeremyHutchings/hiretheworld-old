<? if( isset( $error ) ): ?>
<div class="span-18 last"><div class="error text-center"><?= $error ?></div></div>
<? endif ?>
<?
  // Set some social parameters in the session
  $this->session->set_userdata('social_ref', 'contractor-browse');
?>
<? foreach($contractors as $contractor): $contractor = $contractorObject->load($contractor) ?>

<div class="provider-result-box span-18 <?= $contractor->hasRelationship()? 'related' : '' ?>">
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
    <div class="span-15 last container">
      <div class="span-15 last">
        <div class="span-11 header-lg">
          <a rel="author" href="<?= site_url('profile/'.$contractor->_uri->user_name) ?>" title="view complete profile"><?= $contractor->_html->displayName(false) ?></a>
        </div>
        <a class="action span-2 right" href="<?= site_url('profile/'.$contractor->user_name.'#hire-me', true) ?>" title="Hire <?= $contractor->displayName(false) ?> for a project">Hire</a>
        <? if ($this->auth_user->childModel('fr_user')->numberOfJobs('active', true) > 0): ?>
          <?
            // manually create the dropdown list here because we want to exclude users who have withdrawn
            $filteredJobs = array();
            foreach ($openJobs as $k => $v)
              if ( !isset($openRestrictedJobs[$k]) )
              {
                $filteredJobs[$k] = $v;
              }
              elseif ( !in_array($contractor->id, $openRestrictedJobs[$k]) )
              {
                if ( !isset($openRestrictedJobs[$k]) )
                {
                  $filteredJobs[$k] = $v;
                }
                elseif ( !in_array($contractor->id, $openRestrictedJobs[$k]) )
                {
                  $filteredJobs[$k] = $v;
                }
              }
          ?>
          <? if(  (count($filteredJobs) > 1) and ($this->auth_user->id != $contractor->id) ): ?>
            <div class="span-4 last">
              <a class="invitation action span-2 right" href="#">Invite</a>
            </div>
          <? elseif( count($openJobs) > 0 and ($this->auth_user->id != $contractor->id) ): ?>
            <div class="span-4 last">
              <span class="already-invited">Invited to your projects</span>
            </div>
          <? endif ?>
        <? endif ?>
      </div>
      <div class="span-13 append-bottom facts">
        <span class="star-rating">
          <?= starRating(round($contractor->feedbackScore('provider'),0)) ?>
        </span>
        <span class="feedback-score">(<?= format_number($contractor->feedbackScore('provider'),1) ?>)</span>
        <span class="money-earned"><?= money( $contractor->totalEarned(), true ) ?> Earned</span>
        <span class="num-of-projects"><?= $contractor->numberOfAssignments('completed') ?> Projects</span>
        <span class="num-of-projects"><?= $contractor->numberOfTourneysWon() ?> Contests</span>
        <span class="flag"><img src="<?= site_url('application/images/flags/'.$contractor->address()->country()->_uri->flag()) ?>"  title="<?= $contractor->address()->country()->_html->name ?>" /></span>
        <span class="portfolio-link"><a href="<?= site_url('profile/'.$contractor->user_name.'/?portfolio', true) ?>">View Portfolio</a></span>
      </div>
      <div class="span-14 about">
       <?= nl2br( $contractor->_html->about ) ?>
      </div>
    </div>
    <? if( count( $contractor->getFeaturedSkills() ) ): ?>
      <div class="span-18" id="featured-skills-container">
        <strong class="left">Skills : </strong>
        <? foreach($contractor->getFeaturedSkills() as $skill): ?>
          <div class="featured-skill left">
            <a class="action yellow narrow small append-bottom1" href="<?= site_url('contractors/browse-by-category/featured_skill/'.$skill->id) ?>" title="View freelancers that can work on <?= htmlentities($skill->name) ?> projects"><?= htmlentities($skill->name) ?></a>
          </div>
        <? endforeach ?>
      </div>
    <? endif ?>
    <?
      if( !$contractor->private )
      {
        $data['assets']['share_link'] = share_url( $contractor );
        $data['assets']['share_ref'] = 'contractor-browse';
        set_OG_data($contractor, $data);
        $this->load->view('includes/social-widgets/social-widget-hor', $data);
      }
    ?>

  <? if ($this->auth_user->childModel('fr_user')->numberOfJobs('active', true) > 0 &&  (count($filteredJobs) > 1) && ($this->auth_user->id != $contractor->id)): ?>
      <div class="span-17 last invitation-details hide prepend-top">
        <div class="span-17 last invite-header">
          <div class="span-8 prepend-3 last">
            Invite freelancer to work
          </div>
        </div>
        <div class="span-17 last invite-box">
          <div class="span-17 last prepend-top">
            <div class="prepend-3 span-4 prepend-top header-sm">
              <?= form_label('Project Opening') ?>
            </div>
            <div class="span-10 prepend-top last">
              <form>
                <?= form_dropdown('job_id', $filteredJobs, '', 'class="required job_id"') ?>
                <?= form_hidden('candidate_id', $contractor->id) ?>
              </form>
            </div>
            <div class="prepend-3 span-4 prepend-top">
              <div class="header-sm">
                <?= form_label('Message (Optional)','invite_msg') ?>
              </div>
              <div class="charRemaining">
                (<span class="count">500</span> characters remaining)
              </div>
            </div>
            <div class="span-7 prepend-top last">
              <form class="invMsgForm">
                <?= form_textarea( 'invite_msg', '', 'class="invTxt" maxlength="500" style="resize: none"' ) ?>
              </form>
            </div>
          </div>
          <div class="prepend-7 span-10 prepend-top append-bottom">
            <a href="#" class="action silver cancel-invitation">Cancel Invitation</a>
            <a href="#" class="action send-invitation">Invite Freelancer</a>
          </div>
          <div class = "prepend-3 span-10 hidden red" id = "disabled-tooltip">You can only invite freelancers once the project is approved.</div>
        </div>
      </div>
    <? endif ?>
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

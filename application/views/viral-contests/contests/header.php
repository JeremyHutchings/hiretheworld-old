<div id="contest-header">
  <div id="header-yellow">
    <div class="container">
      <h1><?= $contest->_html->name ?></h1>
      <div class="span-12" id="sub-tabs">
        <ul>
          <li class="<?= $page == 'entries' ? 'current' : '' ?>">
            <a href="<?= HTW.'viral-contests/contests/entries/'.$contest->id ?>">Entries</a>
          </li>
          <li class="<?= $page == 'brief' ? 'current' : '' ?>">
            <a href="<?= HTW.'viral-contests/contests/brief/'.$contest->id ?>">Brief</a>
          </li>
          <? if ( $this->auth_user->hasJoined($contest) ): ?>
            <li class="<?= $page == 'my-pitches' ? 'current' : '' ?>">
              <a href="<?= HTW.'viral-contests/contests/my-pitches/'.$contest->id ?>">My Entries</a>
            </li>
          <? endif ?>
          <? if ( $this->auth_user->owns($contest) ): ?>
            <li class="<?= $page == 'approve-pitches' or $page == 'approve-videos' or $page == 'client-analytics' ? 'current' : '' ?>">
              <a href="<?= HTW.'viral-contests/contests/approve-videos/'.$contest->id ?>">Admin</a>
            </li>
          <? endif ?>
        </ul>
      </div>
      <div class="span-12 social-links last">Share this contest:
        <? if ( !$this->auth_user->loggedIn() ): ?>
          <? $class = 'hidden' ?>
          <span class="facebook nl" title="Share on Facebook">
            <img src="<?= site_url('application/images/social-facebook.png') ?>" />
          </span>
          <span class="twitter nl" title="Share on Twitter">
            <img src="<?= site_url('application/images/social-twitter.png') ?>" />
          </span>
          <span class="linkedin nl" title="Share on LinkedIn">
            <img src="<?= site_url('application/images/social-linkedin.png') ?>" />
          </span>
          <span class="email nl" title="Share via Email">
            <img src="<?= site_url('application/images/social-email.png') ?>" />
          </span>
          <span class="sharethis nl" title="Share ...">
            <img src="<?= site_url('application/images/social-share.png') ?>" />
          </span>
        <? else: ?>
          <? $class = '' ?>
        <? endif ?>
        <span class="st_facebook_custom <?= $class ?>" title="Share on Facebook">
          <img src="<?= site_url('application/images/social-facebook.png') ?>" />
        </span>
        <span class="st_twitter_custom <?= $class ?>" title="Share on Twitter">
          <img src="<?= site_url('application/images/social-twitter.png') ?>" />
        </span>
        <span class="st_linkedin_custom <?= $class ?>" title="Share on LinkedIn">
          <img src="<?= site_url('application/images/social-linkedin.png') ?>" />
        </span>
        <span class="st_email_custom <?= $class ?>" title="Share on Email">
          <img src="<?= site_url('application/images/social-email.png') ?>" />
        </span>
        <span class="st_sharethis_custom <?= $class ?>" title="Share ...">
          <img src="<?= site_url('application/images/social-share.png') ?>" />
        </span>
      </div>
    </div>
  </div>
  <? if ( $page != 'approve-videos' and $page != 'approve-pitches' and $page != 'my-pitches' and  $page != 'client-analytics'): ?>
    <div class="container">
      <div class="span-24 prepend-top">
        <table class="timeline">
          <tr class="lengths">
            <? foreach($contest->member('_PERIODS') as $period): $period = (object)$period; ?>
              <? $n = $period->name ?>
              <td class="<?= $n ?>" style="width: <?= $contest->$n/$contest->contestLength() ?>%">
                <span class="small">
                  <?= $period->label ?>
                </span>
                <div class="<?= $n ?>-description span-4">
                  <?= $period->description ?>
                </div>
              </td>
            <? endforeach; ?>
          </tr>
          <tr class="progress">
            <? foreach($contest->member('_PERIODS') as $period): $period = (object)$period; ?>
              <? $n = $period->name ?>
              <td class="<?= $period->name ?> style="width: <?= $contest->$n/$contest->contestLength() ?>%""></td>
            <? endforeach; ?>
          </tr>
          <tr class="start-dates">
            <? foreach($contest->member('_PERIODS') as $period): $period = (object)$period; ?>
              <? $n = $period->name ?>
              <td class="<?= $n ?>" style="width: <?= $contest->$n/$contest->contestLength() ?>%">
                <span class="tiny">
                  <?= $contest->getDate($n, 'F j') ?>
                </span>
              </td>
            <? endforeach; ?>
          </tr>
        </table>
      </div>
    </div>
  <? endif ?>
</div>
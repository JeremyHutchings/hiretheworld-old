<div id="contest-header">
  <div id="header-yellow">
    <div class="container">
      <h1><?= $contest->name ?></h1>
      <input type="hidden" name="contest_id" id="contest-id" value="<?= $contest->id ?>" />
      <?= form_hidden('share-url', shorten(site_url('viral-contests/contests/entries/'.$contest->id.'/?code='.$this->auth_user->id,true))) ?>
      <div class="span-12" id="sub-tabs">
        <ul>
          <li class="<?= $page == 'entries' ? 'current' : '' ?>">
            <a href="<?= HTW.'viral-contests/contests/entries/'.$contest->id ?>">Entries</a>
          </li>
          <li class="<?= $page == 'brief' ? 'current' : '' ?>">
            <a href="<?= HTW.'viral-contests/contests/brief/'.$contest->id ?>">Brief</a>
          </li>
          <? if ( $this->auth_user->owns($contest) ): ?>
            <li class="<?= ( $page == 'approve-pitches' or $page == 'approve-videos' or $page == 'client-analytics' ) ? 'current' : '' ?>">
              <a href="<?= HTW.'viral-contests/contests/approve-videos/'.$contest->id ?>">Admin</a>
            </li>
          <? else: ?>
            <? if ( $this->auth_user->hasJoined($contest) ): ?>
              <li class="<?= $page == 'my-pitches' ? 'current' : '' ?>">
                <a href="<?= HTW.'viral-contests/contests/my-pitches/'.$contest->id ?>">My Entries</a>
              </li>
            <? endif ?>
          <? endif ?>
        </ul>
      </div>
      <div class="span-12 social-links align-right last">
        <span class="giant bold">
          Share this contest:
        </span>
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
  <div class="container">
    <div class="span-24 prepend-top append-bottom">
      <table class="timeline">
        <tr class="lengths">
          <? foreach ( vt_contest::$_PERIODS as $period ): ?>
            <? $period = (object)$period ?>
            <? $n = $period->name ?>
            <td class="<?= $n ?>" style="width: <?= $contest->$n/$contest->contestLength()*100 ?>%">
              <?= $period->timeline_label ?>
              <div class="<?= $n ?>-description span-4">
                <?= $period->label ?><br/>
                <?= $period->description ?>
              </div>
            </td>
          <? endforeach; ?>
        </tr>
        <tr class="contest-progress">
          <td class="progress-bar" style="width: <?= $contest->contestProgress()->days/$contest->contestLength()*950 ?>px"></td>
          <? foreach($contest->earlyPrizes() as $prize):?>
            <td class="prize" style="margin-left: <?= $prize->days/$contest->contestLength()*950 ?>px;">
              <div class="prize-desription">
                Early Entry Prize<br/>
                <?= money($prize->amount, true) ?><br/>
                <?= $prize->award_date; ?><br/>
              </div>
            </td>
          <? endforeach; ?>
        </tr>
        <tr class="start-dates">
          <? foreach ( vt_contest::$_PERIODS as $period ): ?>
            <? $period = (object)$period ?>
            <? $n = $period->name ?>
            <td class="<?= $n ?>" style="width: <?= $contest->$n/$contest->contestLength()*100 ?>%">
              <span class="tiny">
                <?= $contest->date($n, 'M j') ?>
              </span>
            </td>
          <? endforeach; ?>
        </tr>
      </table>
    </div>
    <div class="span-24 prepend-top append-bottom">
      <div class="span-5">
        <?= $contest->logo()->exists() ? '<img src="'.$contest->logo()->link().'" class="contest-logo" />' : '&nbsp;' ?>
      </div>
      <div class="span-13">
        <div class="prepend-half append-bottom">
          <?= $contest->description ?>
        </div>
        <div class="span-4 prepend-half">Prizes:
          <div class="giant">
            <?= money($contest->prizeAmount(), true) ?>
          </div>
        </div>
        <div class="span-2">Entries:
          <div class="giant">
            <?= $contest->numberOfVideos('approved') ?>
          </div>
        </div>
        <div class="span-6 last">Ends in:
          <div class="giant">
            <?= $contest->timeLeft()->days ?> days
            <?= $contest->timeLeft()->hours ?> hours
          </div>
        </div>
      </div>
      <div class="span-6 last align-right">
      <? if ( $this->auth_user->owns( $contest ) ): ?>
        <? if ( $page != 'approve-pitches' and $page != 'approve-videos' and $page != 'client-analytics' ): ?>
        <div class="append-bottom">
          <a href="<?= site_url('viral-contests/contests/approve-videos/'.$contest->id) ?>" class="action large last">
            Approve Videos <?= ( $contest->numberOfVideos() > 0 ) ? '( '.$contest->numberOfVideos().' )' : '' ?>
          </a>
        </div>
        <div class="append-bottom">
          <a href="<?= site_url('viral-contests/contests/approve-pitches/'.$contest->id) ?>" class="action large last">
            Approve Pitches <?= ( $contest->numberOfPitches('queued') > 0 ) ? '( '.$contest->numberOfPitches('queued').' )' : '' ?>
          </a>
        </div>
        <div>
          <a href="<?= site_url('viral-contests/contests/client-analytics/'.$contest->id) ?>" class="action large last">
            Client Analytics
          </a>
        </div>
        <? endif ?>
      <? else: ?>
        <? if ($this->auth_user->hasJoined( $contest ) ): ?>
          <a href="<?= site_url('viral-contests/contests/upload-entry/'.$contest->id) ?>" class="action upload-entry"><span class="upload align-left">upload<br/>video</span></a>
          <a href="<?= site_url('viral-contests/contests/submit-pitch/'.$contest->id) ?>" class="action submit-pitch last"><span class="upload align-left">submit<br/>pitch</span></a>
        <? else: ?>
          <a href="<?= site_url('viral-contests/contests/join/'.$contest->id) ?>" class="action large join"><span>Join this Contest</span></a> 
        <? endif ?>
      <? endif ?>
      </div>
    </div>
  </div>
</div>

<div id="header-yellow">
  <div class="container">
    <h1><?= $contest->name ?></h1>
  </div>
</div>
<div id="brief" class="container prepend-top">
  <img src="<?= site_url('application/images/brief-progressbar-step2.png'); ?>" />
  <div class="span-24 prepend-top note">
    <div class="span-17">
      <span class="medium prepend-half">
        Below is a preview of how your contest brief will look like to videographers.
      </span>
    </div>
    <div class="span-7 last">
      <a href="#" class="action large edit">Edit</a>
      <a href="<?= HTW.'viral-contests/contests/payment' ?>" class="action large confirm">Confirm and pay</a>
    </div>
  </div>
  <div class="contest-header span-24 prepend-top">
    <div class="span-5">
      <?= $contest->logo ? '<img src="<?= $contest->logo() ?>" class="contest-logo" />' : '&nbsp;' ?>
    </div>
    <div class="span-13">
      <div class="prepend-half append-bottom">
        <?= $contest->description ?>
      </div>
      <div class="span-5 prepend-half">Prizes:
        <div class="giant">
          <?= money($contest->prizeAmount()) ?>
        </div>
      </div>
      <div class="span-2">Entries:
        <div class="giant">
          <?= $contest->count('entries') ?>
        </div>
      </div>
      <div class="span-5 last">Ends in:
        <div class="giant">
          <?= $contest->getTimeLeft()->days ?> days
          <?= $contest->getTimeLeft()->hours ?> hours
        </div>
      </div>
    </div>
    <div class="span-6 last align-right">
      <a href="#" class="action upload-entry"><span class="upload align-left">upload<br/>video</span></a>
      <a href="#" class="action submit-pitch last"><span class="upload align-left">submit<br/>pitch</span></a>
    </div>
  </div>
  <div class="span-24 prepend-top">
    <div class="span-8">
      <a href="#" class="action last package append-bottom">
        <span class="download align-left">
          <span class="small">download the</span><br/>
          <span class="giant">director's package</span>
        </span>
      </a>
      <div class="portalBlock">
        <div class="portalHeader">Video Details</div>
        <div class="portalContent">
          <div class="bold">Desired length of video</div>
          <div class="append-bottom">
            <?= $contest->getVideoLength()->minutes ?>
            minutes and
            <?= $contest->getVideoLength()->seconds ?>
            seconds in length, not including the time of the closing HiretheWorld graphics.
          </div>
          <div class="bold">Type of video</div>
          <div class="append-bottom">
            <?= $contest->getVideoType() ?>
          </div>
          <div class="bold">Video Theme</div>
          <div class="append-bottom">
            <?= $contest->video_theme ?>
          </div>
          <div class="bold">Resolution quality standard</div>
          <div class="append-bottom">
            <? if ( $contest->min_res ): ?>
              <?= $contest->min_res ?>
            <? else: ?>
              No resolution limits - we will accept all types of video submissions.
            <? endif ?>
            <div>
              Note: High quality videos have the potential of being broadcast on television.
            </div>
          </div>
          <div class="bold">Video must haves</div>
          <div class="append-bottom prepend-half">
            <ul>
              <? $mhs = $contest->getMustHaves() ?>
              <? foreach( $contest->mustHaves() as $must_have): ?>
                <?= in_array($must_have->id, $mhs) ? '<li>'.$must_have->name.'</li>' : '' ?>
              <? endforeach; ?>
              <?= $contest->getOtherMustHave() ? '<li>'.$contest->getOtherMustHave().'</li>' : '' ?>
            </ul>
          </div>
          <div class="bold">Director's Package will include</div>
          <div class="prepend-half">
            <ul>
              <? foreach($contest->getFiles() as $file): ?>
                <li><a href="<?= $file ?>">file</a></li>
              <? endforeach ?>
            </ul>
          </div>
        </div>
      </div>
    </div>
    <div class="span-16 last">
      <div class="portalBlock">
        <div class="portalHeader">Desired Message</div>
        <div class="portalContent">
          <div class="bold">Desired actions</div>
          <div class="append-bottom">
            <?= $contest->desired_action ?>
          </div>
          <div class="bold">Desired reactions</div>
          <div class="append-bottom">
            <?= $contest->desired_reaction ?>
          </div>
          <div class="bold">Tone and manner</div>
          <div class="prepend-half append-bottom">
            <ul>
              <? $tones = $contest->getTones(); ?>
              <? foreach( $contest->member('_TONE_AND_MANNER') as $tm_id=>$tm_label): ?>
                <? if ( in_array($tm_id, $tones) ): ?>
                  <li><?= $tm_label; ?></li>
                <? endif; ?>
              <? endforeach; ?>
            </ul>
          </div>
          <div class="bold">Sexual content</div>
          <div class="append-bottom">
            <?= $contest->getSexualContent() ?>
            <div>
              Nudity is not allowed in any Hiretheworld viral contest.
            </div>
          </div>
          <div class="bold">Language</div>
          <div>
            <?= $contest->getLanguage() ?>
          </div>
        </div>
      </div>
      <div class="portalBlock">
        <div class="portalHeader">HiretheWorld Closing Image</div>
        <div class="portalContent">
          <div class="append-bottom">
            Since you're such creative people, we want to give you as much freedom as possible to do your thing. At the end of your video, we need you to place the HiretheWorld closing graphic (included in the Director's Package) for 5 seconds but you can edit around the HiretheWorld logo, promoting your video however you would like but you must not move, resize, edit or distort the HiretheWorld logo in any way. Feel free to play around with the image we provided to encourage:
          </div>
          <div class="prepend-half">
            <ul>
              <li class="bold">Views and votes on HiretheWorld.com</li>
              <li>Facebook shares, likes and views</li>
              <li>Youtube Views and share</li>
              <li>Twitter shares and retweets</li>
              <li>Shares on other networking sites</li>
              <li>Email sharing</li>
              <li>Feedback on Stumbleupon, Reddit, Digg</li>
            </ul>
          </div>
        </div>
      </div>
      <div class="portalBlock">
        <div class="portalHeader">Contest Timeline</div>
        <div class="portalContent">
          <table class="timeline-table">
            <tr>
              <td>Date</td>
              <td>Event</td>
            </tr>
            <tr>
              <td><?= $contest->getDate('start') ?></td>
              <td>Start Date and Download Period</td>
            </tr>
            <tr>
              <td><?= $contest->getDate('ul') ?></td>
              <td>Upload Period</td>
            </tr>
            <tr>
              <td><?= $contest->getDate('tracking') ?></td>
              <td>Tracking Period</td>
            </tr>
            <tr>
              <td><?= $contest->getDate('prize') ?></td>
              <td>Prize Period</td>
            </tr>
            <tr>
              <td><?= $contest->getDate('end') ?></td>
              <td>End Date</td>
            </tr>
          </table>
        </div>
      </div>
    </div>
  </div>
  <div class="span-24 align-right append-bottom">
    <a href="#top">Back to the top<span class="up"></span></a>
  </div>
</div>
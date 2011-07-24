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
      <a href="<?= site_url('viral-contests/contests/create/'.$contest->contestType()) ?>" class="action large edit">Edit</a>
      <a href="<?= HTW.'viral-contests/contests/payment' ?>" class="action large confirm">Confirm and pay</a>
    </div>
  </div>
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
              <?= $prize->date; ?><br/>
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
      <div class="span-5 prepend-half">Prizes:
        <div class="giant">
          <?= money($contest->prizeAmount(), true) ?>
        </div>
      </div>
      <div class="span-2">Entries:
        <div class="giant">
          <?= $contest->count('entries') ?>
        </div>
      </div>
      <div class="span-5 last">Ends in:
        <div class="giant">
          <?= $contest->timeLeft()->days ?> days
          <?= $contest->timeLeft()->hours ?> hours
        </div>
      </div>
    </div>
    <div class="span-6 last align-right">
      <a href="<?= site_url('viral-contests/contests/upload-entry/'.$contest->id) ?>" class="action upload-entry"><span class="upload align-left">upload<br/>video</span></a>
      <a href="<?= site_url('viral-contests/contests/submit-pitch/'.$contest->id) ?>" class="action submit-pitch last"><span class="upload align-left">submit<br/>pitch</span></a>
    </div>
  </div>
  <div class="listFilter span-24 append-bottom">
    <a href="#contest-details" class="current span-4">Contest Details</a>
    <a href="#prize-distro" class="current span-5">Prize Distribution</a>
  </div>
  <hr/>
  <div id="contest-details" class="portion-title">
    Contest Details
  </div>
  <div class="span-24 prepend-top">
    <div class="span-8">
      <a href="<?= $contest->directorsPackage() ?>" class="action last package append-bottom">
        <span class="download align-left">
          <span class="small">download the</span><br/>
          <span class="giant">director's package</span>
        </span>
      </a>
      <div class="portalBlock">
        <div class="portalHeader">
          Subject
        </div>
        <div class="portalContent">
          <div class="bold">Subject of video campaign</div>
          <div class="append-bottom">
            <?= $contest->campaignSubject() ?>
          </div>
          <div class="bold">Primary message of campaign</div>
          <div class="append-bottom">
            <?= $contest->primary_msg ?>
          </div>
          <div class="bold">Secondary message of campaign</div>
          <div>
            <?= $contest->secondary_msg ?>
          </div>
        </div>
      </div>
      <div class="portalBlock">
        <div class="portalHeader">Video Details</div>
        <div class="portalContent">
          <div class="bold">Type of video</div>
          <div class="append-bottom">
            <?= $contest->videoType() ?>
          </div>
          <div class="bold">Desired length of video</div>
          <div class="append-bottom">
            <?= $contest->videoLength()->minutes ?>
            minutes and
            <?= $contest->videoLength()->seconds ?>
            seconds in length, not including the time of the closing HiretheWorld graphics.
          </div>
          <div class="bold">Video theme</div>
          <div class="append-bottom">
            <?= $contest->video_theme ?>
          </div>
          <div class="bold">File formats</div>
          <div class="append-bottom">
            <?= $contest->fileFormats() ?>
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
          <? if ($contest->mustHaves()): ?>
            <div class="append-bottom prepend-half">
              <ul>
                <? $mhs = $contest->mustHaves() ?>
                <? foreach( $contest->mustHaves() as $must_have): ?>
                  <?= in_array($must_have->id, $mhs) ? '<li>'.$must_have->name.'</li>' : '' ?>
                <? endforeach; ?>
              </ul>
            </div>
          <? else: ?>
            <div class="append-bottom">
              None.
            </div>
          <? endif ?>
          <div class="bold">Director's Package will include</div>
          <div class="prepend-half">
            <ul>
              <? foreach($contest->files() as $file): $file = $fileObj->load($file) ?>
                <li><a href="<?= $file->link() ?>" class="file" name="<?= $file->id ?>"><?= $file->name ?></a></li>
              <? endforeach ?>
            </ul>
          </div>
        </div>
      </div>
    </div>
    <div class="span-16 last">
      <div class="portalBlock">
        <div class="portalHeader">About the Brand</div>
        <div class="portalContent">
          <div class="bold">Brand information</div>
          <div>
            <?= $contest->brand_info ?>
          </div>
        </div>
      </div>
      <div class="portalBlock">
        <div class="portalHeader">Desired Message</div>
        <div class="portalContent">
          <div class="bold">Target market</div>
          <div class="append-bottom">
            <?= $contest->target_market ?>
          </div>
          <div class="bold">Desired actions</div>
          <div class="append-bottom">
            <?= $contest->desired_action ?>
          </div>
          <div class="bold">Desired reactions</div>
          <div class="append-bottom">
            <?= $contest->desired_reaction ?>
          </div>
          <div class="bold">Sexual content</div>
          <div class="append-bottom">
            <?= $contest->sexualContent() ?>
            <div>
              Nudity is not allowed in any Hiretheworld viral contest.
            </div>
          </div>
          <div class="bold">Language</div>
          <div class="append-bottom">
            <?= $contest->language() ?>
          </div>
          <div class="bold">Tone and manner</div>
          <div class="prepend-half">
            <ul>
              <? $tones = $contest->tones(); ?>
              <? foreach ( vt_contest::$_TONE_AND_MANNER as $tm_id=>$tm_label ): ?>
                <? if ( in_array($tm_id, $tones) ): ?>
                  <li><?= $tm_label; ?></li>
                <? endif; ?>
              <? endforeach; ?>
            </ul>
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
              <td><?= $contest->date('start') ?></td>
              <td>Start Date and Download Period</td>
            </tr>
            <tr>
              <td><?= $contest->date('ul') ?></td>
              <td>Upload Period</td>
            </tr>
            <tr>
              <td><?= $contest->date('tracking') ?></td>
              <td>Tracking Period</td>
            </tr>
            <tr>
              <td><?= $contest->date('prize') ?></td>
              <td>Prize Period</td>
            </tr>
            <tr>
              <td><?= $contest->date('end') ?></td>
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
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
    <a href="#details" class="current span-4">Contest Details</a>
    <a href="#prizes" class="current span-5">Prize Distribution</a>
  </div>
  <hr/>
  <h2 id="details" class="align-left">Contest Details</h2>
  <div class="span-24 prepend-top">
    <div class="span-8">
      <a href="<?= $contest->directorsPackage() ?>" class="action last package append-bottom">
        <span class="download align-left">
          <span class="small">download the</span><br/>
          <span class="giant">director's package</span>
        </span>
      </a>
      <div class="portalBlock">
        <div class="portalHeader">Subject</div>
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
          <? if ( $contest->tones() ): ?>
            <div class="prepend-half">
              <ul>
                <? $tones = $contest->tones() ?>
                <? foreach ( vt_contest::$_TONE_AND_MANNER as $tm_id=>$tm_label ): ?>
                  <? if ( in_array($tm_id, $tones) ): ?>
                    <li><?= $tm_label ?></li>
                  <? endif ?>
                <? endforeach; ?>
              </ul>
            </div>
          <? else: ?>
            <div>
              None.
            </div>
          <? endif ?>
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
            <tr><td>Date</td><td>Event</td></tr>
            <tr><td><?= $contest->date('start') ?></td><td>Start Date and Download Period</td></tr>
            <tr><td><?= $contest->date('ul') ?></td><td>Upload Period</td></tr>
            <tr><td><?= $contest->date('tracking') ?></td><td>Tracking Period</td></tr>
            <tr><td><?= $contest->date('prize') ?></td><td>Prize Period</td></tr>
            <tr><td><?= $contest->date('end') ?></td><td>End Date</td></tr>
          </table>
        </div>
      </div>
    </div>
  </div>
  <div class="span-24 align-right append-bottom">
    <a href="#top">Back to the top<span class="up"></span></a>
  </div>
  <hr/>
  <h2 id="prizes" class="align-left">Prize Distribution</h2>
  <div class="span-24 last prepend-top">
    <div class="bold append-bottom">
      The prizes for this contest will be awarded in three ways:
    </div>
    <div class="prize">
      <div class="client-color span-1">&nbsp;</div>
      <div class="prize-black-bg span-4 last">Client's Choice</div>
      <div class="prize-black-bg span-4 money">$36,000</div>
      <br/>
    </div>
    <div class="prize">
      <div class="viral-color span-1">&nbsp;</div>
      <div class="prize-black-bg span-4 last">Virality Ranking</div>
      <div class="prize-black-bg span-4 money">$11,000</div>
      <br/>
    </div>
    <div class="prize">
      <div class="sharing-color span-1">&nbsp;</div>
      <div class="prize-black-bg span-4 last">Sharing</div>
      <div class="prize-black-bg span-4 money">$3,000</div>
      <br/>
    </div>
    <div class="prize">
      <div class="total-color span-1">&nbsp;</div>
      <div class="prize-white-bg span-4 last">Total</div>
      <div class="prize-white-bg span-4 money">$50,000</div>
      <br/>
    </div>
    <div class="span-24 last prepend-top">
      <div class="portalBlock span-24 last">
        <div class="portalHeader">Client's Choice</div>
        <div class="portalContent">
          <p>
            The Client's Choice prizes are broken down as the following:
          </p>
          <div class="prepend-5 last prepend-top append-bottom">
            <div class="prize">
              <div class="client-color span-1">&nbsp;</div>
              <div class="prize-black-bg span-8 last">Achievement</div>
              <div class="prize-black-bg span-5">Prize</div>
              <br/>
            </div>
            <div class="prize">
              <div class="total-color span-1">&nbsp;</div>
              <div class="prize-white-bg span-8 last">1st Place</div>
              <div class="prize-white-bg span-5">$20,000</div>
              <br/>
            </div>
            <div class="prize">
              <div class="total-color span-1">&nbsp;</div>
              <div class="prize-white-bg span-8 last">2nd Place</div>
              <div class="prize-white-bg span-5">$5,000</div>
              <br/>
            </div>
            <div class="prize">
              <div class="total-color span-1">&nbsp;</div>
              <div class="prize-white-bg span-8 last">3rd Place</div>
              <div class="prize-white-bg span-5">$2,500</div>
              <br/>
            </div>
            <div class="prize">
              <div class="total-color span-1">&nbsp;</div>
              <div class="prize-white-bg span-8 last">4th-10th Place</div>
              <div class="prize-white-bg span-5">$500 ($3,500 Total)</div>
              <br/>
            </div>
            <div class="prize">
              <div class="total-color span-1">&nbsp;</div>
              <div class="prize-white-bg span-8 last">Early Entry Prize (July 24, 2011)</div>
              <div class="prize-white-bg span-5">$2,500</div>
              <br/>
            </div>
            <div class="prize">
              <div class="total-color span-1">&nbsp;</div>
              <div class="prize-white-bg span-8 last">Early Entry Prize (August 31, 2011)</div>
              <div class="prize-white-bg span-5">$2,500</div>
              <br/>
            </div>
            <div class="prize">
              <div class="total-color span-1 add-border-top">&nbsp;</div>
              <div class="prize-white-bg span-8 last add-border-top"><strong>Total</strong></div>
              <div class="prize-white-bg span-5 add-border-top"><strong>$36,000</strong></div>
              <br/>
            </div>
          </div>
          <div class="prize span-24">
            <div class="client-color span-1">&nbsp;</div>
            <div class="prize-black-bg span-22 last">How Client's Choice Works</div><br>
          </div>
          <p class="extra-padding">
            The Client's Choice Prizes will be chosen based on how the video meets this criteria:
          </p>
          <div class="prepend-5 last prepend-top">
            <div class="prize">
              <div class="client-color span-1">&nbsp;</div>
              <div class="prize-black-bg span-8 last">Achievement</div>
              <div class="prize-black-bg span-5">Prize</div>
              <br/>
            </div>
            <div class="prize">
              <div class="total-color span-1">&nbsp;</div>
              <div class="prize-white-bg span-8 last">Meets Creative Brief</div>
              <div class="prize-white-bg span-5">20%</div>
              <br/>
            </div>
            <div class="prize">
              <div class="total-color span-1">&nbsp;</div>
              <div class="prize-white-bg span-8 last">Maintains Brand Standards</div>
              <div class="prize-white-bg span-5">15%</div>
              <br/>
            </div>
            <div class="prize">
              <div class="total-color span-1">&nbsp;</div>
              <div class="prize-white-bg span-8 last">Overall Appeal</div>
              <div class="prize-white-bg span-5">20%</div>
              <br/>
            </div>
            <div class="prize">
              <div class="total-color span-1">&nbsp;</div>
              <div class="prize-white-bg span-8 last">Popularity/Virality</div>
              <div class="prize-white-bg span-5">25%</div>
              <br/>
            </div>
            <div class="prize">
              <div class="total-color span-1">&nbsp;</div>
              <div class="prize-white-bg span-8 last">Likelihood of Motivating People to take a Desired Action</div>
              <div class="prize-white-bg span-5">20%</div>
              <br/>
              <br/>
            </div>
            <div class="prize">
              <div class="total-color span-1 add-border-top">&nbsp;</div>
              <div class="prize-white-bg span-8 last add-border-top"><strong>Total</strong></div>
              <div class="prize-white-bg span-5 add-border-top"><strong>100%</strong></div>
              <br/>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="span-24 last prepend-top" id="virality-ranking">
      <div class="portalBlock span-24 last">
        <div class="portalHeader">Virality Ranking</div>
        <div class="portalContent">
          <p>
            The Virality Ranking prizes are broken down as the following:
          </p>
          <div class="prepend-5 last prepend-top append-bottom">
            <div class="prize">
              <div class="viral-color span-1">&nbsp;</div>
              <div class="prize-black-bg span-8 last">Achievement</div>
              <div class="prize-black-bg span-5">Prize</div>
              <br/>
            </div>
            <div class="prize">
              <div class="total-color span-1">&nbsp;</div>
              <div class="prize-white-bg span-8 last">1st in Virality Points</div>
              <div class="prize-white-bg span-5">$5,000</div>
              <br/>
            </div>
            <div class="prize">
              <div class="total-color span-1">&nbsp;</div>
              <div class="prize-white-bg span-8 last">2nd  in Virality Points</div>
              <div class="prize-white-bg span-5">$2,500</div>
              <br/>
            </div>
            <div class="prize">
              <div class="total-color span-1">&nbsp;</div>
              <div class="prize-white-bg span-8 last">3rd  in Virality Points</div>
              <div class="prize-white-bg span-5">$1,000</div>
              <br/>
            </div>
            <div class="prize">
              <div class="total-color span-1">&nbsp;</div>
              <div class="prize-white-bg span-8 last">Most Canadian Views</div>
              <div class="prize-white-bg span-5">$2,500</div>
              <br/>
            </div>
            <div class="prize">
              <div class="total-color span-1 add-border-top">&nbsp;</div>
              <div class="prize-white-bg span-8 last add-border-top"><strong>Total</strong></div>
              <div class="prize-white-bg span-5 add-border-top"><strong>$11,000</strong></div>
              <br/>
            </div>
          </div>
          <div class="prize span-24">
            <div class="viral-color span-1">&nbsp;</div>
            <div class="prize-black-bg span-22 last">How Virality Ranking Works</div><br>
          </div>
          <p class="extra-padding">
            The Virality Ranking system is designed to reward you for designing a video that goes viral and for the effort you put in to sharing your video as much as possible. There are 3 major scoring categories involved in calculating your virality score, with additional bonuses available:
          </p>
          <div class="last prepend-top append-bottom">
            <div class="append-bottom">
              <strong>View Points</strong>
              <a href="" class="action more-details view-pts-toggler">Click for more details</a>
              <p class="extra-padding view-pts-explain points-details">
                "View Points" scoring encourages you to direct viewers to watch your video as much as possible. The point system will reward you for views of your video on the HiretheWorld site, Facebook and Youtube. The scoring system will be weighted to encourage views at HiretheWorld.com but simultaneously promoting your video on all three sites give you the best chance at getting points.
              </p>
            </div>
            <div class="append-bottom">
              <strong>Social Points</strong>
              <a href="" class="action more-details social-pts-toggler">Click for more details</a>
              <p class="extra-padding social-pts-explain points-details">
                "Social Points" are awarded to you when you and your network share your video. After registering at HiretheWorld.com, you receive a unique HiretheWorld URL. This allows us to track how much sharing of your link is happening on sites like Facebook, LinkedIn, Twitter. These points are not dependent on how many people click your links to view your video. Simply sharing your link will earn you points, though getting views from your links will obvious yield more points.
              </p>
            </div>
            <div class="append-bottom">
              <strong>Feedback Points</strong>
              <a href="" class="action more-details feedback-pts-toggler">Click for more details</a>
              <div class="feedback-pts-explain points-details">
                <p>"Feedback Points" are awarded based on how viewers are rating your video through the HiretheWorld site. A rating of 5 stars will yield substantially more points than a rating of 1 star. Additional points are awarded if the voter has logged in as a user of HiretheWorld, and even more points are awarded if the voter has completed their profile (100% complete in profile status bar).</p>
                <p>Points will also be awarded for feedback from social news sites like Stumbleupon, Reddit and Digg, though less than the points available for feedback at HiretheWorld.</p>
              </div>
            </div>
            <div class="append-bottom">
              <strong>Bonuses</strong>
              <a href="" class="action more-details bonus-pts-toggler">Click for more details</a>
              <div class="extra-padding bonus-pts-explain points-details">
                <p class="extra-padding"><strong>Geographic View Bonuses</strong></p>
                <p>
                  This bonus will impact total "View Points". Given that Bassano is launching initially in Canada, A Canadian view is worth 3 times more than a view from anywhere else in the world. So if a Canadian views your video at HiretheWorld.com, you would earn 3 points whereas a view from Antarctica would earn you only 1.  These modifiers are above and beyond the $2,500 prize mentioned at the beginning of the Virality section for the most overall Canadian views.
                <p class="extra-padding"><strong>Ratio Bonuses by Week</strong></p>
                <table class="bonus-table">
                  <tr>
                    <td>Point Category</td>
                    <?php
                      for($w=0; $w<round(($contest->upload_period+$contest->tracking_period)/7,0); $w++)
                      {
                        if (($w+1)==1) echo '<td>Week '.($w+1).'</td>';
                        else echo '<td>'.($w+1).'</td>';
                      }
                    ?>
                  </tr>
                  <tr>
                    <td>Most View Pts</td>
                    <?php
                      for($w=0; $w<round(($contest->upload_period+$contest->tracking_period)/7,0); $w++)
                        echo '<td>'.round( ($contest->bonusPerWeek()*100)*($w+1) ,2 ).'%</td>';
                    ?>
                  </tr>
                  <tr>
                    <td>Most Social Pts</td>
                    <?php
                      for($w=0; $w<round(($contest->upload_period+$contest->tracking_period)/7,0); $w++)
                        echo '<td>'.round( ($contest->bonusPerWeek()*100)*($w+1) ,2 ).'%</td>';
                    ?>
                  </tr>
                  <tr>
                    <td>Most Feedback Pts</td>
                    <?php
                      for($w=0; $w<round(($contest->upload_period+$contest->tracking_period)/7,0); $w++)
                        echo '<td>'.round( ($contest->bonusPerWeek()*100)*($w+1) ,2 ).'%</td>';
                    ?>
                  </tr>
                </table>
                <p>
                  Each week the video with the most "View Points", the video with the most "Social Points" and the video with the most "Feedback Points" will earn a bonus for that category of points. The bonus will increase in magnitude with each passing week by 5.26% until week 16 where the bonus is 100%.
                </p>
                <p>
                  <strong>
                    Example:
                  </strong>
                  If Videographer A has the most "View Points" (let's say 100 pts) after week 1, they would start week 2 with 105.26 view points. This bonus would have no effect on Videographer A's social or feedback points, nor their point totals in week 2.
                </p>
                <p>
                  These are one-time bonuses which are calculated weekly. They are designed to help somebody who posts an amazing video later on in the contest catch up in terms of Virality Points.
                </p>
                <p>
                  The Viral Scoring System is designed to provide a means of measuring Virality and reinforce that this is more than a video contest, it is a viral video contest. If it's all too much, the scoring system can be boiled down quite simply:
                </p>
                <p class="promote-advice">
                  Promote your video as much as possible!
                </p>
                <p>
                  Following this simple tip should put you in good stead to compete for Virality prizes.
                </p>
                <p>
                  For those of you who want to know more about the math behind the Virality Scoring System, we plan to release the complete breakdown in early June 2011.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="span-24 last prepend-top">
      <div class="portalBlock span-24 last">
        <div class="portalHeader">Sharing Ranking</div>
        <div class="portalContent">
          <p>
            The Sharing Ranking prizes are broken down as the following:
          </p>
          <div class="prepend-5 last prepend-top append-bottom">
            <div class="prize">
              <div class="sharing-color span-1">&nbsp;</div>
              <div class="prize-black-bg span-8 last">Achievement</div>
              <div class="prize-black-bg span-5">Prize</div>
              <br/>
            </div>
            <div class="prize">
              <div class="total-color span-1">&nbsp;</div>
              <div class="prize-white-bg span-8 last">Most Click-Throughs</div>
              <div class="prize-white-bg span-5">$1,500</div>
              <br/>
            </div>
            <div class="prize">
              <div class="total-color span-1">&nbsp;</div>
              <div class="prize-white-bg span-8 last">Random Draw</div>
              <div class="prize-white-bg span-5">$1,500</div>
              <br/>
            </div>
            <div class="prize">
              <div class="total-color span-1 add-border-top">&nbsp;</div>
              <div class="prize-white-bg span-8 last add-border-top"><strong>Total</strong></div>
              <div class="prize-white-bg span-5 add-border-top"><strong>$3,000</strong></div>
              <br/>
            </div>
          </div>
          <div class="prize span-24">
            <div class="sharing-color span-1">&nbsp;</div>
            <div class="prize-black-bg span-22 last">How Sharing Ranking Works</div><br>
          </div>
          <p class="extra-padding">
            The sharing prizes are not just for contestants. They are for any individual who wants to get involved. The prizes for sharing are based on how many click-throughs are generated for the contest. These prizes are not video specific. A click-through occurs every time an individual clicks on your link to visit the contest page.
            <a href="" class="action more-details share-rank-toggler">Click for more details</a>
            <div class="share-rank-explain points-details">
              <p>
                When you register for HiretheWorld.com you are given a unique code in your URL. While you are logged in you can use the share buttons for Facebook, Twitter etc to automatically post your unique URL to your profiles in those social media sites. Alternatively, you could copy and paste the URL from your logged in HiretheWorld page. A videographer would simultaneously gain "Sharing Points" as well as "Social Points" for sharing the link and receiving a click-through.
              </p>
              <p>
                To encourage sharing even if one user has a large advantage in total click-throughs, we are holding a random draw. Every click-through counts as one ballot into the draw. Thus, even if you only get one click-through, you have a chance at winning $1,500.
              </p>
            </div>
          </p>
        </div>
      </div>
    </div>
  </div>
</div>
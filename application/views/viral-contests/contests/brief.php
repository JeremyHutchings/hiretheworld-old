<?= $this->load->view('contests/header') ?>
<div class="container prepend-top" id="brief">
  <div id="buttons" class="span-24">
    <? if ( $contest->is('viral') ): ?>
      <a href="#details" class="action read-btn">
        <div class="number">1</div>
        <span>Read Contest Details</span>
      </a>
    <? endif ?>
    <a href="<?= $contest->directorsPackage() ?>" class="action" onClick="javascript: _gaq.push(['_trackPageview', '/downloads/viral-contests/menshealth/directors-package']);">
      <div class="number">2</div>
      <span class="align-left">Download the Director's Package</span>
    </a>
    <? //------- MENS HEALTH SPECIFIC -------?>
    <? if ( $this->auth_user->hasJoined( $contest ) ): ?>
      <? if ( $contest->allowEntries() ): ?>
        <a href="<?= site_url('viral-contests/contests/upload-entry/'.$contest->id) ?>" class="action">
          <div class="number">3</div>
          <span>Upload Your Video</span>
        </a>
      <? endif ?>      
      <? //--- DISABLED FOR MENSHEALTH --------?>
        <? /* if ( $contest->allowPitches() ): ?>
          <a href="<?= site_url('viral-contests/contests/submit-pitch/'.$contest->id) ?>" class="action submit-pitch last"><span class="upload align-left">submit<br/>pitch</span></a>
        <? endif */?>
      <? //-------------- END -----------------?>
    <? else: ?>
      <? if ( $contest->allowJoin() ): ?>
        <a href="<?= site_url('viral-contests/contests/join/'.$contest->id) ?>" class="action">
          <div class="number">3</div>
          <span>Upload Your Video</span>
        </a>
      <? else: ?>
        &nbsp;
      <? endif ?>
    <? endif ?>
  </div>
  <hr/>
  <h2 id="details" class="align-left span-12">Contest Details</h2>
  <a href="#prizes" class="current span-5 read-btn read-prizes">Read Prize Distribution</a>
  <div class="span-24 prepend-top">
    <div class="span-8">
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
              <? foreach($fileObj->htw_files( $contest->contest_type ) as $file): $file = $fileObj->load($file); ?>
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
          <table class="events">
            <tr class="heading"><th>Date</th><th>Event</th></tr>
            <tr><td><?= $contest->date('dl') ?></td><td>Download Period</td></tr>
            <tr><td><?= $contest->date('ul') ?></td><td>Upload &amp; Scoring Period</td></tr>
            <? //------- MENS HEALTH SPECIFIC -------?>
              <tr><td>April 30, 2012</td><td>Final day of submissions</td></tr>
            <? //-------------- END -----------------?>

            <? //--- DISABLED FOR MENSHEALTH --------?>
              <?/* foreach($contest->prizes('early') as $p): ?>
                <tr><td><?= date('F j, Y', strtotime($p->award_date)) ?></td><td>Early Entry Prize</td></tr>
              <? endforeach */
              ?>
            <? //-------------- END -----------------?>

            <tr><td><?= $contest->date('tracking') ?></td><td>Additional Scoring Period</td></tr>
            <tr><td><?= $contest->date('prize') ?></td><td>Prize Period</td></tr>

            <? //--- DISABLED FOR MENSHEALTH --------?>
              <? /*<tr><td><?= $contest->date('end') ?></td><td>End Date</td></tr> */ ?>
            <? //-------------- END -----------------?>

          </table>
        </div>
      </div>
    </div>
  </div>
  <div class="span-24 align-right append-bottom">
    <a href="#top">Back to the top<span class="up"></span></a>
  </div>
    <? if ( $contest->is('viral') ): ?>
    <hr/>
    <h2 id="prizes" class="align-left">Prize Distribution</h2>
    <div class="span-24 prepend-top">
      <div class="small bold">
        The prizes for this contest will be awarded in three ways:
      </div>
      <? if ( $contest->prizeAmount('choice') ): ?>
        <div class="prize prepend-top span-9 append-15 last">
          <div class="choice">&nbsp;</div>
          <div class="black span-4">Client's Choice</div>
          <div class="black span-4 money"><?= money($contest->prizeAmount('choice'), true) ?></div>
        </div>
      <? endif ?>
      <? if ( $contest->prizeAmount('viral') ): ?>
        <div class="prize span-9 append-15 last">
          <div class="viral span-1">&nbsp;</div>
          <div class="black span-4">Virality Ranking</div>
          <div class="black span-4 money"><?= money($contest->prizeAmount('viral'), true) ?></div>
        </div>
      <? endif ?>
      <? if ( $contest->prizeAmount('sharing') ): ?>
        <div class="prize span-9 append-15 last">
          <div class="sharing span-1">&nbsp;</div>
          <div class="black span-4 last">Sharing</div>
          <div class="black span-4 money"><?= money($contest->prizeAmount('sharing'), true) ?></div>
        </div>
      <? endif ?>
      <? if ( $contest->prizeAmount('early') ): ?>
        <div class="prize span-9 append-15 last">
          <div class="early span-1">&nbsp;</div>
          <div class="black span-4 last">Early Entry</div>
          <div class="black span-4 money"><?= money($contest->prizeAmount('early'), true) ?></div>
        </div>
      <? endif ?>
      <div class="prize span-9 append-15 last">
        <div class="total span-1">&nbsp;</div>
        <div class="white span-4 last">Total</div>
        <div class="white span-4 money"><?= money($contest->prizeAmount(), true) ?></div>
      </div>
      <div class="span-24 prepend-top">
        <? if ( $contest->prizeAmount('choice') ): ?>
          <div class="portalBlock span-24">
            <div class="portalHeader">Client's Choice</div>
            <div class="portalContent">
              <div class="small span-23">
                The Client's Choice prizes are broken down as the following:
              </div>
              <div class="prepend-5 span-14 append-4 prepend-top">
                <div class="prize span-14">
                  <div class="choice">&nbsp;</div>
                  <div class="black span-8">Achievement</div>
                  <div class="black span-5">Prize</div>
                </div>
                <? $c=0 ?>
                <? foreach ( $contest->prizes('choice') as $p ): $c++ ?>
                  <div class="prize span-14">
                    <div class="total">&nbsp;</div>
                    <div class="white span-8 last"><?= ordinal($c) ?> Place</div>
                    <div class="white span-5"><?= money( $p->amount, true ) ?></div>
                  </div>
                <? endforeach ?>
                <? foreach($contest->prizes('early') as $p): ?>
                  <div class="prize span-14">
                    <div class="total">&nbsp;</div>
                    <div class="white span-8 last">Early Bird</div>
                    <div class="white span-5"><?= money( $p->amount, true ) ?></div>
                  </div>
                <? endforeach ?>
              </div>
              <div class="prize span-23 prepend-top">
                <div class="choice">&nbsp;</div>
                <div class="black span-22">How Client's Choice Works</div>
              </div>
              <div class="small span-23">
                The Client's Choice Prizes will be chosen based on how the video meets these criterias:
              </div>
              <div class="prepend-5 span-14 append-4 prepend-top">
                <div class="prize span-14">
                  <div class="choice">&nbsp;</div>
                  <div class="black span-8 last">Criteria</div>
                  <div class="black span-5">Importance</div>
                </div>
                <? /* HACK FOR MENSHEALTH */ ?>
                <? if( $contest->id == 1 ): ?>
                  <div class="prize span-14">
                    <div class="total">&nbsp;</div>
                    <div class="white span-8 last">Delivers key messages</div>
                    <div class="white span-5">25%</div>
                  </div>
                  <div class="prize span-14">
                    <div class="total">&nbsp;</div>
                    <div class="white span-8 last">Targets right audience</div>
                    <div class="white span-5">25%</div>
                  </div>
                  <div class="prize span-14">
                    <div class="total">&nbsp;</div>
                    <div class="white span-8 last">Popularity / Virality</div>
                    <div class="white span-5">25%</div>
                  </div>
                  <div class="prize span-14">
                    <div class="total">&nbsp;</div>
                    <div class="white span-8 last">Likelihood to motivate People to take a desired action</div>
                    <div class="white span-5">25%</div>
                  </div>
                <? else: ?>
                <? $c=0 ?>
                <? foreach ( $contest->criterias() as $crit ): $c++ ?>
                  <div class="prize span-14">
                    <div class="total">&nbsp;</div>
                    <div class="white span-8 last"><?= vt_contest::$_CRITERIAS[$crit->criteria_id] ?></div>
                    <div class="white span-5"><?= ordinal($c) ?></div>
                  </div>
                <? endforeach ?>
                <? endif ?>
              </div>
            </div>
          </div>
        <? endif ?>
        <? if ( $contest->prizeAmount('viral') ): ?>
          <div class="portalBlock span-24">
            <div class="portalHeader" id="virality-ranking">Virality Ranking</div>
            <div class="portalContent">
              <div class="small">
                The Virality Ranking prizes are broken down as the following:
              </div>
              <div class="prepend-5 span-14 append-4 prepend-top">
                <div class="prize span-14">
                  <div class="viral">&nbsp;</div>
                  <div class="black span-8">Achievement</div>
                  <div class="black span-5">Prize</div>
                </div>
                <? $c=0 ?>
                <? foreach ( $contest->prizes('viral') as $p ): $c++ ?>
                  <div class="prize span-14">
                    <div class="total">&nbsp;</div>
                    <div class="white span-8 last"><?= ordinal($c) ?> Place</div>
                    <div class="white span-5"><?= money( $p->amount, true ) ?></div>
                  </div>
                <? endforeach ?>
              </div>
              <div class="prize span-23 prepend-top">
                <div class="viral">&nbsp;</div>
                <div class="black span-22">How Virality Ranking Works</div>
              </div>
              <div class="small span-23">
                The Virality Ranking system is designed to reward you for designing a video that goes viral and for the effort you put in to sharing your video as much as possible.
                There are 3 major scoring categories involved in calculating your virality score, with additional bonuses available:
              </div>
              <div class="span-23 prepend-top append-bottom">
                <div class="span-23 append-bottom">
                  <div class="bold">
                    <span class="span-3">View Points</span>
                    <a href="#" class="action multi-click" name="view-points">Click for more details</a>
                  </div>
                  <div class="view-points hidden prepend-top">
                    "View Points" scoring encourages you to direct viewers to watch your video as much as possible.
                    The point system will reward you for views of your video on the HiretheWorld site, Facebook and Youtube.
                    The scoring system will be weighted to encourage views at HiretheWorld.com, but simultaneously promoting your video on all 3 sites gives you the best chance at getting points.
                  </div>
                </div>
                <div class="span-23 append-bottom">
                  <div class="bold">
                    <span class="span-3">Social Points</span>
                    <a href="#" class="action multi-click" name="social-points">Click for more details</a>
                  </div>
                  <div class="social-points hidden prepend-top">
                    "Social Points" are awarded to you when you and your network share your video.
                    After signing up at HiretheWorld.com, you receive a unique HiretheWorld URL.
                    This allows us to track how much sharing of your link is happening on sites like Facebook, LinkedIn, and Twitter.
                    These points are not dependent on how many people click your links to view your video.
                    Simply sharing your link will earn you points, though getting views from your links will obvious yield more points.
                  </div>
                </div>
                <div class="span-23 append-bottom">
                  <div class="bold">
                    <span class="span-3">Feedback Points</span>
                    <a href="#" class="action multi-click" name="feedback-points">Click for more details</a>
                  </div>
                  <div class="feedback-points hidden prepend-top">
                    "Feedback Points" are awarded based on how viewers are rating your video through the HiretheWorld site.
                    A rating of 5 stars will yield substantially more points than a rating of 1 star.
                    Additional points are awarded if the voter has logged in as a user of HiretheWorld, and even more points are awarded if the voter has completed their profile (100% complete in profile status bar).
                    Points will also be awarded for feedback from social news sites like StumbleUpon, Reddit, and Digg, though less than the points available for feedback at HiretheWorld.
                  </div>
                </div>
                <div class="span-23">
                  <div class="bold">
                    <span class="span-3">Bonus Points</span>
                    <a href="#" class="action multi-click" name="bonus-points">Click for more details</a>
                  </div>
                  <div class="bonus-points hidden prepend-top">
                    <div class="bold">
                      Geographic View Bonuses
                    </div>
                    <div class="append-bottom prepend-top">
                      <div class="append-bottom">
                        This bonus will impact total "View Points".
                      </div>
                      <table class="append-bottom">
                        <tr>
                          <th>Country</th>
                          <th>Point Multiplier</th>
                        </tr>
                        <? foreach ( $contest->geoBonuses() as $b ): ?>
                          <tr>
                            <td><?= $b->country ?></td>
                            <td><?= $b->multiplier ?></td>
                          </tr>
                          <? endforeach ?>
                      </table>
                      <div>
                        A view from someone living in a Geographic Bonus Country is worth more points than a view from anywhere else in the world.
                        If a person from a Geographic Bonus Country views your video at HiretheWorld.com, you would earn its multiplier in points whereas a view from somewhere else would earn you only 1.
                      </div>
                    </div>
                    <div class="bold">
                      Ratio Bonuses by Week
                    </div>
                    <table class="prepend-top">
                      <tr>
                        <th>Point Category</th>
                        <? for ( $w = 1; $w <= $contest->numberOfBonusWeeks(); $w++ ): ?>
                          <th>Week <?= $w ?></th>
                        <? endfor ?>
                      </tr>
                      <tr>
                        <td>Most View Pts</td>
                        <? for ( $w = 1; $w <= $contest->numberOfBonusWeeks(); $w++ ): ?>
                          <td><?= $contest->bonusForWeek($w) ?>%</td>
                        <? endfor ?>
                      </tr>
                      <tr>
                        <td>Most Social Pts</td>
                        <? for ( $w = 1; $w <= $contest->numberOfBonusWeeks(); $w++ ): ?>
                          <td><?= $contest->bonusForWeek($w) ?>%</td>
                        <? endfor ?>
                      </tr>
                      <tr>
                        <td>Most Feedback Pts</td>
                        <? for ( $w = 1; $w <= $contest->numberOfBonusWeeks(); $w++ ): ?>
                          <td><?= $contest->bonusForWeek($w) ?>%</td>
                        <? endfor ?>
                      </tr>
                    </table>
                    <div class="append-bottom">
                      Each week the video with the most "View Points," the video with the most "Social Points," and the video with the most "Feedback Points" will earn a bonus for that category of points.
                      The bonus will increase in magnitude with each passing week by <?= number_format( $contest->bonusPerWeek(), 2 )  ?>% until week <?= $contest->numberOfBonusWeeks() ?> where the bonus is 100%.
                    </div>
                    <div>
                      <div class="bold">
                        Example:
                      </div>
                      If Videographer A has the most "View Points" (let's say 100 pts) after week 1, they would start week 2 with <?= 100 + ( 100 * $contest->bonusForWeek(1, true) ) ?> View Points.
                      This bonus would have no effect on Videographer A's social or feedback points, nor their point totals in week 2.
                      These are one-time bonuses which are calculated weekly.
                      They are designed to help somebody who posts an amazing video later on in the contest catch up in terms of Virality Points.
                      The Viral Scoring System is designed to provide a means of measuring Virality and reinforce that this is more than a video contest, it is a viral video contest.
                      <div class="append-bottom prepend-top">
                        If it's all too much, the scoring system can be boiled down quite simply:
                      </div>
                      <h2>Promote your video as much as possible!</h2>
                      <div class="prepend-top">
                        Following this simple tip should put you in good stead to compete for Virality prizes.
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        <? endif ?>
        <? if ( $contest->prizeAmount('sharing') ): ?>
          <div class="portalBlock span-24">
            <div id="sharing-ranking" class="portalHeader">Sharing Ranking</div>
            <div class="portalContent">
              <div class="small">
                The Sharing Ranking prizes are broken down as the following:
              </div>
              <div class="prepend-5 span-14 append-4 prepend-top">
                <div class="prize span-14">
                  <div class="sharing">&nbsp;</div>
                  <div class="black span-8">Achievement</div>
                  <div class="black span-5">Prize</div>
                </div>
                <? $c=0 ?>
                <? foreach ( $contest->prizes('sharing') as $p ): $c++ ?>
                  <div class="prize span-14">
                    <div class="total">&nbsp;</div>
                    <div class="white span-8 last"><?= ordinal($c) ?> Place</div>
                    <div class="white span-5"><?= money( $p->amount, true ) ?></div>
                  </div>
                <? endforeach ?>
              </div>
              <div class="prize span-23 prepend-top">
                <div class="sharing">&nbsp;</div>
                <div class="black span-22">How Sharing Ranking Works</div>
              </div>
              <div class="small span-23">
                The sharing prizes are not just for contestants, they are for any individual who wants to get involved.
                The prizes for sharing are based on how many click-throughs are generated for the contest.
                These prizes are not video specific.
                A click-through occurs every time an individual clicks on your link to visit the contest page.
              </div>
              <div class="span-23 prepend-top append-bottom">
                <div class="bold">
                  <span class="span-3">Sharing Points</span>
                  <a href="#" class="action multi-click sharing-action" name="sharing-points">Click for more details</a>
                </div>
                <div class="sharing-points hidden prepend-top">
                  When you sign up for HiretheWorld.com you are given a unique code in your URL.
                  While you are logged in you can use the share buttons for Facebook, Twitter, etc. to automatically post your unique URL to your profiles in those social media sites.
                  Alternatively, you could copy and paste the URL from your logged in HiretheWorld page.
                  A videographer would simultaneously gain "Sharing Points" as well as "Social Points" for sharing the link and receiving a click-through.
                </div>
              </div>
            </div>
          </div>
        <? endif ?>
      </div>
    </div>
    <div class="span-24 align-right append-bottom">
      <a href="#top">Back to the top<span class="up"></span></a>
    </div>
  <? endif ?>
</div>

<?= $this->load->view('contests/header') ?>
<div class="container prepend-top" id="brief">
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
            <?= $contest->videoLength()->minutes ?>
            minutes and
            <?= $contest->videoLength()->seconds ?>
            seconds in length, not including the time of the closing HiretheWorld graphics.
          </div>
          <div class="bold">Type of video</div>
          <div class="append-bottom">
            <?= $contest->videoType() ?>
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
          <?= $contest->brand_info ?>
        </div>
      </div>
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
  <div class="span-24">
    <div class="span-8">
      <div class="portalBlock">
        <div class="portalHeader">
          Subject
        </div>
        <div class="portalContent">
          <p>
            <strong>
              New Product:
            </strong>
            Bassano Hard Soda
          </p>
          <p>
            <strong>
              Unique Selling Proposition
            </strong>
            <br>
            The first hard soda on the Canadian market
          </p>
          <p>
            <strong>
              Key Benefits
            </strong>
            <br>
            Natural flavor, no artificial colors, natural spring water, premium vodka.
          </p>
          <p>
            <strong>
              Key message of campaign
            </strong>
            <br>
            Bassano is: connection / friendship / sophisticated / maturity / graduation beverage
          </p>
        </div>
      </div>
      <div class="portalBlock">
        <div class="portalHeader">Video Details</div>
        <div class="portalContent">
          <p>
            <strong>Desired length of video</strong><br>
            30 seconds to 1 minutes in length. (Not including the time of the closing HiretheWorld graphics.)
          </p>
          <p>
            <strong>Type of video</strong><br>
            No preference
          </p>
          <p>
            <strong>Resolution quality standard</strong><br>
            No resolution limits - we will accept all types of video submissions. Note: High quality videos have the potential of being broadcast on television.
          </p>
          <p>
            <strong>Video Must Haves</strong><br>
             - Bassano Logo<br/>
             - Facebook link (<a href="http://www.facebook.com/bassanohardsoda">http://www.facebook.com/bassanohardsoda</a>)<br>
             - HiretheWorld Closing Image
          </p>
          <p>
            <strong>Director's Package will include:</strong><br>
             - Creative Brief<br/>
             - Bassano Logos<br/>
             - Bassano Images<br/>
             - Bassano Movie Clips<br/>
             - HiretheWorld Closing Image<br/>
            <? if( $this->auth_user->isProvider() ): ?>
              <a href="https://s3.amazonaws.com/htw/vt-directors-packages/Bassano.rar"><strong>Download Director's Package</strong></a>
            <? endif ?>
          </p>
        </div>
      </div>
    </div>
    <div class="span-16 last">
      <div class="portalBlock">
        <div class="portalHeader">About the Brand</div>
        <div class="portalContent">
          <p>
            <strong>Website:</strong>
            <a href="http://Bassanohardsoda.com">Bassanohardsoda.com</a><br>
            <strong>Facebook group:</strong>
            <a href="http://www.facebook.com/bassanohardsoda">http://www.facebook.com/bassanohardsoda</a><br>
            <strong>Availability:</strong>
            Product is available everywhere in Canada except Quebec
          </p>
          <p>
            <strong>Slogans</strong><br>
            Could use any, all, or none of the following slogans:<br>
            1. "A hard drink with great spirit"<br>
            2. "The spirit of friendship never goes out of style"<br>
            3. "Inspired by Classic Italian Soda"<br>
          </p>
        </div>
      </div>
      <div class="portalBlock">
        <div class="portalHeader">Desired Message</div>
        <div class="portalContent">
          <p>
            <strong>Target Geography</strong><br>
            Primarily Canada and Secondarily the USA
          </p>
          <p>
            <strong>Target Age</strong><br>
            21 - 29
          </p>
          <p>
            <strong>Target Gender</strong><br>
            No Preference
          </p>
          <p>
            <strong>Target Income</strong><br>
            $30,000+
          </p>
          <p>
            <strong>Target Psychographics</strong><br>
            Social media addicts / young professionals / freshly minted university grads / typically single or in a relationship but not married / no kids / utilizing disposable income for fun, self improvement, nicer clothes, etc.<br>
            They work hard / play hard / go to nightclubs / play video games (males) / still into music in a big way / probably living on their own now, maybe for the first time / into events - first in line for cool activities / early adopters / socially extroverted / fun / spontaneous / participate in outdoor activities
          </p>
          <p>
            <strong>Tone and manner</strong><br>
            No Preference - Be creative!
          </p>
          <p>
            <strong>Desired Actions</strong><br>
            We want people to buy the product and to visit our Facebook site (<a href="http://www.facebook.com/bassanohardsoda">http://www.facebook.com/bassanohardsoda</a>).
          </p>
          <p>
            <strong>Desired Reaction</strong><br>
            We want people to think about who they can share this with. Reaction: "I have to show this to X"
          </p>
          <p>
            <strong>Sexual Content</strong><br>
            Nudity is not allowed in any Hiretheworld Video contest. Videos can be edgy but no R rated content.
          </p>
          <p>
            <strong>Language</strong><br>
            Videos can be edgy but no R rated content. Have fun with this but we don't want to offend people.
          </p>
          <p>
            <strong>Alcohol Consumption</strong><br>
            <span class="red-text">Important:</span>
            We cannot show anyone consuming alcohol. They can have the bottle in their hand, have it coming up to their mouth, but in order to go on TV they must not be consuming the alcohol.
          </p>
          <p>
            <strong>Theme</strong><br>
            No preference.
          </p>
        </div>
      </div>
      <div class="portalBlock">
        <div class="portalHeader">HiretheWorld Closing Image</div>
        <div class="portalContent">
          <p>
          Since you're such creative people, we want to give you as much freedom as possible to do your thing. At the end of your video, we need you to place the HiretheWorld closing graphic (included in the Director's Package) for 5 seconds but you can edit around the HiretheWorld logo, promoting your video however you would like but you must not move, resize, edit or distort the HiretheWorld logo in any way. Feel free to play around with the image we provided to encourage:
          </p>
          <p>
           <strong>- Views, Votes on HiretheWorld.com</strong><br>
           - Facebook shares, likes and views<br/>
           - Youtube Views and share<br/>
           - Twitter shares and retweets<br/>
           - Shares on other networking sites<br/>
           - Email sharing<br/>
           - Feedback on Stumbleupon, Reddit, Digg
          </p>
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
            <td>May 16, 2011</td>
            <td>Director's Package Preview Ready for Distribution</td>
          </tr>
          <tr>
            <td>June 13, 2011</td>
            <td>Start Accepting Entries</td>
          </tr>
          <tr>
            <td>July 23, 2011</td>
            <td>Cut-Off for 1st Early Entry Prize (11:59 pm)</td>
          </tr>
          <tr>
            <td>August 30, 2011</td>
            <td>Cut-Off for 2nd Early Entry Prize (11:59 pm)</td>
          </tr>
          <tr>
            <td>September 30, 2011</td>
            <td>Contest Close (No further entries after this point) (11:59 pm)</td>
          </tr>
          <tr>
            <td>October 21, 2011</td>
            <td>Analytics Close</td>
          </tr>
          <tr>
            <td>October 30, 2011</td>
            <td>Final Prizes distributed</td>
          </tr>
        </table>
        </div>
      </div>
    </div>
  </div>
  <div class="back-to-top span-4 prepend-20"><a href="#">Back to the top<span class="css-arrow"></span></a></div>
  <hr/>
  <div id="how-bottles" class="portion-title">How to Get Bassano Bottles for your Videos</div>
  <div class="span-24 last">
    <p>
      For residents of Canada (excluding Quebec) the easiest way to find Bassano brand bottles for your video is to check your local liquor distributor. For videographers in locations where Bassano is not available for purchase, we can secure you a package of (empty) Bassano bottles for a $10 deposit, refundable upon submitting an acceptable video (ie. approved by Bassano). Please follow these steps to receive your bottles in the mail:
    </p>
    <p>
      1. Go to <a href="http://www.paypal.com">www.Paypal.com</a> and login, or sign up if you do not have a Paypal account<br/>
      2. Click "Send Money" from the top bar<br/>
      3. Enter the following information:<br>
      <span class="prepend-1">
        To: paypal@designtourney.com<br/>
      </span>
      <span class="prepend-1">
        Amount: $10<br/>
      </span>
      <span class="prepend-1">
        Currency: USD - American Dollars<br/>
      </span>
      <span class="prepend-1">
        This is a purchase of: Goods<br/>
      </span>
      4. Ensure your shipping address is correct and is listed on this page. If it is not, please enter it. This will be used to send you the bottles.<br>
      5. Enter under the subject: Bassano Bottles<br/>
      6. Enter under the message:<br>
      <span class="prepend-1">
        a. Your <strong>HiretheWorld user name.</strong> We need this to identify who gets their deposit back upon uploading videos.<br>
      </span>
      <span class="prepend-1">
        b. Any feedback you have for HiretheWorld. We are listening.<br>
      </span>
      7. Click "Send Money"
    </p>
    <p>
      We will be notified of your payment and will pass along your information to Bassano. When your video is submitted and approved we will refund your deposit.
    </p>
  </div>
  <div class="back-to-top span-4 prepend-20"><a href="#">Back to the top<span class="css-arrow"></span></a></div>
  <hr>
  <div id="prize-distro" class="portion-title">Prize Distribution</div>
  <div class="span-24 last">
    <p>
      The prizes for this contest will be awarded in three ways:
    </p>
    <div class="prize-label">
      <div class="client-color span-1">&nbsp;</div>
      <div class="prize-black-bg span-4 last">Client's Choice</div>
      <div class="prize-black-bg span-4 money">$36,000</div>
      <br/>
    </div>
    <div class="prize-label">
      <div class="viral-color span-1">&nbsp;</div>
      <div class="prize-black-bg span-4 last">Virality Ranking</div>
      <div class="prize-black-bg span-4 money">$11,000</div>
      <br/>
    </div>
    <div class="prize-label">
      <div class="sharing-color span-1">&nbsp;</div>
      <div class="prize-black-bg span-4 last">Sharing</div>
      <div class="prize-black-bg span-4 money">$3,000</div>
      <br/>
    </div>
    <div class="prize-label">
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
            <div class="prize-label">
              <div class="client-color span-1">&nbsp;</div>
              <div class="prize-black-bg span-8 last">Achievement</div>
              <div class="prize-black-bg span-5">Prize</div>
              <br/>
            </div>
            <div class="prize-label">
              <div class="total-color span-1">&nbsp;</div>
              <div class="prize-white-bg span-8 last">1st Place</div>
              <div class="prize-white-bg span-5">$20,000</div>
              <br/>
            </div>
            <div class="prize-label">
              <div class="total-color span-1">&nbsp;</div>
              <div class="prize-white-bg span-8 last">2nd Place</div>
              <div class="prize-white-bg span-5">$5,000</div>
              <br/>
            </div>
            <div class="prize-label">
              <div class="total-color span-1">&nbsp;</div>
              <div class="prize-white-bg span-8 last">3rd Place</div>
              <div class="prize-white-bg span-5">$2,500</div>
              <br/>
            </div>
            <div class="prize-label">
              <div class="total-color span-1">&nbsp;</div>
              <div class="prize-white-bg span-8 last">4th-10th Place</div>
              <div class="prize-white-bg span-5">$500 ($3,500 Total)</div>
              <br/>
            </div>
            <div class="prize-label">
              <div class="total-color span-1">&nbsp;</div>
              <div class="prize-white-bg span-8 last">Early Entry Prize (July 24, 2011)</div>
              <div class="prize-white-bg span-5">$2,500</div>
              <br/>
            </div>
            <div class="prize-label">
              <div class="total-color span-1">&nbsp;</div>
              <div class="prize-white-bg span-8 last">Early Entry Prize (August 31, 2011)</div>
              <div class="prize-white-bg span-5">$2,500</div>
              <br/>
            </div>
            <div class="prize-label">
              <div class="total-color span-1 add-border-top">&nbsp;</div>
              <div class="prize-white-bg span-8 last add-border-top"><strong>Total</strong></div>
              <div class="prize-white-bg span-5 add-border-top"><strong>$36,000</strong></div>
              <br/>
            </div>
          </div>
          <div class="prize-label span-24">
            <div class="client-color span-1">&nbsp;</div>
            <div class="prize-black-bg span-22 last">How Client's Choice Works</div><br>
          </div>
          <p class="extra-padding">
            The Client's Choice Prizes will be chosen based on how the video meets this criteria:
          </p>
          <div class="prepend-5 last prepend-top">
            <div class="prize-label">
              <div class="client-color span-1">&nbsp;</div>
              <div class="prize-black-bg span-8 last">Achievement</div>
              <div class="prize-black-bg span-5">Prize</div>
              <br/>
            </div>
            <div class="prize-label">
              <div class="total-color span-1">&nbsp;</div>
              <div class="prize-white-bg span-8 last">Meets Creative Brief</div>
              <div class="prize-white-bg span-5">20%</div>
              <br/>
            </div>
            <div class="prize-label">
              <div class="total-color span-1">&nbsp;</div>
              <div class="prize-white-bg span-8 last">Maintains Brand Standards</div>
              <div class="prize-white-bg span-5">15%</div>
              <br/>
            </div>
            <div class="prize-label">
              <div class="total-color span-1">&nbsp;</div>
              <div class="prize-white-bg span-8 last">Overall Appeal</div>
              <div class="prize-white-bg span-5">20%</div>
              <br/>
            </div>
            <div class="prize-label">
              <div class="total-color span-1">&nbsp;</div>
              <div class="prize-white-bg span-8 last">Popularity/Virality</div>
              <div class="prize-white-bg span-5">25%</div>
              <br/>
            </div>
            <div class="prize-label">
              <div class="total-color span-1">&nbsp;</div>
              <div class="prize-white-bg span-8 last">Likelihood of Motivating People to take a Desired Action</div>
              <div class="prize-white-bg span-5">20%</div>
              <br/>
              <br/>
            </div>
            <div class="prize-label">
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
            <div class="prize-label">
              <div class="viral-color span-1">&nbsp;</div>
              <div class="prize-black-bg span-8 last">Achievement</div>
              <div class="prize-black-bg span-5">Prize</div>
              <br/>
            </div>
            <div class="prize-label">
              <div class="total-color span-1">&nbsp;</div>
              <div class="prize-white-bg span-8 last">1st in Virality Points</div>
              <div class="prize-white-bg span-5">$5,000</div>
              <br/>
            </div>
            <div class="prize-label">
              <div class="total-color span-1">&nbsp;</div>
              <div class="prize-white-bg span-8 last">2nd  in Virality Points</div>
              <div class="prize-white-bg span-5">$2,500</div>
              <br/>
            </div>
            <div class="prize-label">
              <div class="total-color span-1">&nbsp;</div>
              <div class="prize-white-bg span-8 last">3rd  in Virality Points</div>
              <div class="prize-white-bg span-5">$1,000</div>
              <br/>
            </div>
            <div class="prize-label">
              <div class="total-color span-1">&nbsp;</div>
              <div class="prize-white-bg span-8 last">Most Canadian Views</div>
              <div class="prize-white-bg span-5">$2,500</div>
              <br/>
            </div>
            <div class="prize-label">
              <div class="total-color span-1 add-border-top">&nbsp;</div>
              <div class="prize-white-bg span-8 last add-border-top"><strong>Total</strong></div>
              <div class="prize-white-bg span-5 add-border-top"><strong>$11,000</strong></div>
              <br/>
            </div>
          </div>
          <div class="prize-label span-24">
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
            <div class="prize-label">
              <div class="sharing-color span-1">&nbsp;</div>
              <div class="prize-black-bg span-8 last">Achievement</div>
              <div class="prize-black-bg span-5">Prize</div>
              <br/>
            </div>
            <div class="prize-label">
              <div class="total-color span-1">&nbsp;</div>
              <div class="prize-white-bg span-8 last">Most Click-Throughs</div>
              <div class="prize-white-bg span-5">$1,500</div>
              <br/>
            </div>
            <div class="prize-label">
              <div class="total-color span-1">&nbsp;</div>
              <div class="prize-white-bg span-8 last">Random Draw</div>
              <div class="prize-white-bg span-5">$1,500</div>
              <br/>
            </div>
            <div class="prize-label">
              <div class="total-color span-1 add-border-top">&nbsp;</div>
              <div class="prize-white-bg span-8 last add-border-top"><strong>Total</strong></div>
              <div class="prize-white-bg span-5 add-border-top"><strong>$3,000</strong></div>
              <br/>
            </div>
          </div>
          <div class="prize-label span-24">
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
  <div class="back-to-top span-4 prepend-20 prepend-top">
    <a href="#">Back to the top<span class="css-arrow"></span></a>
  </div>
</div>

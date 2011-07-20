<div id="header-yellow">
  <div class="container">
    <h1><?= $contest->name ?></h1>
  </div>
</div>
<div id="brief" class="container prepend-top">
  <img src="<?= site_url('application/images/brief-progressbar-step2.png'); ?>" />
  <div class="preview-notice prepend-top span-24">
    <p class="span-16 prepend-half">
      Below is a preview of how your contest brief will look like to videographers.
    </p>
    <div class="span-7 align-right">
      <a href="#" class="action large edit">Edit</a>
      <a href="#" class="action large confirm last">Confirm and pay</a>
    </div>
  </div>
  <div class="contest-header span-24 prepend-top">
    <div class="span-5">
      <? if ($contest->logo): ?>
        <img src="<?= $contest->logo() ?>" class="contest-logo" />
      <? else: ?>
        &nbsp;
      <? endif; ?>
    </div>
    <div class="span-13">
      <p class="span-13 last append-bottom prepend-quarter">
        <?= $contest->description ?>
      </p>
      <div class="span-5 prepend-quarter">
        Prizes:
        <div class="giant">
          <?= money($contest->prizeAmount()) ?>
        </div>
      </div>
      <div class="span-3 last">
        Entries:
        <div class="giant">
          <?= $contest->count('entries') ?>
        </div>
      </div>
      <div class="span-5 last">
        Ends in:
        <div class="giant">
          <?= $contest->timeLeft()->days ?> days
          <?= $contest->timeLeft()->hours ?> hours
        </div>
      </div>
    </div>
    <div class="span-6 align-right last">
      <a href="#" class="action upload-entry"><span class="upload">upload<br />video</span></a>
      <a href="#" class="action submit-pitch last"><span class="upload">submit<br />pitch</span></a>
    </div>
  </div>
	<div class="span-24 prepend-top">
		<div class="span-8">
      <a href="#" class="action last package">download the director's package</a>
			<div class="portalBlock prepend-top">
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
						 - Creative Brief<br />
						 - Bassano Logos<br />
						 - Bassano Images<br />
						 - Bassano Movie Clips<br />
						 - HiretheWorld Closing Image<br />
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
</div>

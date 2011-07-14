<div id="contest-header">
	<div id="header-yellow">
		<div class="container">
			<h1>
				<?= $contest->_html->name ?>
			</h1>
			<div class="span-12" id="sub-tabs">
				<ul>
					<li <?= ( $page == 'entries' ) ? 'class="current"' : '' ?>>
						<a href="<?= HTW.'viral-contests/contests/entries/'.$contest->id ?>">
							Entries
						</a>
					</li>
					<li <?= ( $page == 'brief' ) ? 'class="current"' : '' ?>>
						<a href="<?= HTW.'viral-contests/contests/brief/'.$contest->id ?>">
							Brief
						</a>
					</li>
					<? if ( $this->auth_user->hasJoined($contest) ): ?>
						<li <?= ( $page == 'my-pitches' ) ? 'class="current"' : '' ?>>
							<a href="<?= HTW.'viral-contests/contests/my-pitches/'.$contest->id ?>">
								My Entries
							</a>
						</li>
					<? endif; ?>
					<? if ( $this->auth_user->owns($contest) ): ?>
						<li <?= ( $page == 'approve-videos' or $page == 'approve-pitches' or $page == 'client-analytics' ) ? 'class="current"' : '' ?>>
							<a href="<?= HTW.'viral-contests/contests/approve-videos/'.$contest->id ?>">
								Admin
							</a>
						</li>
					<? endif; ?>
				</ul>
			</div>
			<div class="span-12 social-links right last">
				Share this contest:
				<? if ( !$this->auth_user->loggedIn() ): $class='hidden' ?>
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
				<? else: $class='' ?>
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
	<? if( $page != 'approve-videos' and $page != 'approve-pitches' and $page != 'my-pitches' and	$page != 'client-analytics'): ?>
		<div class="container prepend-top">
			<div class="span-24 last days-indicator">
				<div style="width: <?= $contest->periodWidth('prep_period'); ?>;" class="span-1 timeline-title prep-period last period-title-toggler">
					<div class="period-popup">
						Preparation Period
						<p>
							Videographers can prepare their video entries at this time.
						</p>
					</div>
					<span class="push-right">
						<?= $contest->period('prep_period'); ?>
					</span>
				</div>
				<div style="width: <?= $contest->periodWidth('upload_period'); ?>;" class="span-1 timeline-title upload-period last period-title-toggler">
					<div class="period-popup">
						Upload Period
						<p>
							Videographers can upload their videos. Approved submissions begin collecting virality points.
						</p>
					</div>
					<span class="push-right">
						<?= $contest->period('upload_period'); ?>
					</span>
				</div>
				<div style="width:<?= $contest->periodWidth('tracking_period'); ?>;" class="span-1 timeline-title track-period last period-title-toggler">
					<div class="period-popup">
						Tracking Period
						<p>
							Analytics are tracked but no new entries are accepted.
						</p>
					</div>
					<span class="push-right">
						<?= $contest->period('tracking_period'); ?>
					</span>
				</div>
				<div style="width:<?= $contest->periodWidth('prize_period'); ?>;" class="span-1 timeline-title prize-period last period-title-toggler">
					<div class="period-popup">
						Prize Distribution Period
						<p>
							Prizes are awarded and distributed.
						</p>
					</div>
					<span class="push-right">
						<?= $contest->period('prize_period'); ?>
					</span>
				</div>
			</div>
			<div class="span-24 last timebar-holder">
				<div class="timebar last" style="width:<?= $contest->progressBar()->progress ?>"></div>
				<div style="width: <?= 950-$contest->progressBar()->progress ?>px; height:3px;"></div>
				<? foreach($contest->prizes() as $prize): ?>
					<div class="contest-event" style="margin-left: <?= $prize->width-2.5 ?>px;">
						<div class="contest-event-popup">
							<p>
								<?= _htmltransform($prize->name); ?>
							</p>
							<p>
								Prize: <?= money($prize->amount, true); ?>
							</p>
							<p>
								<?= $prize->date; ?>
							</p>
						</div>
					</div>
				<? endforeach; ?>
			</div>
			<div class="span-24 last dates-indicator append-bottom">
				<div style="width:<?= $contest->periodWidth('prep_period'); ?>;" class="span-1 prep-period last">
					<span class="push-right">
						<?= $contest->periodStart('prep_period') ?>
					</span>
				</div>
				<div style="width:<?= $contest->periodWidth('upload_period'); ?>;" class="span-1 upload-period last">
					<span class="push-right">
						<?= $contest->periodStart('upload_period') ?>
					</span>
				</div>
				<div style="width:<?= $contest->periodWidth('tracking_period'); ?>;" class="span-1 track-period last">
					<span class="push-right">
						<?= $contest->periodStart('tracking_period') ?>
					</span>
				</div>
				<div style="width:<?= $contest->periodWidth('prize_period'); ?>;" class="span-1 prize-period last">
					<span class="push-right">
						<?= $contest->periodStart('prize_period') ?>
					</span>
				</div>
			</div>
			<div class="span-5 prepend-top">
				<img src="<?= $contest->logo() ?>" alt="Logo for <?= $contest->_html->name ?>" />
			</div>
			<div class="span-14 public-description last prepend-top">
				<p>
					<?= $contest->_html->public_description ?>
				</p>
				<p>
					<strong>
						Total Award Value:
					</strong>
					<p>
						<span class="large-text">
							<?= money( $contest->prizeAmount(),true ) ?>
						</span>
					</p>
				</p>
			</div>
			<div class="span-5 contest-links last right prepend-top">
				<? if ( !$this->auth_user->owns($contest) ): ?>
					<? if ( !$this->auth_user->hasJoined($contest) ): // hasn't joined ?>
						<? if ( $this->auth_user->isClient() and $this->auth_user->hasRole(htw_user::$_USER_TYPES['Provider']) ): // in employer view with activated freelancer view ?>
							<a href="<?= HTW.'users/setType/Provider/' ?>" class="action download">
								Switch to Contractor view to join this contest
							</a>
						<? elseif ( $this->auth_user->isClient() ): // in employer view without a freelancer view ?>
							<a href="<?= HTW.'profile/'.$this->auth_user->_html->user_name.'/' ?>" class="action download">
								Activate your Contractor account to join this contest
							</a>
						<? elseif ( !$this->auth_user->loggedIn() ): // not logged in ?>
						<? else: // in the right view to join ?>
							<a href="#" class="action download large" id="join-contest">
								Join this Contest
							</a>
						<? endif; ?>
						<a href="https://s3.amazonaws.com/htw/vt-directors-packages/Bassano.rar" class="action last download">
							download director's package
						</a>
					<? else: // has joined ?>
						<a href="https://s3.amazonaws.com/htw/vt-directors-packages/Bassano.rar" class="action last download">
							download director's package
						</a>
						<? if ( $this->auth_user->isClient() and $this->auth_user->hasRole(htw_user::$_USER_TYPES['Provider']) ): // in employer view with activated freelancer view ?>
							<a href="<?= HTW.'users/setType/Provider/' ?>" class="action download">
								Switch to Contractor view to submit to this contest
							</a>
						<? elseif ( $this->auth_user->isClient() ): // in employer view without a freelancer view ?>
							<a href="<?= HTW.'profile/'.$this->auth_user->_html->user_name.'/' ?>" class="action download">
								Activate your Contractor account to submit to this contest
							</a>
						<? else: // in the right view to submit ?>
							<a href="<?= HTW.'viral-contests/contests/submit-pitch/'.$contest->id ?>" class="action left last">
								submit pitch
							</a>
							<a href="<?= HTW.'viral-contests/contests/upload-entry/'.$contest->id ?>" class="action right last">
								upload video
							</a>
						<? endif; ?>
					<? endif; ?>
				<? endif; ?>
			</div>
		</div>
		<div class="hidden" id="not-logged-in">
			<p>
				<strong>
					Register to win!
				</strong>
			</p>
			<p>
				You can win up to $3000 if you share this contest as a HireTheWorld member.
			</p>
		</div>
	<? endif ?>
	<div id="legal-content" class="hidden"></div>
	<input type="hidden" id="contest-id" value="<?= $contest->id ?>" />
	<input type="hidden" id="share-url" value="<?= shorten(HTW.'viral-contests/contests/entries/'.$contest->id.'/?code='.$this->auth_user->id) ?>" />
</div>

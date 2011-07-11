<? $this->load->view('contests/header') ?>
<?= form_hidden('contest-start-date',date('F j, Y',strtotime($contest->start_date))) ?>
<?= form_hidden('contest-end-date',date('F j, Y',strtotime($contest->end_date))) ?>
<?= form_hidden('analytics-url',HTW.'viral-contests/entries/analytics') ?>
<div class="container prepend-top" id="my-pitches">
	<h1>
		My Entries
	</h1>
	<? if ( count($entries)>0 or count($pitches)>0): ?>
	<? foreach ($entries as $entry): $entry = $entryObject->load($entry) ?>
			<div class="entry span-24 last portalBlock">
				<div class="portalHeader prepend-1">
					<?= $entry->_html->title; ?>
					<span class="submit_time append-1">
						<strong>Submitted: </strong>
						<?= form_hidden('entry-submit-date',date("F j, Y", strtotime($entry->date))) ?>
						<?= date("F j, Y h:i:sa", strtotime($entry->date)); ?>
					</span>
				</div>
				<div class="portalBlurp">
					<div class="span-2 last status-image">
						<img src="/application/images/entry-<?= $entry->status()->_html->name ?>.png" />
					</div>
					<div class="span-21 last reason">
						<?= $entry->status()->_html->message ?>
						<? if ( $entry->is('rejected') ): ?>
							<?= $entry->response()->_html->body ?>
						<? endif; ?>
						<br />
						<? if ( !$entry->is('withdrawn') and !empty($entry->reason) ): ?>
							<strong>Reason: </strong>
							<?= $entry->reason ?>
						<? endif; ?>
					</div>
				</div>
				<div class="portalContent">
					<div class="video-entry span-12 video_thumbnail append-bottom">
						<iframe width="470" height="297" src="https://www.youtube.com/embed/<?= $entry->_html->identifier ?>" frameborder="0" class="append-bottom" allowfullscreen></iframe>
					</div>
					<div class="span-11 grey video_description last">
						<div class="span-5">
							<strong>
								Viral Rank: <?= $entry->viralRank(); ?>
							</strong>
							<br />
							<span class="rating">
								Client Rating:
								<img class="" src="/application/images/stars/stars-<?= $entry->rating ?>.png" />
							</span>
						</div>
						<div class="span-3 video_info">
							<strong>
								Views:
							</strong>
							<?= $entry->numberOfViews(); ?>
							<br />
							<strong>
								Comments:
							</strong>
							<?= $entry->numberOfComments(); ?>
							<br />
							<strong>
								Votes:
							</strong>
							<?= $entry->numberOfVotes(); ?>
							<br />
						</div>
						<div class="span-3 last">
						<? if ($entry->is('approved')): ?>
							<a href="<?= HTW.'viral-contests/contests/entries/'.$entry->contest_id.'#'.$entry->_html->identifier; ?>" class="action">
								View Contest
							</a>
						<? endif; ?>
						</div>
					</div>
					<div class="span-11 prepend-top">
						<strong>Description: </strong>
						<p>
							<?= $entry->_html->description ?>
						</p>
						<strong>Tags: </strong>
						<?= commaDelimit( $entry->tags(),'name' ) ?>
					</div>
					<? if ( $entry->is('approved') and time_compare( date(), '>', strtotime( $entry->date.' +1 day' ) ) ): ?>
						<div class="span-23 last analytics append-bottom">
							<?= form_hidden('entry_id',$entry->id) ?>
							<div class="total-pts-section section">
								<?= form_hidden('point-type','total') ?>
								<div class="analytics-title span-14">
									Total Points: <?= $entry->points('total',date('Y-m-d', strtotime($entry->date)),date('Y-m-d')) ?>
									<a class="action analytics-toggler total-pts" href="#">
										Toggle Analytics
									</a>
								</div>
								<div class="span-9 last align-right datepickers hidden">
									<input type="text" class="datepicker" name="total_points_start" value="<?= date('F j, Y', strtotime($entry->date)) ?>"/>
									to
									<input type="text" class="datepicker" name="total_points_end" value="<?= date('F j, Y') ?>"/>
								</div>
								<div class="span-23 last chart-area append-bottom hidden"></div>
							</div>
							<div class="viewership-pts-section section">
								<?= form_hidden('point-type','view') ?>
								<div class="analytics-title span-14">
									Viewership Points: <?= $entry->points('view',date('Y-m-d', strtotime($entry->date)),date('Y-m-d')) ?>
									<a class="action analytics-toggler viewership-pts" href="#">
										Toggle Analytics
									</a>
								</div>
								<div class="span-9 last align-right datepickers hidden">
									<input type="text" class="datepicker" name="total_points_start" value="<?= date('F j, Y', strtotime($entry->date)) ?>"/>
									to
									<input type="text" class="datepicker" name="total_points_end" value="<?= date('F j, Y') ?>"/>
								</div>
								<div class="span-22 last specific-stats hidden">
									<?= form_dropdown('sources',$view_sources) ?>
								</div>
								<div class="span-23 last chart-area append-bottom hidden"></div>
							</div>
							<div class="social-pts-section section">
								<?= form_hidden('point-type','social') ?>
								<div class="analytics-title span-14">
									Social Points: <?= $entry->points('social',date('Y-m-d', strtotime($entry->date)),date('Y-m-d')) ?>
									<a class="action analytics-toggler viewership-pts" href="#">Toggle Analytics</a>
								</div>
								<div class="span-9 last align-right datepickers hidden">
									<input type="text" class="datepicker" name="total_points_start" value="<?= date('F j, Y', strtotime($entry->date)) ?>"/>
									to
									<input type="text" class="datepicker" name="total_points_end" value="<?= date('F j, Y') ?>"/>
								</div>
								<div class="span-22 last specific-stats hidden">
									<?= form_dropdown('sources',$social_sources) ?>
								</div>
								<div class="span-23 last chart-area append-bottom hidden"></div>
							</div>
							<div class="feedback-pts-section section">
								<?= form_hidden('point-type','feedback') ?>
								<div class="analytics-title span-14">
									Feedback Points: <?= $entry->points('feedback',date('Y-m-d', strtotime($entry->date)),date('Y-m-d')) ?>
									<a class="action analytics-toggler viewership-pts" href="#">
										Toggle Analytics
									</a>
								</div>
								<div class="span-9 last align-right datepickers hidden">
									<input type="text" class="datepicker" name="total_points_start" value="<?= date('F j, Y', strtotime($entry->date)) ?>"/>
									to
									<input type="text" class="datepicker" name="total_points_end" value="<?= date('F j, Y') ?>"/>
								</div>
								<div class="span-22 last specific-stats hidden">
									<?= form_dropdown('sources',$feedback_sources) ?>
								</div>
								<div class="span-23 last chart-area append-bottom hidden"></div>
							</div>
							<div class="bonus-pts-section section">
								<?= form_hidden('point-type','client_bonus') ?>
								<div class="analytics-title span-14">
									Client Bonus Points: <?= $entry->points('client_bonus',date('Y-m-d', strtotime($entry->date)),date('Y-m-d')) ?>
									<a class="action analytics-toggler viewership-pts" href="#">
										Toggle Analytics
									</a>
								</div>
								<div class="span-9 last align-right datepickers hidden">
									<input type="text" class="datepicker" name="total_points_start" value="<?= date('F j, Y', strtotime($entry->date)) ?>"/>
									to
									<input type="text" class="datepicker" name="total_points_end" value="<?= date('F j, Y') ?>"/>
								</div>
								<div class="span-23 last chart-area append-bottom hidden"></div>
							</div>
						</div>
					<? endif; ?>
					<? if (!$entry->is('withdrawn')): ?>
						<div class="span-23 listFilter last">
							<a href="#" class="current withdraw_button append-bottom">
									Withdraw Entry
							</a>
						</div>
						<div class="span-24 listFilter last withdraw_panel hidden">
							<form class="withdraw-entry" method="post" action="<?= HTW.'viral-contests/contests/withdrawEntry' ?>">
								<div class="portalHeaderEdit">
									<div class="prepend-1 span-4">
										Withdraw Entry
									</div>
									<div class="prepend-12 span-3">
										<a href="#" class="current yes">Yes</a>
									</div>
									<div class="span-3 last">
										<a href="#" class="action large no left">No</a>
									</div>
								</div>
								<p class="prepend-1 prepend-top">
									Are you sure you want to withdraw your video entry? This action cannot be undone.
								</p>
								<div class="listFilter span-24 last">
									<div class="prepend-17 span-3">
										<a href="#" class="current yes append-bottom">Yes</a>
									</div>
									<div class="span-3 last">
										<a href="#" class="action large no append-bottom">No</a>
									</div>
								</div>
								<?= form_hidden('id', $entry->id) ?>
								<?= form_hidden('url', 'http://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']) ?>
							</form>
						</div>
					<? endif; ?>
				</div>
			</div>
		<? endforeach ?>
		<? $counter=0; ?>
		<? foreach ($pitches as $pitch): $pitch = $pitchObject->load($pitch) ?>
			<div class="entry span-24 portalBlock last">
				<div class="portalHeader">
					<?= ++$counter; ?>. <?= $pitch->_html->title; ?>
				</div>
				<div class="portalBlurp">
					<div class="span-2 last status-image">
						<img src="/application/images/pitch-<?= $pitch->statusName($pitch->status) ?>.png"/>
					</div>
					<div class="span-21 last reason">
						<? if ($pitch->statusName($pitch->status) == 'queued' || $pitch->statusName($pitch->status) == 'withdrawn'): ?>
							<?= $pitch->statusMessage($pitch->status) ?>
						<? elseif ($pitch->statusName($pitch->status) == 'processed'): ?>
							<?= $pitch->responseMessage($pitch->response_id); ?>
						<? endif; ?>
						<br />
						<? if ( !empty($pitch->reason) ): ?>
							<strong>Reason: </strong>
							<?= $pitch->_html->reason ?>
						<? endif ?>
					</div>
				</div>
				<div class="portalContent">
					<div class="span-16 pitch_left">
						<strong>Posted by: </strong>
              <a href="<?= HTW.'freelancer-profile/'.$pitch->user()->_html->user_name ?>" title="view profile">
							  <?= $pitch->user()->_html->user_name ?>
              </a>
						<strong class="prepend-2">Submitted on: </strong>
						<?= date("F j, Y ", strtotime($pitch->submit_date)); ?>
						<div class="prepend-top">
							<strong>Description: </strong>
						</div>
						<div class="description-body append-bottom">
							<?= $pitch->_html->description ?>
						</div>
					</div>
					<div class="span-7 last pitch_right">
						<div>
							<strong>File attached:</strong>
							<br />
							<a href="<?= $pitch->file() ?>"><?= $pitch->file; ?></a>
						</div>
						<div class="prepend-top">
							<strong>Additional URLs:</strong>
							<br />
							<?= auto_link( nl2br($pitch->_html->additional_info) ); ?>
						</div>
					</div>
					<? if ($pitch->statusName($pitch->status) == 'queued'): ?>
						<div class="span-23 listFilter last">
							<a href="#" class="current withdraw_button append-bottom">
									Withdraw Pitch
							</a>
						</div>
						<div class="span-24 listFilter last withdraw_panel hidden">
							<form class="withdraw-entry" method="post" action="<?= HTW.'viral-contests/contests/withdrawPitch' ?>">
								<div class="portalHeaderEdit">
									<div class="prepend-1 span-4">
										Withdraw Pitch
									</div>
									<div class="prepend-12 span-3">
										<a href="#" class="current yes">
											Yes
										</a>
									</div>
									<div class="span-3 last">
										<a href="#" class="action large no left">
											No
										</a>
									</div>
								</div>
								<p class="prepend-1 prepend-top">
									Are you sure you want to withdraw your pitch? This action cannot be undone.
								</p>
								<div class="listFilter span-24 last">
									<div class="prepend-17 span-3">
										<a href="#" class="current yes append-bottom">
											Yes
										</a>
									</div>
									<div class="span-3 last">
										<a href="#" class="action large no append-bottom">
											No
										</a>
									</div>
								</div>
								<?= form_hidden('id', $pitch->id) ?>
								<?= form_hidden('url', 'http://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']) ?>
							</form>
						</div>
					<? endif; ?>
				</div>
			</div>
		<? endforeach; ?>
	<? else: ?>
		<p class="span-24 append-bottom prepend-top">
			You have not submited any entries or pitches.
		</p>
	<? endif; ?>
</div>

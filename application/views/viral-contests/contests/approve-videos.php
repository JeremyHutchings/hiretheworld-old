<? $this->load->view('contests/header') ?>
<div class="container prepend-top" id="approve-videos">
  <? $this->load->view('contests/admin-header') ?>
	<div class="span-24 prepend-top last">
		<div class="span-7 prepend-top">
			<h1>
				Queued Video Entries
			</h1>
		</div>
		<div class="last span-17">
			<a href="#" class="action large right col last">
				Collapse All
			</a>
			<a href="#" class="action large right exp">
				Expand All
			</a>
		</div>
	</div>
	<div class="span-24">
		<p class="blurp">
			Video entries are not published to the public until they have been approved by you. Once they are approved, viral analytics will start accumulating
		</p>
  </div>
	<div class="span-24 meat">
    <? if ($contest->numberOfVideos() == 0): ?>
      <span>
				There are currently no entries in your queue.
			</span>
    <? else: $count = 1 ?>
      <? foreach($entries as $entry): $entry = $entryObject->load($entry) ?>
        <div class="span-8 portalBlock video_frame">
          <div class="prepend-1 portalHeader">
            <?= $count++; ?>. <?= $entry->_html->title; ?>
          </div>
          <div class="portalContent">
            <div class="span-7 video_left">
              <div class="video-entry append-bottom">
                <img src="<?= $entry->thumbnail(); ?>" class="preview" />
                <img src="<?= site_url('application/images/play.png') ?>" class="play-icon" />
                <div class="hidden">
                  <iframe width="470" height="297" src="https://www.youtube.com/embed/<?= $entry->identifier ?>" frameborder="0" allowfullscreen></iframe>
                </div>
								<strong>
									Submitted on:
								</strong>
								<?= date("F j, Y ", strtotime($entry->date)); ?>
								<br />
								<strong>
									Submitted by:
								</strong>
								<a href="<?= HTW.'freelancer-profile/'.$entry->user()->_html->user_name ?>" title="view profile">
									<?= $entry->user()->_html->user_name ?>
								</a>
              </div>
            </div>
            <div class="span-7 last hidden video_right">
              <strong>
								Description:
							</strong>
              <div class="description">
                <?= nl2br($entry->_html->description) ?>
              </div>
            </div>
            <div class="listFilter">
              <div class="span-3 prepend-top append-bottom hidden approve-link">
                <a href="#" class="action approve_button">
									Approve
								</a>
              </div>
              <div class="span-3 prepend-top append-bottom hidden approve-link">
                <a href="#" class="decline_button">
									Decline
								</a>
              </div>
            </div>
            <div class="hidden approve-form">
              <div class="portalHeaderEdit">
                <div class="prepend-1">
                  <a href="#" class="action large approve-submitter left">
										Confirm Approval
									</a>
                  <a href="#" class="action large cancel-approve left">
										Cancel
									</a>
								</div>
              </div>
              <form method="post" action="<?= HTW.'viral-contests/entries/approve' ?>" method="post" class="approve-msg">
                <p class="prepend-1">
                  I understand that by approving this entry, the video will be made visible to the general public and cannot be rescinded by the employer.
                </p>
								<div class="prepend-1 span-23 append-bottom">
									<? for($c=1; $c<6; $c++): ?>
										<input name="client_rating" value="<?= $c ?>" type="radio" class="star required" />
									<? endfor; ?>
								</div>
                <div class="prepend-1">
                  <?= form_textarea(array('name'=>'reason', 'placeholder'=>'Optional', 'class'=>'span-14')) ?>
                  <?= form_hidden('id', $entry->id) ?>
                </div>
                <div class="prepend-1">
                  <a href="#" class=" prepend-top append-bottom action large approve-submitter left">
										Confirm Approval
									</a>
                  <a href="#" class=" prepend-top append-bottom action large cancel-approve left">
										Cancel
									</a>
								</div>
              </form>
            </div>
            <div class="hidden decline-form">
              <div class="portalHeaderEdit">
                <div class="prepend-1 span-3">
                  <a href="#" class="action large decline-submitter">
										Decline
									</a>
                </div>
								<div class="span-3">
                  <a href="#" class="action large cancel-decline">
										Cancel
									</a>
								</div>
              </div>
              <form method="post" action="<?= HTW.'viral-contests/entries/decline' ?>" method="post" class="approve-msg">
                <p class="prepend-1">
                  Please choose your reason for declining:
                </p>
                <div class="prepend-1">
                  <? foreach( vt_entry::$_RESPONSE as $reply ): $reply = (object)$reply ?>
                    <?= form_radio('response_id', $reply->id,false,"class=\"span-1 radio{$reply->id}\" required") ?>
                    <?= form_label($reply->title,'response_id',array('class'=>"span-22 last")) ?>
                  <? endforeach ?>
                  <?= form_textarea(array('name'=>'reason', 'placeholder'=>'Please briefly explain the violation that led to the dissapproval.', 'class'=>'required help span-14','title'=>'Try to be specific as possible in your explanation. Adding the specific time in the video that the objection occured is also helpful.')) ?>
                  <?= form_hidden('id', $entry->id) ?>
                </div>
                <div class="span-3 prepend-1 prepend-top append-bottom">
                  <a href="#" class="action large decline-submitter">
										Decline
									</a>
                </div>
								<div class="span-3 prepend-top append-bottom">
                  <a href="#" class="action large cancel-decline">
										Cancel
									</a>
								</div>
              </form>
            </div>
          </div>
          <a href="#" class="expand-link">expand </a>
        </div>
      <? endforeach; ?>
    <? endif; ?>
  </div>
	<div class="span-24 prepend-top append-bottom last">
		<a href="#" class="action large right col last">
			Collapse All
		</a>
    <a href="#" class="action large right exp">
			Expand All
		</a>
	</div>
</div>

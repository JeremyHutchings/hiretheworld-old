<? $this->load->view('contests/header') ?>
<div class="container prepend-top" id="approve-pitches">
  <div class="span-24 listFilter">
    <div class="span-3 append-1">
      <a href="<?= HTW.'idea-contests/contests/approve-videos/'.$contest->id ?>">Video Queue</a>
      <span class="remaining-count">
        <?= $contest->numberOfVideos() ?>
      </span>
    </div>
    <div class="span-3 append-1">
      <a href="<?= HTW.'idea-contests/contests/approve-pitches/'.$contest->id ?>" class="current">Pitch Queue</a>
      <span class="remaining-count">
        <?= $contest->numberOfPitches() ?>
      </span>
    </div>
    <div class="span-4">
      <a href="#">Press Distribution</a>
    </div>
  </div>
  <div class="span-24 prepend-top last">
    <div class="span-5 prepend-top">
      <h1>Queued Pitches</h1>
    </div>
    <div class="span-3 prepend-13">
      <a href="#" class="action" id="exp">Expand All</a>
    </div>
    <div class="span-3 last">
      <a href="#" class="action" id="col">Collapse All</a>
    </div>
  </div>
  <div class="span-24">
    <p class="blurp">Please note that pitches are confidential between the contractor and yourself and cannot be shared publicly.</p>
  </div>
  <div class="span-24 meat">
    <? if ($contest->numberOfPitches() == 0): ?>
      <span>There are currently no entries in your queue.</span>
    <? else: $count = 1 ?>
      <? foreach($pitches as $pitch): $pitch = $pitchObject->load($pitch) ?>
        <div class="span-8 portalBlock pitch_frame">
          <div class="prepend-1 portalHeader">
            <?= $count; ?>.&nbsp;<?= $pitch->_html->title; ?>
          </div>
          <? $count++; ?>
          <div class="portalContent">
            <div class="span-7 pitch_left">
              <strong>Posted by: </strong>
              <? $profile = ($pitch->user()->owns($contest)) ? 'employer-profile' : 'freelancer-profile' ?>
              <a href= <?= site_url($profile.'/'.$pitch->user()->_uri->user_name ?>/">
                <?= $pitch->user()->_html->user_name; ?></a><!-- Don't put the ending a tag on newline else username link has an extra space-->
              <br/>
              <strong>Submitted on:&nbsp;</strong>
              <?= date("F j, Y ", strtotime($pitch->submit_date)); ?>
              <div class="prepend-top">
                <strong>Description:&nbsp;</strong>
              </div>
              <div class="description-body">
                <div class="excerpt">
                  <?= excerpt($pitch->_html->description,140);?> ...
                  <br />
                  [ <a href="#" class="show-more">read more</a> ]
                </div>
                <span class="full-body hidden">
                  <?= nl2br($pitch->_html->description) ?>
                </span>
              </div>
            </div>
            <div class="span-7 last hidden pitch_right">
              <div>
                <strong>File attached:</strong>
                <br />
                <a href="<?= $pitch->file->link() ?>"><?= $pitch->file->name; ?></a>
              </div>
              <div class="prepend-top">
                <strong>Additional URLs:</strong>
                <br />
                <?= auto_link( nl2br($pitch->_html->additional_info) ); ?>
              </div>
            </div>
            <div class="span-3 prepend-top append-bottom hidden reply-link">
              <a href="#" class="action reply_button">Reply</a>
            </div>
            <div class="hidden reply-form">
              <div class="portalHeaderEdit">
                <div class="portalButtons prepend-1">
                  <a href="#" class="action reply-submitter">Submit</a>
                <a href="#" class="action cancel-reply">Cancel</a>
                </div>
              </div>
              <form method="post" action="<?= HTW.'idea-contests/contests/processReply' ?>" method="post" class="reply-msg">
                <div class="prepend-1">
                  <? foreach( pitch::$_RESPONSE as $reply ): $reply = (object)$reply ?>
                    <?= form_radio(array('name'=>'response_id','id'=>'response_id', 'value'=>$reply->id,'checked'=>false,'class'=>'span-1 radio{'.$reply->id.'}')) ?>
                    <?= form_label($reply->_html->body,'response_id',array('class'=>"span-22 last")) ?>
                  <? endforeach ?>
                  <?= form_textarea(array('name'=>'reason', 'placeholder'=>'Please briefly explain why.', 'class'=>'required')) ?>
                  <?= form_hidden('id', $pitch->id) ?>
                </div>
                <div class="span-3 prepend-1 append-bottom">
                  <a href="#" class="action reply-submitter">Submit</a>
                </div>
              </form>
            </div>
          </div>
          <a href="#" class="expand-link">expand </a>
        </div>
      <? endforeach; ?>
    <? endif; ?>
  </div>
  <div class="span-3 prepend-18">
    <a href="#" class="action" id="exp">Expand All</a>
  </div>
  <div class="span-3 last">
    <a href="#" class="action" id="col">Collapse All</a>
  </div>
</div>

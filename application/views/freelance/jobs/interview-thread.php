<? if ( $this->auth_user->owns($job) or $application->is('hired') or $application->is('pending') or count($comments) > 0 ): ?>
<? // don't show the line if there's nothing under it ?>
<div class="span-24 prepend-top append-bottom" id="interview-thread"><hr /></div>
<? endif ?>
<?
	if( $this->auth_user->owns($job) )
		$respondent = $application->provider();
	else
		$respondent = $application->job()->owner();
?>
<div class="span-24 append-bottom">
  <? if( count($comments) > 0 ): ?>
    <h2 class="align-left">Conversation between you and <?= $respondent->_html->displayName() ?></h2>
  <? else : ?>
    <h2 class="align-left">Send message to <?= $respondent->_html->displayName() ?></h2>
  <? endif ?>
</div>
<div class="span-24 last">
  <? foreach($comments as $comment): 
    $file = $comment->file;
    $comment = $commentObject->load($comment);
    $comment->file = $file; ?>
    <div class="comment">
		
      <div class="sender span-3 clickable append-bottom <?= $comment->author()->_html->user_name == $this->auth_user->_html->user_name ? 'black':'' ?> ">
        <?= $comment->author()->_html->displayName() ?>
      </div>
      <div class="span-14 excerpt clickable">
        <?= strip_tags(excerpt($comment->_html->body,100)) ?>...
      </div>
      <div class="filler span-14 clickable">&nbsp;</div>
      <div class="text-right expand span-5 last date">
        <?= format($comment->date) ?>
      </div>
      <div class="span-24 append-bottom last full-comment">
        <div class="span-24 last">
          <?= nl2br($comment->_html->body) ?>
        </div>
      </div> 
      <? if( isset($comment->file) ): ?>
      <div class="span-24 last">
        <a href="<?= get_link($this->config->item('container_bucket'),comment::$_FILE_BUCKET.'/'.$comment->file) ?>" title="file"><?= $comment->file ?></a>
      </div>
      <? endif ?>
      <div class="span-24 last">
        <hr />
      </div>
    </div>
  <? endforeach ?>
</div>
<? if ( isset($page) and $page == 'hire' ): ?>
  <div class="span-24 last">
		<? $this->load->view('freelance/applications/form-hire'); ?>
	</div>
<? elseif( $job->allowMessage($this->auth_user) ): ?>
  <div class="span-24 last">
    <form id="interview-form" action="<?= HTW.'freelance/applications/interview' ?>" method="post" enctype="multipart/form-data">
      <div class="span-24 last">
        <?= form_textarea('body',set_value('body'),'class="span-24 grey-background required"') ?>
      </div>
      <div class="span-4 font-dark">
        <?= form_label('Attachment','attachment') ?>
      </div>
      <div class="span-17 last">
        <?= form_upload('attachment') ?>
      <br /><br />&nbsp;Files may not be over the size of 4 MB
      </div>
      <?= form_hidden('job_id',$job->id) ?>
      <?= form_hidden('provider_id',$application->provider_id) ?>
      <div class="span-24 align-right last">
        <a class="btn-send action" href="#" >Send</a>
      </div>
    </form>
  </div>
<? endif ?>

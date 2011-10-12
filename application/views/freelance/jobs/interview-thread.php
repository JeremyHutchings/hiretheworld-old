


<div class="span-12 last interview-thread">
  <? $comments = $this->comment->application( $application ) ?>
  <? if( count($comments) == 0 ): ?>
        <div class="span-12 prepend-small2 append-small">
        <?= $this->auth_user->owns($job) ?'<b>There has been no messages sent yet. Ask any questions you have by clicking on the box below.</b>': '<b>If the Employer decides to initiate contact, their message will show here.</b>' ?>
        </div>
      
  <? else: ?>   
  <? foreach($comments as $comment): 
    $file = $comment->file;
    $comment = $commentObject->load($comment);
    $comment->file = $file; ?>
    <div class="comment span-11 append-bottom">
		<? $own_message = ($comment->author()->_html->user_name == $this->auth_user->_html->user_name) ?>

    <? if($own_message): ?>
      <div class="sender span-11 owner ">
        Your said (<?= format($comment->date) ?>):
      </div>
    <? else: ?>
      <div class="sender span-11 respondent ">
        <?= ($job->owner()->user_name == $this->auth_user->user_name)?' Contractor said ' : 'Employer said ' ?>
        (<?= format($comment->date) ?>):
      </div>
    <? endif ?>
      <div class="span-11 last">
        <?= nl2br($comment->_html->body) ?>
      </div>

      <? if( $comment->file()->exists() ): ?>
      <div class="span-11 last">
        <a href="<?= $comment->file()->link() ?>" title="Download <?=$comment->file()->name ?>" id = "comment-file"><?= $comment->file()->name ?></a>
      </div>
      <? endif ?>
    </div>
  <? endforeach ?>
  <? endif ?>
</div>

<? if ( isset($page) and $page == 'hire' ): ?>
  <div class="span-12 last">
		<? $this->load->view('freelance/applications/form-hire'); ?>
	</div>
<? elseif( $job->allowMessage($this->auth_user) ): ?>
  <div class="span-12 last">

  </div>
<? endif ?>



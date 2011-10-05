


<div class="span-12 last">
  <? foreach($comments as $comment): 
    $file = $comment->file;
    $comment = $commentObject->load($comment);
    $comment->file = $file; ?>
    <div class="comment">
		
      <div class="sender span-3 clickable append-bottom <?= $comment->author()->_html->user_name == $this->auth_user->_html->user_name ? 'black':'' ?> ">
        <?= $comment->author()->_html->displayName() ?>
      </div>
      
      
      <div class="span-12 last">
        <?= nl2br($comment->_html->body) ?>
      </div>

      <? if( $comment->file()->exists() ): ?>
      <div class="span-12 last">
        <a href="<?= $comment->file()->link() ?>" title="file"><?= $comment->file()->name ?></a>
      </div>
      <? endif ?>
      <div class="span-12 last">
        <hr />
      </div>
    </div>
  <? endforeach ?>
</div>

<? if ( isset($page) and $page == 'hire' ): ?>
  <div class="span-12 last">
		<? $this->load->view('freelance/applications/form-hire'); ?>
	</div>
<? elseif( $job->allowMessage($this->auth_user) ): ?>
  <div class="span-12 last">

  </div>
<? endif ?>

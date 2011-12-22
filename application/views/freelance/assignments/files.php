<div id="files-header" class="span-17 prepend-top prepend-1 append-1">
  <span class="header-xlg span-12">Files</span>
<!--   <a href="<?= site_url('freelance/jobs/view/').$job->id ?>" class="action small right span-3">Upload Files</a>
 -->  <hr />
</div>

<div id="files" class="span-17 prepend-1 append-1">
  <? $files = $this->comment->application( $application ) ?>
  <? foreach($comments as $comment): $comment = $commentObject->load($comment); ?>
	  <? if( $comment->file()->exists() ): ?>
	    <div class="comment append-bottom">
	      <div class="header-sm bold">
	        <?= $comment->author()->_html->displayName(false) ?>&nbsp;(<?= format($comment->date) ?>)
	      </div>
        <div>
          <a href="<?= $comment->file()->link() ?>" title="Download <?=$comment->file()->name ?>" id = "comment-file" class = "icon-download" target = "_blank"><?= $comment->file()->name ?></a>
        </div>
	    </div>
    <? endif ?>
  <? endforeach ?>
</div>

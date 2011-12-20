<? if(!isset($comments)): ?>
  <? $comments = $this->comment->application( $application ) ?>
<? endif ?>
<div class="interview-thread">
  <? foreach($comments as $comment): $comment = $commentObject->load($comment); ?>

    <? $author = $comment->author(); ?>

    <div class="comment append-bottom">
		<? $own_message = ($author->id == $this->auth_user->id) ?>

    <? if($own_message): ?>
      <div class="sender owner <?= $author->isAdministrator() ? 'admin ' : '' ?>">
        You said (<?= format($comment->date) ?>):
      </div>
    <? else: ?>
      <div class="sender respondent <?= $author->isAdministrator() ? 'admin ' : '' ?>
        <? if($this->auth_user->isAdministrator()): ?>
          <? if ($job->owner()->id == $author->id) : ?>
            employer
          <? elseif ($author->id == $application->provider_id): ?>
            contractor
          <? endif ?>
        <? endif ?>">
        <? if ($job->owner()->id == $author->id or $author->id == $application->provider_id): ?>
          <?= $author->_html->displayName(false) ?> said
        <? elseif($author->isAdministrator()): ?>
          <?= $author->_html->user_name.'(Administrator) said ' ?>
        <? else: ?>
          <?= $author->_html->user_name.' said ' //If we get here, that means someone who shouldn't see this made a comment, and thus there is a security issue ?>
        <? endif ?>
        (<?= format($comment->date) ?>):
      </div>
    <? endif ?>
      <div class="">
        <?= nl2br($comment->_html->body) ?>
      </div>

      <? if( $comment->file()->exists() ): ?>
      <div class="">
        <a href="<?= $comment->file()->link() ?>" title="Download <?=$comment->file()->name ?>" id = "comment-file" class = "icon-download" target = "_blank">Download <?= $comment->file()->name ?></a>
      </div>
      <? endif ?>
    </div>
  <? endforeach ?>
</div>
<div id="ajax-loader-local" class="noprint hidden">
  <img src="<?= site_url('application/images/ajax.gif?vers=1.0', true) ?>" alt="ajax-loader" />
</div>

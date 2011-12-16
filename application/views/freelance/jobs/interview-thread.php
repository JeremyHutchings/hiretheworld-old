<div class="span-12 last interview-thread">
  <? if(!isset($comments)): ?>
    <? $comments = $this->comment->application( $application ) ?>
  <? endif ?>
  <? if( count($comments) == 0 ): ?>
        <div class="span-12 prepend-small2 append-small">
        <?
          if($job->owner()->id == $this->auth_user->id)
            if($application->is('hired'))
              echo '<b>There has been no messages sent yet. Ask any questions you have by going to the <a href = "'.site_url('freelance/assignments/view/'.$application->assignment()->id.'/').'">contract page</a></b>';
            else
              echo '<b>You have not sent any messages. Enter your message below to initiate a conversation.</b>';
          elseif( !$job->allowMessage($this->auth_user) )
            echo '<b>If the Employer decides to initiate contact, messages will show here.</b>';
          ?>
        </div>

  <? else: ?>

    <? foreach($comments as $comment): $comment = $commentObject->load($comment); ?>

      <? $author = $comment->author(); ?>

      <div class="comment span-11 append-bottom">
  		<? $own_message = ($author->id == $this->auth_user->id) ?>

      <? if($own_message): ?>
        <div class="sender span-11 owner <?= $author->isAdministrator() ? 'admin ' : '' ?>">
          You said (<?= format($comment->date) ?>):
        </div>
      <? else: ?>
        <div class="sender span-11 respondent <?= $author->isAdministrator() ? 'admin ' : '' ?>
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
        <div class="span-11 last">
          <?= nl2br($comment->_html->body) ?>
        </div>

        <? if( $comment->file()->exists() ): ?>
        <div class="span-11 last">
          <a href="<?= $comment->file()->link() ?>" title="Download <?=$comment->file()->name ?>" id = "comment-file" class = "icon-download" target = "_blank">Download <?= $comment->file()->name ?></a>
        </div>
        <? endif ?>
      </div>
    <? endforeach ?>
    <? if( !$job->allowMessage($this->auth_user) and $this->auth_user->id == $application->provider_id): ?>
        <div class="span-12 prepend-small2 append-small">
          <b>Your application status has been changed. If the Employer decides to initiate contact, their message will show here.</b>
        </div>
    <? elseif( !$job->allowMessage($application->provider_id) and $this->auth_user->isAdministrator() and !($this->auth_user->owns($job) or $this->auth_user->id == $application->provider_id)): ?>
        <div class="span-12 prepend-small2 append-small">
          <b>The contractor's application status has been changed, and they cannot currently send messages</b>
        </div>
    <? elseif( $this->auth_user->owns($job) and $application->is('hired') ): ?>
        <div class="span-12 align-center append-bottom">
          <b>You can continue to send messages in the <a href = "<?= site_url('freelance/assignments/view/'.$application->assignment()->id.'/') ?>">contract page</a></b>
        </div>
    <? endif ?>
  <? endif ?>
</div>
<div id="ajax-loader-local" class="noprint hidden">
  <img src="<?= site_url('application/images/ajax.gif?vers=1.0', true) ?>" alt="ajax-loader" />
</div>

<div id="content" class="span-19 container prepend-top">
  <h3><?= $subject ?></h3>
  <? foreach($messages as $message): $messageObject->load( $message ) ?>
    <? 
      if($message->sender_id != $user->id)
      {
        $receiver_id = $message->sender_id;
        $is_viewer = false;
      }
      else
      {
        $receiver_id = $message->receiver_id;
        $is_viewer = true;
      }
      $thread_id = $message->thread_id;
      $excerpt = strip_tags(_htmltransform($message->excerpt));
    ?>
    <div class="message prepend-top">
      <div class="sender<?= $is_viewer ? " viewer" : "" ?> span-3 append-bottom clickable">
        <?= _htmltransform($message->sender) ?>
      </div>
      <div class="span-11 excerpt clickable">
        <? //Only show ellipsis when message is actually longer than the excerpt field can handle ?>
        <?= $excerpt.(strlen($excerpt) == 70 ? "&hellip;" : "") ?>
      </div>
      <div class="filler span-11 clickable">&nbsp;</div>
      <div class="text-right expand span-5 last date">
        <?= format($message->date_sent) ?>
      </div>
      <div class="span-15 append-bottom last full-message">
        <div class="span-15 last">
          <?= nl2br(_htmltransform($message->body)) ?>
        </div>
      <? if( $messageObject->file()->exists() ): ?>
        <div class="span-24 last">
          <a href="<?= $messageObject->file()->link() ?>" title="file"><?= $messageObject->file()->name ?></a>
        </div>
      <? endif ?>
      </div> 
      <div class="span-19 last">
        <hr />
      </div>
    </div>
  <? endforeach ?>
  <div class="span-19 last">
    <form id="message-form" action="<?= site_url('messages/send') ?>" method="post" enctype="multipart/form-data">
        <div class="span-19 last">
        <?= form_textarea('body',set_value('body'),'class="span-19 grey-background required"') ?>
        </div>
        <div class="span-4 font-dark">
        <?= form_label('Attachment','attachment') ?>
        </div>
        <div class="span-17 last">
        <?= form_upload('attachment') ?><br />
        <span class="hint">File size should be less than 50 MB.<span>
        </div>
        <?= form_hidden('subject',$subject) ?>
        <?= form_hidden('receiver_id',set_value('receiver_id', $receiver_id)) ?>
        <?= form_hidden('thread_id',set_value('thread_id', $thread_id)) ?>
        <div class="span-19 align-right last">
          <a class="btn-send action" href="#" >Send</a>
        </div>
    </form>
  </div>
</div>

<div id="content" class="span-19 container prepend-top">
  <h4 class = "span-19 align-left bold"><?= $subject ?></h4>
  <? foreach($messages as $message): ?>
    <? 
      if($message->sender_id != $user->id)
      {
        $receiver_id = $message->sender_id;
      }
      else
      {
        $receiver_id = $message->receiver_id;
      }
      $thread_id = $message->thread_id;
    ?>
    <div class="message">
      <div class="sender span-3 clickable append-bottom">
        <?= _htmltransform($message->sender) ?>
      </div>
      <div class="span-11 excerpt clickable">
        <?= strip_tags(_htmltransform($message->excerpt)) ?>...
      </div>
      <div class="filler span-11 clickable">&nbsp;</div>
      <div class="text-right expand span-5 last date">
        <?= format($message->date_sent) ?>
      </div>
      <div class="span-19 append-bottom last full-message">
        <div class="span-15 last">
          <?= nl2br(_htmltransform($message->body)) ?>
        </div>
      <? if( isset($message->file) ): ?>
        <div class="span-19 last">
          <a href="<?= get_link($this->config->item('container_bucket'),message::$_FILE_BUCKET.'/'.$message->file) ?>" title="file"><?= $message->file ?></a>
        </div>
      <? endif ?>
      <? if($message->sender_id != $user->id): ?>
        <div class="span-19 last prepend-top">
          <a href="#" class="reply action">Reply</a>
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
        <?= form_upload('attachment') ?>
        </div>
        <?= form_hidden('subject',$subject) ?>
        <?= form_hidden('receiver_id',set_value('receiver_id',$receiver_id)) ?>
        <?= form_hidden('thread_id',set_value('thread_id',$thread_id)) ?>
        <div class="span-19 align-right last">
          <a class="btn-send action" href="#" >Send</a>
        </div>
    </form>
  </div>
</div>

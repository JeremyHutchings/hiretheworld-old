<? $this->load->view('projects/header') ?>
<div id="content">
  <div class="container">
    <? if( $this->auth_user->owns($entry->project()) ): ?>
      <div class="span-6 append-1">
        <a href="#" id="message-designer" class="action">Send designer a message</a>
        <?= form_hidden('receiver_id',$entry->designer()->id) ?>
        <?= form_hidden('receiver_name',$entry->designer()->displayName())  ?>
      </div>
    <? endif ?>
    <? if( $this->auth_user->owns($entry->project()) or $this->auth_user->id == $entry->designer_id ): ?>
      <div class="span-5 append-11 last">
        <a href="#" id="comment" class="action">Leave a comment</a>
      </div>
    <? endif ?>
    <?
      $bucket = $entry->project()->bucket();
      $container = $this->config->item('container_bucket');
    ?>
    <img src="<?= get_link($container,$bucket.'/'.$entry->name()) ?>" alt="Entry" class="prepend-top append-bottom entry hidden" />

    <? if(!empty($entry->description)): ?>
      <h5>Description:</h5>
      <p><?= html_entity_decode($entry->description) ?></p>
    <? endif ?>

    <? if(!empty($entry->disclaimer)): ?>
      <h5>Disclaimer:</h5>
      <p><?= html_entity_decode($entry->disclaimer) ?></p>
    <? endif ?>

    <div class="discussion-div span-24 last">
      <?= $entry_discussion ?>
    </div>
  </div>
</div>

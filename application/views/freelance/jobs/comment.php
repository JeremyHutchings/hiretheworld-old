  <? $deleted = ($comment->deleted) ? 'deleted' : '' ?>
  <? $job_commentObject->clear(); ?>
  <? $comment = $job_commentObject->load($comment) ?>
  <? if (isset($reply) && $reply == true) {
      $comment_span = 'span-19';
      $box_span = 'span-19';
      $header_span =  'span-17';
      $parent = $job_parentObject->load($parent);
    }
    else
    {
      $comment_span = 'span-24';
      $box_span = 'span-21';
      $header_span =  'span-19';
    }
  ?>

  <? if ($comment->author()->owns($job, true)): ?>
    <div class="<?= $comment_span ?> comment owner">
  <? elseif (isset($reply) && $reply == true) : ?>
    <div class="<?= $comment_span ?> comment reply">
  <? else : ?>
    <div class="<?= $comment_span ?> comment">
  <? endif ?>
    <div class="comment-avatar">
      <a rel="author" href="<?= site_url('profile/' . $comment->author()->_uri->user_name . '/') ?>"><img src="<?= $comment->author()->avatar() ?>" alt="Avatar of <?= $comment->author()->_html->user_name ?>" /></a>
      <? $badge = $comment->author()->htwApproved(); ?>
      <? if( $badge ): ?>
        <img src="<?= $badge->small_url(); ?>" class="badge">
        <div class="help-content hidden"><?= $badge->_html->description ?></div>
      <? endif ?>
    </div>
    <div class="<?= $box_span ?> last box <?= $deleted ?> <?= ($comment->user_id == $job->owner_id)? 'owner': '' ?>">
        <div class="<?= $header_span ?>" id="comment-header">
        <? $label= '' ?>
        <? $highlight = '' ?>
        <? $label_text = '' ?>
        <? if ($comment->author()->owns($job, true)): ?>
          <? $label = 'holder-label' ?>
          <? $highlight = 'holder-highlight' ?>
          <? $label_text = 'CONTEST HOLDER' ?>
        <? endif ?>
        <? if ($comment->author()->isAdministrator()): ?>
          <? $label = 'admin-label' ?>
          <? $highlight = 'admin-highlight' ?>
          <? $label_text = 'ADMIN' ?>
        <? endif ?>
        <? if ($this->auth_user->owns($comment, true)): ?>
          <? $label = 'commenter-label' ?>
          <? $highlight = 'commenter-highlight' ?>
          <? $label_text = 'YOU' ?>
        <? endif ?>

        <a  rel="author" href="<?= site_url('profile/' . $comment->author()->_uri->user_name . '/') ?>" class="<?= $highlight ?>"><?= $comment->author()->_html->user_name ?></a>
        <? if ($label_text != ''): ?>
          <span id="<?= $label ?>"><?= $label_text ?></span>
        <? endif ?>
        <p class="comment-time"><?= dateTime($comment->date)?> </p>
        <? if(isset($reply) && $reply == true) : ?>
          <p class="comment-reply">in reply to <a href="<?= site_url('profile/' . $parent->author()->_uri->user_name . '/') ?>" rel="author"><?= $parent->author()->_html->user_name ?></a></p>
        <? endif ?>
        <? //$comment = $commentObject->load($comment) ?>
      </div>
      <? if($this->auth_user->owns($comment) && ($deleted == '')): ?>
        <div class="span-2 last">
        <a href="<?= site_url('freelance/comments/delete/' . $comment->id) ?>" class="icon-delete" title="delete">Delete</a>
        </div>
      <? elseif ($deleted == ''): ?>
        <div class="span-2 last">
          <a href="#" class="icon-reply" title="reply">Reply</a>
        </div>
      <? endif ?>
      <hr />
      <div class="span-21">
        <?= nl2br(auto_link($comment->_html->body,'url',true)) ?>
      </div>
      <div class="span-19">
        <form class="reply-form" action="<?= site_url('freelance/comments/add/') ?>" method="post">
          <?= form_textarea('body', '', 'class="span-17 chat box"') ?>
          <?= form_hidden('job_id',$job->id) ?>
          <?= form_hidden('user_id',$this->auth_user->id) ?>
          <? if($comment->parent_id != null) : ?>
            <?= form_hidden('parent_id', $comment->parent_id) ?>
          <? else : ?>
            <?= form_hidden('parent_id', $comment->id) ?>
          <? endif ?>
          <div class="prepend-small span-3 align-right prepend-top append-bottom last">
            <a class="btn-post-comment action" href="#">Submit</a>
          </div>
        </form>
      </div>
    </div>
  </div>
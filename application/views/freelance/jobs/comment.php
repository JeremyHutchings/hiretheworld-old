  <? $deleted = ($commentArray->deleted) ? 'deleted' : '' ?>
  <? $anonymous = '';
    if( isset($commentArray->anonymous) )
    {
       $anonymous = $commentArray->anonymous;
    }
    else
    {
      $anonymous = $job->isCommentAnonymous($commentArray->id);
    } ?>
  <? $job_commentObject->clear(); ?>
  <? $comment = $job_commentObject->load($commentArray) ?>
  <?
    // Don't show the comment if it is in moderation and we dont own it
    // But show if we are an admin
    if ($anonymous == Comment::$_ANONYMOUS_COMMENT_STATUS['in_moderation'] && !$this->auth_user->owns($comment) && !$this->auth_user->isModerator())
    {
      return;
    }
  ?>
  <? if (isset($reply) && $reply == true) {
      $comment_span = 'span-22';
      $box_span = 'span-20';
      $header_span =  'span-18';
      $reply_box_span = 'span-19';
      $text_span = 'span-19';
      $parent = $job_parentObject->read($comment->parent_id);
      $parent_anonymous = $job->isCommentAnonymous($parent->id);
    }
    else
    {
      $comment_span = 'span-24';
      $box_span = 'span-22';
      $header_span =  'span-20';
      $reply_box_span = 'span-21';
      $text_span = 'span-21';
    }
  ?>

  <? if (isset($reply) && $reply == true) : ?>
    <div class="<?= $comment_span ?> comment reply">
  <? else : ?>
    <div class="<?= $comment_span ?> comment">
  <? endif ?>
    <div class="comment-avatar">
      <? if($anonymous == Comment::$_ANONYMOUS_COMMENT_STATUS['not_anonymous'] || $this->auth_user->isModerator()) : ?>
        <a rel="author" href="<?= site_url('profile/' . $comment->author()->_uri->user_name . '/') ?>"><img src="<?= $comment->author()->avatar() ?>" alt="Avatar of <?= $comment->author()->_html->displayName(false) ?>" /></a>
        <? $badge = $comment->author()->getBadge('htw-approved'); ?>
        <? if( $badge ): ?>
          <img src="<?= $badge->small_url(); ?>" class="badge">
          <div class="help-content hidden"><?= $badge->_html->description ?></div>
        <? endif ?>
      <? else : ?>
        <a href=""><img src="<?= site_url('application/images/employers-profile-icons-freelance.png') ?>" alt="Anonymous poster" /></a>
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
          <? $label_text = 'EMPLOYER' ?>
        <? endif ?>
        <? if ($comment->author()->isAdministrator() && $anonymous == Comment::$_ANONYMOUS_COMMENT_STATUS['not_anonymous']): ?>
          <? $label = 'admin-label' ?>
          <? $highlight = 'admin-highlight' ?>
          <? $label_text = 'ADMIN' ?>
        <? endif ?>
        <? if ($this->auth_user->owns($comment, true) && $anonymous == Comment::$_ANONYMOUS_COMMENT_STATUS['not_anonymous']): ?>
          <? $label = 'commenter-label' ?>
          <? $highlight = 'commenter-highlight' ?>
          <? $label_text = 'YOU' ?>
        <? endif ?>
        <? if ($this->auth_user->isModerator() && ($anonymous == Comment::$_ANONYMOUS_COMMENT_STATUS['approved'] || $anonymous == Comment::$_ANONYMOUS_COMMENT_STATUS['in_moderation'])): ?>
          <? $label = 'anonymous-label' ?>
          <? $highlight = 'anonymous-highlight' ?>
          <? $label_text = 'POSTED ANONYMOUSLY' ?>
        <? endif ?>
        <? if (!$this->auth_user->isModerator() && $this->auth_user->owns($comment) && $anonymous == Comment::$_ANONYMOUS_COMMENT_STATUS['in_moderation']): ?>
          <? $label = 'in-moderation-label' ?>
          <? $highlight = 'in-moderation-highlight' ?>
          <? $label_text = 'THIS COMMENT IS BEING REVIEWED. IT WILL BE POSTED SHORTLY IF IT MEETS OUR QUALITY STANDARDS.' ?>
        <? endif ?>

        <? if($anonymous != Comment::$_ANONYMOUS_COMMENT_STATUS['approved'] || $this->auth_user->isModerator()) : ?>
          <a  rel="author" href="<?= site_url('profile/' . $comment->author()->_uri->user_name . '/') ?>" class="<?= $highlight ?>"><?= $comment->author()->_html->displayName(false) ?></a>
        <? else : ?>
          Anonymous
        <? endif ?>
        <? if ($label_text != ''): ?>
          <span id="<?= $label ?>"><?= $label_text ?></span>
        <? endif ?>
        <p class="comment-time"><?= dateTime($comment->date)?> </p>
        <? if(isset($reply) && $reply == true) : ?>
          <? if( $parent_anonymous == Comment::$_ANONYMOUS_COMMENT_STATUS['not_anonymous'] ) : ?>
            <p class="comment-reply">in reply to <a href="<?= site_url('profile/' . $parent->author()->_uri->user_name . '/') ?>" rel="author"><?= $parent->author()->_html->displayName(false) ?></a></p>
          <? else : ?>
            <p class="comment-reply">in reply to anonymous</p>
          <? endif ?>
        <? endif ?>
      </div>
      <? if(($this->auth_user->owns($comment) && ($deleted == '') && $anonymous == Comment::$_ANONYMOUS_COMMENT_STATUS['not_anonymous']) || ($anonymous == Comment::$_ANONYMOUS_COMMENT_STATUS['approved'] && $this->auth_user->isModerator()) ): ?>
        <div class="span-2 last">
        <a href="<?= site_url('freelance/comments/delete/' . $comment->id) ?>" class="icon-delete" title="delete">Delete</a>
        </div>
      <? elseif ($job->is('open') && $this->auth_user->loggedIn() && !$this->auth_user->owns($comment) && $deleted == '' && ($anonymous == Comment::$_ANONYMOUS_COMMENT_STATUS['not_anonymous'] || $anonymous == Comment::$_ANONYMOUS_COMMENT_STATUS['approved'])): ?>
        <div class="span-2 last">
          <a href="#" class="icon-reply" title="reply">Reply</a>
        </div>
      <? elseif ($anonymous != Comment::$_ANONYMOUS_COMMENT_STATUS['not_anonymous']
                  && $anonymous != Comment::$_ANONYMOUS_COMMENT_STATUS['approved']
                  && $this->auth_user->isModerator() && $deleted == '') : ?>
        <div class="span-2 last">
          <a href="<?= site_url('freelance/comments/reject/' . $comment->id . '/' . $job->id) ?>" class="icon-reject" title="reject">Reject</a> /
          <a href="<?= site_url('freelance/comments/approve/' . $comment->id . '/' . $job->id) ?>" class="icon-reject" title="Approve">Approve</a>
        </div>
      <? endif ?>
      <hr />
      <div class="<?= $text_span ?>">
        <?= nl2br(auto_link($comment->_html->body,'url',true)) ?>
      </div>
      <? if (($anonymous == Comment::$_ANONYMOUS_COMMENT_STATUS['not_anonymous'] || $anonymous == Comment::$_ANONYMOUS_COMMENT_STATUS['approved'])
              && $this->auth_user->loggedIn()) : ?>
        <div class="<?= $box_span ?>">
          <form class="reply-form" action="<?= site_url('freelance/comments/add/') ?>" method="post">
            <strong>Leave a Reply</strong>
            <?= form_textarea('body', '', 'class="' . $reply_box_span . ' chat box"') ?>
            <?= form_hidden('job_id',$job->id) ?>
            <?= form_hidden('user_id',$this->auth_user->id) ?>
            <?= form_hidden('thread_id', $thread_id) ?>
            <?= form_hidden('parent_id', $comment->id) ?>
          <? if( !$this->auth_user->owns($job) ) : ?>
            <div id="anonymous-checkbox" class="span-12">
              <?= form_label('Post anonymously?', $comment->id . '_anonymous') ?>
              <?= form_checkbox('anonymous','yes', FALSE, 'id="' . $comment->id . '_anonymous"') ?>
              <?= zenhelp('filter', 'Ask questions without revealing who you are to the employer. These comments will pass through a moderation process to ensure they follow HiretheWorld guidelines.') ?>
            </div>
          <? endif ?>
            <div class="post-reply-btn prepend-small span-3 align-right prepend-top append-bottom">
              <a class="btn-post-comment action small" href="#">Submit</a>
            </div>
          </form>
        </div>
      <? endif ?>
    </div>
  </div>
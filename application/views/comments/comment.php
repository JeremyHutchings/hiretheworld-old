<div class="comment <?= ($isNew) ? 'new-comment ' : '' ?>append-bottom" id="comment_<?= $comment->id ?>">
  <div class="comment-avatar">
    <a rel="author" href="<?= site_url('profile/' . $user->_uri->user_name) ?>">
      <img src="<?= $user->avatar(35) ?>" alt="Avatar of <?= $user->_html->displayname(false) ?>">
    </a>
  </div>
  <div class="last box <?= implode(' ', $user_highlight) ?>">
    <div class="comment-header">
      <a class="author" rel="author" href="<?= site_url('profile/' . $user->_uri->user_name) ?>"><?= $authorName ?></a><span><?= $user_highlight_text ?></span>
      <p class="comment-time">
        <?= format($comment->date) ?>
      </p>
      <? if(($this->auth_user->isAdministrator() || ($this->auth_user->owns($comment) && $canDelete)) && !$comment->deleted): ?>
        <div class="span-2 right last">
          <a class="icon-delete" href="#" title="delete">Delete</a>
        </div>
      <? endif ?>
    </div>

    <hr>

    <div>
      <?= $body ?>
    </div>

    <? if(!empty($fileObj)): ?>
      <? foreach( $comment->files() as $file ): $file = $fileObj->load( $file ) ?>
        <div class="">
          <td class="t-file">
            <a href="<?= $file->link() ?>" title="Download <?=$file->_html->name ?>" id = "comment-file" class = "icon-download" target = "_blank">Download <?= $file->_html->name ?></a>
          </td>
        </div>
      <? endforeach ?>
    <? endif ?>
  </div>
</div>
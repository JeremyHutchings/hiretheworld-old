<div class="comment append-bottom">
  <div class="comment-avatar">
    <a rel="author" href="http://localhost/profile/<?= $user->_uri->user_name ?>/">
      <img src="<?= $user->avatar(35) ?>" alt="Avatar of <?= $user->_html->displayname(false) ?>">
    </a>
  </div>
  <div class="last box <?= implode(' ', $user_highlight) ?>">
    <div class="comment-header">
      <a rel="author" href="http://localhost/profile/<?= $user->_uri->user_name ?>/">
        <?= $user->_html->displayname(false) ?>
      </a>
      <span>
        <?= $user_highlight_text ?>
      </span>
      <p class="comment-time right">
        <?= format($comment->date) ?>
      </p>
    </div>

    <hr>

    <div>
      <?= $body ?>
    </div>

    <? if(!empty($fileObj)): ?>
      <? foreach( $comment->files() as $file ): $file = $fileObj->load( $file ) ?>
        <div class="">
          <td class="t-file">
            <a href="<?= $file->_uri->link() ?>" title="Download <?=$file->_html->name ?>" id = "comment-file" class = "icon-download" target = "_blank">Download <?= $file->_html->name ?></a>
          </td>
        </div>
      <? endforeach ?>
    <? endif ?>
  </div>
</div>
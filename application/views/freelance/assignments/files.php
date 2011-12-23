<div id="files-header" class="span-17 prepend-top prepend-1 append-1">
  <span class="header-xlg span-12">Files</span>
<!--   <a href="<?= site_url('freelance/jobs/view/').$job->id ?>" class="action small right span-3">Upload Files</a>
 -->  <hr />
</div>

<div id="files" class="span-17 prepend-1 append-1">
  <? $files = $this->comment->application( $application ) ?>
  <table>
    <? $header = '
      <tr>
        <th class="t-user">Uploaded by</th>
        <th class="t-date">Date</th>
        <th class="t-file">File</th>
      </tr>';
    ?>
    <thead><?= $header ?></thead>
    <tbody>
    <? foreach($comments as $comment): $comment = $commentObject->load($comment); ?>
      <? if( $comment->file()->exists() ): ?>
      <tr>
        <td class="t-user">
          <strong><?= $comment->author()->_html->displayName(false) ?></strong>
        </td>
        <td class="t-date">
          <strong><?= date_format(new DateTime($comment->date), 'M d, Y, h:ia') ?></strong>
        </td>
        <td class="t-file">
          <a href="<?= $comment->file()->link() ?>" title="Download <?=$comment->file()->name ?>" id = "comment-file" class = "<?= $comment->file()->iconClass() ?>" target = "_blank"><?= $comment->file()->name ?></a>
        </td>
      </tr>
      <? endif ?>
    <? endforeach ?>
    </tbody>
  </table>
</div>

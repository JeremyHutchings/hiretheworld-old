<a href="#" class="btn-upload action multi-click small right span-3">Upload Files</a>
<div id="uploads" class="hidden span-17 prepend-1 append-1">
  <div id="ajax-loader-local" class="noprint hidden">
    <img src="<?= site_url('application/images/ajax.gif?vers=1.0', true) ?>" alt="ajax-loader" />
  </div>
  <? $this->load->view('chat/message-box'); ?>
</div>
<div id="files" class="span-17 prepend-1 append-1">
  <? $files = $this->comment->application( $application ) ?>
  <table>
    <? $header = '
      <tr>
        <th class="t-user">Uploaded by</th>
        <th class="t-date">When</th>
        <th class="t-file">File</th>
      </tr>';
    ?>
    <thead><?= $header ?></thead>
    <tbody>
    <? foreach( $job->files() as $file ): $file = $fileObj->load( $file ) ?>
      <tr>
        <td class="t-user">
          <?= $job->owner()->_html->displayName(false) ?>
        </td>
        <td class="t-date">
          <?= 'project posting';//date_format(new DateTime($application->date), 'M d, Y, h:ia') ?>
        </td>
        <td class="t-file">
          <a href="<?= $file->link() ?>" title="Download <?=$file->name ?>" id = "comment-file" class = "<?= $file->iconClass() ?>" target = "_blank"><?= $file->name ?></a>
        </td>
      </tr>
    <? endforeach ?>

    <? foreach( $application->files() as $file ): $file = $fileObj->load( $file ) ?>
      <tr>
        <td class="t-user">
          <?= $candidate->_html->displayName(false) ?>
        </td>
        <td class="t-date">
          <?= 'application';//date_format(new DateTime($application->date), 'M d, Y, h:ia') ?>
        </td>
        <td class="t-file">
          <a href="<?= $file->link() ?>" title="Download <?=$file->name ?>" id = "comment-file" class = "<?= $file->iconClass() ?>" target = "_blank"><?= $file->name ?></a>
        </td>
      </tr>
    <? endforeach ?>

    <? foreach($comments as $comment): $comment = $commentObject->load($comment); ?>
      <? foreach( $comment->files() as $file ): $file = $fileObj->load( $file ) ?>
        <tr>
          <td class="t-user">
            <?= $comment->author()->_html->displayName(false) ?>
          </td>
          <td class="t-date date">
            <?= date_format(new DateTime($comment->date), 'M d, Y, h:ia') ?>
          </td>
          <td class="t-file">
            <a href="<?= $file->link() ?>" title="Download <?=$file->name ?>" id = "comment-file" class = "<?= $file->iconClass() ?>" target = "_blank"><?= $file->name ?></a>
          </td>
        </tr>
      <? endforeach ?>
    <? endforeach ?>
    </tbody>
  </table>
</div>

<!--   <a href="<?= site_url('freelance/jobs/view/').$job->id ?>" class="action small right span-3">Upload Files</a>-->
<div id="uploads" class="span-17 prepend-1 append-1">
  <form id="message-box" name="message-box" action="<?= site_url('freelance/applications/contractCommentSubmit').$assignment->id ?>" method="post" enctype="multipart/form-data">
  <?= form_hidden('assignment_id', $assignment->id) ?>
  <?= form_hidden('application_id', $application->id) ?>
  <?= form_hidden('job_id', $job->id) ?>

  <div class="bg-dark-grey message-box">
    <div class = "red bold" id = "error-box">&nbsp</div>
    <div><?= form_textarea('body', set_value('body'), 'class="body" id="file-upload"') ?></div>

    <div class="span-12 last fileinputs">
      <input name = "attachment" type="file" class="file" />
      <div class="fakefile span-12 last">
        <span class = "freelancer-attachment icon-attachment span-3 last">
          <span class = "bold">Attachment</span> <span class="hint">(Max 50MB)</span>
        </span>
        <span class = "span-1 last hidden" id = "delete-file-icon">
          <img src = "/application/images/icon/list-item-delete.png">
        </span>
        <span class = "span-5 last" id = "upload-file-name"></span>
      </div>
    </div>

    <a class="btn-submit action small right" href="#" >Upload</a>
  </div>
</form>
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
    <? foreach( $job->files() as $file ): $file = $fileObject->load( $file ) ?>
      <tr>
        <td class="t-user">
          <?= $job->owner()->_html->displayName(false) ?>
        </td>
        <td class="t-date">
          <?= 'job posting';//date_format(new DateTime($application->date), 'M d, Y, h:ia') ?>
        </td>
        <td class="t-file">
          <a href="<?= $file->link() ?>" title="Download <?=$file->name ?>" id = "comment-file" class = "<?= $file->iconClass() ?>" target = "_blank"><?= $file->name ?></a>
        </td>
      </tr>
    <? endforeach ?>

    <? foreach( $application->files() as $file ): $file = $fileObject->load( $file ) ?>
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
      <? if( $comment->file()->exists() ): ?>
      <tr>
        <td class="t-user">
          <?= $comment->author()->_html->displayName(false) ?>
        </td>
        <td class="t-date date">
          <?= date_format(new DateTime($comment->date), 'M d, Y, h:ia') ?>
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

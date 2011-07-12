<div class="portalBlock span-24 prepend-top">
  <div class="portalHeader span-24">
    <h3>All Assignments</h3>
  </div>
  <div class="portalContent span-24">
    <table class="span-23 last">
      <thead><tr><th>Title</th><th>Status</th><th>Provider</th><th>Terms</th></tr></thead>
      <tbody>
      <? foreach($assignments as $assignment): ?>
      <? 
        $assignment = $assignmentObject->load($assignment);
      ?>
        <tr>
          <td><a href="<?= HTW.'freelance/assignments/view/'.$assignment->job_id.'/active/#'.$assignment->id ?>" title="View assignment details"><?= $assignment->_html->provider_title ?></a></td>
          <td><?= $assignment->status() ?></td>
          <td><?= $assignment->provider()->_html->displayName() ?></td>
          <td><?= $assignment->terms($this->auth_user,'full') ?></td>
        </tr>
      <? endforeach ?>
      </tbody>
    </table>
  </div>
</div>

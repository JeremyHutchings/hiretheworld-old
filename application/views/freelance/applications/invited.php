<div class="portalBlock span-24 prepend-top">
  <div class="portalHeader span-24">
    <h3>Invitations to Interview</h3>
  </div>
  <div class="portalContent span-24">
    <table class="span-23 last">
      <thead><tr><th>Job</th><th>Status</th><th>Terms</th></tr></thead>
      <tbody>
      <? foreach($applications as $application): $application = $applicationObject->load($application) ?>
        <tr>
          <td><a href="<?= HTW.'freelance/jobs/view/'.$application->job()->id ?>" title="View Posting"><?= $application->job()->_html->title ?></a></td>
          <td><?= $application->status() ?></td>
          <td><?= $application->bid('full',$this->auth_user) ?></td>
        </tr>
      <? endforeach ?>
      </tbody>
    </table>
  </div>
</div>

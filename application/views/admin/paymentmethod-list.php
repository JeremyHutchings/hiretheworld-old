<div id="report" class="span-24">
  <? $this->load->view('admin/pagination') ?>
  <table class="span-24">
    <thead>
      <tr>
        <th class="first span-1"><a href="#" class="sort" id="id">Id</a></th>
        <th class="first span-5">User</th>
        <th class="span-2">Card Type</th>
        <th class="span-2">Identifier</th>
        <th class="span-2">Status</th>
        <th class="span-2"><a href="#" class="sort" id="confidence">Confidence</a></th>
        <th class="span-2">Actions</th>
      </tr>
    </thead>
    <tbody>
    <? foreach( $records as $cur ): $cur = $recordObject->read($cur->id); ?>
      <tr>
        <td><?= $cur->id ?></td>
        <td class="first">
          <a href="<?= site_url('admin/loginAs/'.$cur->owner()->id) ?>" target="_blank" title="Login as User"><?= $cur->owner()->user_name ?></a><br/>
          <?= $cur->owner()->first_name.' '.$cur->owner()->last_name ?>
        </td>
        <td><?= $cur->cardType() ?></td>
        <td>***<?= $cur->identifier ?></td>
        <td><?= $cur->status() ?></td>
        <td><?= $cur->confidence ?></td>
        <td>
          <? if( $cur->is('inProgress') ): ?>
          <a href="<?= site_url('admin/approvePaymentMethod/'.$cur->id) ?>" title="Approve Payment Method">[Approve]</a>
          <? endif ?>
        </td>
      </tr>
    <? endforeach ?>
    </tbody>
  </table>
  <? $this->load->view('admin/pagination') ?>
</div>

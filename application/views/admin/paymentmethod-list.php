<? $this->load->helper('array') ?>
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
    <? foreach( $records as $cur ): $cur = $recordObject->load($cur); ?>
      <tr>
        <td><?= $cur->id ?></td>
        <td class="first">
          <a href="<?= site_url('admin/loginAs/'.$cur->owner()->id) ?>" target="_blank" title="Login as User"><?= $cur->owner()->user_name ?></a><br/>
          <?= $cur->owner()->first_name.' '.$cur->owner()->last_name ?>
        </td>
        <td><?= $cur->cardType() ?></td>
        <td>
          ***<?= $cur->identifier ?>
          <? $duplicates = extract_subelements_from_array($cur->getGlobalDuplicates(), 'id') ?>
          <? if (count($duplicates)): ?>
            <br />Duplicates: <?= implode(', ', $duplicates) ?>
          <? endif ?>
        </td>
        <td>
          <?= $cur->status() ?>
          <? if ($cur->is('inProgress') && isset($cur->ratio_amt_1) && isset($cur->ratio_amt_2)): ?>
            <br />
            amount: <?= money($cur->verification_amount) ?>
            <br />
            (<?= money($cur->ratio_amt_1) ?>, <?= money($cur->ratio_amt_2) ?>)
          <? endif ?>
        </td>
        <td>
          <?
            echo $cur->confidence;

            echo "<br />";
            if (is_null($cur->ip_lat) || is_null($cur->ip_long))
            {
              echo "no ip location";
            }
            else
            {
              echo "<a href=\"http://maps.google.com/maps?q={$cur->ip_lat},{$cur->ip_long}\">ip location</a>";
            }

            echo "<br />";
            if (is_null($cur->geo_lat) || is_null($cur->geo_long))
            {
              echo "no billing location";
            }
            else
            {
              echo "<a href=\"http://maps.google.com/maps?q={$cur->geo_lat},{$cur->geo_long}\">billing location</a>";
            }
          ?>
        </td>
        <td>
          <? if (!$cur->deleted): ?>
            <? if ($cur->is('inProgress')): ?>
              <a href="<?= site_url('admin/approvePaymentMethod/'.$cur->id) ?>" title="Approve Payment Method">[Approve]</a>
              <? if ($cur->tried >= PaymentMethod::$_VERIFICATION_TRIES_LIMIT): ?>
                <br />
                <a href="<?= site_url('admin/resetPaymentMethod/'.$cur->id) ?>" title="Reset Tries">[Reset Tries]</a>
              <? endif ?>
            <? elseif ($cur->is('locked')): ?>
              <a href="<?= site_url('admin/unlockPaymentMethod/'.$cur->id) ?>" title="Unlock Payment Method">[Unlock]</a>
            <? endif ?>
          <? endif ?>
        </td>
      </tr>
    <? endforeach ?>
    </tbody>
  </table>
  <? $this->load->view('admin/pagination') ?>
</div>

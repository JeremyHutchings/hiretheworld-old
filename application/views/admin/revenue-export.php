<?php
header("Content-type: application/octet-stream");
header("Content-Disposition: attachment; filename=revenue[".date('Ymd', strtotime($start_date))."-".date('Ymd', strtotime($end_date))."].xls");
header("Pragma: no-cache");
header("Expires: 0");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
  <head>Revenue Report</head>
  <body>
    <table class="span-18">
      <tr>
        <td colspan="6">
          <h2><?= date('m/d/y', strtotime($start_date)) . ' TO ' . date('m/d/y', strtotime($end_date)) ?></h2>
        </td>
      </tr>
      <tr>
        <th class="first">Product</th>
        <th class="span-3"># Transactions</th>
        <th class="span-3">Revenue</th>
        <th class="span-3">COGS</th>
        <th class="span-3">Taxes</th>
        <th class="span-3 last">HTW Income</th>
      </tr>

      <? // Design Contests  // ?>
      <? if( isset($breakdown['contests']) && is_array($breakdown['contests']) ) : ?>
        <? $amounts = admin_revenue_parts($summary['contests']) ?>
        <tr class="clickable" >
          <td><strong>Design Contests</strong></td>
          <td><strong><?= $summary['contests']['proj_cnt'] ?></strong></td>
          <td><strong><?= money($amounts['revenue']) ?></strong></td>
          <td><strong><?= money($amounts['cogs']) ?></strong></td>
          <td><strong><?= money($amounts['taxes']) ?></strong></td>
          <td><strong><?= money($amounts['income']) ?></strong></td>
        </tr>
        <tr class="hidden">
          <td colspan="6">
            <table class="span-17"> 
              <? foreach($breakdown['contests'] as $project_type=>$data): ?>
                <? $amounts = admin_revenue_parts($data) ?>
                <tr>
                  <td class="first"><?= $contest_types[$project_type] ?></td>
                  <td class="span-3"><?= $data['proj_cnt'] ?></td>
                  <td class="span-3"><?= money($amounts['revenue']) ?></td>
                  <td class="span-3"><?= money($amounts['cogs']) ?></td>
                  <td class="span-3"><?= money($amounts['taxes']) ?></td>
                  <td class="span-3 last"><?= money($amounts['income']) ?></td>
                </tr>
              <? endforeach ?>
            </table>
          </td>
        </tr>
      <? endif ?>

      <? if( isset($breakdown['freelance']) && is_array($breakdown['freelance']) ) : ?>
        <? $amounts = admin_revenue_parts($summary['freelance']) ?>
        <tr class="clickable" >
          <td><strong>Freelancer</strong></td>
          <td><strong><?= $summary['freelance']['proj_cnt'] ?></strong></td>
          <td><strong><?= money($amounts['revenue']) ?></strong></td>
          <td><strong><?= money($amounts['cogs']) ?></strong></td>
          <td><strong><?= money($amounts['taxes']) ?></strong></td>
          <td><strong><?= money($amounts['income']) ?></strong></td>
        </tr>
        <tr class="hidden">
          <td colspan="6">
            <table class="span-17"> 
              <? foreach($breakdown['freelance'] as $project_type=>$data): ?>
                <? $amounts = admin_revenue_parts($data) ?>
                <tr>
                  <td class="first"><?= $job_types[$project_type] ?></td>
                  <td class="span-3"><?= $data['proj_cnt'] ?></td>
                  <td class="span-3"><?= money($amounts['revenue']) ?></td>
                  <td class="span-3"><?= money($amounts['cogs']) ?></td>
                  <td class="span-3"><?= money($amounts['taxes']) ?></td>
                  <td class="span-3 last"><?= money($amounts['income']) ?></td>
                </tr>
              <? endforeach ?>
            </table>
          </td>
        </tr>
      <? endif ?>

      <? $amounts = admin_revenue_parts($summary['total']) ?>
      <tr class="total">
        <td><strong>Total</strong></td>
        <td><strong></strong></td>
        <td><strong><?= money($amounts['revenue']) ?></strong></td>
        <td><strong><?= money($amounts['cogs']) ?></strong></td>
        <td><strong><?= money($amounts['taxes']) ?></strong></td>
        <td><strong><?= money($amounts['income']) ?></strong></td>
      </tr>
    </table>
  </body>
</html>
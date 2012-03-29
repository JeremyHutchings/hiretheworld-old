<? $this->load->view('admin/date-filter') ?>
<div id="revenue">
  <div id="content">
    <div class="container">
      <div class="span-24 prepend-top last">
        <div class="span-18">
          <table class="span-18">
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
                <td><strong><?= wordwrap('Design Contests') ?></strong></td>
                <td><strong></strong></td>
                <td><strong><?= wordwrap(money($amounts['revenue']), 15, "<br>", true) ?></strong></td>
                <td><strong><?= wordwrap(money($amounts['cogs']), 15, "<br>", true) ?></strong></td>
                <td><strong><?= wordwrap(money($amounts['taxes']), 15, "<br>", true) ?></strong></td>
                <td><strong><?= wordwrap(money($amounts['income']), 15, "<br>", true) ?></strong></td>
              </tr>
              <tr class="hidden">
                <td colspan="6">
                  <table class="span-17"> 
                    <? foreach($breakdown['contests'] as $project_type=>$data): ?>
                      <? $amounts = admin_revenue_parts($data) ?>
                      <tr>
                        <td class="first"><?= $contest_types[$project_type] ?></td>
                        <td class="span-3"><?= $breakdown['contests'][$project_type]['proj_cnt'] ?></td>
                        <td class="span-3"><?= wordwrap(money($amounts['revenue']), 15, "<br>", true) ?></td>
                        <td class="span-3"><?= wordwrap(money($amounts['cogs']), 15, "<br>", true) ?></td>
                        <td class="span-3"><?= wordwrap(money($amounts['taxes']), 15, "<br>", true) ?></td>
                        <td class="span-3 last"><?= wordwrap(money($amounts['income']), 15, "<br>", true) ?></td>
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
                <td><strong></strong></td>
                <td><strong><?= wordwrap(money($amounts['revenue']), 15, "<br>", true) ?></strong></td>
                <td><strong><?= wordwrap(money($amounts['cogs']), 15, "<br>", true) ?></strong></td>
                <td><strong><?= wordwrap(money($amounts['taxes']), 15, "<br>", true) ?></strong></td>
                <td><strong><?= wordwrap(money($amounts['income']), 15, "<br>", true) ?></strong></td>
              </tr>
              <tr class="hidden">
                <td colspan="6">
                  <table class="span-17"> 
                    <? foreach($breakdown['freelance'] as $project_type=>$data): ?>
                      <? $amounts = admin_revenue_parts($data) ?>
                      <tr>
                        <td class="first"><?= wordwrap($job_types[$project_type]) ?></td>
                        <td class="span-3">-</td>
                        <td class="span-3"><?= wordwrap(money($amounts['revenue']), 15, "<br>", true) ?></td>
                        <td class="span-3"><?= wordwrap(money($amounts['cogs']), 15, "<br>", true) ?></td>
                        <td class="span-3"><?= wordwrap(money($amounts['taxes']), 15, "<br>", true) ?></td>
                        <td class="span-3 last"><?= wordwrap(money($amounts['income']), 15, "<br>", true) ?></td>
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
              <td><strong><?= wordwrap(money($amounts['revenue']), 15, "<br>", true) ?></strong></td>
              <td><strong><?= wordwrap(money($amounts['cogs']), 15, "<br>", true) ?></strong></td>
              <td><strong><?= wordwrap(money($amounts['taxes']), 15, "<br>", true) ?></strong></td>
              <td><strong><?= wordwrap(money($amounts['income']), 15, "<br>", true) ?></strong></td>
            </tr>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
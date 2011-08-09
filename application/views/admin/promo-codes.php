<div id="promo" class="span-24 prepend-top last">

    <? if( $all == "false" ): ?>
      <a href="<?= HTW.'admin/promoCodes/true' ?>">Show Expired Promo Codes</a>
    <? else: ?>
      <a href="<?= HTW.'admin/promoCodes/false' ?>">Hide Expired Promo Codes</a>
    <? endif ?>

  <table>
    <tr>
      <th>Id</th>
      <th>Code</th>
      <th>Discount</th>
      <th>Expires</th>
      <th>Domain</th>
      <th>Actions</th>
    <? foreach( $promo_codes as $code): $code = $codeObject->load($code) ?>
      <tr>
        <td><?= $code->id ?></td>
        <td><?= $code->code ?></td>
        <td><? if ($code->percentage) echo $code->percentage.'%'; elseif ($code->credit) echo money($code->credit); ?></td>
        <td><?= format($code->expiry) ?><? if ($code->expired()): ?>&nbsp;<span class="red">[expired]</span><? endif ?></td>
        <td><?= $code->domain ?></td>
        <td>
          <a href="<?= HTW.'admin/edit/promoCodes/promocode/'.$code->id ?>">Edit</a>&nbsp;&nbsp;&nbsp;
          <? if( !$code->expired() ): ?>
            <a href="<?= HTW.'admin/delete/promocode/'.$code->id ?>">Expire</a>
          <? endif ?>
        </td>
      </tr>
    <? endforeach ?>
  </table>
  <hr />
  <h3>Add a new Promo Code</h3>
  <form id="promo-form" method="post" action="<?= HTW.'admin/addPromo' ?>">
    <?= form_label('Code','code') ?>
    <?= form_input('code','','class="required" maxlength=10') ?> 
    <br />
    <?= form_label('Description','description') ?>
    <?= form_textarea('description','','class="required" maxlength=250') ?> 
    <br />
    <?= form_label('Expiration Date','expiry') ?>
    <?= form_input('expiry','','class="dateISO date required"') ?>
    <br />
    
    <div class="select_discount"><a href="#" class="show_percentage">Use Percentage Discount</a>
      &nbsp;&nbsp; or &nbsp;&nbsp; <a href="#" class="show_credit">Use Fixed Credit Discount</a><br /></div>
    
    
    <div class="hidden percentage">
      <?= form_label('Discount Percentage','percentage') ?>
      <?= form_input('percentage','','class="digits" min="1" max="100" id="percentage_input" value=""') ?>
      <a href="#" class="show_credit">Use Fixed Credit Discount Instead</a>
    </div>
    
    <div class="hidden credit">
      <?= form_label('Fixed Credits Given','credit') ?>
      <?= form_input('credit','','class="digits" min="1" id="credit_input" value=""') ?>
      <a href="#" class="show_percentage">Use Percentage Discount Instead</a>
    </div>

    <br />
    <?= form_label('Email Domain','domain') ?>
    <?= form_input('domain','','class="help"') ?>
    <div class="tooltip">
      <p>If you want this promo code to be auto-applied to certain users who register with a specific email, then enter the domain of the email here. Domain of the email is everything after @. For example, the domain of support@hiretheworld.com is hiretheworld.com</p>
    </div>
    <br />
    <a href="#" class="action">Submit</a>
  </form>
</div>

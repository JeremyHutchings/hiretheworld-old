<div id="promo" class="span-24 prepend-top last">
  <table>
    <tr>
      <th>Code</th>
      <th>Discount</th>
      <th>Expires</th>
      <th>Domain</th>
      <th>Actions</th>
    <? foreach( $promo_codes as $code): $code = $codeObject->load($code) ?>
      <tr>
        <td><?= $code->code ?></td>
        <td><?= $code->percentage ?>%</td>
        <td><?= format($code->expiry) ?></td>
        <td><?= $code->domain ?></td>
        <td>
        <? if( !$code->expired() ): ?>
          <a href="<?= site_url('admin/delete/promocode/'.$code->id) ?>">Expire</a>
        <? endif ?>
        </td>
      </tr>
    <? endforeach ?>
  </table>
  <hr />
  <h3>Add a new Promo Code</h3>
  <form id="promo-form" method="post" action="<?= site_url('admin/addPromo') ?>">
    <?= form_label('Code','code') ?>
    <?= form_input('code','','class="required" maxlength=10') ?> 
    <br />
    <?= form_label('Description','description') ?>
    <?= form_textarea('description','','class="required" maxlength=250') ?> 
    <br />
    <?= form_label('Expiration Date','expiry') ?>
    <?= form_input('expiry','','class="dateISO date required"') ?>
    <br />
    <?= form_label('Discount Percentage','percentage') ?>
    <?= form_input('percentage','','class="required digits" min="1" max="100"') ?>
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

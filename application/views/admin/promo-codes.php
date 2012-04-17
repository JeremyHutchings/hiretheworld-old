<div id="promo" class="span-24 prepend-top last">
  <table>
    <tr>
      <th>Id</th>
      <th>Code</th>
      <th>Discount</th>
      <th>Expires</th>
      <th>Users</th>
      <th>Domain</th>
      <th>Actions</th>
    <? foreach( $promo_codes as $code): $code = $codeObject->load($code) ?>
      <tr>
        <td><?= $code->id ?></td>
        <td><?= $code->code ?></td>
        <td>
          <? if ( $code->type == $code::$_TYPES['percentage'] ) echo $code->amount.'%';
             elseif ( $code->type == $code::$_TYPES['credit'] ) echo money($code->amount); ?>
        </td>
        <td><?= format($code->expiry) ?></td>
        <td>
          <? $filter = array('promo_code_id='.$code->id) ?>
          <a href="<?= site_url('admin/listUsers').'?'.implode('&',$filter) ?>">
            <?= ( isset($used_codes[$code->id]) ) ? $used_codes[$code->id] : '' ?>
          </a>
        </td>
        <td><?= $code->domain ?></td>
        <td>
          <a href="<?= site_url('admin/edit/promoCodes/promocode/').$code->id ?>">Edit</a>&nbsp;&nbsp;&nbsp;
          <? if( !$code->expired() ): ?>
            <a href="<?= site_url('admin/delete/promocode/').$code->id ?>">Expire</a>
          <? endif ?>
        </td>
      </tr>
    <? endforeach ?>
  </table>
  <br />
  <a href="#" class="toggle_expired">Show Expired Promo Codes</a>
  <table id="expired_codes" class="hidden">
    <tr>
      <th>Id</th>
      <th>Code</th>
      <th>Discount</th>
      <th>Date Expired</th>
      <th>Users</th>
      <th>Domain</th>
      <th>Actions</th>
    <? foreach( $expired_codes as $code): $code = $codeObject->load($code) ?>
      <tr>
        <td><?= $code->id ?></td>
        <td><?= $code->code ?></td>
        <td>
          <? if ( $code->type == $code::$_TYPES['percentage'] ) echo $code->amount.'%';
             elseif ( $code->type == $code::$_TYPES['credit'] ) echo money($code->amount); ?>
        </td>
        <td><?= format($code->expiry) ?></td>
        <td>
          <? $filter = array('promo_code_id='.$code->id) ?>
          <a href="<?= site_url('admin/listUsers').'?'.implode('&',$filter) ?>">
            <?= ( isset($used_codes[$code->id]) ) ? $used_codes[$code->id] : '' ?>
          </a>
        </td>
        <td><?= $code->domain ?></td>
        <td><a href="<?= site_url('admin/edit/promoCodes/promocode/').$code->id ?>">Edit</a></td>
      </tr>
    <? endforeach ?>
  </table>
  <hr />
  <h3>Add a new Promo Code</h3>
  <form id="promo-form" method="post" action="<?= site_url('admin/addPromo') ?>">  
    <?= form_label('Code', 'code') ?>
    <?= form_input('code', '', 'class="required" maxlength=10') ?> 
    <br />
    <?= form_label('Description', 'description') ?>
    <?= form_textarea('description', '', 'class="required" maxlength=250') ?> 
    <br />
    <?= form_label('Expiration Date', 'expiry') ?>
    <?= form_input('expiry', '', 'class="dateISO date required"') ?>
    <br />

    <div>
      <?= form_label('Discount Percentage', 'amount', array('id'=>'amount_label')) ?>
      <?= form_dropdown('type', array( 1 => 'percentage', 2 => 'credit' ), promocode::$_TYPES['percentage'], 'id="promo_type"') ?>
      <?= form_input('amount', '', 'class="digits" min="1" max="100" id="amount_input" value=""') ?>   
    </div>

    <br />
    <?= form_label('Email Domain','domain') ?>
    <?= form_input('domain','','class="help"') ?>
    <div class="tooltip">
      <p>If you want this promo code to be auto-applied to certain users who signed up with a specific email, then enter the domain of the email here. Domain of the email is everything after @. For example, the domain of support@hiretheworld.com is hiretheworld.com</p>
    </div>
    <br />
    <a href="#" class="action">Submit</a>
  </form>
</div>

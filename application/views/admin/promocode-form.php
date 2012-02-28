<div id="edit" class="span-24 prepend-top last">
  <h3><a href="<?= site_url('admin/'.$page) ?>"><?= ucfirst($page) ?></a>&nbsp;&gt;&nbsp;<?= $page_description ?></h3>
    <form id="promo-form" method="post" action="<?= HTW.'admin/process/promocode' ?>">
      
      <?= form_hidden('id', $promocode->id) ?>
      <input type="hidden" name="type" id="promocode_type" value="<?= $promocode->type ?>">
      
      <?= form_label('Code', 'code') ?>
      <?= form_input('code', $promocode->code, 'class="required" maxlength=10') ?> 
      <br />
      <?= form_label('Description', 'description') ?>
      <?= form_textarea('description', $promocode->description, 'class="required" maxlength=250') ?> 
      <br />
      <?= form_label('Expiration Date', 'expiry') ?>
      <?= form_input('expiry', $promocode->expiry, 'class="dateISO date required"') ?>
      <br />

      <div>
          <? if ( $promocode->type == $promocode::$_TYPES['percentage'] )
            {
              $label = 'Discount Percentage';
              $attr = 'class="digits" min="1" max="100" id="amount_input" value=""';
            }
            else
            {
              $label = 'Fixed Credit Amount';
              $attr = 'class="digits" min="1" id="amount_input" value=""';
            }
          ?>
          <?= form_label($label, 'amount', array('id'=>'amount_label')) ?>
          <?= form_dropdown('type', array( 1 => 'percentage', 2 => 'credit' ), $promocode->type, 'id="promo_type"') ?>
          <?= form_input('amount', $promocode->amount, $attr) ?>   
      </div>

      <br />
      <?= form_label('Email Domain', 'domain') ?>
      <?= form_input('domain', $promocode->domain, 'class="help"') ?>
      <div class="tooltip">
        <p>If you want this promo code to be auto-applied to certain users who signed up with a specific email, then enter the domain of the email here. Domain of the email is everything after @. For example, the domain of support@hiretheworld.com is hiretheworld.com</p>
      </div>
      <br />
      <a href="#" class="action">Save</a>
    </form>
</div>
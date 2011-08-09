<div id="edit" class="span-24 prepend-top last">
  <h3><a href="<?= site_url('admin/'.$page) ?>"><?= ucfirst($page) ?></a>&nbsp;&gt;&nbsp;<?= $page_description ?></h3>
    <form id="promo-form" method="post" action="<?= HTW.'admin/process/promocode' ?>">
      <?= form_hidden('id', $promocode->id) ?>
      <?= form_label('Code', 'code') ?>
      <?= form_input('code', $promocode->code, 'class="required" maxlength=10') ?> 
      <br />
      <?= form_label('Description', 'description') ?>
      <?= form_textarea('description', $promocode->description, 'class="required" maxlength=250') ?> 
      <br />
      <?= form_label('Expiration Date', 'expiry') ?>
      <?= form_input('expiry', $promocode->expiry, 'class="dateISO date required"') ?>
      <br />
      
      <div class="<? if(!isset($promocode->percentage)) echo 'hidden'; ?> percentage">
        <?= form_label('Discount Percentage', 'percentage') ?>
        <?= form_input('percentage', $promocode->percentage, 'class="digits" min="1" max="100" id="percentage_input" value=""') ?>
        <a href="#" class="show_credit">Use Fixed Credit Discount Instead</a>
      </div>
      
      <div class="<? if(!isset($promocode->credit)) echo 'hidden'; ?> credit">
        <?= form_label('Fixed Credits Given', 'credit') ?>
        <?= form_input('credit', $promocode->credit, 'class="digits" min="1" id="credit_input" value=""') ?>
        <a href="#" class="show_percentage">Use Percentage Discount Instead</a>
      </div>

      <br />
      <?= form_label('Email Domain', 'domain') ?>
      <?= form_input('domain', $promocode->domain, 'class="help"') ?>
      <div class="tooltip">
        <p>If you want this promo code to be auto-applied to certain users who register with a specific email, then enter the domain of the email here. Domain of the email is everything after @. For example, the domain of support@hiretheworld.com is hiretheworld.com</p>
      </div>
      <br />
      <a href="#" class="action">Save</a>
    </form>
</div>
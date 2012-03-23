<? $ci = &get_instance(); $ci->load->model('paymentMethod'); ?>
<div class="payment-methods" />
  <? if( $this->auth_user->loggedIn() and count( $this->auth_user->paymentMethods() ) > 0 ): ?>
    <? $count = 1; $hidden = 'hidden'; ?>
    <? foreach( $this->auth_user->paymentMethods() as $paymentMethod ): $paymentMethod = $ci->paymentMethod->load( $paymentMethod ) ?>
      <div class="span-15 append-bottom pmi">
        <?= form_radio(array('name'=>'payment_method_id','id'=>'payment_method_id'.$count,'value'=>$paymentMethod->id,'checked'=>$paymentMethod->is(paymentMethod::$_STATUSES['active']),'class'=>'required cc-info')) ?>
        <?= form_label('Pay using '.$paymentMethod->cardType().' ending in '.$paymentMethod->identifier, 'payment_method_id'.$count) ?>
      </div>
      <? $count++ ?>
    <? endforeach ?>
    <div class="span-15 append-bottom pmi">
      <?= form_radio(array('name'=>'payment_method_id','id'=>'payment_method_id_new','value'=>'','checked'=>count( $this->auth_user->paymentMethods() ) == 0,'class'=>'required')) ?>
      <?= form_label('Add a new Visa or Master Card', 'payment_method_id_new') ?>
    </div>
  <? else: $hidden = '' ?>
  <? endif ?>
  <div id="new-card" class="<?= $hidden ?>">
    <?= $this->load->view('forms/new_credit_card') ?>
  </div>
</div>

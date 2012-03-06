<? if( $this->auth_user->owns($project) ) : ?>
  <div id="payment-box" class="hidden">
    <form id="payment-form" method="post" action="#">
      <? foreach( $this->auth_user->paymentMethods() as $paymentMethod ): $paymentMethod = $paymentMethodObject->load( $paymentMethod ) ?>
        <div class="span-12 last">
          <div class="span-2">
            <?= form_radio(array('name'=>'payment_method_id','id'=>'payment_method_id','value'=>$paymentMethod->id,'checked'=>$paymentMethod->is( paymentMethod:: $_STATUSES['active']),'class'=>'required')) ?>
          </div>
          <div class="span-10 last">
            <?= form_label('Pay using '.$paymentMethod->cardType().' ending in '.$paymentMethod->identifier,'payment_method_id') ?>
          </div>
        </div>
      <? endforeach ?>
      <div class="span-12 last">
        <div class="span-2">
          <?= form_radio(array('name'=>'payment_method_id','id'=>'payment_method_id_not','checked'=>count( $this->auth_user->paymentMethods() ) == 0)) ?>
        </div>
        <div class="span-10 last">
          <?= form_label('Add a new Card','payment_method_id_not')  ?>
        </div>
      </div>
      <div id="new-card" class="hidden">
        <?= $this->load->view('forms/new_credit_card') ?>
      </div>
      <?= form_hidden('email',$this->auth_user->email_address) ?>
      <?= form_hidden('orderNumber','Design-Contest-'.time()) ?>
    </form>
  </div>
<? endif ?>

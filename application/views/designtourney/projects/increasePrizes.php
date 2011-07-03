<div class="span-10 last">
	<form id="increaseForm-form">
  	<? $i=1; ?>
    <? foreach( $project->prizes() as $prize ): ?>
      <div class="span-10 last">
        <div class="span-3">
          <?= form_label('Prize '.$i) ?>
        </div>
        <div class="span-7 last">
          <?= form_input('prize_'.$i,$prize->amount,'class="required number" min="'.$prize->amount.'"') ?>
        </div>
      </div>
      <? $i++; ?>
		<? endforeach ?>
    <?= form_hidden('minimum_prize',$project->projectType()->minimum_price) ?>
  </form>
  <div class="span-10 last">
  	<a href="#" id="add_prize">Add prize</a>
  </div>
  <div class="span-3">
  	<?= form_label('Admin fee') ?>
  </div>
  <div class="span-7 last" id="admin_fee"></div>
  <div class="span-3">
  	<?= form_label('Tax') ?>
  </div>
  <div class="span-7 last" id="tax"></div>
  <div class="span-3">
  	<?= form_label('Total') ?>
  </div>
  <div class="span-7 last" id="total"></div>
  <div class="span-5 prepend-top">
  	<a href="<?= HTW.'designtourney/projects/pay/'.$project->id.'/credit card/increasePrize' ?>" class="action large" id="pay-button">Pay with Credit Card</a>
  </div>
  <div class="span-5 prepend-top last">
  	<a href="#" class="action large" id="paypal-button">Pay with Paypal</a>
  </div>
	<?= $paypal_form ?>
  <?= form_hidden('admin-fee',project::$_ADMIN_FEE) ?>
  <?= form_hidden('admin-percent',project::$_ADMIN_PERCENT) ?>
  <?= form_hidden('tax-percent',$project->taxRate()) ?>
  <?= form_hidden('tourney-charge-percent',project::$_TOURNEY_PERCENT) ?>
</div>

<script type="text/javascript" src="<?= site_url('application/scripts/jquery/validate.js') ?>?vers=<?= $this->config->item('version') ?>"></script>
<? if($page != 'brief'): ?>
	<script type="text/javascript" src="<?= site_url('application/scripts/projects/brief.js') ?>?vers=<?= $this->config->item('version') ?>"></script>
<? endif ?>
<script type="text/javascript" src="<?= site_url('application/scripts/projects/increasePrizes.js') ?>?vers=<?= $this->config->item('version') ?>"></script>

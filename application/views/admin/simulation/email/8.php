<?= form_label('Receiver First Name:', 'fname', array('class' => 'span-8')) ?>
<?= form_input($data = array('name' => 'fname','id' => 'fname')); ?>
<br />
<?= form_label('Amount:', 'amount', array('class' => 'span-8')) ?>
<?= form_input($data = array('name' => 'amount','id' => 'amount')); ?>
<br />
<?= form_label('Sender Display Name:', 'sdname', array('class' => 'span-8')) ?>
<?= form_input($data = array('name' => 'sdname','id' => 'sdname')); ?>
<br />
<?= form_label('Provider Title:', 'ptitle', array('class' => 'span-8')) ?>
<?= form_input($data = array('name' => 'ptitle','id' => 'ptitle')); ?>
<br />
<?= form_label('Provider Display Name:', 'pdname', array('class' => 'span-8')) ?>
<?= form_input($data = array('name' => 'pdname','id' => 'pdname')); ?>

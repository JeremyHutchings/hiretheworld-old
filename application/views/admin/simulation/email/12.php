<?= form_label('Receiver First Name:', 'fname', array('class' => 'span-8')) ?>
<?= form_input($data = array('name' => 'fname','id' => 'fname')); ?>
<br />
<?= form_label('Withdrawal Method Name:', 'wname', array('class' => 'span-8')) ?>
<?= form_input($data = array('name' => 'wname','id' => 'wname')); ?>
<br />
<?= form_label('Withdrawal Method Credentials:', 'credentials', array('class' => 'span-8')) ?>
<?= form_input($data = array('name' => 'credentials','id' => 'credentials')); ?>
<br />
<?= form_label('Withdrawal Method Amount:', 'amount', array('class' => 'span-8')) ?>
<?= form_input($data = array('name' => 'amount','id' => 'amount')); ?>

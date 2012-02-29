<?= form_label('Receiver First Name:', 'fname', array('class' => 'span-8')) ?>
<?= form_input($data = array('name' => 'fname','id' => 'fname')); ?>
<br />
<?= form_label('Card Type:', 'uname', array('class' => 'span-8')) ?>
<?= form_input($data = array('name' => 'ctype','id' => 'ctype')); ?>
<br />
<?= form_label('Payment Identifier:', 'identifier', array('class' => 'span-8')) ?>
<?= form_input($data = array('name' => 'identifier','id' => 'identifier')); ?>
<br />
<?= form_label('In Progress:', 'inprogress', array('class' => 'span-8')) ?>
<?= form_input($data = array('name' => 'inprogress','id' => 'inprogress')); ?>

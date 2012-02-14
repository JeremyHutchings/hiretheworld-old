<?= form_label('Receiver First Name:', 'fname', array('class' => 'span-8')) ?>
<?= form_input($data = array('name' => 'fname','id' => 'fname')); ?>
<br />
<?= form_label('Sender Username:', 'uname', array('class' => 'span-8')) ?>
<?= form_input($data = array('name' => 'uname','id' => 'uname')); ?>
<br />
<?= form_label('Message Subject:', 'subject', array('class' => 'span-8')) ?>
<?= form_input($data = array('name' => 'subject','id' => 'subject')); ?>
<br />
<?= form_label('Message Body:', 'body', array('class' => 'span-8')) ?>
<?= form_input($data = array('name' => 'body','id' => 'body')); ?>
<br />
<?= form_label('Message ID:', 'mid', array('class' => 'span-8')) ?>
<?= form_input($data = array('name' => 'mid','id' => 'mid')); ?>

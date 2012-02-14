<?= form_label('Receiver First Name:', 'fname', array('class' => 'span-8')) ?>
<?= form_input($data = array('name' => 'fname','id' => 'fname')); ?>
<br />
<?= form_label('User Owns Job:', 'owns', array('class' => 'span-8')) ?>
<?= form_input($data = array('name' => 'owns','id' => 'owns')); ?>
<br />
<?= form_label('Provider Title:', 'provider_title', array('class' => 'span-8')) ?>
<?= form_input($data = array('name' => 'provider_title','id' => 'provider_title')); ?>
<br />
<?= form_label('Reason:', 'reason', array('class' => 'span-8')) ?>
<?= form_input($data = array('name' => 'reason','id' => 'reason')); ?>
<br />
<?= form_label('Client Name:', 'client_name', array('class' => 'span-8')) ?>
<?= form_input($data = array('name' => 'client_name','id' => 'client_name')); ?>
<br />
<?= form_label('Assignment ID:', 'aid', array('class' => 'span-8')) ?>
<?= form_input($data = array('name' => 'aid','id' => 'aid')); ?>

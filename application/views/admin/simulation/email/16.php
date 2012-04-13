<?= form_label('Receiver First Name:', 'fname', array('class' => 'span-8')) ?>
<?= form_input($data = array('name' => 'fname','id' => 'fname')); ?>
<br />
<?= form_label('Provider Name:', 'pname', array('class' => 'span-8')) ?>
<?= form_input($data = array('name' => 'pname','id' => 'pname')); ?>
<br />
<?= form_label('Provider Title:', 'title', array('class' => 'span-8')) ?>
<?= form_input($data = array('name' => 'title','id' => 'title')); ?>
<br />
<?= form_label('Assignment ID:', 'aid', array('class' => 'span-8')) ?>
<?= form_input($data = array('name' => 'aid','id' => 'aid')); ?>
<?= form_hidden('owns', 'true') ?>

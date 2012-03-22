<?= form_label('Receiver User Name:', 'uname', array('class' => 'span-8')) ?>
<?= form_input($data = array('name' => 'uname','id' => 'uname')); ?>
<br />
<?= form_label('Job Title:', 'title', array('class' => 'span-8')) ?>
<?= form_input($data = array('name' => 'title','id' => 'title')); ?>
<br />
<?= form_label('Job ID:', 'jid', array('class' => 'span-8')) ?>
<?= form_input($data = array('name' => 'jid','id' => 'jid')); ?>
<br />
<?= form_label('Number of Applicants:', 'number_of_candidates', array('class' => 'span-8')) ?>
<?= form_input($data = array('name' => 'number_of_candidates','id' => 'number_of_candidates')); ?>
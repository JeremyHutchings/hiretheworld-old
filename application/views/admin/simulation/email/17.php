<?= form_label('Receiver First Name:', 'fname', array('class' => 'span-8')) ?>
<?= form_input($data = array('name' => 'fname','id' => 'fname')); ?>
<br />
<?= form_label('User Owns Job:', 'owns', array('class' => 'span-8')) ?>
<?= form_input($data = array('name' => 'owns','id' => 'owns')); ?>
<br />
<?= form_label('Sender Name:', 'sname', array('class' => 'span-8')) ?>
<?= form_input($data = array('name' => 'sname','id' => 'sname')); ?>
<br />
<?= form_label('Comment:', 'comment', array('class' => 'span-8')) ?>
<?= form_input($data = array('name' => 'comment','id' => 'comment')); ?>
<br />
<?= form_label('Job Title:', 'title', array('class' => 'span-8')) ?>
<?= form_input($data = array('name' => 'title','id' => 'title')); ?>
<br />
<?= form_label('Job ID:', 'jid', array('class' => 'span-8')) ?>
<?= form_input($data = array('name' => 'jid','id' => 'jid')); ?>

<?= form_open('test/xmpp', array('id' => 'set')) ?>
<?= form_label('To:', 'to') ?>
<br />
<?= form_input(array('name' => 'to')) ?>
<br />
<?= form_label('From:', 'from') ?>
<br />
<?= form_input(array('name' => 'from')) ?>
<br />
<?= form_label('Message:', 'message') ?>
<br />
<?= form_input(array('name' => 'message')) ?>
<br />
<?= form_submit('submit', 'Send Message') ?>
<?= form_close() ?>
<br />
<br />
<br />
<br />
<br />
<?= form_open('test/xmpp', array('id' => 'get')) ?>
<?= form_label('Id:', 'id') ?>
<br />
<?= form_input(array('name' => 'id')) ?>
<br />
<?= form_submit('submit', 'Get Message') ?>
<?= form_close() ?>
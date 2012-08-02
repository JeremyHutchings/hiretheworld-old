<h3>Join Room:</h3>
<br />
<?= form_open('test/xmpp', array('id' => 'join')) ?>
<?= form_label('Room:', 'room') ?>
<br />
<?= form_input(array('name' => 'room')) ?>
<br />
<?= form_submit('submit', 'Send Message') ?>
<?= form_close() ?>
<br />
<br />
<br />
<h3>Log:</h3>
<br />
<div id="chat-log">
</div>
<br />
<h3>Send Message:</h3>
<br />
<?= form_open('test/xmpp', array('id' => 'send')) ?>
<?= form_label('Message:', 'message') ?>
<br />
<?= form_input(array('name' => 'message')) ?>
<br />
<?= form_label('File:', 'attachment') ?>
<br />
<input type="file" id="attachment">
<br />
<?= form_submit('submit', 'Send Message') ?>
<?= form_close() ?>
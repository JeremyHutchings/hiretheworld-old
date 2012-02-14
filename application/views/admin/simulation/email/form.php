<?
  $notifications = $this->notification->getNotifications();
  $notification = $notifications[$id];
  $view = $this->load->view('admin/simulation/email/'.$id, '', true);

  if(trim($view) != '<strong> No Such Email </strong>' && trim($view) != '<strong> Not Yet Implemented </strong>'):
?>
<h2><?= $notification['label'] ?></h2>
<?= form_open('admin/simulation/email'); ?>
  <?= form_hidden('id', $id) ?>
  <?= form_label('Email Address to which to send: ', 'email_address', array('class' => 'span-8')) ?>
  <?= form_input($data = array('name' => 'email_address','id' => 'email_address')); ?>
  <br />
  <?= $view ?>
  <br />
  <?= form_submit('submit', 'Send Email'); ?>
<?= form_close(); ?>
<? else: ?>
  <?= $view ?>
<? endif ?>

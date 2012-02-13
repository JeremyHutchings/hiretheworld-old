<?
  $notifications = $this->notification->getNotifications();
  $notification = $notifications[$id];
?>
<h2><?= $notification['label'] ?></h2>
<?= form_open('simulation/email'); ?>
  <?= form_hidden('id', $id) ?>
  <?= form_label('Email Address to which to send: ', 'email_address') ?>
  <?= form_input($data = array('name' => 'email_address','id' => 'email_address');) ?>
  <?= $this->load->view('admin/simulation/email/'.$id); ?>
<?= form_close(); ?>

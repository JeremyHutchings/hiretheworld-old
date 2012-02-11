<?
  $notifications = $this->notification->getNotifications();
  $notification = $notifications[$id];
?>
<h2><?= $notification['label'] ?></h2>
<?= form_open('simulation/email'); ?>
  <?= form_hidden('id', $id) ?>
  <?= $this->load->view('admin/simulation/email/'.$id); ?>
<?= form_close(); ?>

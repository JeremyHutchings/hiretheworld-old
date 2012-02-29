<? $this->load->helper('form'); ?>
<div id="simulation" class="span-24 prepend-top">
  <h1>Simulate Events</h1>
  <div id="email-simulation">
    <div>
      <h2>Email Events</h2>
      <?= form_open('simulation/email'); ?>

      <? foreach($notifications as $id => $event): ?>
        <? if(!empty($event['label'])): ?>
          <? $events[$id] = $event['label'] ?>
        <? endif ?>
      <? endforeach ?>

      <?= form_label('Select an email to send', 'email') ?>
      <?= form_dropdown('email_id', $events); ?>
      <?= form_close(); ?>
    </div>
    <div id="ajax_form_display" class="prepend-top">
      <? $data['id'] = 1; ?>
      <?= $this->load->view('admin/simulation/email/form', $data); ?>
    </div>
  </div>
</div>

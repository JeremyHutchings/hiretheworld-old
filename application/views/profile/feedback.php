<div id="feedback" class="span-15 container">
<?= form_hidden('username', $user->user_name) ?>
<?= form_hidden('thispage') ?>
<?= form_hidden('current_filter') ?>
<?= form_hidden('current_order') ?>

  <div class="span-14" id="list">
    <?
      // include the first page in the original render instead of
      // pulling it in through ajax
      $update_data['embedded'] = true;
      $this->load->view_escaped($update_view, $update_data);
    ?>
  </div>
</div>


<div class="prepend-top" >
  <? if(isset($order_list)): ?>
    <h3>Ordering By:</h3><div><?= $order_list ?></div>
  <? endif ?>
  <? if(count($order_options)): ?>
    <div class="append-bottom">
      <?= form_open('admin/heard_about_us/') ?>
      <?= form_label('Order By:', 'ordering'); ?>
      <?= form_dropdown('ordering', $order_options) ?>
      <?= form_hidden('filter', implode('&', $filter)) ?>
      <?= form_submit('submit', 'Add'); ?>
      <?= form_close() ?>
    </div>
  <? endif ?>
  <div class="append-bottom">
    <a href="<?= site_url('admin/heard_about_us') ?>">
      <h3>Clear Filters</h3>
    </a>
  </div>
  <table class="span-24">
    <thead>
      <tr>
        <th class="first span-5">Username</th>
        <th class="first span-3">Registration</th>
        <th class="span-6">Category</th>
        <th class="last span-10">Description</th>
      </tr>
    </thead>
    <? foreach( $users->result() as $user ): ?>
    <tbody>
      <tr>
        <td class="first"><?= $user->user_name ?></td>
        <td>
          <? $link_filter = $filter ?>
          <? $link_filter['registration_date'] = 'registration_date='.$user->registration_date ?>
          <a href="<?= site_url('admin/heard_about_us').'?'.implode('&',$link_filter) ?>">
            <?= $user->registration_date ?>
          </a>
        </td>
        <td>
          <? $link_filter = $filter ?>
          <? $link_filter['category_id'] = 'category_id='.$user->category_id ?>
          <a href="<?= site_url('admin/heard_about_us').'?'.implode('&',$link_filter) ?>">
            <?= $user->category ?>
          </a>
        </td>
        <td><?= $user->description ?></td>
      </tr>
    <? endforeach ?>
    </tbody>
    </table>
</div>

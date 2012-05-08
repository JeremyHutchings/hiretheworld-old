<div class="prepend-top" id="report">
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
        <th>Role</th>
        <th class="span-2">Username</th>
        <th>Registration</th>
        <th>Category</th>
        <th>Description</th>
      </tr>
    </thead>
    <tbody>
    <? foreach( $users->result() as $user ): ?>
      <? $userObject->load($user) ?>
      <? $role = $userObject->isProvider() ? 2 : ($userObject->isClient() ? 1 : null);
        if($role === null)
        {
          if( !$userObject->mustSee('destiny_page') )
          {
            $role = $userObject->getUserSystemMessage('destiny_page')->action_id;
          }
          else
          {
            $role = 0;
          }
        }

        $role = ($role == 1) ? 'Employer' : ($role == 2 ? 'Freelancer' : 'unknown');
       ?>

      <tr>
        <td class="row-<?= strtolower($role) ?>"><strong><?= $role ?></strong></td>
        <td class="first"><?= $user->user_name ?></td>
        <td>
          <? $link_filter = $filter ?>
          <? $link_filter['registration_date'] = 'registration_date='.$user->registration_date ?>
          <a href="<?= site_url('admin/heard_about_us').'?'.implode('&',$link_filter) ?>">
            <?= date('Y-m-d', strtotime($user->registration_date)) ?><?= zenhelp(null, $user->registration_date) ?>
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

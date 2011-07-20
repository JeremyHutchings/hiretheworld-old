<div id="header-yellow">
  <div class="container">
    <h1><?= $page_title ?></h1>
  </div>
</div>
<div id="content" class="container">
  <div class="span-24 prepend-top">
    <table class="span-24">
      <thead>
      <tr>
        <th class="first span-5">Username</th>
        <th class="span-4">First Name</th>
        <th class="span-4">Last Name</th>
        <th class="span-4">Email</th>
        <th class="span-4">Registration Date</th>
        <th class="span-4">Last Activity</th>
      </tr>
      </thead>
      <tbody>
      <? foreach( $users as $cur ): $userObject->read($cur->id); ?>
      <tr>
        <td class="first">
          <a href="<?= site_url('users/profile/'.$cur->user_name) ?>"><?= $cur->user_name ?></a>
        </td>
        <td><?= $cur->first_name ?></td>
        <td><?= $cur->last_name ?></td>
        <td><?= $cur->email_address ?></td>
        <td><?= date('M d, y H:i', strtotime($cur->registration_date)) ?></td>
        <td><?= date('M d, y H:i', strtotime($cur->last_active)) ?></td>
      </tr>
      <tr>
        <td colspan=6>Subcategories:&nbsp;<?= commaDelimit($userObject->subcategories(),'name') ?></td>
      </tr>
      <? endforeach ?>
      </tbody>
    </table>
  </div>
</div>

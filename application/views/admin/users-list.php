<div id="report" class="span-24">
  <? $this->load->view('admin/pagination') ?>
  <table class="span-24" style="border-bottom:none;">
    <thead>
      <tr>
        <th rowspan=2 class="first span-5"><a href="#" class="sort" id="user_name">Username</th>
        <th rowspan=2 class="span-4"><a href="#" class="sort" id="first_name">Name</th>
        <th rowspan=2 class="span-4">Email</th>
        <th rowspan=2 class="span-2"><a href="#" class="sort" id="profile_completeness">Profile</a></th>
        <th rowspan=2 class="span-3"><a href="#" class="sort" id="registration_date">Registration Date</th>
        <th colspan=7>Activity</th>
      </tr>
      <tr>
        <th class="span-3"><a href="#" class="sort" id="last_active">Last Login</a></th>
        <th class="span-3"><a href="#" class="sort" id="last_record">Last Activity</a></th>
        <th class="span-1"><a href="#" class="sort" id="entries">Entries</a></th>
        <th class="span-1"><a href="#" class="sort" id="applications">Appli cations</a></th>
        <th class="span-2"><a href="#" class="sort" id="total_earned">Total Earned</a></th>
        <th class="span-1"><a href="#" class="sort" id="contests">Contests</a></th>
        <th class="span-1"><a href="#" class="sort" id="jobs">Jobs</a></th>
      </tr>
    </thead>
    <tbody>
    <? foreach( $users as $cur ): $userObject->read($cur->id); ?>
      <tr>
        <td class="first">
          <a href="<?= site_url('users/profile/'.$cur->user_name) ?>"><?= $cur->user_name ?></a>
        </td>
        <td><?= $cur->first_name.' '.$cur->last_name ?></td>
        <td><?= $cur->email_address ?></td>
        <td><?= $cur->profile_completeness ?>%</td>
        <td><?= date('m/d/y, g:ia', strtotime($cur->registration_date)) ?></td>
        <td><?= date('m/d/y, g:ia', strtotime($cur->last_active)) ?></td>
        <td><?= date('m/d/y, g:ia', strtotime($cur->last_record)) ?></td>
        <td><?= $cur->entries ?></td>
        <td><?= $cur->applications ?></td>
        <td><?= money($cur->total_earned) ?></td>
        <td><?= $cur->contests ?></td>
        <td><?= $cur->jobs ?></td>
      </tr>
      <tr>
        <td colspan=12 style="border-bottom:1px solid black;">Subcategories:&nbsp;<?= commaDelimit($userObject->subcategories(),'name') ?></td>
      </tr>
    <? endforeach ?>
    </tbody>
  </table>
  <? $this->load->view('admin/pagination') ?>
</div>

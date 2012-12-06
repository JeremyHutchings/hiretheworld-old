<div id="report" class="span-24">
  <? $this->load->view('admin/pagination') ?>
  &nbsp;[Total results: <?= $total_result ?>]
  <table class="span-24">
    <thead>
      <tr>
        <th rowspan=2 class="first span-5"><a href="#" class="sort" id="user_name">User</a></th>
        <th rowspan=2 class="span-4">Email / Phone number</th>
        <th rowspan=2 class="span-2"><a href="#" class="sort" id="profile_completeness">Profile</a></th>
        <th rowspan=2 class="span-3"><a href="#" class="sort" id="registration_date">Registration Date</a></th>
        <th rowspan=2 class="span-2">Email notifi cations</th>
        <th colspan=8>Activity</th>
        <th rowspan=2 class="span-2">Actions</th>
      </tr>
      <tr>
        <th class="span-3"><a href="#" class="sort" id="last_active">Last Login</a></th>
        <th class="span-3"><a href="#" class="sort" id="last_record">Last Activity</a></th>
        <th class="span-1"><a href="#" class="sort" id="entries">Entries</a></th>
        <th class="span-1"><a href="#" class="sort" id="applications">Appli cations</a></th>
        <th class="span-2"><a href="#" class="sort" id="total_earned">Total Earned</a></th>
        <th class="span-1"><a href="#" class="sort" id="contests">Contests</a></th>
        <th class="span-1"><a href="#" class="sort" id="jobs">Jobs</a></th>
        <th class="span-2"><a href="#" class="sort" id="total_spent">Total Spent</a></th>
      </tr>
    </thead>

    <tbody>
    <? foreach( $users as $key => $cur ): $userObject->read($cur->id); ?>
      <tr>
        <td class="first">
          <a href="<?= site_url('admin/loginAs/'.$cur->id) ?>" target="_blank" title="Login as User"><?= $cur->user_name ?></a><br/>
          <?= $cur->first_name.' '.$cur->last_name ?>
        </td>
        <td>
          <?= $cur->email_address ?>
          <? if( $userObject->address()->phone_number ): ?>
          <br/><?= $userObject->address()->phone_number ?>
          <? endif ?>
        </td>
        <td><?= $cur->profile_completeness ?>%</td>
        <td><?= date('m/d/y, g:ia', strtotime($cur->registration_date)) ?></td>
        <td><?= $notifications[$key]->subscribed ?>/<?= $notifications[$key]->total ?></td>
        <td><?= date('m/d/y, g:ia', strtotime($cur->last_active)) ?></td>
        <td><?= date('m/d/y, g:ia', strtotime($cur->last_record)) ?></td>
        <td><?= $cur->entries ?></td>
        <td><?= $cur->applications ?></td>
        <td><?= money($cur->total_earned) ?></td>
        <td><?= $cur->contests ?></td>
        <td><?= $cur->jobs ?></td>
        <td><?= money($cur->total_spent) ?></td>
        <td>
          <a href="<?= site_url('profile/'.$cur->user_name) ?>" title="View User's Profile">Profile</a>
          <a href="<?= site_url('admin/ledgerCredits/'.$cur->id) ?>" title="Add/Remove User Credits">Credits</a>
          <select name="designer-level" data-current-level="<?= $userObject->currentLevel()->id ?>">
            <option value="">Select Level</option>
            <option value="<?= site_url('admin/setDesignerLevel/basic/'.$cur->id) ?>" <?= $userObject->isBasic()? 'disabled="disabled"': '' ?> data-value="<?= htw_user::designerLevel('basic')->id ?>">Basic</option>
            <option value="<?= site_url('admin/setDesignerLevel/pro/'.$cur->id) ?>" <?= $userObject->isPro()? 'disabled="disabled"': '' ?> data-value="<?= htw_user::designerLevel('pro')->id ?>">Pro</option>
            <option value="<?= site_url('admin/setDesignerLevel/elite/'.$cur->id) ?>" <?= $userObject->isElite()? 'disabled="disabled"': '' ?> data-value="<?= htw_user::designerLevel('elite')->id ?>">Elite</option>
          </select>
          <? if ((!empty($cur->withdrawal_date)) && (!$userObject->canWithdraw())): ?>
            <a class="action tiny multi-click" href="<?= site_url('admin/securityReports/' . $cur->id) ?>" target="_blank">Security Reports</a>
          <? endif ?>
          <? if ($cur->banned): ?>
            <a class="action tiny" href="<?= site_url('admin/ban/' . $cur->id . '/0') ?>">Unban</a>
          <? else: ?>
            <a class="action tiny multi-click normal-ban" href="<?= site_url('admin/ban/' . $cur->id . '/1') ?>">Ban</a>
          <? endif ?>
          <? if ($cur->ninja_ban): ?>
            <a class="action tiny" href="<?= site_url('admin/ninjaBan/' . $cur->id . '/0') ?>">Ninja Unban</a>
          <? else: ?>
            <a class="action tiny multi-click ninja-ban" href="<?= site_url('admin/ninjaBan/' . $cur->id . '/1') ?>">Ninja Ban</a>
          <? endif ?>
          <a class="action tiny multi-click reset-password" href="<?= site_url('admin/reset_password/'.$cur->id) ?>" title="Reset the Users Password to '1234'">Reset PWD</a>
        </td>
      </tr>
      <tr>
        <td colspan = 14>
          <?
          $skillarray = $userObject->skills();
          $numItems = count($skillarray);
          $ct = 1;
          ?>
          <? if ($numItems == 0): ?>
            <?= 'No Skills Listed' ?>
          <? else: ?>
            <b> Skills: </b>
            <? foreach ($skillarray as $item):?>
              <? if ($ct != $numItems): ?>
                <?= $item->name . ' (' . $item->level . '), ' ?>
                <? $ct++; ?>
              <? else: ?>
                <?= $item->name . ' (' . $item->level . ')' ?>
              <? endif ?>
            <? endforeach ?>
          <? endif ?>
          <? if ($userObject->hourly_rate > 0): ?>
            <br />
            <b>Hourly Rate:</b>
            $<?= $userObject->hourly_rate ?>/hr.
          <? endif ?>
        </td>
      </tr>
    <? endforeach ?>
    </tbody>
  </table>
  <? $this->load->view('admin/pagination') ?>
</div>

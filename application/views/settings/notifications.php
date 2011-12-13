<form id="preferences-form" action="<?= site_url('settings/savePreference') ?>" method="post">
 <div class="span-19 header-xlg">Email Notifications</div>
  <div class = "span-18 append-bottom"> Choose when and how often HiretheWorld sends emails to <?= $this->auth_user->email_address ?> (<a id="change-email" href="#">change</a>)</div>

  <? foreach($notifications as $groupCode => $group): ?>
    <div class="span-19 last groupHeader">
      <strong class="settings-category span-7 clickable header-lg">
        <span class="expandToggle"></span> <?= ucfirst( $group['name'] ) ?>
      </strong>
      <? if( $groupCode != 8): ?>
        <div class="span-10 last"><?= form_checkbox('', '', false, 'class="selectAll"') ?></div>
      <? endif ?>
    </div>
    <div class="span-19 last hidden prepend-top">
      <? foreach( $group['content'] as $key => $value ): ?>
        <div class = "span-19 last">
          <div class="span-7"><?= form_label($value['label'], $key) ?></div>
          <div class="span-10 last" id = "sub_group">            
          <? if( isset($value['email_forced'])): ?>
            <input type="checkbox" value="<?= $key ?>" name="notifications[]" checked="1" class="span-1 disabled" />
            <div class = "span-4 hint">(not optional)</div>
          <? else: ?>
            <input type="checkbox" value="<?= $key ?>" name="notifications[]" <?= ($this->auth_user->prefers($key)) ? 'checked="1"' : '' ?> class="span-1" />
          <? endif ?>
          </div>
        </div>
      <? endforeach ?>
      <? if( $groupCode == 8 ): ?>  
        <div class="span-19 last prepend-top">
          <div class = "span-7 bold align-right">Here are your saved customized filters. Check the ones you would like to be emailed about:</div>
          <div class = "span-11 last">
            <? if( empty($filters) ): ?>
              You have no customized filters.
            <? endif ?>
            <? foreach($filters as $filter): ?>
              <? $filter = $filterObj->load($filter) ?>
              <div class="span-11 last">
              <?= form_checkbox('filters[]', $filter->id,$this->auth_user->hasSubscribed($filter, 50004), 'id="filter_'.$filter->id.'"') ?>
              <a href = "<?= site_url('browse/'.$this->auth_user->user_name.'/'.$filter->_uri->name) ?>" title = "Find Work"><?= $filter->_html->name ?></a>
              </div>
            <? endforeach ?>
            
          </div>
          <div class="span-11 last prepend-7 prepend-top">
            <a href = "<?= site_url('browse/OPEN') ?>">Go to the "Find Work" page to customize and create new lists</a>
          </div>
          <hr class = "span-11 push-4 prepend-top">
        </div>
        <div class="span-19 last days" id="<?= '_26'?>">
          <div class = "span-7 bold align-right">What day(s) of the week:</div>
          <div class="span-11 last"><?= form_checkbox('', '', false, 'id = "everyday-select"') ?><?= form_label('Everyday', 'everyday-select', array('class' => 'normal'))?></div>
          <div class = "span-7">&nbsp</div>
          <div class = "span-11">
            <? $days = $this->auth_user->preferredNotificationDays(26); ?>
            <? foreach( htw_user:: $_DAYS_OF_WEEK as $dayKey => $dayValue ): $k = '26_'.$dayValue; ?>
              <div class="span-9">
                <?= form_checkbox('notification_days[]', $k, in_array($dayValue, $days), 'id="26_'.$dayValue.'"') ?>
                <?= form_label($dayKey, '26_'.$dayValue, array('class' => 'normal'))?>
              </div>
            <? endforeach ?>
          </div>
        </div>
      <? endif ?>
    </div>
    <div class="span-15"><hr /></div>
  <? endforeach ?>

  <div class="span-19 last">
    <div class="span-9 prepend-half">&nbsp</div>
    <a class="action" href="#" id = "btn-pref-save">Save Settings</a>
  </div>
	<?= form_hidden('email_addr', $this->auth_user->email_address) ?>
</form>

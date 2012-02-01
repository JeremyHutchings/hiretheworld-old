<form id="preferences-form" action="<?= site_url('settings/savePreference') ?>" method="post">
 <div class="span-19 header-xlg">Email Notifications</div>
  <div class = "span-18 append-bottom"> Choose when and how often HiretheWorld sends emails to <?= $this->auth_user->email_address ?> (<a id="change-email" href="#">change</a>)</div>

  <? // EVENT GROUPS ?>
  <? foreach($notifications as $groupCode => $group): ?>
    <? // Don't display the label if there are no options ?>
    <? if( count($group['content']) > 0 or $groupCode == 8 ): ?>
      <div class="span-19 last groupHeader">
        <strong class="settings-category span-7 clickable header-lg">
          <span class="expandToggle"></span> <?= ucfirst( $group['name'] ) ?>
        </strong>
        <? if( $groupCode != 8): ?>
          <div class="span-10 last"><?= form_checkbox('', '', false, 'class="selectAll"') ?></div>
        <? endif ?>
      </div>
      <? // EVENT TYPES within the current group ?>
      <div class="span-19 last hidden prepend-top-half">
        <? foreach( $group['content'] as $key => $value ): ?>
          <div class = "span-18 last prepend-quarter">
            <? if( isset($value['email_forced'])): ?>
              <?= form_label($value['label'], $key, array('class' => 'disabled-option')) ?>
              <input type="checkbox" value="<?= $key ?>" name="notifications[]" checked="1" class="span-1 disabled" disabled="disabled"/>
              <div class = "span-4 hint">
              <a href="#" id="notification-help" class="zenhelp" title="<?= 'You will receive an email when: <p><b>' . $value['tip'] . '</b></p>' ?>" ></a></div>
            <? else: ?>
              <?= form_label($value['label'], $key) ?>
              <input type="checkbox" value="<?= $key ?>" name="notifications[]" <?= ($this->auth_user->prefers($key)) ? 'checked="1"' : '' ?> class="span-1" />
              <a href="#" id="notification-help" class="zenhelp" title="<?= 'You will receive an email when: <p><b>' . $value['tip'] . '</b></p>' ?>" ></a>
            <? endif ?>
          </div>
        <? endforeach ?>

        <? // CUSTOM FILTERS for new projects digest emails ?>
        <? if( $groupCode == 8 ): ?>
          <div class="span-18 last prepend-half">
            <div class = "span-8 append-10 bold">
              Here are your saved customized filters. Check the ones you would like to be emailed about:
            </div>
            <div class = "span-11 last prepend-top">
              <? if( empty($filters) ): ?>
                You have no customized filters.
              <? endif ?>
              <? foreach($filters as $filter): ?>
                <? $filter = $filterObj->load($filter) ?>
                <div class="span-11 last">
                  <a href = "<?= site_url('browse/'.$this->auth_user->user_name.'/'.$filter->_uri->name) ?>" title = "Find Work" class="filter-label"><?= $filter->_html->name ?></a>
                  <?= form_checkbox('filters[]', $filter->id, $this->auth_user->hasSubscribed($filter, 50004), 'id="filter_'.$filter->id.'" class="span-1"') ?>
                </div>
              <? endforeach ?>
            </div>

            <div class="span-11 last append-6 prepend-top">
              <a href = "<?= site_url('browse/OPEN') ?>">Go to the "Find Work" page to customize and create new lists</a>
            </div>
            <hr class = "span-11 prepend-top">

            <? // WEEKDAYS for new projects digest emails ?>
            <div class="span-18 last days" id="<?= '_26'?>">
              <strong class="span-18 last">What day(s) of the week would you like to be notified?</strong>
              <div class = "span-11">
                <label for="everyday-select" class="days">Everyday</label>
                <?= form_checkbox('', '', false, 'id = "everyday-select"') ?>
              </div>
              <? $days = $this->auth_user->preferredNotificationDays(26); ?>
              <? foreach( htw_user:: $_DAYS_OF_WEEK as $dayKey => $dayValue ): $k = '26_'.$dayValue; ?>
                <div class="span-11">
                <label for="26_<?= $dayValue ?>" class="days"><?= $dayKey ?></label>
                <?= form_checkbox('notification_days[]', $k, in_array($dayValue, $days), 'id="26_'.$dayValue.'"') ?>
                </div>
              <? endforeach ?>
            </div>
          </div>
        <? endif ?>
      </div>
      <div class="span-15"><hr /></div>
    <? endif ?>
  <? endforeach ?>

  <div class="span-19 last">
    <div class="span-9 prepend-half">&nbsp</div>
    <a class="action" href="#" id = "btn-pref-save">Save Settings</a>
  </div>
	<?= form_hidden('email_addr', $this->auth_user->email_address) ?>
</form>

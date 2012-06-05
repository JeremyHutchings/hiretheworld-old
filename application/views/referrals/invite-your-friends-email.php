<? if(!empty($error)): ?>
  <h2><?=$error?></h2>
<? else: ?>
  <?= form_open('referrals/sendReferrals', array('class' => 'referral-form')) ?>
  <? if(!empty($manual)): ?>
    <b>1. Enter emails</b><br/>
    Enter the email addresses you would like to send invites to below, seperate emails with commas or spaces.<br/>
    <? if($over_limit): ?>
      <b class="red">You have reached your <?=$over_limit ?> email limit.</b>
    <? else: ?>
      <b>You can send <?= $daily_limit - $daily_count ?> more emails today, and <?= $weekly_limit - $weekly_count ?> more emails this week.<br/>
      <?=($daily_limit < 200 ? 'These limits will increase following good behavior on HiretheWorld.' : '' )?></b>
    <? endif ?>
    <hr class="space" />
    <div class="manual-email-list">
      <img src="<?=site_url('application/images/invite-your-friends').'ajax-loader.gif'?>" alt="" class="email-loader hidden"/>
      <?= form_input(array('name' => 'email-list-box', 'value' => '', 'placeholder' => 'Enter emails here...', 'class' => 'email-list-box')) ?>
    </div>
    <div class="error-box">&nbsp;</div>
  <? else: ?>
    <b>1. Select Contacts</b><br/>
    Choose the people you would like to invite to use HiretheWorld.<br/>
    <? if($over_limit): ?>
      <b class="red">You have reached your <?=$over_limit ?> email limit.</b>
    <? else: ?>
      <b>You can send <?= $daily_limit - $daily_count ?> more emails today, and <?= $weekly_limit - $weekly_count ?> more emails this week.<br/>
      <?=($daily_limit < 200 ? 'These limits will increase following good behavior on HiretheWorld.' : '' )?></b>
    <? endif ?>
    <hr class="space" />
    <div class="email-list">
      <table>
        <? if(is_array($emails) && count($emails) > 0): ?>
          <? foreach ($emails as $user): ?>
            <tr>
              <td class="email">
                <?= form_checkbox('email[]', $user->email_address, ($user->registered || $user->emailed ? FALSE : TRUE), 'id="'.$user->email_address.'"'.($user->registered || $user->emailed ? ' disabled="disabled"' : '')) ?>
                <?= form_label($user->email_address, $user->email_address) ?>
              </td>
              <td class="align-right">
                <? if($user->registered): ?>
                  <em>Already registered</em>
                <? elseif($user->emailed): ?>
                  <em>Already emailed</em>
                <? elseif(!empty($user->name)): ?>
                  <?=$user->name ?>
                <? endif ?>
              </td>
            </tr>
          <? endforeach ?>
        <? else: ?>
          <tr><td><b>No contacts found!</b></td></tr>
        <? endif ?>
      </table>
    </div>
  <? endif ?>
  <hr class="space" />
  <b>2. Write a Personal Message</b><br/>
  <em>Optional</em>
  <hr class="space" />
  <?= form_textarea('personal-message', '', 'class="char-count" maxlength="1500" id="personal-message"'.(((is_array($emails) && count($emails) > 0) || !empty($manual)) ? '' : ' disabled="disabled"')) ?>
  <?= form_label('<span class="char-count">1500</span><span> characters left</span>', 'personal-message') ?>
  <hr class="space" />
  <a href="#" class="action send-emails<?=(is_array($emails) && count($emails) > 0 ? '' : ' disabled ').($over_limit ? ' over-limit' : '')?> align-right">Send Invites!</a>
  <a href="#" class="do-later action silver">Do Later</a>
  <?= form_close() ?>
<? endif ?>
<hr class="space" />
<? if(!empty($error)): ?>
  <h2><?=$error?></h2>
<? else: ?>
  <?= form_open('referrals/sendReferrals', array('class' => 'referral-form')) ?>
  <b>1. Select Contacts</b><br/>
  Choose the people you would like to invite to use HiretheWorld
  <hr class="space" />
  <? if(!empty($manual)): ?>
    <div class="manual-email-list">
      <?= form_input(array('name' => 'email-list-box', 'value' => '', 'placeholder' => 'Enter emails here...', 'class' => 'email-list-box')) ?>
      <div class="error-box">&nbsp;</div>
    </div>
  <? else: ?>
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
  <?= form_textarea('personal-message', '', 'id="personal-message"'.(is_array($emails) && count($emails) > 0 ? '' : ' disabled="disabled"')) ?>
  <hr class="space" />
  <a href="#" class="action send-emails <?=(is_array($emails) && count($emails) > 0 ? '' : 'disabled ')?>align-right">Send Invites!</a>
  <?= form_close() ?>
<? endif ?>
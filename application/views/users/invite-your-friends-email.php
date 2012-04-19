<hr class="space" />
<? if(!empty($error)): ?>
  <h2><?=$error?></h2>
<? else: ?>
  <?= form_open('#') ?>
  <b>1. Select Contacts</b><br/>
  Choose the people you would like to invite to use HiretheWorld
  <hr class="space" />
  <div class="email-list">
    <table>
      <? if(is_array($emails) && count($emails) > 0): ?>
        <? foreach ($emails as $email => $registered): ?>
          <tr>
            <td>
              <?= form_checkbox('email[]', $email, ($registered ? FALSE : TRUE), 'id="'.$email.'"'.($registered ? ' disabled="disabled"' : '')) ?>
              <?= form_label($email, $email) ?>
            </td>
            <td class="align-right">
              <? if($registered): ?>
                <em>Already registered</em>
              <? endif ?>
            </td>
          </tr>
        <? endforeach ?>
      <? else: ?>
        <tr><td><b>No contacts found!</b></td></tr>
      <? endif ?>
    </table>
  </div>
  <hr class="space" />
  <b>2. Write a Personal Message</b><br/>
  <em>Optional</em>
  <hr class="space" />
  <?= form_textarea('personal-message', '', 'id="personal-message"'.(is_array($emails) && count($emails) > 0 ? '' : ' disabled="disabled"')) ?>
  <hr class="space" />
  <a href="#" class="action <?=(is_array($emails) && count($emails) > 0 ? '' : 'disabled ')?>align-right">Send Invites!</a>
  <?= form_close() ?>
<? endif ?>
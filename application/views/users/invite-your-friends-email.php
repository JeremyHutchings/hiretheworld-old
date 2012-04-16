<?= form_hidden('plugin',$plugin) ?>
<? if(empty($emails)): ?>
  <!-- Include these scripts to import address books with CloudSponge -->
<script type="text/javascript" src="https://api.cloudsponge.com/address_books.js"></script>
<script type="text/javascript" charset="utf-8">
var csPageOptions = {
  domain_key:"YLACBA5HJU24RHEE48T6",
  textarea_id:"contact_list"
};
</script>

<!-- Any link with a class="cs_import" will start the import process -->
<a class="cs_import">Add from Address Book</a>

<!-- This textarea will be populated with the contacts returned by CloudSponge -->
<textarea id="contact_list" style="width:450px;height:82px"></textarea>

  <div class="span-18 right-side email-login last hidden">
    <hr class="space" />
    <?= form_open(site_url('users/invite/'.$plugin),array('id'=>'email-form')) ?>
    <?= form_label('Your email:', 'username') ?><br/>
    <?= form_input('username', '', 'id="username"') ?>@<?=$plugin?>.com
    <hr class="space" />
    <?= form_label('Password:', 'password') ?><br/>
    <?= form_password('password', '', 'id="password"') ?>
    <hr class="space" />
     <?= form_submit('submit', 'submit', 'class=hidden') ?>
    <a href="#" class="action multi-click align-right find-contacts">Find Contacts</a>
    <?= form_close() ?>
  </div>
<? else: ?>
  <div class="span-18 right-side email-select last hidden">
    <hr class="space" />
    <?= form_open('#') ?>
    <b>1. Select Contacts</b><br/>
    Choose the people you would like to invite to use HiretheWorld
    <hr class="space" />
    <div class="email-list">
      <table>
        <? if(is_array($emails) && count($emails) > 0): ?>
          <? foreach ($emails as $email): ?>
            <tr>
              <td>
                <?= form_checkbox('email[]', $email, TRUE, 'id="'.$email.'"') ?>
                <?= form_label($email, $email) ?>
              </td>
              <td class="align-right">
                <em>Already registered</em>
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
    <?= form_textarea('personal-message', '', 'id="personal-message"') ?>
    <hr class="space" />
    <a href="#" class="action align-right">Send Invites!</a>
    <?= form_close() ?>
  </div>
<? endif ?>
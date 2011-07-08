<div class="bgcolor-white span-24 last">
<h2 class="prepen-1 span-23">Select your contacts from the list below</h2>
<form action="<?= HTW.'idea-contests/share/send' ?>" method="post">
  <div class="contact-div span-24 last">
    <div class="contact-list-div">
      <?= form_label('All','all') ?>
      <?= form_checkbox('all','1',true) ?>
      <br />
      <? foreach($contacts as $contact): ?>
      <? if( isset($contact->email) and trim(_htmltransform($contact->email)) != ''): ?>
        <?= form_label(_htmltransform($contact->name).' ( '._htmltransform($contact->email).' )','contacts[]') ?>
        <?= form_checkbox('contacts[]',_htmltransform($contact->email),true) ?>
        <br />
      <? endif ?>
      <? endforeach ?>
    </div>
  </div>
  <div class="contact-div span-24 last">
    <div class="contact-form-div">
      <?= form_label('Message','message') ?>
      <?= form_textarea('message',$message) ?>
      <br />
      <?= form_label('Your Name','name') ?>
      <?= form_input('name') ?>
      <br />
      <?= form_submit('Send','submit') ?>
      <div class="content-button right">
        <a class="btn-submit" href="#" onclick="form.submit();return false;"></a>
      </div>
      <?= form_hidden('url',$url) ?>
    </div>
  </div>
</form>
</div>
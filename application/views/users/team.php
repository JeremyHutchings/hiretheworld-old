<div id="dialog-message" class="hidden"></div>
<div id="message-box" class="hidden">
  <form id="message-form" method="post" action="<?= site_url('messages/send') ?>" enctype="multipart/form-data">
  <div class="span-3">
    <?= form_label('To','to') ?>
  </div>
  <div class="span-6 last">
    <?= form_textarea('to','','class="span-6 required last" style="max-height:40px;"') ?>
  </div>
  <div class="span-3">
    <?= form_label('Subject','subject') ?>
  </div>
  <div class="span-6 last">
    <?= form_input('subject','','class="span-6 last required"') ?>
  </div>
  <div class="span-9 last">
    <?= form_textarea('body','','class="span-9 last required"') ?>
  </div>
  <div class="span-3">
    <?= form_label('Attachment') ?>
  </div>
  <div class="span-6 last">
    <?= form_upload('attachment') ?> 
  </div>
  <?= form_hidden('receiver_name') ?>
  <?= form_hidden('ajax','1') ?>
  </form>
</div>
<? $this->load->view('users/team-filter') ?>
<div class="span-24 white-background">
  <div class="span-22 prepend-1 append-1 prepend-top append-bottom last">
    <div class="span-4 prepend-18 append-bottom last">
      <a href="#" class="message bulk action" title="send a bulk message">send a bulk message</a>
    </div>
    <? $member_names = array(); ?>
    <? foreach($members as $member): $member = $memberObject->load($member) ?>
      <div class="span-7">
        <div class="span-4">
          <?= $member->displayName() ?>
        </div>
        <div class="span-7">
          <img src="<?= $member->avatar() ?>" alt="avatar" />
        </div>
        <div class="span-3 last">
          <a href="#" class="message action" title="send message">send message</a>
          <?= form_hidden('member_name',$member->user_name) ?>
        </div>
      </div>
      <? $member_names[] = array('user_name'=>$member->user_name,'id'=>$member->id); ?>
    <? endforeach ?>
    <?= form_hidden('member_names',json_encode($member_names)) ?>
  </div>
</div>	

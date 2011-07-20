<? $this->load->view('freelance/jobs/candidates-header') ?>
<div id="content" class="container">
  <div class="white-background span-24 last">
    <? $this->load->view('freelance/applications/candidate-header') ?>
    <hr class="span-24" />
    <div class="span-24 last">
      <div class="span-24 last">
        <form id="interview" action="<?= HTW.'messages/send' ?>" method="post" enctype="multipart/form-data">
          <div class="span-24 last">
            <div class="span-2 font-dark">
            <?= form_label('Subject:','subject') ?>
            </div>
            <div class="span-22 last">
            <?= form_input('subject','Invitation to Interview','class="span-22"') ?>
            </div>
          </div>
          <div class="span-24 last prepend-top">
          <?= form_textarea('body',set_value('body'),'class="span-24 grey-background required"') ?>
          </div>
          <div class="span-24 last">
            <div class="span-4 font-dark">
            <?= form_label('Attachment','attachment') ?>
            </div>
            <div class="span-17 last">
            <?= form_upload('attachment') ?>
            </div>
          </div>
          <?= form_hidden('interview') ?>
          <?= form_hidden('sender_id',set_value('sender_id',$job->owner_id)) ?>
          <?= form_hidden('receiver_id',set_value('receiver_id',$candidate->provider_id)) ?>
          <?= form_hidden('thread_id',set_value('thread_id',0)) ?>
          <div class="span-10 prepend-14 last">
            <div class="span-6"><a class="btn-submit action large" href="#">Send Invitation</a></div>
            <div class="span-3 last"><a class="btn-back action large" href="<?= HTW.'freelance/jobs/view/'.$job->id ?>">Cancel</a></div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

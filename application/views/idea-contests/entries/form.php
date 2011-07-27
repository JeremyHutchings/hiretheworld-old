<div class="span-22 prepend-1 append-1 prepend-top append-bottom last">
  <div class="span-22 last append-bottom">
    <strong>Before you submit your entry to this <?= $project->projectType()->_html->name ?> contest</strong>
    <ul>
      <li>Read the <a href="<?= site_url('idea-contests/project/'.url_title($project->name).'/brief/'.$project->id) ?>">contest brief</a></li>
      <li>Review the project discussion</li>
      <li>Read the feedback on your previous entries</li>

    </ul>
  </div>
  <div class="span-22 last">
    <form id="entry-form" action="<?= site_url('idea-contests/entries/process') ?>" method="post" enctype="multipart/form-data">
      <div class="span-22 last append-bottom">
      </div>
      <div class="span-22 last append-bottom">
        <div class="span-9">
          <?= form_label('Your Entry ( Maximum <span class="char-count">250</span> characters )', 'description') ?>
        </div>
        <div class="span-13 last">
          <?= form_textarea(array('name'=>'description','id'=>'description','class'=>'required char-count help', 'maxlength'=>'250')) ?>
        </div>
      </div>
      <div class="span-22 last">
        <div class="span-1">
          <?= form_checkbox(array('name'=>'user_agreement', 'id'=>'user_agreement', 'value'=>1, 'checked'=>false,'class'=>'required')) ?>
        </div>
        <div class="span-21 last">
          <?= form_label('I agree with the terms of the Hiretheworld.com user agreement', 'user_agreement') ?>
        </div>
        <div class="span-21 prepend-1 append-bottom last">
          <a href="https://<?= $this->config->item('container_bucket') ?>.s3.amazonaws.com/user_agreement.pdf" target="_blank">Preview User Agreement</a>
        </div>
      </div>
      <?= form_hidden('disclaimer') ?>
      <?= form_hidden('project_id',$project->id) ?>
      <?= form_hidden('designer_id',$this->auth_user->id) ?>
      <? if( $project->is('see') ): ?>
        <?= form_hidden('private','1') ?>
      <? else: ?>
        <?= form_hidden('private','0') ?>
      <? endif ?>
    </form>
  </div>
  <div class="span-3 append-19 last">
    <a href="#" class="action large" id="submit-entry">Submit</a>
  </div>
  <div class="span-22 last hidden source">
    <div class="span-3">
      <?= form_label('Source URL','url[]') ?>
    </div>
    <div class="span-7 text-left">
      <?= form_input('url[]','','class="required"') ?>
    </div>
    <div class="span-1 text-left">
      <?= form_checkbox(array('name'=>'must_purchase[]','id'=>'must_purchase[]','value'=>0)) ?>
    </div>
    <div class="span-4">
      <?= form_label('Must Purchase','must_purchase[]') ?>
    </div>
    <div class="span-5 text-left">
      $<?= form_input('price[]') ?>
    </div>
    <div class="span-2 last">
      <a href="#" class="remove">remove</a>
    </div>
  </div>
</div>

<form id="employment-form" action="<?= site_url('users/processEmployment') ?>" method="post">
  <?= form_hidden('start_date') ?>
  <?= form_hidden('end_date') ?>
  <?= form_hidden('id',$employment->id) ?>
  <div class="container span-16">
    <div class = "span-16 append-bottom">
      <?= form_label('Position:','position', array('class'=>'span-2 last prepend-top1')) ?>
      <?= form_input('position',$employment->position,'class="required span-5" id ="position"') ?>
      <?= form_label('Company:','company', array('class'=>'span-2 last prepend-top1')) ?>
      <?= form_input('company',$employment->company,'class="required span-5" id = "company"') ?>
    </div>

    <div class = "span-17 append-bottom">
      <div class="span-7 last">
        <?= form_label('From:', 'start_month', array('class'=>'left last prepend-top1 append-small')) ?>
        <?= form_dropdown('start_month',$months,$employment->start('month'),'class="required span-3"') ?>
        <?= form_dropdown('start_year',$years,$employment->start('year'),'class="required span-3 last"') ?>
      </div>
      <?= form_label('To:', 'end_month', array('class'=>'left append-small prepend-top1')) ?>
      <div id ="to-date" class="span-6 last">
        <?= form_dropdown('end_month',$months,$employment->end('month'),'class="required span-3"') ?>
        <?= form_dropdown('end_year',$years,$employment->end('year'),'class="required span-3"') ?>
      </div>
      <div class="span-3 last">
        <?= form_checkbox(array('name'=>'present', 'class'=>'left', 'id'=>'present_employment_'.$employment->id,'value'=>1,'checked'=>is_null($employment->end_date))) ?>
        <?= form_label('Present','present_employment_'.$employment->id, array('class'=>'left prepend-small prepend-top1')) ?>
      </div>
    </div>
    <?= form_label('Description','description', array('class'=>'span-16 prepend-top')) ?>
    <div class="span-16 append-bottom last">
      <?= form_textarea('description',$employment->description,'class="span-16 char-limit" maxlength=500 id="description"') ?>
      <label for="description" class="left chars"><span class="char-count">500</span> characters remaining</label>
    </div>
  </div>
  <div class="span-16 align-right">
    <a href="#" class="action multi-click cancel cancel-employment small">Cancel</a>
    <? if(!empty($employment->id)): ?>
    <a href="#" class="action multi-click delete-employment small">Delete</a>
    <? endif ?>
    <a class="btn-submit-employment action multi-click small" href="#">Save</a>
  </div>
</form>

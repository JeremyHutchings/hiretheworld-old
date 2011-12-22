<form id="employment-form" action="<?= site_url('users/processEmployment') ?>" method="post">
  <?= form_hidden('start_date') ?>
  <?= form_hidden('end_date') ?>
  <?= form_hidden('id',$employment->id) ?>
  <div class="container span-15">
    <div class = "span-15 append-bottom">
      <?= form_label('Position:','position', array('class'=>'span-2 last prepend-top1')) ?>
      <?= form_input('position',$employment->position,'class="required span-5" id ="position"') ?>
      <?= form_label('Company:','company', array('class'=>'span-2 last prepend-top1')) ?>
      <?= form_input('company',$employment->company,'class="required span-5" id = "company"') ?>
    </div>

    <div class = "span-15 append-bottom">
      <?= form_label('From:', 'start_month', array('class'=>'left last prepend-top1 append-small')) ?>
      <?= form_dropdown('start_month',$months,$employment->start('month'),'class="required span-3"') ?>
      <?= form_dropdown('start_year',$years,$employment->start('year'),'class="required span-3 last"') ?>
      <?= form_label('To:', 'end_month', array('class'=>'left append-small prepend-top1')) ?>
      <div class = "left" id ="to-date">
        <?= form_dropdown('end_month',$months,$employment->end('month'),'class="required span-3"') ?>
        <?= form_dropdown('end_year',$years,$employment->end('year'),'class="required span-3"') ?>
      </div>
      <?= form_checkbox(array('name'=>'present', 'class'=>'left', 'id'=>'present_employment_'.$employment->id,'value'=>1,'checked'=>is_null($employment->end_date))) ?>
      <?= form_label('Present','present_employment_'.$employment->id, array('class'=>'left prepend-small prepend-top1')) ?>
    </div>
    <?= form_label('Description','description', array('class'=>'span-15 prepend-top')) ?>
    <div class="span-15 append-bottom last">
      <?= form_textarea('description',$employment->description,'class="required span-15" maxlength=500 id="description"') ?>
    </div>
  </div>
  <div class="span-15 align-right">
    <a href="#" class="action cancel-employment small">Cancel</a>
    <? if(!empty($employment->id)): ?>
    <a href="#" class="action delete-employment small">Delete</a>
    <? endif ?>
    <a class="btn-submit-employment action small" href="#">Save</a>
  </div>
</form>

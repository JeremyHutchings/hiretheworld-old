<form id="employment-form" action="<?= site_url('users/processEmployment') ?>" method="post">
  <?= form_hidden('start_date') ?>
  <?= form_hidden('end_date') ?>
  <?= form_hidden('id',$employment->id) ?>
  <div class="container span-15">
    <div class = "span-15 append-bottom">
      <div class="span-2 last prepend-top1">
        <?= form_label('Position:','position') ?>
      </div>
      <?= form_input('position',$employment->position,'class="required span-5"') ?>
      <div class="span-2 last prepend-top1">
        <?= form_label('Company:','company') ?>
      </div>
      <?= form_input('company',$employment->company,'class="required span-5"') ?>
    </div>

    <div class = "span-15 append-bottom">
      <div class="left append-small prepend-top1">
        <?= form_label('From:','start_month') ?>
      </div>
      <?= form_dropdown('start_month',$months,$employment->start('month'),'class="required span-3"') ?>
      <?= form_dropdown('start_year',$years,$employment->start('year'),'class="required span-3 last"') ?>

      <div class="left append-small prepend-small prepend-top1">
        <?= form_label('To:','end_month') ?>
      </div>
      <div class = "left" id ="to-date">
        <?= form_dropdown('end_month',$months,$employment->end('month'),'class="required span-3"') ?>
        <?= form_dropdown('end_year',$years,$employment->end('year'),'class="required span-3"') ?>
      </div>
      <?= form_checkbox(array('name'=>'present', 'class'=>'left', 'id'=>'present_employment_'.$employment->id,'value'=>1,'checked'=>is_null($employment->end_date))) ?>
      <div class = "left prepend-small prepend-top1">
        <?= form_label('Present','present_employment_'.$employment->id) ?>
      </div>
    </div>
    </div>
    <div class="span-15">
      <?= form_label('Description','description') ?>
    </div>
    <div class="span-15 append-bottom last">
      <?= form_textarea('description',$employment->description,'class="required span-15" maxlength=500') ?>
    </div>
  </div>
  <div class="span-15 align-right">
    <a href="#" class="action cancel-employment small">Cancel</a>
    <a href="#" class="action delete-employment small">Delete</a>
    <a class="btn-submit-employment action small" href="#">Save</a>
  </div>
</form>

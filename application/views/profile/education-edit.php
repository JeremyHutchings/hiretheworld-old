<form id="education-form" action="<?= site_url('users/processEducation') ?>" method="post">
  <?= form_hidden('start_date') ?>
  <?= form_hidden('end_date') ?>
  <?= form_hidden('id',$education->id) ?>
  <div class="container span-15">
    <div class = "span-15">
      <div class="span-3 last prepend-top1">
        <?= form_label('School:','school') ?>
      </div>
      <?= form_input('school',$education->school,'class="required span-10"') ?>
    </div>
    <div class="span-3 last prepend-top1">
      <?= form_label('Area of Study:','area_of_study') ?>
    </div>
    <?= form_input('area_of_study',$education->area_of_study,'class="required span-4 last"') ?>
    <div class="span-2 last prepend-small prepend-top1">
      <?= form_label('Degree:','degree') ?>
    </div>
    <div class="span-5 last">
      <?= form_input('degree',$education->degree,'class="required span-4"') ?>
    </div>
    <div class = "span-15 prepend-top">
      <div class = "left append-small prepend-top1">
        <?= form_label('From:','start_month') ?>
      </div>
      <?= form_dropdown('start_month',$months,$education->start('month'),'class="required span-3"') ?>
      <?= form_dropdown('start_year',$years,$education->start('year'),'class="required span-3"') ?>
      <div class = "left append-small prepend-top1">
        <?= form_label('To:','end_month') ?>
      </div>
      <div class = "left" id ="to-date">
        <?= form_dropdown('end_month',$months,$education->end('month'),'class="required span-3"') ?>
        <?= form_dropdown('end_year',$years,$education->end('year'),'class="required span-3"') ?>
      </div>
      <div class="span-2 last dependancy">
      <?= form_checkbox(array('name'=>'present','id'=>'present_education_'.$education->id,'value'=>1,'checked'=>is_null($education->end_date))) ?>
      <?= form_label('Present','present_education_'.$education->id) ?>
    </div>
    </div>
    
    
    <div class="span-15 prepend-top">
      <?= form_label('Description','description') ?>
    </div>
    <div class="span-15 append-bottom last">
      <?= form_textarea('description',$education->description,'class="required span-15" maxlength=500') ?>
    </div>
  </div>
  <div class="span-15 align-right">
    <a href="#" class="action cancel-education small">Cancel</a>
    <a href="#" class="action delete-education small">Delete</a>
    <a class="btn-submit-education action small" href="#">Save</a>
  </div>
</form>

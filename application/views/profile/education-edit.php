<form id="education-form" action="<?= site_url('users/processEducation') ?>" method="post">
  <?= form_hidden('start_date') ?>
  <?= form_hidden('end_date') ?>
  <?= form_hidden('id',$education->id) ?>
  <div class="container span-16">
    <div class = "span-16">
      <?= form_label('School', 'school', array('class'=>'span-3 last prepend-top1')) ?>
      <?= form_input('school',$education->school,'class="required span-11" id = "school"') ?>
    </div>
    <div class = "span-16">
      <div class = "span-8 last">
        <?= form_label('Area of Study', 'area_of_study', array('class'=>'span-3 last prepend-top1')) ?>
        <?= form_input('area_of_study',$education->area_of_study,'class="required span-4 last" id = "area_of_study"') ?>
      </div>
      <div class = "span-7">
        <?= form_label('Degree', 'degree', array('class'=>'span-2 last prepend-top1 prepend-small')) ?>
        <?= form_input('degree',$education->degree,'class="required span-4" id = "degree"') ?>
      </div>
    </div>
    <div class = "span-16 prepend-top">
      <?= form_label('From:', 'start_month', array('class'=>'left last prepend-top1 append-small')) ?>
      <?= form_dropdown('start_month',$months,$education->start('month'),'class="required span-3"') ?>
      <?= form_dropdown('start_year',$years,$education->start('year'),'class="required span-3"') ?>
      <?= form_label('To:', 'end_month', array('class'=>'left append-small prepend-top1')) ?>
      <div id ="to-date">
        <?= form_dropdown('end_month',$months,$education->end('month'),'class="required span-3"') ?>
        <?= form_dropdown('end_year',$years,$education->end('year'),'class="required span-3"') ?>
      </div>
      <div class="last dependancy">
        <?= form_checkbox(array('name'=>'present','id'=>'present_education_'.$education->id,'value'=>1,'checked'=>is_null($education->end_date))) ?>
        <?= form_label('Present','present_education_'.$education->id, array('class = "prepend-top1"')) ?>
      </div>
    </div>
    <? $tooltip = zenhelp(false, 'Talk about any accomplishments or awards you received during this time.') ?>
    <?= form_label('Description '.$tooltip,'description', array('class'=>'span-6 prepend-top')) ?>
    <div class="span-16 append-bottom last">
      <?= form_textarea('description',$education->description,'class="span-16 char-limit" maxlength=500 id="description"') ?>
      <label for="description" class="left chars"><span class="char-count">500</span> characters remaining</label>
    </div>
  </div>
  <div class="span-16 align-right">
    <a href="#" class="action multi-click cancel cancel-education small">Cancel</a>
    <? if(!empty($education->id)): ?>
      <a href="#" class="action multi-click delete-education small">Delete</a>
    <? endif ?>
    <a class="btn-submit-education multi-click action small" href="#">Save</a>
  </div>
</form>

<form id="education-form" action="<?= HTW.'users/processEducation' ?>" method="post">
  <?= form_hidden('start_date') ?>
  <?= form_hidden('end_date') ?>
  <?= form_hidden('id',$education->id) ?>
  <div class="container span-17">
    <div class="span-3 append-bottom">
      <?= form_label('School:','school') ?>
    </div>
    <div class="span-13 append-bottom">
      <?= form_input('school',$education->school,'class="required"') ?>
    </div>
    <div class="span-3 append-bottom">
      <?= form_label('Area of Study:','area_of_study') ?>
    </div>
    <div class="span-6 append-bottom last">
      <?= form_input('area_of_study',$education->area_of_study,'class="required"') ?>
    </div>
    <div class="span-2 append-bottom">
      <?= form_label('Degree:','degree') ?>
    </div>
    <div class="span-5 append-bottom last">
      <?= form_input('degree',$education->degree,'class="required"') ?>
    </div>
    <div class="span-2 append-bottom">
      <?= form_label('From:','start_month') ?>
    </div>
    <div class="span-3 append-bottom">
      <?= form_dropdown('start_month',$months,$education->start('month'),'class="required"') ?>
    </div>
    <div class="span-3 append-bottom">
      <?= form_dropdown('start_year',$years,$education->start('year'),'class="required"') ?>
    </div>
    <div class="span-1 append-bottom">
      <?= form_label('To:','end_month') ?>
    </div>
    <div class="span-3 append-bottom">
      <?= form_dropdown('end_month',$months,$education->end('month')) ?>
    </div>
    <div class="span-3 append-bottom last">
      <?= form_dropdown('end_year',$years,$education->end('year')) ?>
    </div>
    <div class="span-2 append-bottom last dependancy">
      <?= form_checkbox('present',1,is_null($education->end_date)) ?>
      <?= form_label('Present','present') ?>
    </div>
    <div class="span-17">
      <?= form_label('Description','description') ?>
    </div>
    <div class="span-17 append-bottom last">
      <?= form_textarea('description',$education->description,'class="required span-16" maxlength=500') ?>
    </div>
  </div>
  <div class="date-error-message span-9">&nbsp;</div>
  <div class="profileCancel span-3 prepend-top">
    <a href="#" class="action cancel-education">Cancel</a>
  </div>
  <div class="submit profileSave span-3 prepend-top">
    <a class="btn-submit-education action" href="#">Save</a>
  </div>
</form>

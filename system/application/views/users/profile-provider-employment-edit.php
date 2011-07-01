<form id="employment-form" action="<?= HTW.'users/processEmployment' ?>" method="post">
  <?= form_hidden('start_date') ?>
  <?= form_hidden('end_date') ?>
  <?= form_hidden('id',$employment->id) ?>
  <div class="container span-17">
    <div class="span-2 append-bottom">
      <?= form_label('Company:','company') ?>
    </div>
    <div class="span-6 append-bottom">
      <?= form_input('company',$employment->company,'class="required"') ?>
    </div>
    <div class="span-2 append-bottom">
      <?= form_label('Position:','position') ?>
    </div>
    <div class="span-6 append-bottom last">
      <?= form_input('position',$employment->position,'class="required"') ?>
    </div>
    <div class="span-2 append-bottom">
      <?= form_label('From:','start_month') ?>
    </div>
    <div class="span-3 append-bottom">
      <?= form_dropdown('start_month',$months,$employment->start('month'),'class="required"') ?>
    </div>
    <div class="span-3 append-bottom">
      <?= form_dropdown('start_year',$years,$employment->start('year'),'class="required"') ?>
    </div>
    <div class="span-1 append-bottom">
      <?= form_label('To:','end_month') ?>
    </div>
    <div class="span-3 append-bottom">
      <?= form_dropdown('end_month',$months,$employment->end('month')) ?>
    </div>
    <div class="span-3 append-bottom last">
      <?= form_dropdown('end_year',$years,$employment->end('year')) ?>
    </div>
    <div class="span-2 append-bottom last dependancy">
      <?= form_checkbox('present',1,is_null($employment->end_date)) ?>
      <?= form_label('Present','present') ?>
    </div>
    <div class="span-17">
      <?= form_label('Description','description') ?>
    </div>
    <div class="span-17 append-bottom last">
      <?= form_textarea('description',$employment->description,'class="required span-16" maxlength=500') ?>
    </div>
  </div>
  <div class="date-error-message span-9">&nbsp;</div>
  <div class="profileCancel span-3 prepend-top">
    <a href="#" class="action cancel-employment">Cancel</a>
  </div>
  <div class="submit profileSave span-3 prepend-top">
    <a class="btn-submit-employment action" href="#">Save</a>
  </div>
</form>

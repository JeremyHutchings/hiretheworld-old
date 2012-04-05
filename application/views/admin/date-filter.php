<div class="span-24 last prepend-top append-bottom">
  <?= form_hidden('view_page', $view_page) ?>
  <div class="span-24">
    <div class="span-2">
      <?= form_label('Start Date:','start_date') ?>
    </div>
    <div class="span-3 append-1">
      <?= form_input('start_date',(is_null($start_date))?'':date('Y-m-d',strtotime($start_date)),'class="span-3 date"') ?>
    </div>
    <div class="span-2">
      <?= form_label('End Date:','end_date') ?>
    </div>
    <div class="span-3 append-1">
      <?= form_input('end_date',(is_null($end_date))?'':date('Y-m-d',strtotime($end_date)),'class="span-3 date"') ?>
    </div>
    <div class="span-2">
      <a href="#" class="action" id="submit-date">Update</a>
    </div>
  </div>
</div>
<div class="span-24">
  <? if( $allow_no_dates === true ): ?>
  <div class="span-3">
    <a href="<?= site_url($view_page) ?>">Don't Filter by Date</a>
  </div>
  <? endif ?>
  <div class="span-3">
    <a href="<?= site_url($view_page.'/'.date('Y-m-d',subtract_date(1,'day')).'/'.date('Y-m-d')) ?>">Last 1 Day</a>
  </div>
  <div class="span-3">
    <a href="<?= site_url($view_page.'/'.date('Y-m-d',strtotime('-7 days', now())).'/'.date('Y-m-d')) ?>">Last 7 Days</a>
  </div>
  <div class="span-3">
    <a href="<?= site_url($view_page.'/'.date('Y-m-d',strtotime('-30 days', now())).'/'.date('Y-m-d')) ?>">Last 30 Days</a>
  </div>
  <div class="span-3">
    <a href="<?= site_url($view_page.'/'.date('Y-m-d',strtotime('-60 days', now())).'/'.date('Y-m-d')) ?>">Last 60 Days</a>
  </div>
  <div class="span-3">
    <a href="<?= site_url($view_page.'/'.date('Y-m-d',strtotime('-90 days', now())).'/'.date('Y-m-d')) ?>">Last 90 Days</a>
  </div>
  <div class="span-3">
    <a href="<?= site_url($view_page.'/'.date('Y-m',strtotime('last month -5 month')).'-01/'.date('Y-m-d')) ?>">Last 6 Months</a>
  </div>
  <div class="span-2">
    <a href="<?= site_url($view_page.'/'.date('Y').'-01-01/'.date('Y-m-d')) ?>">This Year</a>
  </div>
</div>

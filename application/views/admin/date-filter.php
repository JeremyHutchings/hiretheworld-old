<div class="span-24 last prepend-top append-bottom">
  <div class="span-24">
    <div class="span-2">
      <?= form_label('Start Date:','start_date') ?>
    </div>
    <div class="span-3 append-1">
      <?= form_input('start_date',date('Y-m-d',strtotime($start_date)),'class="span-3 date"') ?>
    </div>
    <div class="span-2">
      <?= form_label('End Date:','end_date') ?>
    </div>
    <div class="span-3">
      <?= form_input('end_date',date('Y-m-d',strtotime($end_date)),'class="span-3 date"') ?>
    </div>
    <div class="span-2">
      <a href="#" class="action" id="submit-date">Update</a>
    </div>
  </div>
</div>
<div class="span-24">
  <div class="span-3">
    <a href="<?= site_url($view_page.'/'.date('Y-m-d',subtract_date(1,'day')).'/'.date('Y-m-d')) ?>">Last 1 Day</a>
  </div>
  <div class="span-3">
    <a href="<?= site_url($view_page.'/'.date('Y-m-d',strtotime('last Sunday')).'/'.date('Y-m-d')) ?>">Last Week</a>
  </div>
  <div class="span-3">
    <a href="<?= site_url($view_page.'/'.date('Y-m',strtotime('last month')).'-01/'.date('Y-m-d')) ?>">Last Month</a>
  </div>
  <div class="span-3">
    <a href="<?= site_url($view_page.'/'.date('Y-m',strtotime('last month -1 month')).'-01/'.date('Y-m-d')) ?>">Last 2 Months</a>
  </div>
  <div class="span-3">
    <a href="<?= site_url($view_page.'/'.date('Y-m',strtotime('last month -2 month')).'-01/'.date('Y-m-d')) ?>">Last 3 Months</a>
  </div>
  <div class="span-3">
    <a href="<?= site_url($view_page.'/'.date('Y-m',strtotime('last month -5 month')).'-01/'.date('Y-m-d')) ?>">Last 6 Months</a>
  </div>
  <div class="span-3">
    <a href="<?= site_url($view_page.'/'.date('Y').'-01-01/'.date('Y-m-d')) ?>">This Year</a>
  </div>
</div>

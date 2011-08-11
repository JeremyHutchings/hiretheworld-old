<div id="report" class="span-24 prepend-top last">
  <div id="filter" class="span-24">
    <form id="filter-form" method="post" action="<?= HTW.'admin/listUsers/ajax' ?>">
      <label for="date_from">Registration Date from</label>
      <input name="date_from" id="date_from" class="dateISO" value="<?= (isset($filter['date_from']))?$filter['date_from']:''; ?>">
      <label for="date_to">to</label>
      <input name="date_to" id="date_to" class="dateISO" value="<?= (isset($filter['date_to']))?$filter['date_to']:''; ?>">
      &nbsp;&nbsp;|&nbsp;&nbsp;
<!--      <label for="date_from">Activity Dates from</label>
      <input name="date_from" id="date_from" class="dateISO" value="<?= (isset($filter['date_from']))?$filter['date_from']:''; ?>">
      <label for="date_to">fo</label>
      <input name="date_to" id="date_to" class="dateISO" value="<?= (isset($filter['date_to']))?$filter['date_to']:''; ?>">
-->
      <input type="button" name="update" id="update" value="Update"><br/>

      <input type="checkbox" name="employer" id="employer" <?= (isset($filter['activity']) and $filter['activity'] == 'employer')?'checked=true':''; ?> >
      <label for="employer">Active Employers</label>
      <input type="checkbox" name="contractor" id="contractor" <?= (isset($filter['activity']) and $filter['activity'] == 'contractor')?'checked=true':''; ?> >
      <label for="contractor">Active Contractors</label>
    </form>
  </div>
  
  <div id="result-list" class="container">
  <? $this->load->view('admin/users-list') ?>
  </div>
</div>

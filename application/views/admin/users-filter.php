<div id="report" class="span-24 prepend-top last">
  <div id="filter" class="span-24">
    <form id="filter-form" method="get" action="<?= HTW.'admin/listUsers' ?>">
      <input type="hidden" name="sort_by" id="sort_by" value="<?= $sort_by ?>"/>
      <input type="hidden" name="page_number" id="page_number" value="1"/>
      
      <label for="min[last_record]">Last Activity from</label>
      <input name="min[last_record]" class="dateISO" value="<?= (isset($filter['min']['last_record']))?$filter['min']['last_record']:''; ?>">
      <label for="max[last_record]">to</label>
      <input name="max[last_record]" class="dateISO" value="<?= (isset($filter['max']['last_record']))?$filter['max']['last_record']:''; ?>">
      &nbsp;&nbsp;|&nbsp;&nbsp;
      <label for="min[registration_date]">Registration Date from</label>
      <input name="min[registration_date]" class="dateISO" value="<?= (isset($filter['min']['registration_date']))?$filter['min']['registration_date']:''; ?>">
      <label for="max[registration_date]">to</label>
      <input name="max[registration_date]" class="dateISO" value="<?= (isset($filter['max']['registration_date']))?$filter['max']['registration_date']:''; ?>">

      <br/>
      <strong>Employers:&nbsp</strong>
      <input type="checkbox" name="activity[contests]" <?= ( isset($filter['activity']['contests']) )?'checked=true':''; ?> >
      <label for="employer">Started Contests</label>
      <input type="checkbox" name="activity[jobs]" <?= ( isset($filter['activity']['jobs']) )?'checked=true':''; ?> >
      <label for="employer">Posted Jobs</label>
      &nbsp;&nbsp;|&nbsp;&nbsp;
      <strong>Contractors:&nbsp</strong>
      <input type="checkbox" name="activity[entries]" <?= ( isset($filter['activity']['entries']) )?'checked=true':''; ?> >
      <label for="contractor">Submitted Entries</label>
      <input type="checkbox" name="activity[applications]" <?= ( isset($filter['activity']['applications']) )?'checked=true':''; ?> >
      <label for="contractor">Applied for Jobs</label>
      &nbsp;&nbsp;|&nbsp;&nbsp;
      <label for="min[profile_completeness]">Min. Profile Completeness:</label>
      <input class="number" name="min[profile_completeness]" value="<?= (isset($filter['min']['profile_completeness']))?$filter['min']['profile_completeness']:'0'; ?>">      
      
      <input type="button" name="update" id="update" value="Update"><br/>
    </form>
  </div>
  
  <div id="result-list" class="container">
  <? $this->load->view('admin/users-list') ?>
  </div>
</div>

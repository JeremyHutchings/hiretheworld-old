<div id="report" class="span-24 prepend-top last">
  <div id="filter" class="span-24">
    <form id="filter-form" method="get" action="<?= HTW.'admin/listUsers' ?>">
      <input type="hidden" name="sort_by" id="sort_by" value="<?= $sort_by ?>"/>
      <input type="hidden" name="sort_order" id="sort_order" value="<?= $sort_order ?>"/>
      <input type="hidden" name="page_number" id="page_number" value="1"/>
      
      <label for="user_name[like]">Username:</label>
      <input name="user_name[like]" value="<?= (isset($filter['user_name']['like']))?$filter['user_name']['like']:''; ?>">
      &nbsp;&nbsp;|&nbsp;&nbsp;
      <label for="registration_date[min]">Registration Date from</label>
      <input name="registration_date[min]" class="dateISO" value="<?= (isset($filter['registration_date']['min']))?$filter['registration_date']['min']:''; ?>">
      <label for="registration_date[max]">to</label>
      <input name="registration_date[max]" class="dateISO" value="<?= (isset($filter['registration_date']['max']))?$filter['registration_date']['max']:''; ?>">
      &nbsp;&nbsp;|&nbsp;&nbsp;
      <label for="last_record[min]">Last Activity from</label>
      <input name="last_record[min]" class="dateISO" value="<?= (isset($filter['last_record']['min']))?$filter['last_record']['min']:''; ?>">
      <label for="last_record[max]">to</label>
      <input name="last_record[max]" class="dateISO" value="<?= (isset($filter['last_record']['max']))?$filter['last_record']['max']:''; ?>">

      <br/>
      <label for="campaign_id">Campaign:</label>
      <?= form_dropdown('campaign_id', $campaigns, (isset($filter['campaign_id']))?$filter['campaign_id']:0) ?>
      <input type="checkbox" name="activity[contests]" <?= ( isset($filter['activity']['contests']) )?'checked=true':''; ?> >
      <label for="employer">Started Contests</label>
      <input type="checkbox" name="activity[jobs]" <?= ( isset($filter['activity']['jobs']) )?'checked=true':''; ?> >
      <label for="employer">Posted Jobs</label>

      <br/>
      <label for="category_id">Category:</label>
      <?= form_dropdown('category_id', $categories, (isset($filter['category_id']))?$filter['category_id']:0) ?>
      <input type="checkbox" name="activity[entries]" <?= ( isset($filter['activity']['entries']) )?'checked=true':''; ?> >
      <label for="contractor">Submitted Entries</label>
      <input type="checkbox" name="activity[applications]" <?= ( isset($filter['activity']['applications']) )?'checked=true':''; ?> >
      <label for="contractor">Applied for Jobs</label>
      &nbsp;&nbsp;|&nbsp;&nbsp;
      <label for="profile_completeness[min]">Profile Completeness: Min:</label>
      <input class="number" name="profile_completeness[min]" value="<?= (isset($filter['profile_completeness']['min']))?$filter['profile_completeness']['min']:''; ?>">
      <label for="profile_completeness[max]">Max:</label>
      <input class="number" name="profile_completeness[max]" value="<?= (isset($filter['profile_completeness']['max']))?$filter['profile_completeness']['max']:''; ?>">
      
      <input type="button" name="update" id="update" value="Update"><br/>
    </form>
  </div>
  
  <div id="result-list" class="container">
  <? $this->load->view('admin/users-list') ?>
  </div>
</div>

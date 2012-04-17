<div id="report" class="span-24 prepend-top last">
  <div id="filter" class="container">
    <form id="filter-form" method="get" action="<?= HTW.'admin/listUsers' ?>">
      <input type="hidden" name="sort_by" id="sort_by" value="<?= $sort_by ?>"/>
      <input type="hidden" name="sort_order" id="sort_order" value="<?= $sort_order ?>"/>
      <input type="hidden" name="page_number" id="page_number" value="1"/>
      
      <div class="span-9 last">
        <div class="span-9 last">
          <label for="name">Name:</label>
          <input name="name" value="<?= (isset($filter['name']))?$filter['name']:''; ?>" class = "span-6 right">
        </div>
        <div class="span-9 last">
          <label for="email_address[like]">Email:</label>
          <input name="email_address[like]" value="<?= (isset($filter['email_address']['like']))?$filter['email_address']['like']:''; ?>" class = "span-6 right">
        </div>
        <div class="span-9 last">
          <label for="category_id">Category:</label>
          <?= form_dropdown('category_id', $categories, (isset($filter['category_id']))?$filter['category_id']:0, 'class = "span-6 right"') ?>
        </div>
        <div class="span-9 last">
          <label for="skill">Skill:</label>
          <input name="skill" value="<?= (isset($filter['skill']))?$filter['skill']:''; ?>" class = "span-6 right">
        </div>
      </div>

      <div class="span-7 last">
        <div class="span-7 last">
          <label for="campaign_id">Campaign:</label>
          <?= form_dropdown('campaign_id', $campaigns, (isset($filter['campaign_id']))?$filter['campaign_id']:0, 'class = "span-5 right"') ?>
        </div>
        <div class="span-7 last">
          <label for="promo_code_id">Promo:</label>
          <?= form_dropdown('promo_code_id', $promo_codes, (isset($filter['promo_code_id']))?$filter['promo_code_id']:0, 'class = "span-5 right"') ?>
        </div>
        <div class="span-7 last">
          <input type="checkbox" name="activity[contests]" <?= ( isset($filter['activity']['contests']) )?'checked=true':''; ?> >
          <label for="employer">Started Contests or</label>
          <input type="checkbox" name="activity[jobs]" <?= ( isset($filter['activity']['jobs']) )?'checked=true':''; ?> >
          <label for="employer">Posted Jobs</label>
        </div>
        <div class="span-7 last">
          <input type="checkbox" name="activity[entries]" <?= ( isset($filter['activity']['entries']) )?'checked=true':''; ?> >
          <label for="contractor">Submitted Entries or</label>
          <input type="checkbox" name="activity[applications]" <?= ( isset($filter['activity']['applications']) )?'checked=true':''; ?> >
          <label for="contractor">Applied for Jobs</label>
        </div>
      </div>
      
      <div class="span-8 last">
        <div class="span-8 last">
          <label for="registration_date[min]">Registration from</label>
          <input name="registration_date[min]" class="dateISO" value="<?= (isset($filter['registration_date']['min']))?$filter['registration_date']['min']:''; ?>">
          <label for="registration_date[max]">to</label>
          <input name="registration_date[max]" class="dateISO" value="<?= (isset($filter['registration_date']['max']))?$filter['registration_date']['max']:''; ?>">
        </div>
        <div class="span-8 last">
          <label for="last_record[min]">Last Activity from</label>
          <input name="last_record[min]" class="dateISO" value="<?= (isset($filter['last_record']['min']))?$filter['last_record']['min']:''; ?>">
          <label for="last_record[max]">to</label>
          <input name="last_record[max]" class="dateISO" value="<?= (isset($filter['last_record']['max']))?$filter['last_record']['max']:''; ?>">
        </div>
        <div class="span-8 last">
          <label for="profile_completeness[min]">Profile Completeness: Min:</label>
          <input class="number" name="profile_completeness[min]" value="<?= (isset($filter['profile_completeness']['min']))?$filter['profile_completeness']['min']:''; ?>">
          <label for="profile_completeness[max]">Max:</label>
          <input class="number" name="profile_completeness[max]" value="<?= (isset($filter['profile_completeness']['max']))?$filter['profile_completeness']['max']:''; ?>">
        </div>
      </div>
        
      <input type="button" name="update" id="update" class="right" value="Update">
    </form>
  </div>
  
  <div id="result-list" class="container">
  <? $this->load->view('admin/users-list') ?>
  </div>
</div>

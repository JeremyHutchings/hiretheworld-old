<div id="report" class="span-24 last">
  <div id="filter" class="container">
    <form id="filter-form" method="get" action="<?= site_url('admin/listUsers') ?>">
      <input type="hidden" name="sort_by" id="sort_by" value="<?= $sort_by ?>"/>
      <input type="hidden" name="sort_order" id="sort_order" value="<?= $sort_order ?>"/>
      <input type="hidden" name="page_number" id="page_number" value="1"/>

      <div class="span-8 last">
        <div class="span-8 last">
          <label for="name">Name:</label>
          <input name="name" value="<?= (isset($filter['name']))?$filter['name']:''; ?>" class = "span-6 right">
        </div>
        <div class="span-8 last">
          <label for="email_address[like]">Email:</label>
          <input name="email_address[like]" value="<?= (isset($filter['email_address']['like']))?$filter['email_address']['like']:''; ?>" class = "span-6 right">
        </div>
        <div class="span-8 last">
          <label for="skill">Skill:</label>
          <input name="skill" value="<?= (isset($filter['skill']))?$filter['skill']:''; ?>" class = "span-6 right">
        </div>
        <div class="span-8 last">
          <label for="profile_completeness[min]">Profile Completeness: Min:</label>
          <input class="number" name="profile_completeness[min]" value="<?= (isset($filter['profile_completeness']['min']))?$filter['profile_completeness']['min']:''; ?>">
          <label for="profile_completeness[max]">Max:</label>
          <input class="number" name="profile_completeness[max]" value="<?= (isset($filter['profile_completeness']['max']))?$filter['profile_completeness']['max']:''; ?>">
        </div>
        <div class="span-8 last">
          <label for="registration_date[min]">Registration from</label>
          <input name="registration_date[min]" class="dateISO" value="<?= (isset($filter['registration_date']['min']))?$filter['registration_date']['min']:''; ?>">
          <label for="registration_date[max]">to</label>
          <input name="registration_date[max]" class="dateISO" value="<?= (isset($filter['registration_date']['max']))?$filter['registration_date']['max']:''; ?>">
          <input type="checkbox" name="freelancers_only" <?= ( isset($filter['freelancers_only']) )?'checked=true':''; ?> >
          <label for="freelancers_only">Search freelancers only</label><br />
          <input type="checkbox" name="employers_only" <?= ( isset($filter['employers_only']) )?'checked=true':''; ?> >
          <label for="employers_only">Search employers only</label>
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
          <label for="campaign_id">Campaign:</label>
          <?= form_dropdown('campaign_id', $campaigns, (isset($filter['campaign_id']))?$filter['campaign_id']:0, 'class = "span-5 right"') ?>
        </div>
        <div class="span-8 last">
          <label for="promo_code_id">Promo:</label>
          <?= form_dropdown('promo_code_id', $promo_codes, (isset($filter['promo_code_id']))?$filter['promo_code_id']:0, 'class = "span-5 right"') ?>
        </div>

        <div class="span-8 last">
          Prospective Users:<br/>
          <label for="prospective_employer[min]">..Employers from</label>
          <input name="prospective_employer[min]" class="dateISO" value="<?= (isset($filter['prospective_employer']['min']))?$filter['prospective_employer']['min']:''; ?>">
          <label for="prospective_employer[max]">to</label>
          <input name="prospective_employer[max]" class="dateISO" value="<?= (isset($filter['prospective_employer']['max']))?$filter['prospective_employer']['max']:''; ?>">

          <label for="prospective_freelancer[min]">..Freelancers from</label>
          <input name="prospective_freelancer[min]" class="dateISO" value="<?= (isset($filter['prospective_freelancer']['min']))?$filter['prospective_freelancer']['min']:''; ?>">
          <label for="prospective_freelancer[max]">to</label>
          <input name="prospective_freelancer[max]" class="dateISO" value="<?= (isset($filter['prospective_freelancer']['max']))?$filter['prospective_freelancer']['max']:''; ?>">
        </div>
      </div>

      <div class="span-8 last">
        <div class="span-8 last">
          Active Employers:

          <input type="checkbox" name="active_employer[new]" <?= ( isset($filter['active_employer']['new']) )?'checked=true':''; ?> >
          <label for="active_employer[new]">New</label>

          <input type="checkbox" name="active_employer[repeat]" <?= ( isset($filter['active_employer']['repeat']) )?'checked=true':''; ?> >
          <label for="active_employer[repeat]">Repeat</label>
        </div>

        <div class="span-8 last">
          <label for="active_employer[min]">Activity from</label>
          <input name="active_employer[min]" class="dateISO" value="<?= (isset($filter['active_employer']['min']))?$filter['active_employer']['min']:''; ?>">
          <label for="active_employer[max]">to</label>
          <input name="active_employer[max]" class="dateISO" value="<?= (isset($filter['active_employer']['max']))?$filter['active_employer']['max']:''; ?>">
        </div>

        <div class="span-8 last">
          Active Freelancers:

          <input type="checkbox" name="active_freelancer[new]" <?= ( isset($filter['active_freelancer']['new']) )?'checked=true':''; ?> >
          <label for="active_freelancer[new]">New</label>

          <input type="checkbox" name="active_freelancer[repeat]" <?= ( isset($filter['active_freelancer']['repeat']) )?'checked=true':''; ?> >
          <label for="active_freelancer[repeat]">Repeat</label>
        </div>

        <div class="span-8 last">
          <label for="active_freelancer[min]">Activity from</label>
          <input name="active_freelancer[min]" class="dateISO" value="<?= (isset($filter['active_freelancer']['min']))?$filter['active_freelancer']['min']:''; ?>">
          <label for="active_freelancer[max]">to</label>
          <input name="active_freelancer[max]" class="dateISO" value="<?= (isset($filter['active_freelancer']['max']))?$filter['active_freelancer']['max']:''; ?>">
        </div>


        <input type="button" name="update" id="update" class="right" value="Update">
      </div>
    </form>
  </div>

  <div id="result-list" class="container">
  <? $this->load->view('admin/users-list') ?>
  </div>
</div>

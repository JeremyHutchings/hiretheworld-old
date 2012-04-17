<div id="report" class="span-24 prepend-top last">
  <div id="filter" class="span-24">
    <div id="checkbox">
      <form id="filter-form" method="get" action="<?= site_url('admin/designContests/') ?>">
        <input type="hidden" name="sort_by" id="sort_by" value="<?= $sort_by ?>"/>
        <input type="hidden" name="sort_order" id="sort_order" value="<?= $sort_order ?>"/>
        <input type="hidden" name="page_number" id="page_number" value="1"/>
      
        <input type="checkbox" name="status[Draft]" <?= ( isset($filter['status']['Draft']) )?'checked=true':''; ?> >
        <label for="status[Draft]">Draft</label>
        <input type="checkbox" name="status[Open]" <?= ( isset($filter['status']['Open']) )?'checked=true':''; ?> >
        <label for="status[Open]">Open</label>
        <input type="checkbox" name="status[wrapup]" <?= ( isset($filter['status']['wrapup']) )?'checked=true':''; ?> >
        <label for="status[wrapup]">Wrap Up</label>
        <input type="checkbox" name="status[Complete]" <?= ( isset($filter['status']['Complete']) )?'checked=true':''; ?> >
        <label for="status[Complete]">Complete</label>
        <input type="checkbox" name="status[Refund]" <?= ( isset($filter['status']['Refund']) )?'checked=true':''; ?> >
        <label for="status[Refund]">Refund</label>
        <input type="checkbox" name="status[Moderation]" <?= ( isset($filter['status']['Moderation']) )?'checked=true':''; ?> >
        <label for="status[Moderation]">Moderation</label>
        &nbsp;|&nbsp;
        <input type="checkbox" name="deleted" <?= ( isset($filter['deleted']) )?'checked=true':''; ?> >
        <label for="deleted">Show Deleted</label>
        <input type="checkbox" for="live" name="live" <?= ( isset($filter['live']) )?'checked=true':''; ?> >
        <label for="live">Show Live</label>
        <br/>
        <label for="campaign_id">Campaign:</label>
        <?= form_dropdown('campaign_id', $campaigns, ( isset($filter['campaign_id']) )?$filter['campaign_id']:0) ?>
        &nbsp;|&nbsp;
        <label for="start_date[min]">Start Date From</label>
        <input name="start_date[min]" class="dateISO" value="<?= ( isset($filter['start_date']['min']) )?$filter['start_date']['min']:'' ?>">
        <label for="start_date[max]">To</label>
        <input name="start_date[max]" class="dateISO" value="<?= ( isset($filter['start_date']['max']) )?$filter['start_date']['max']:'' ?>">
        
        <input type="button" name="update" id="update" value="Update"><br/>
      </form>
    </div>
  </div>
  
  <div id="projects_list" class="container">
  <? $this->load->view('admin/design-contests-list') ?>
  </div>
</div>

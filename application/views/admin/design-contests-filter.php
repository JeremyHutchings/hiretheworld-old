<div id="report" class="span-24 prepend-top last">
  <div id="filter" class="span-24">
    <div id="checkbox">
      <form id="filter-form" method="get" action="<?= site_url('admin/designContests/') ?>">
        <input type="hidden" name="sort_by" id="sort_by" value="<?= $sort_by ?>"/>
        <input type="hidden" name="sort_order" id="sort_order" value="<?= $sort_order ?>"/>
        <input type="hidden" name="page_number" id="page_number" value="1"/>
      
        <input type="checkbox" name="status[draft]" <?= ( isset($filter['status']['draft']) )?'checked=true':''; ?> >
        <label for="status[draft]">Draft</label>
        <input type="checkbox" name="status[pending]" <?= ( isset($filter['status']['pending']) )?'checked=true':''; ?> >
        <label for="status[pending]">Awaiting Approval</label>
        <input type="checkbox" name="status[open]" <?= ( isset($filter['status']['open']) )?'checked=true':''; ?> >
        <label for="status[open]">Open</label>
        <input type="checkbox" name="status[hired]" <?= ( isset($filter['status']['hired']) )?'checked=true':''; ?> >
        <label for="status[hired]">In Progress</label>
        <input type="checkbox" name="status[ended]" <?= ( isset($filter['status']['ended']) )?'checked=true':''; ?> >
        <label for="status[ended]">Ended</label>
        <input type="checkbox" name="status[canceled]" <?= ( isset($filter['status']['canceled']) )?'checked=true':''; ?> >
        <label for="status[canceled]">Canceled</label>
        &nbsp;|&nbsp;
        <input type="checkbox" name="deleted" <?= ( isset($filter['deleted']) )?'checked=true':''; ?> >
        <label for="deleted">Show Deleted</label>
        <input type="checkbox" for="live" name="live" <?= ( isset($filter['live']) )?'checked=true':''; ?> >
        <label for="live">Show Live</label>
        <br/>
        <label for="campaign_id">Campaign:</label>
        <?= form_dropdown('campaign_id', $campaigns, ( isset($filter['campaign_id']) )?$filter['campaign_id']:0) ?>
        &nbsp;|&nbsp;
        <label for="publish_date[min]">Publish Date From</label>
        <input name="publish_date[min]" class="dateISO" value="<?= ( isset($filter['publish_date']['min']) )?$filter['publish_date']['min']:'' ?>">
        <label for="publish_date[max]">To</label>
        <input name="publish_date[max]" class="dateISO" value="<?= ( isset($filter['publish_date']['max']) )?$filter['publish_date']['max']:'' ?>">
        
        <input type="button" name="update" id="update" value="Update"><br/>
      </form>
    </div>
  </div>
  
  <div id="projects_list" class="container">
  <? $this->load->view('admin/design-contests-list') ?>
  </div>
</div>

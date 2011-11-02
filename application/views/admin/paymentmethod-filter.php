<div id="report" class="span-24 prepend-top last">
  <div id="filter" class="container">
    <form id="filter-form" method="get" action="<?= site_url('admin/listPaymentMethods') ?>">
      <input type="hidden" name="sort_by" id="sort_by" value="<?= $sort_by ?>"/>
      <input type="hidden" name="sort_order" id="sort_order" value="<?= $sort_order ?>"/>
      <input type="hidden" name="page_number" id="page_number" value="1"/>

      <div class="span-8 last">
        <label for="user_name[like]">Username:</label>
        <input name="user_name[like]" value="<?= (isset($filter['user_name']['like']))?$filter['user_name']['like']:''; ?>" class = "span-6 right">
      </div>
      &nbsp;|&nbsp;
      <strong>Status: </strong>
      <input type="checkbox" name="status[unverified]" <?= ( isset($filter['status']['unverified']) )?'checked=true':''; ?> >
      <label for="status[unverified]">Unverified</label>
      <input type="checkbox" name="status[inProgress]" <?= ( isset($filter['status']['inProgress']) )?'checked=true':''; ?> >
      <label for="status[inProgress]">In Progress</label>
      <input type="checkbox" name="status[active]" <?= ( isset($filter['status']['active']) )?'checked=true':''; ?> >
      <label for="status[active]">Active</label>
      
      <input type="button" name="update" id="update" class="right" value="Update">
    </form>
  </div>
  
  <div id="result-list" class="container">
  <? $this->load->view('admin/paymentmethod-list') ?>
  </div>
</div>

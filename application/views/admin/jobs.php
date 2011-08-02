<div id="report" class="span-24 prepend-top last">

  <div id="filter_options" class="span-24">
    <div id="checkbox">
      <form id="filter-form" method="post" action="<?= HTW.'admin/jobs/true' ?>">
        <input type="checkbox" name="all" id="all" checked="true">
        <label for="all">All</label>
        <input type="checkbox" name="draft" id="draft">
        <label for="draft">Draft</label>
        <input type="checkbox" name="open" id="open">
        <label for="open">Open</label>
        <input type="checkbox" name="filled" id="filled">
        <label for="filled">Filled</label>
        <input type="checkbox" name="closed" id="closed">
        <label for="closed">Closed</label>
        <input type="checkbox" name="deleted" id="deleted" checked="true">
        <label for="deleted">Show Deleted</label>
        <input type="checkbox" for="live" name="live" id="live" checked="true">
        <label for="live">Show Live</label>
        &nbsp;|&nbsp;
        <label for="from">From</label>
        <input name="from" id="from" class="dateISO">
        <label for="to">To</label>
        <input name="to" id="to" class="dateISO">
        <input type="button" name="update_date" id="update_date" value="Update">
      </form>
    </div>
  </div>
  
  <div id='jobs_list'>
  <? $this->load->view($view_tab) ?>
  </div>
</div>

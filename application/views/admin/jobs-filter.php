<div id="report" class="span-24 prepend-top last">
  <div id="filter_options" class="span-24">
    <div id="checkbox">
      <form id="filter-form" method="post" action="<?= HTW.'admin/jobs/' ?>">
        <input type="hidden" name="ajax" id="ajax" value="true">
        <input type="checkbox" name="all" id="all" <? if ($checkbox['all'] == 1) echo 'checked=true'; ?> >
        <label for="all">All</label>
        <input type="checkbox" name="draft" id="draft" <? if ($checkbox['draft'] == 1) echo 'checked=true'; ?> >
        <label for="draft">Draft</label>
        <input type="checkbox" name="open" id="open" <? if ($checkbox['open'] == 1) echo 'checked=true'; ?> >
        <label for="open">Open</label>
        <input type="checkbox" name="filled" id="filled" <? if ($checkbox['filled'] == 1) echo 'checked=true'; ?> >
        <label for="filled">Filled</label>
        <input type="checkbox" name="closed" id="closed" <? if ($checkbox['closed'] == 1) echo 'checked=true'; ?> >
        <label for="closed">Closed</label>
        <input type="checkbox" name="deleted" id="deleted" <? if ($checkbox['deleted'] == 1) echo 'checked=true'; ?> >
        <label for="deleted">Show Deleted</label>
        <input type="checkbox" for="live" name="live" id="live" <? if ($checkbox['live'] == 1) echo 'checked=true'; ?> >
        <label for="live">Show Live</label>
        &nbsp;|&nbsp;
        <label for="from">From</label>
        <input name="from" id="from" class="dateISO" <?= 'value='.$checkbox['from']; ?>>
        <label for="to">To</label>
        <input name="to" id="to" class="dateISO" <?= 'value='.$checkbox['to']; ?>>
        <input type="button" name="update_date" id="update_date" value="Update">
      </form>
    </div>
  </div>
  
  <div id="jobs_list" class="container">
  <? $this->load->view($view_tab) ?>
  </div>
</div>

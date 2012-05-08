<div id="report" class="span-24 prepend-top last">
  <div id="filter" class="span-24">
    <div id="checkbox">
      <form id="filter-form" method="get" action="<?= site_url('admin/jobs/') ?>">
        <input type="hidden" name="sort_by" id="sort_by" value="<?= $sort_by ?>"/>
        <input type="hidden" name="sort_order" id="sort_order" value="<?= $sort_order ?>"/>
        <input type="hidden" name="page_number" id="page_number" value="1"/>

        <strong>Posting Status: </strong>
        <input type="checkbox" name="status[draft]" <?= ( isset($filter['status']['draft']) )?'checked=true':''; ?> >
        <label for="status[draft]">Draft</label>
        <input type="checkbox" name="status[pending]" <?= ( isset($filter['status']['pending']) )?'checked=true':''; ?> >
        <label for="status[pending]">Awaiting Approval</label>
        <input type="checkbox" name="status[open]" <?= ( isset($filter['status']['open']) )?'checked=true':''; ?> >
        <label for="status[open]">Open</label>
        <input type="checkbox" name="status[closed]" <?= ( isset($filter['status']['closed']) )?'checked=true':''; ?> >
        <label for="status[closed]">Closed</label>
        &nbsp;|&nbsp;
        <strong>Work Status: </strong>
        <input type="checkbox" name="hired" <?= ( isset($filter['hired']) )?'checked=true':''; ?> >
        <label for="hired">Hired</label>
        <input type="checkbox" name="done" <?= ( isset($filter['done']) )?'checked=true':''; ?> >
        <label for="done">Done</label>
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
        <div class="span-24">
          <label>Funnel status</label><br />
          <input type="radio" name="funnel[stage]" value="drafts" <?= isset($filter['funnel']['stage']) && $filter['funnel']['stage'] == 'drafts' ? 'checked' : '' ?>   id="funnel[drafts]" /><label for="funnel[drafts]">Drafts</label><br/>
          <input type="radio" name="funnel[stage]" value="posted" <?= isset($filter['funnel']['stage']) && $filter['funnel']['stage'] == 'posted' ? 'checked' : '' ?> id="funnel[posted]" /><label for="funnel[posted]">Posted (no applicants)</label><br />
          <input type="radio" name="funnel[stage]" value="applicants" <?= isset($filter['funnel']['stage']) && $filter['funnel']['stage'] == 'applicants' ? 'checked' : '' ?> id="funnel[applicants]" /><label for="funnel[applicants]">Projects With Applicants (no messages)</label><br />
          <input type="radio" name="funnel[stage]" value="message" <?= isset($filter['funnel']['stage']) && $filter['funnel']['stage'] == 'message' ? 'checked' : '' ?> id="funnel[message]" /><label for="funnel[message]">Projects With Employer messages</label><br />
          <input type="radio" name="funnel[stage]" value="pending" <?= isset($filter['funnel']['stage']) && $filter['funnel']['stage'] == 'pending' ? 'checked' : '' ?> id="funnel[pending]" /><label for="funnel[pending]">Projects With Offer sent</label><br />
          <input type="radio" name="funnel[stage]" value="projects_only_escrow" <?= isset($filter['funnel']['stage']) && $filter['funnel']['stage'] == 'projects_only_escrow' ? 'checked' : '' ?> id="funnel[projects_only_escrow]" /><label for="funnel[projects_only_escrow]">Projects With Escrow (no payments)</label><br/>
          <input type="radio" name="funnel[stage]" value="projects_with_payment" <?= isset($filter['funnel']['stage']) && $filter['funnel']['stage'] == 'projects_with_payment' ? 'checked' : '' ?> id="funnel[projects_with_payment]" /><label for="funnel[projects_with_payment]">Projects With Payments</label><br/>
        </div>
        <input type="button" name="update" id="update" value="Update"><br/>
      </form>
    </div>
  </div>

  <div id="jobs_list" class="container">
  <? $this->load->view('admin/jobs-list') ?>
  </div>
</div>

<? header("Content-Type: application/atom+xml"); ?>
<?= '<?xml version="1.0" encoding="utf-8"?>' . "\n" ?>
<feed xmlns="http://www.w3.org/2005/Atom">
  <title><?= $feed_name ?></title>
  <subtitle><?= $page_description ?></subtitle>
  <link href="<?= $feed_url ?>" />
  <author>
    <name>HiretheWorld</name>
    <email><?= $creator_email?></email>
  </author>
  <rights><?= $copyright ?></rights>
  <updated><?= date('Y-m-d\TH:i:sP') ?></updated>

  <? foreach ( $projects as $proj ): ?>
    <?
      $proj = $system_project->load($proj);
      $proj->obj = $proj->project_factory();

      $breadcrumbs = UserFilter::subcategoryBreadcrumbs($proj->project_type, $proj->project_subcategory_id);
      $breadcrumbStr = '';
      foreach ($breadcrumbs as $breadcrumb)
      {
        $url = site_url('browse/' . $breadcrumb->auto);

        $breadcrumbStr .= ($breadcrumbStr != '') ? ' &#187; ' : '';
        $breadcrumbStr .= "<a href=\"$url\">{$breadcrumb->text}</a>";
      }

      //$breadcrumbStr = html_entity_decode($breadcrumbStr, ENT_QUOTES, 'UTF-8');
    ?>
    <entry>
    <? if ($proj->project_type == $this->config->item('sites')->freelance): ?>
      <title><?= $proj->obj->_html->title ?></title>
      <link href="<?= site_url('freelance/jobs/view/' . $proj->obj->id) ?>" />
      <id><?= site_url('freelance/jobs/view/' . $proj->obj->id) ?></id>
      <updated><?= format_GMT($proj->obj->publish_date, 'Y-m-d\TH:i:sP') ?></updated>
      <summary type="xhtml" xml:lang="en">
        <div class="article" xmlns="http://www.w3.org/1999/xhtml">
          <strong>Job Terms</strong>: <?= $proj->obj->_html->terms() ?><br />
          <strong>Job Category</strong>: <?= $proj->obj->subcategory()->category()->_html->name ?><br />
          <strong>Job Subcategory</strong>: <?= $proj->obj->subcategory()->_html->name ?><br />
          <strong>Job Description</strong>: <?= nl2br($proj->obj->_html->description) ?><br /><br />
          <?= $breadcrumbStr ?>
        </div>
      </summary>
    <? else: ?>
      <title><?= $proj->obj->_html->name ?></title>
      <link href="<?= site_url('designtourney/projects/viewEntries/' . $proj->obj->id) ?>" />
      <id><?= site_url('designtourney/projects/viewEntries/' . $proj->obj->id) ?></id>
      <updated><?= format($proj->obj->start_date) ?></updated>
      <summary type="xhtml" xml:lang="en">
        <div class="article" xmlns="http://www.w3.org/1999/xhtml">
          <strong>Contest Prize</strong>: $<?= number_format($proj->obj->combinedPrizeAmounts(), 2, '.', '') ?><br />
          <strong>Contest Type</strong>: <?= $proj->obj->getContestTypeString() ?><br />
          <strong>Contest Subcategory</strong>: <?= $proj->obj->projectType()->name . ' Design' ?><br />
          <strong>Contest Description</strong>: <?= $proj->obj->public_description ?>
          <?= $breadcrumbStr ?>
        </div>
      </summary>
    <? endif ?>
    </entry>
  <? endforeach;?>
</feed>

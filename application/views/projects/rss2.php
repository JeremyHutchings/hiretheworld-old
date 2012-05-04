<? header("Content-Type: application/rss+xml"); ?>
<?= '<?xml version="1.0" encoding="utf-8"?>' . "\n" ?>
<rss version="2.0"
    xmlns:dc="http://purl.org/dc/elements/1.1/"
    xmlns:sy="http://purl.org/rss/1.0/modules/syndication/"
    xmlns:admin="http://webns.net/mvcb/"
    xmlns:rdf="http://www.w3.org/1999/02/22-rdf-syntax-ns#"
    xmlns:content="http://purl.org/rss/1.0/modules/content/"
    xmlns:atom="http://www.w3.org/2005/Atom">
<channel>
  <title><?= $feed_name; ?></title>
  <link><?= $site_url; ?></link>
  <atom:link href="<?= $feed_url; ?>" rel="self" type="application/rss+xml" />
  <description><?= $page_description; ?></description>
  <dc:language><?= $page_language; ?></dc:language>
  <dc:creator><?= $creator_email; ?></dc:creator>
  <dc:rights><?= $copyright ?></dc:rights>
  <admin:generatorAgent rdf:resource="http://www.hiretheworld.com/" />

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
    ?>
    <item>
    <? if ($proj->project_type == $this->config->item('sites')->freelance): ?>
      <title><?= $proj->obj->_xml->title ?></title>
      <link><?= site_url('freelance/jobs/view/' . $proj->obj->id) ?></link>
      <guid><?= site_url('freelance/jobs/view/' . $proj->obj->id) ?></guid>
      <description><![CDATA[
        <strong>Project Terms</strong>: <?= $proj->obj->_xml->terms() ?><br />
        <strong>Project Category</strong>: <?= $proj->obj->subcategory()->category()->_xml->name ?><br />
        <strong>Project Subcategory</strong>: <?= $proj->obj->subcategory()->_xml->name ?><br />
        <strong>Project Description</strong>: <?= nl2br($proj->obj->_xml->description) ?><br /><br />
        <?= $breadcrumbStr ?>
      ]]></description>
      <pubDate><?= format_GMT($proj->obj->publish_date, 'r') ?></pubDate>
    <? else: ?>
      <title><?= $proj->obj->_xml->name ?></title>
      <link><?= site_url('designtourney/project/' . url_title($proj->obj->name) . '/' . $proj->obj->id) ?></link>
      <guid><?= site_url('designtourney/project/' . url_title($proj->obj->name) . '/' . $proj->obj->id) ?></guid>
      <description><![CDATA[
        <strong>Contest Prize</strong>: $<?= number_format($proj->obj->combinedPrizeAmounts(), 2, '.', '') ?><br />
        <strong>Contest Type</strong>: <?= $proj->obj->_xml->getContestTypeString() ?><br />
        <strong>Contest Subcategory</strong>: <?= $proj->obj->projectType()->_xml->name . ' Design' ?><br />
        <strong>Contest Description</strong>: <?= $proj->obj->_xml->public_description ?><br /><br />
        <?= $breadcrumbStr ?>
      ]]></description>
      <pubDate><?= format_GMT($proj->obj->start_date, 'r') ?></pubDate>
    <? endif ?>
    </item>
  <? endforeach ?>
</channel>
</rss>

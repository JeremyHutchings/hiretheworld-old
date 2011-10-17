<?= '<?xml version="1.0" encoding="utf-8"?>' . "\n";?>
<rss version="2.0"
    xmlns:dc="http://purl.org/dc/elements/1.1/"
    xmlns:sy="http://purl.org/rss/1.0/modules/syndication/"
    xmlns:admin="http://webns.net/mvcb/"
    xmlns:rdf="http://www.w3.org/1999/02/22-rdf-syntax-ns#"
    xmlns:content="http://purl.org/rss/1.0/modules/content/">

  <channel>

  <title><?= $feed_name; ?></title>

  <link><?= $feed_url; ?></link>
  <description><?= $page_description; ?></description>
  <dc:language><?= $page_language; ?></dc:language>
  <dc:creator><?= $creator_email; ?></dc:creator>

  <dc:rights>Copyright <?= gmdate("Y", time()); ?></dc:rights>
  <admin:generatorAgent rdf:resource="http://www.hiretheworld.com/" />


  <? foreach ( $projects as $proj ): ?>
    <?
      $proj = $system_project->load($proj);
      $proj->obj = $proj->project_factory();
      $breadcrumbs = UserFilter::subcategoryBreadcrumbs($proj->obj->_project_type, $proj->project_subcategory_id);
      $breadcrumbStr = '';
      foreach ($breadcrumbs as $breadcrumb)
      {
        $url = site_url('browse/' . $breadcrumb->auto);

        $breadcrumbStr .= ($breadcrumbStr != '') ? ' &raquo; ' : '';
        $breadcrumbStr.= "<a href=\"$url\">{$breadcrumb->text}</a>";
      }
      ?>

      <? if ($proj->project_type == $this->config->item('sites')->freelance): ?>
        <item>
        <title><?= $proj->obj->_html->title?></title>
        <link><?= site_url('freelance/jobs/view/' . $proj->obj->id) ?></link>
        <guid><?= site_url('freelance/jobs/view/' . $proj->obj->id) ?></guid>
        <description>
          <![CDATA[
            <p>
              <strong>Job Terms</strong>: <?= $proj->obj->_html->terms() ?><br />
              <strong>Job Category</strong>: <?= $proj->obj->subcategory()->category()->_html->name ?><br />
              <strong>Job Subcategory</strong>: <?= $proj->obj->subcategory()->_html->name ?><br />
              <strong>Job Description</strong>: <?= nl2br($proj->obj->_html->description) ?><br /><br />
              <?= $breadcrumbStr;?>
            </p>

          ]]>
        </description>
        <pubDate><?= format_GMT($proj->obj->publish_date,'r') ?></pubDate>
        </item>
      <? else: ?>
        <item>
        <title><?= $proj->obj->_html->name?></title>
        <link><?= site_url('designtourney/projects/viewEntries/' . $proj->obj->id) ?></link>
        <guid><?= site_url('designtourney/projects/viewEntries/' . $proj->obj->id) ?></guid>
        <description>
          <![CDATA[
            <p>
              <strong>Contest Prize</strong>: <?= '$'.number_format($proj->obj->combinedPrizeAmounts(), 2, '.', ''); ?><br />
              <strong>Contest Type</strong>: <?= $proj->obj->getContestTypeString(); ?><br />
              <strong>Contest Subcategory</strong>: <?= $proj->obj->projectType()->name .' Design'; ?><br />
              <strong>Contest Description</strong>: <?= $proj->obj->public_description; ?>
            </p>
          ]]>
        </description>
        <pubDate><?= format($proj->obj->start_date) ?></pubDate>
        </item>

      <? endif ?>
  <? endforeach;?>
    </channel></rss>

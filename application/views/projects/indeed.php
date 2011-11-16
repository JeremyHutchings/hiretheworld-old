<? header("Content-Type: application/xhtml+xml"); ?>
<?= '<?xml version="1.0" encoding="utf-8"?>' . "\n" ?>
<source>
  <publisher><?= $feed_name ?></publisher>
  <publisherurl><?= $feed_url ?></publisherurl>
  <lastBuildDate><?= date('r') ?></lastBuildDate>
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

      $owner = $proj->obj->owner();
    ?>
    <job>
    <? if ($proj->project_type == $this->config->item('sites')->freelance): ?>
      <title><![CDATA[<?= $proj->obj->title ?>]]></title>
      <date><![CDATA[<?= date('r', strtotime($proj->obj->publish_date)) ?>]]></date>
      <referencenumber><![CDATA[<?= $proj->project_id ?>]]></referencenumber>
      <url><![CDATA[<?= site_url('freelance/jobs/view/' . $proj->obj->id) ?>]]></url>
      <company><![CDATA[<?= $owner->displayName() ?>]]></company>
      <city><![CDATA[<?= $owner->address()->city ?>]]></city>
      <state><![CDATA[<?= $owner->address()->state ?>]]></state>
      <country><![CDATA[<?= $owner->address()->country()->name ?>]]></country>
      <postalcode><![CDATA[<?= $owner->address()->zip_code ?>]]></postalcode>
      <description><![CDATA[
        <?= nl2br($proj->obj->description) ?><br /><br />
      ]]></description>
      <jobtype><![CDATA[freelance job]]></jobtype>
      <salary><![CDATA[<?= $proj->obj->terms() ?>]]></salary>
      <category><![CDATA[<?= $proj->obj->subcategory()->category()->name . ', ' . $proj->obj->subcategory()->name ?>]]></category>
    <? else: ?>
      <title><![CDATA[<?= $proj->obj->name ?>]]></title>
      <date><![CDATA[<?= date('r', strtotime($proj->obj->start_date)) ?>]]></date>
      <referencenumber><![CDATA[<?= $proj->project_id ?>]]></referencenumber>
      <url><![CDATA[<?= site_url('designtourney/project/' . url_title($proj->obj->name) . '/brief/' . $proj->obj->id) ?>]]></url>
      <company><![CDATA[<?= $owner->displayName() ?>]]></company>
      <city><![CDATA[<?= $owner->address()->city ?>]]></city>
      <state><![CDATA[<?= $owner->address()->state ?>]]></state>
      <country><![CDATA[<?= $owner->address()->country()->name ?>]]></country>
      <postalcode><![CDATA[<?= $owner->address()->zip_code ?>]]></postalcode>
      <description><![CDATA[
        <?= $proj->obj->public_description ?><br /><br />
      ]]></description>
      <jobtype><![CDATA[<?= $proj->obj->projectType()->description; ?>]]></jobtype>
      <salary><![CDATA[total prizes: $<?= number_format($proj->obj->combinedPrizeAmounts(), 2, '.', '') ?>]]></salary>
      <category><![CDATA[<?= $proj->obj->getContestTypeString() . ', ' . $proj->obj->projectType()->name . ' Design' ?>]]></category>
    <? endif ?>
    </job>
  <? endforeach ?>
</source>

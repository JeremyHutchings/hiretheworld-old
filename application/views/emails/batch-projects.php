<?
  // buffer all list output because we want to show total dollar stats
  // before showing the list
  $buf = '';

  // prize total
  $prizeTotal = 0;

  // sort pending entries by log (because we don't have a better way
  // to sort for now TODO:)
  ksort($logEntries);
  foreach ($logEntries as $entry)
  {
    $this->SystemLog->load($entry->data, true, true);
    $proj = $this->SystemLog->_logged_object;
    $proj->obj = $proj->project_factory();

    $breadcrumbs = UserFilter::subcategoryBreadcrumbs($proj->project_type, $proj->project_subcategory_id);
    $breadcrumbStr = '';
    foreach ($breadcrumbs as $idx => $breadcrumb)
    {
      // don't care about the top level breadcrumb
      if ($idx == 0)
      {
        continue;
      }

      $url = site_url('browse/' . $breadcrumb->auto);

      $breadcrumbStr .= ($breadcrumbStr != '') ? ' &raquo ' : '';
      $breadcrumbStr.= "<a href=\"$url\">{$breadcrumb->text}</a>";
    }

    $perHourLabel = '';

    if ($proj->project_type != $this->config->item('sites')->freelance)
    {
      // contests
      $proj_type_string = $proj->obj->getContestTypeString();
      switch ($proj_type_string)
      {
        case 'Design Contest' :
          $proj_url = site_url('designtourney/project/' . url_title($proj->project_name) . '/entries/' . $proj->obj->id);
          break;
        case 'Idea Contest' :
          $proj_url = site_url('idea-contests/project/' . url_title($proj->project_name) . '/brief/' . $proj->obj->id);
          break;
        case 'Video Contest' :
          $proj_url = site_url('viral-contests/entries/' . url_title($proj->project_name) . '/' . $proj->obj->id);
          break;
      }

      $proj_end_date = date('M j, Y', strtotime($proj->obj->end_date()));
      $budgetLabel = 'Prize Amount';
    }
    else
    {
      // freelance
      if ($proj->obj->isHourly())
      {
        $proj_type_string = 'Hourly Freelance Job';
        $perHourLabel = ' / hr';

        // don't count hourly jobs in prize total
        $prizeTotal -= $proj->project_total;
      }
      elseif ($proj->obj->isFixed())
      {
        $proj_type_string = 'Fixed Freelance Job';
      }

      $proj_url = site_url('freelance/applications/create/'.$proj->obj->id);
      $proj_end_date = '';
      $budgetLabel = 'Budget';
    }

    $prizeTotal += $proj->project_total;
    $money = money($proj->project_total, true);

    $buf .=
"
<p><a href=\"$proj_url\">$proj_type_string: $proj->project_name</a> (posted in $breadcrumbStr)</p>
<p>$budgetLabel: $money$perHourLabel</p>
";
    if (!empty($proj_end_date))
    {
      $buf .= "<p>End Date: $proj_end_date</p>";
    }

    $buf .= "<hr />";
  } // foreach ($logEntries)
?>
<h3>HiretheWorld Has New Jobs</h3>
<p>Hello,</p>
<p>
  New jobs have been posted at HiretheWorld!
</p>
<p>Total Prize Amount: <?= money($prizeTotal, true) ?><p>
<hr />
<?= $buf ?>

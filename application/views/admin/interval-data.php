<?
  $selected_dataset = (is_numeric($selected_dataset)) ? $selected_dataset : null;
  $selected_bucketsize = (is_numeric($selected_bucketsize)) ? $selected_bucketsize : null;
  $selected_numbuckets = (is_numeric($selected_numbuckets)) ? $selected_numbuckets : null;

  $dataset_labels = extract_subelements_from_array($intervaldata, 'label');
  $dataset_labels = form_dropdown('dataset', prepare_for_dropdown($dataset_labels), $selected_dataset);

  $dataset_description = '';
  $dataset_table = '';
  $dataset_expr = '';

  $dataset_bucketsize = array();
  $dataset_numbuckets = array();

  if (isset($intervaldata[$selected_dataset]))
  {
    $dataset_description = empty($intervaldata[$selected_dataset]['desc']) ? $intervaldata[$selected_dataset]['label'] :$intervaldata[$selected_dataset]['desc'];
    $dataset_table = $intervaldata[$selected_dataset]['table'];
    $dataset_expr = $intervaldata[$selected_dataset]['expr'];
    $dataset_expr_pos = $intervaldata[$selected_dataset]['expr_pos'];
    $dataset_expr_neg = $intervaldata[$selected_dataset]['expr_neg'];
    $dataset_field_begin = $intervaldata[$selected_dataset]['field_begin'];
    $dataset_field_end = (isset($intervaldata[$selected_dataset]['field_end'])) ? $intervaldata[$selected_dataset]['field_end'] : null;

    $dataset_bucketsize = extract_subelements_from_array($intervaldata[$selected_dataset]['data'], 'label');

    // force-select the first (bucket size, number of buckets) if both
    // are null
    if (empty($selected_bucketsize))
    {
      foreach ($intervaldata[$selected_dataset]['data'] as $key => $value)
      {
        if ((!isset($value['skip'])) || (!$value['skip']))
        {
          $selected_bucketsize = $key;
          break;
        }

      }

    }
    $selected_numbuckets = (empty($selected_numbuckets)) ? key($intervaldata[$selected_dataset]['data'][$selected_bucketsize]['data']) : $selected_numbuckets;
    $selected_color = null;

    // populate dataset values
    if (isset($intervaldata[$selected_dataset]['data'][$selected_bucketsize]['label']))
    {
      $dataset_numbuckets = $intervaldata[$selected_dataset]['data'][$selected_bucketsize]['data'];

      if (isset($intervaldata[$selected_dataset]['data'][$selected_bucketsize]['color']))
      {
        $selected_color = $intervaldata[$selected_dataset]['data'][$selected_bucketsize]['color'];
      }

    }

  }

  $dataset_bucketsize = form_dropdown('bucketsize', prepare_for_dropdown($dataset_bucketsize), $selected_bucketsize);
  $dataset_numbuckets = form_dropdown('numbuckets', prepare_for_dropdown($dataset_numbuckets), $selected_numbuckets);
?>
<div class="container">
  <form method="POST" id="interval-form">
    <div class="span-2">dataset:</div>
    <div class="span-22 last"><?= $dataset_labels ?></div>

    <div class="span-2">bucket size:</div>
    <div class="span-4"><?= $dataset_bucketsize ?></div>

    <div class="span-7">number of buckets: <?= $dataset_numbuckets ?></div>

    <div class="span-10">
      <a class="action right multi-click" id="refresh-graph">Refresh</a>
    </div>

    <hr />

    <div class="span-24 last" id="interval-description"><?= $dataset_description ?></div>
  </form>

  <div id="interval-graphdata">
    <?
      if ((!empty($dataset_table)) && (!empty($selected_bucketsize)) && (!empty($selected_numbuckets)))
      {
        $now = time();
        $interval = interval_create($now, $now - ($selected_bucketsize * $selected_numbuckets), $selected_bucketsize);

        $data = interval_query($interval, $dataset_table, $dataset_expr, $dataset_expr_pos, $dataset_expr_neg, $dataset_field_begin, $dataset_field_end);
        $data = array_values($data);

        echo bargraph($data, array(
          'width' => 950,
          'height' => 400,
          'color' => $selected_color,
          'stats' => bucket_stats($data),
        ));
      }
    ?>
  </div>
</div>
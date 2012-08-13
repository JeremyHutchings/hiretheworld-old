<?
  $selected_dataset = (is_numeric($selected_dataset)) ? $selected_dataset : null;
  $selected_bucketsize = (is_numeric($selected_bucketsize)) ? $selected_bucketsize : null;
  $selected_numbuckets = (is_numeric($selected_numbuckets)) ? $selected_numbuckets : null;
  $selected_mode = (is_numeric($selected_mode)) ? $selected_mode : 0;  // distribution or cumulative?

  $dataset_labels = extract_subelements_from_array($bpdata, 'label');
  $dataset_labels = form_dropdown('dataset', prepare_for_dropdown($dataset_labels), $selected_dataset);

  $dataset_description = '';
  $dataset_table = '';
  $dataset_field = '';

  $dataset_bucketsize = array();
  $dataset_numbuckets = array();
  $dataset_mode = array('distribution', 'cumulative');
  $dataset_offset = false;

  if (isset($bpdata[$selected_dataset]))
  {
    $dataset_description = empty($bpdata[$selected_dataset]['desc']) ? $bpdata[$selected_dataset]['label'] :$bpdata[$selected_dataset]['desc'];
    $dataset_table = $bpdata[$selected_dataset]['table'];
    $dataset_field = $bpdata[$selected_dataset]['field'];
    $dataset_offset = (isset($bpdata[$selected_dataset]['offset'])) ? $bpdata[$selected_dataset]['offset'] : false;

    $dataset_bucketsize = extract_subelements_from_array($bpdata[$selected_dataset]['data'], 'label');

    // force-select the first (bucket size, number of buckets) if both
    // are null
    $selected_bucketsize = (empty($selected_bucketsize)) ? key($bpdata[$selected_dataset]['data']) : $selected_bucketsize;
    $selected_numbuckets = (empty($selected_numbuckets)) ? key($bpdata[$selected_dataset]['data'][$selected_bucketsize]['data']) : $selected_numbuckets;

    if (isset($bpdata[$selected_dataset]['data'][$selected_bucketsize]['label']))
    {
      $dataset_numbuckets = $bpdata[$selected_dataset]['data'][$selected_bucketsize]['data'];
    }

  }

  $dataset_bucketsize = form_dropdown('bucketsize', prepare_for_dropdown($dataset_bucketsize), $selected_bucketsize);
  $dataset_numbuckets = form_dropdown('numbuckets', prepare_for_dropdown($dataset_numbuckets), $selected_numbuckets);
?>
<div class="container">
  <form method="POST" id="bp-form">
    <div class="span-2">dataset:</div>
    <div class="span-22 last"><?= $dataset_labels ?></div>

    <div class="span-2">bucket size:</div>
    <div class="span-4"><?= $dataset_bucketsize ?></div>

    <div class="span-7">number of buckets: <?= $dataset_numbuckets ?></div>
    <div class="span-4">mode: <?= form_dropdown('mode', $dataset_mode, $selected_mode) ?></div>

    <hr />

    <div class="span-24 last" id="bp-description"><?= $dataset_description ?></div>
  </form>

  <div id="bp-graphdata">
    <?
      if ((!empty($dataset_table)) && (!empty($selected_bucketsize)) && (!empty($selected_numbuckets)))
      {
        $data = bucket_linear($dataset_table, $dataset_field, $selected_bucketsize, $selected_numbuckets, false, true, $selected_mode, true, $dataset_offset);
        echo bargraph($data, array(
          'width' => 950,
          'height' => 400,
          'stats' => bucket_stats(bucket_linear($dataset_table, $dataset_field, $selected_bucketsize, $selected_numbuckets, false, true, false, false, $dataset_offset)),
        ));
      }
    ?>
  </div>
</div>
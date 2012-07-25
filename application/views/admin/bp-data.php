<?
  $selected_dataset = (is_numeric($selected_dataset)) ? $selected_dataset : null;
  $selected_bucketsize = (is_numeric($selected_bucketsize)) ? $selected_bucketsize : null;
  $selected_numbuckets = (is_numeric($selected_numbuckets)) ? $selected_numbuckets : null;
  $selected_mode = (is_numeric($selected_mode)) ? $selected_mode : 0;  // distribution or cumulative?

  $dataset_labels = extract_subelements_from_array($bpdata, 0);
  $dataset_labels = form_dropdown('dataset', prepare_for_dropdown($dataset_labels), $selected_dataset);

  $dataset_description = '';
  $dataset_table = '';
  $dataset_field = '';

  $dataset_bucketsize = array();
  $dataset_numbuckets = array();
  $dataset_mode = array('distribution', 'cumulative');

  if (isset($bpdata[$selected_dataset]))
  {
    $dataset_description = empty($bpdata[$selected_dataset][1]) ? $bpdata[$selected_dataset][0] :$bpdata[$selected_dataset][1];
    $dataset_table = $bpdata[$selected_dataset][2];
    $dataset_field = $bpdata[$selected_dataset][3];

    $dataset_bucketsize = extract_subelements_from_array($bpdata[$selected_dataset][4], 0);

    if (isset($bpdata[$selected_dataset][4][$selected_bucketsize][1]))
    {
      $dataset_numbuckets = $bpdata[$selected_dataset][4][$selected_bucketsize][1];
    }

  }

  $dataset_bucketsize = form_dropdown('bucketsize', prepare_for_dropdown($dataset_bucketsize), $selected_bucketsize);
  $dataset_numbuckets = form_dropdown('numbuckets', prepare_for_dropdown($dataset_numbuckets), $selected_numbuckets);
?>
<div class="container">
  <form method="POST">
    <div class="span-2">dataset:</div>
    <div class="span-22 last"><?= $dataset_labels ?></div>

    <div class="span-2">bucket size:</div>
    <div class="span-4"><?= $dataset_bucketsize ?></div>

    <div class="span-7">number of buckets: <?= $dataset_numbuckets ?></div>
    <div class="span-4">mode: <?= form_dropdown('mode', $dataset_mode, $selected_mode) ?></div>

    <div>&nbsp;</div>
    <div>&nbsp;</div>

    <div class="span-2">&nbsp;</div>
    <div class="span-2"><?= form_submit('select', 'select') ?></div>

    <hr />

    <div class="span-24 last"><?= $dataset_description ?></div>
  </form>

  <?
    if (!empty($dataset_table))
    {
      $b = bucket_linear($dataset_table, $dataset_field, $selected_bucketsize, $selected_numbuckets, false, true, $selected_mode);
      echo bargraph($b, array(
        'width' => 950,
        'height' => 400
      ));
    }
  ?>
</div>
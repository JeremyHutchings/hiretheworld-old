<div id="content" class="container">
  <div class="well well-small">
    <? $this->load->view('projects/header-v2') ?>

    <h1>score</h1>
    <p>Percentile scores are calculated across all scored entries.  The pass score is currently set at about 0.76 which is around the 10th percentile.</p>
    <? view_table_response($score, true, array('table-class' => 'percentile-summary table-striped', 'header-class' => 'table-header')) ?>

    <h1>details</h1>
    <p>A test passes if the question in the description can be answered with 'no'.  See google doc "Verification Moderation Scope Document" for more details.</p>
    <? view_table_response($summary, true, array('table-class' => 'test-summary table-striped', 'header-class' => 'table-header')); ?>
  </div>
</div>
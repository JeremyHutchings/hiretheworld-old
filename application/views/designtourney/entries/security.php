<div id="content" class="container">
  <? $this->load->view('projects/header') ?>

  <h1>score</h1>
  <p>Percentile scores are calculated across all scored entries.</p>
  <? view_table_response($score, true) ?>

  <h1>details</h1>
  <p>A test passes if the question in the description can be answered with 'no'.  See google doc "Verification Moderation Scope Document" for more details.</p>
  <? view_table_response($summary, true); ?>
</div>
<div id="add-ons">
  <div id="content">
    <div class="container">
      <div class="span-23 prepend-top append-bottom border frame">
        <?= form_hidden('project_id', $project->id); ?>

        <form id="addons-form" method="post" action="<?= site_url('designtourney/projects/payment/'.$project->id.'/true') ?>">
          <?= form_hidden('feature_selected','') ?>
          <?= form_hidden('previous_prize', $project->combinedPrizeAmounts()) ?>
          <? $this->load->view('designtourney/projects/addons/features.php', $this) ?>

          <? $this->load->view('designtourney/projects/addons/prizes.php', $this) ?>

        </form>

        <? $this->load->view('designtourney/projects/addons/payment.php', $this) ?>

      </div>
    </div>
  </div>
</div>

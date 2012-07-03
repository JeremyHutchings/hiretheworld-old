<div class="span-24 grey-background">
  <div class="span-22 prepend-1 append-1 prepend-top append-bottom last">
    <h3>Payment Received from <a href="<?= site_url('profile/' . $user_name) ?>">
      <? if(!empty($user_fullname)): ?>
        <?= $user_fullname.' ('.$user_name.')' ?>
      <? else: ?>
        <?= $user_name ?>
      <? endif ?>
      </a>
      <? if(!empty($freelancer_name)): ?>
        to 
        <a href="<?= site_url('profile/' . $freelancer_name) ?>">
          <?= $freelancer_fullname?> (<?= $freelancer_name?>)
        </a>
      <? endif ?>
      <? if(!empty($project_title)): ?>
         for project 
        <a href="<?= $project_url ?>">
           <?= $project_title ?>
        </a>
      <? endif ?>
    </h3>
    <p>
      Payment of <?= money($amount); ?> came in:
    </p> 
    <p>
      Method: <?= $method ?>
    </p>
    <p>
      Note: <?= $note ?>
    </p>
    <p>
      Currency: <?= $currency ?>
    </p>
    <p>
      Invoice id: <?= $invoice_id ?>
    </p>
  </div>
</div>

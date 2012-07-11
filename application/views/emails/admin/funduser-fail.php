<div class="span-24 grey-background">
  <div class="span-22 prepend-1 append-1 prepend-top append-bottom last">
    <h3>Payment Failed for 
      <a href="<?= site_url('profile/' . $user_name) ?>">
        <? if(!empty($user_fullname)): ?>
          <?= $user_fullname.' ('.$user_name.')' ?>
        <? else: ?>
          <?= $user_name ?>
        <? endif ?>
      </a>
    </h3>
    <p>
      Payment of <?= money($amount); ?> failed:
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
    <? if(!empty($project_title)): ?>
      <p>
        Design Project: 
        <a href="<?= $project_url ?>">
          <?= $project_title ?>
        </a>
      </p>
    <? endif ?>
    <p>
      Beanstream Message ID: <?= $beanstream_error_id ?>
    </p>
    <p>
      Beanstream Error Messages:
      <? if(is_array($beanstream_error_messages)): ?>
        <? foreach($beanstream_error_messages as $value): ?>
          <p>
            <?= $value ?>
          </p>
        <? endforeach ?>
      <? else: ?>
        <p>
          <?= $beanstream_error_messages ?>
        </p>
      <? endif ?>
      </p>
  </div>
</div>

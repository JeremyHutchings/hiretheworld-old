<?
  $float = isset($float) ? (($float == false) ? '' : $float) : 'right';
  $last = !isset($last) || $last == true ? 'last' : '';
  $message = isset($message) ? $message : 'Talk to us, we can help!';
?>
<div class="<?= $last ?> <?= $float ?> contact-us frame grey align-left clearfix">
  <h3><?= $message ?></h3>
  <a href="mailto:andrew@hiretheworld.com" class="left">
    <img src="<?=site_url('mkt/images/team-pics').'andrew_king_55x55.jpg' ?>" alt="" />
  </a>
  <div class="span-5-5">
    <b>1-888-771-9675</b>
    <p>9am - 5pm PST</p>
    <a href="mailto:andrew@hiretheworld.com">andrew@hiretheworld.com</a>
    <p>anytime</p>
  </div>
</div>
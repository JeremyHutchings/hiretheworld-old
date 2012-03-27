<div class="container">
  <div class="span-24">

    <h1><?=$page_title ?></h1>

    <br/><br/>

    <table id="keywords">
      <? foreach ($keywords as $index => $keyword): ?>
        <? if($index % 2 == 0): ?>
          <tr><td>
        <? else: ?>
          <td>
        <? endif ?>
          <?= $keyword->text ?>
        <? if($index % 2 == 0): ?>
          </td>
        <? else: ?>
          </td></tr>
        <? endif ?>
      <? endforeach ?>
    </table>

    <br/><br/>

    <table id="jobs">
      <? foreach ($jobs as $index => $job): $job = $jobObject->read($job->id)?>
        <tr><td>
          <?= $job->title.': '.$job->budget() ?>
        </td></tr>
      <? endforeach ?>
    </table>

    <br/><br/>

    <div id="freelancers" class="span-24 prepend-top append-bottom">
      <? foreach ($users as $index => $user): $user = $userObject->read($user->id) ?>
        <? $country = $user->address()->country() ?>
        <div class="span-12<?=($index % 2 == 0 ? '' : ' last') ?>" itemscope="" itemtype="http://schema.org/Person">
          <div class="mini-profile frame grey">
            <a href="#" itemprop="url">
              <div class="avatar"><img src="<?= $user->avatar(80) ?>" alt="<?= $user->user_name ?>" class="left" itemprop="image"></div>
              <div class="approved"></div>
              <div class="left">
                <h3 itemprop="name"><?= $user->user_name ?></h3><br/>
                <span itemprop="address" itemscope="" itemtype="http://schema.org/PostalAddress">
                  <img src="<?= site_url('application/images/flags').$country->flag() ?>" alt="<?= $country->name ?>" class="flag">
                  <span itemprop="addressCountry"><?= $country->name ?></span>
                </span>
                <br/>
                <?= starRating(round($user->feedbackScore('provider'),0)) ?>
              </div>
              <p class="about left"><?= substr($user->about, 0, 150).(strlen($user->about) > 150 ? '...' : '') ?></p>
              <hr>
              <h4>Featured Skills</h4>
              </a><a href="#" class="action yellow small">Graphic Design</a>
              <a href="#" class="action yellow small">Adobe Illustrator CS5</a>
              <a href="#" class="action yellow small">Adobe Photoshop CS5</a>
          </div>
        </div>
      <? endforeach ?>
    </div>
  </div>
</div>
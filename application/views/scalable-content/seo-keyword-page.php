<div id="seo-page" class="container">
  <?= form_hidden('expand-img', site_url('application/images/icon/expand.png')) ?>
  <?= form_hidden('collapse-img', site_url('application/images/icon/collapse.png')) ?>
  <div class="span-22">
    <div id="title-box" class="frame border prepend-top append-bottom span-24">
      <div class="span-12">
        <h1><?=(isset($custom_title) ? $custom_title : 'Get '.ucwords($keyword).' Projects Done Online!' )?></h1>
        <p><?=(isset($custom_content) ? $custom_content : 'Get all the assistance you need with your '.$keyword.' projects - outsource it today on HiretheWorld!' ) ?></p>
      </div>
      <div class="span-12 last">
        <div id="project-box" class="span-6">
          <h2>What do you need to get done?</h2>
          <?= form_open(site_url('freelance/jobs/create') ,array('id' => 'job-options')) ?>
          <?= form_dropdown('category_id', $categories) ?>
          <?= form_close() ?>
          <br/>
          <a href="#" class="btn-project action medium wide">Start a Project</a>
        </div>
      </div>
    </div>

    <br/><br/>

    <div id="keywords" class="span-24 prepend-top append-bottom">
      <h2>See Other, Similar &amp; Related Projects:</h2>
      <table>
        <? foreach ($keywords as $index => $word): ?>
          <?= ($index % 3 == 0 ? '<tr>' : '') ?>
            <td>
              <a href="<?= site_url('freelance/jobs/createSEOPage/'.$word->id) ?>"><?= $word->text ?></a>
            </td>
          <?= ($index % 3 == 2 ? '</tr>' : '') ?>
        <? endforeach ?>
      </table>
    </div>

    <br/><br/>

    <div id="projects" class="span-24 prepend-top append-bottom">
      <h2>Recent <?=ucwords($keyword) ?> Projects:</h2>
      <? foreach ($jobs as $index => $job): $job = $jobObject->read($job->id)?>
        <? $subcategory = $job->subcategory() ?>
        <? $category = $subcategory->category() ?>
        <?=($index % 2 == 0 ? '<div class="span-24">' : '') ?>
        <div class="project span-11 <?= ($job->status == Job::$_STATUS['open'] ? 'open' : 'closed' ) ?><?=($index % 2 == 0 ? '' : ' last') ?>">
          <div class="span-11">
            <? if($job->type == Job::$_FIXED_BUDGET_TYPE): ?>
              <img src="http://localhost/application/images/icon-jobs-fixed.png" alt="<?= ($job->status == Job::$_STATUS['open'] ? 'Open' : 'Closed' ) ?> Fixed Freelance Project" title="<?= ($job->status == Job::$_STATUS['open'] ? 'Open' : 'Closed' ) ?> Fixed Freelance Project" class="project-icon">
            <? elseif($job->type == Job::$_HOURLY_TYPE): ?>
              <img src="http://localhost/application/images/icon-jobs-hourly.png" alt="<?= ($job->status == Job::$_STATUS['open'] ? 'Open' : 'Closed' ) ?> Hourly Freelance Project" title="<?= ($job->status == Job::$_STATUS['open'] ? 'Open' : 'Closed' ) ?> Hourly Freelance Project" class="project-icon">
            <? else: ?>
              <img src="http://localhost/application/images/icon-jobs-perunit.png" alt="<?= ($job->status == Job::$_STATUS['open'] ? 'Open' : 'Closed' ) ?> Per Unit Freelance Project" title="<?= ($job->status == Job::$_STATUS['open'] ? 'Open' : 'Closed' ) ?> Per Unit Freelance Project" class="project-icon">
            <? endif ?>
            <a href="<?= site_url('freelance/jobs/view/'.$job->id) ?>" class="large"><?= $job->title ?></a>
            <div class="small">
              <a href="<?= site_url('browse/Freelance-Jobs~(FREELANCE)') ?>">Projects</a> » <a href="<?= site_url('browse/'.url_title($category->name).'~(F'.$category->id.')') ?>"><?= $category->name ?></a> » <a href="<?= site_url('browse/'.url_title($subcategory->name).'~(f'.$subcategory->id.')') ?>"><?= $subcategory->name ?></a>
            </div>
          </div>
          <div class="span-12 prepend-top">
            <div class="span-3 v-divider">
              <div class="small">
                <img src="http://localhost/application/images/browse-icons-prize.png" alt="">Budget
              </div>
              <div class="giant">
                <?= money($job->budget, true) ?>
              </div>
            </div>
            <div class="span-4 v-divider">
              <div class="small">
                <img src="http://localhost/application/images/browse-icons-time.png" alt="">Publish Date
              </div>
              <div class="giant"><?= date('M j, Y', strtotime($job->publish_date)) ?></div>
            </div>
            <div class="span-2">
              <div class="small">
                <img src="http://localhost/application/images/browse-icons-entries.png" alt="">Applicants
              </div>
              <div class="giant"><?= $job->numberOfCandidates('all')?> </div>
            </div>
            <div class="span-2 last">
              <? if($job->status == Job::$_STATUS['open']): ?>
                <a href="<?= site_url('freelance/applications/create').$job->id ?>" class="small action align-right span-1">Apply</a>
              <? endif ?>
            </div>
            <div class="prepend-top span-11 last hidden public-description" style="display: none; ">
              <?= nl2br($job->description) ?>
              <br/><br/>
            </div>
            <img src="http://localhost/application/images/icon/expand.png" class="description-toggler" alt="">
          </div>
        </div>
        <?=($index % 2 != 0 || $index == count($jobs)-1 ? '</div>' : '') ?>
      <? endforeach ?>
    </div>

    <br/><br/>

    <div id="freelancers" class="span-24 prepend-top append-bottom">
      <h2>Top <?=ucwords($keyword) ?> Freelancers</h2>
      <? foreach ($users as $index => $user): $user = $userObject->read($user->id) ?>
        <? $country = $user->address()->country() ?>
        <? $skills = $user->getFeaturedSkills(3) ?>
        <div class="span-12<?=($index % 2 == 0 ? '' : ' last') ?>" itemscope="" itemtype="http://schema.org/Person">
          <div class="mini-profile frame grey">
            <a href="<?= site_url('profile').$user->user_name ?>" itemprop="url">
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
              </a>
              <? if(count($skills) == 0): ?>
                <br/>
              <? endif ?>
              <? foreach ($skills as $skill): ?>
                <a href="#" class="action yellow small"><?= $skill->name ?></a>
              <? endforeach ?>
          </div>
        </div>
      <? endforeach ?>
    </div>
  </div>
</div>
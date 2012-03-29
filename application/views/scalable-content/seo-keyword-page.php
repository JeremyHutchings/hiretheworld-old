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
              <a href="<?= site_url('scalable_content/createSEOPage/keyword/'.$word->id) ?>"><?= $word->text ?></a>
            </td>
          <?= ($index % 3 == 2 ? '</tr>' : '') ?>
        <? endforeach ?>
      </table>
    </div>

    <br/><br/>

    <div id="projects" class="span-24 prepend-top append-bottom">
      <h2>Recent <?=ucwords($keyword) ?> Projects:</h2>
      <? foreach ($jobs as $index => $job): $job = $jobObject->read($job->id)?>
        <div class="span-12<?=($index % 2 == 0 ? '' : ' last') ?>">
          <?=$job->getPosting() ?>
        </div>
      <? endforeach ?>
    </div>

    <br/><br/>

    <div id="freelancers" class="span-24 prepend-top append-bottom">
      <h2>Top <?=ucwords($keyword) ?> Freelancers</h2>
      <? foreach ($users as $index => $user): $user = $userObject->read($user->id) ?>
        <div class="span-12 <?=($index % 2 == 0 ? '' : ' last') ?>">
          <?= $user->getMiniProfile() ?>
        </div>
      <? endforeach ?>
    </div>
  </div>
</div>
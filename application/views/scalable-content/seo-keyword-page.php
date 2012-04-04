<div id="seo-page" class="container">
  <?= form_hidden('expand-img', site_url('application/images/icon/expand.png')) ?>
  <?= form_hidden('collapse-img', site_url('application/images/icon/collapse.png')) ?>
  <div class="span-22">
    <div id="title-box" class="frame border prepend-top append-bottom span-24">
      <div class="span-12">
        <h1><?=$title ?></h1>
        <h2>Use HiretheWorld to hire and manage freelance workers online.</h2>
        <ul class="blue-ok">
          <li>Access top <strong><?=ucwords($keyword) ?></strong> Freelancers within your budget</li>
          <li>Work tools ensure your projects stay on track</li>
          <li>Payments are only released when results are approved</li>
        </ul>
        <p><?=$content ?></p>
      </div>
      <div class="span-12 last">
        <div id="project-box" class="span-6 align-center">
          <h2>What do you need to get done?</h2>
          <?= form_open(site_url('freelance/jobs/create') ,array('id' => 'job-options')) ?>
          <?= form_dropdown('category_id', $categories) ?>
          <?= form_close() ?>
          <br/>
          <a href="#" class="btn-project action medium wide">Start a Project</a><br/>
          (It's Free!)
        </div>
      </div>
    </div>

    <? if($type=='keyword'): ?>
      <br/><br/>
      <? $this->load->view('scalable-content/keyword-list') ?>
    <? endif ?>

    <br/><br/>

    <div id="freelancers" class="span-24 prepend-top append-bottom">
      <h2>Top <?=ucwords($keyword) ?> Freelancers</h2>
      <div class="span-20">
        <? foreach ($users as $index => $user): $user = $userObject->read($user->id) ?>
          <div class="span-10 <?=($index % 2 == 0 ? '' : ' last') ?>">
            <?= $user->getMiniProfile(true) ?>
          </div>
        <? endforeach ?>
      </div>

      <div class="span-4 last">
        <div id="why-use-hiretheworld" class="widget announcement why">
          <h2>Why use HiretheWorld?</h2>
          <h3>100% free to Hire:</h3>
          <div class="free">
            <p>
             Search and hire the perfect <strong><?= $keyword ?></strong> freelancer for free. Only pay for the time actually worked at the price you and your freelancer agree on.
            </p>
          </div>
          <h3>Customer Support:</h3>
          <div class="support">
            <p>
              Our online work experts are committed to making sure you have a great online work experience. <a href="<?= site_url('contact-us') ?>" alt="Contact Us">Contact us</a> anytime.
            </p>
          </div>
          <h3>Payment Security:</h3>
          <div class="secure">
            <p>
              <a target="_blank" href="https://hiretheworld.zendesk.com/entries/20957466-an-introduction-to-escrow" alt="Escrow Payment">Escrow Payments</a> are only released when results are approved.</p>
            </p>
          </div>
        </div>
      </div>

    </div>

    <br/><br/>

    <div id="freelancers" class="span-24 prepend-top append-bottom">
      <h2>Top <?=ucwords($keyword) ?> Freelancers</h2>
      <div class="span-24">
        <? foreach ($users as $index => $user): $user = $userObject->read($user->id) ?>
          <div class="span-12 <?=($index % 2 == 0 ? '' : ' last') ?>">
            <?= $user->getMiniProfile(true) ?>
          </div>
        <? endforeach ?>
      </div>
    </div>

    <br/><br/>

    <div id="freelancers" class="span-24 prepend-top append-bottom">
      <h2>Top <?=ucwords($keyword) ?> Freelancers</h2>
      <div class="span-24">
        <? foreach ($users as $index => $user): $user = $userObject->read($user->id) ?>
          <div class="span-8 <?=($index % 3 == 2 ? ' last' : '') ?>">
            <?= $user->getMiniProfile(true) ?>
          </div>
        <? endforeach ?>
      </div>
    </div>

    <div id="projects" class="span-24 prepend-top append-bottom">
      <h2>Recent <?=ucwords($keyword) ?> Projects:</h2>
      <? foreach ($jobs as $index => $job): $job = $jobObject->read($job->id)?>
        <div class="span-12<?=($index % 2 == 0 ? '' : ' last') ?>">
          <?=$job->getPosting() ?>
        </div>
      <? endforeach ?>
    </div>

    <? if($type=='skill'): ?>
      <br/><br/>
      <? $this->load->view('scalable-content/keyword-list') ?>
    <? endif ?>

  </div>
</div>
<div id="seo-page" class="container">
  <?= form_hidden('expand-img', site_url('application/images/icon/expand.png')) ?>
  <?= form_hidden('collapse-img', site_url('application/images/icon/collapse.png')) ?>
  <? if(!empty($skill_id)): ?>
    <?= form_hidden('skill_id', $skill_id) ?>
  <? endif ?>
  <div class="span-24">
    <div id="title-box" class="frame border prepend-top append-bottom span-24">
      <? if (1): ?>
        <div class="span-24">
          <h1><?= preg_replace('/<br\s*\/?>/', '', $title) ?></h1>
          <a href="<?= site_url('start-a-design-contest') ?>" class="btn-project action large">Start a Contest</a><br/>
        </div>
      <? else: ?>
        <div class="span-13">
          <h1><?= $title ?></h1>
          <h4>Use HiretheWorld to hire and manage freelance designers online.</h4>
          <ul class="blue-ok">
            <li>Access top <?=(isset($freelancer_title) ? '<strong>'.$freelancer_title.'</strong>' : '<strong>'.ucwords($keyword).'</strong> Designers' ) ?> within your budget</li>
            <li>Work tools ensure your projects stay on track</li>
            <li>Payments are only released when results are approved</li>
          </ul>
          <? if(!empty($content)): ?>
            <div class="span-12 info-box frame grey">
              <p><?= substr($content, 0, 250) ?><span class="elip">...</span><span class="more hidden"><?= substr($content, 250) ?><br/><br/></span></p>
              <img src="<?= site_url('application/images/icon').'expand.png'?>" class="more-toggler" alt="" />
            </div>
          <? endif ?>
        </div>
        <div class="span-10 last">
          <div id="why-box" class="span-10">
            <div class="free">
              <h3>100% free to Hire:</h3>
              <p>
               Search and hire the perfect <?=(isset($freelancer_title) ? '<strong>'.$freelancer_title.'</strong>' : '<strong>'.ucwords($keyword).'</strong> designers' ) ?> for free. Only pay for the time actually worked at the price you and your designer agree on.
              </p>
            </div>
            <div class="support">
              <h3>Customer Support:</h3>
              <p>
                Our online work experts are committed to making sure you have a great online work experience. <a href="<?= site_url('contact-us') ?>" alt="Contact Us">Contact us</a> anytime.
              </p>
            </div>
            <div class="secure">
              <h3>Payment Security:</h3>
              <p>
                <a target="_blank" href="http://help.hiretheworld.com/entries/20957466-an-introduction-to-escrow" alt="Escrow Payment">Escrow Payments</a> are only released when results are approved.</p>
              </p>
            </div>
          </div>
          <? if(!empty($skill_id)): ?>
            <a href="<?= site_url('freelance/jobs/new_job/0/'.$skill_id) ?>" class="btn-project action align-right large wide">Start a Project</a><br/>
          <? else: ?>
            <a href="<?= site_url('start-a-design-project') ?>" class="btn-project action align-right large wide">Start a Project</a><br/>
          <? endif ?>
        </div>
      <? endif ?>
    </div>

    <? if($type=='keyword'): ?>
      <? $this->load->view('scalable-content/keyword-list') ?>
    <? endif ?>

    <div id="freelancers" class="span-24 prepend-top append-bottom">
      <div class="span-24">
        <div class="span-17"><h2>Top <?=count($users)?> <?=(isset($freelancer_title) ? '<strong>'.$freelancer_title.'</strong>' : '<strong>'.ucwords($keyword).'</strong> designers' ) ?><? if ($userCount > 9): ?> <span class="total hint">(<?= $userCount ?> total)</span><? endif ?></h2></div>
        <div class="freelancer-search right span-7 last">
          <?= form_input('search', '','class="span-4" id="search" placeholder="I am looking for a..."') ?>
          <a class="action small" id="search-button" href="#">Search</a>
        </div>
      </div>
      <div class="span-24">
        <? foreach ($users as $index => $user): $user = $userObject->read($user->user_id) ?>
          <div class="span-8 <?=($index % 3 == 2 ? ' last' : '') ?>">
            <?= getMiniProfile($user, true, false) ?>
          </div>
        <? endforeach ?>
      </div>
      <div class="span-24 freelancer-btns">
        <? if (1): ?>
          <a class="action silver medium browse" href="<?= site_url('browse/people') ?>">Browse Designers</a>
        <? else: ?>
          <? if(!empty($skill_id)): ?>
            <a class="action silver medium browse span-6" href="<?= site_url('browse/people') ?>">Browse Designers</a><a class="span-6 action medium" href="<?= site_url('freelance/jobs/new_job/0/'.$skill_id) ?>">Start a Project</a>
          <? else: ?>
            <a class="action silver medium browse span-6" href="<?= site_url('browse/people') ?>">Browse Designers</a><a class="span-6 action medium" href="<?= site_url('start-a-design-project') ?>">Start a Project</a>
          <? endif ?>
        <? endif ?>
      </div>
    </div>

    <div class="span-24">
      <? $this->load->view('includes/featured-in') ?>
    </div>

    <div id="projects" class="span-24 prepend-top append-bottom">
      <h2>Recent <?=ucwords($keyword) ?> Projects:</h2>
      <? foreach ($jobs as $index => $job): $job = $jobObject->read($job->id)?>
        <div class="span-12<?=($index % 2 == 0 ? '' : ' last') ?>">
          <?=getPosting($job->systemproject(), ($type == 'niche' ? false : true)) ?>
        </div>
      <? endforeach ?>
    </div>

    <? if($type=='skill'): ?>
      <? $this->load->view('scalable-content/keyword-list') ?>
    <? endif ?>

  </div>
</div>
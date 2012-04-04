<div id="seo-page" class="container">
  <?= form_hidden('expand-img', site_url('application/images/icon/expand.png')) ?>
  <?= form_hidden('collapse-img', site_url('application/images/icon/collapse.png')) ?>
  <div class="span-24">
    <div id="title-box" class="frame border prepend-top append-bottom span-24">
      <div class="span-13">
        <h1><?=$title ?></h1>
        <h4>Use HiretheWorld to hire and manage freelance workers online.</h4>
        <ul class="blue-ok">
          <li>Access top <?=(isset($freelancer_title) ? '<strong>'.$freelancer_title.'</strong>' : '<strong>'.ucwords($keyword).'</strong> Freelancers' ) ?> within your budget</li>
          <li>Work tools ensure your projects stay on track</li>
          <li>Payments are only released when results are approved</li>
        </ul>
        <? if(!empty($content)): ?>
          <div class="span-10 info-box frame grey">
            <p><?= substr($content, 0, 200) ?><span class="elip">...</span><span class="more hidden"><?= substr($content, 200) ?><br/><br/></span></p>
            <img src="<?= site_url('application/images/icon').'expand.png'?>" class="more-toggler" alt="">
          </div>
        <? endif ?>
      </div>
      <div class="span-10 last">
        <div id="why-box" class="span-10">
          <div class="free">
            <h3>100% free to Hire:</h3>
            <p>
             Search and hire the perfect <?=(isset($freelancer_title) ? '<strong>'.$freelancer_title.'</strong>' : '<strong>'.ucwords($keyword).'</strong> Freelancers' ) ?> for free. Only pay for the time actually worked at the price you and your freelancer agree on.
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
              <a target="_blank" href="https://hiretheworld.zendesk.com/entries/20957466-an-introduction-to-escrow" alt="Escrow Payment">Escrow Payments</a> are only released when results are approved.</p>
            </p>
          </div>
        </div>
        <a href="#" class="btn-project action align-right large wide">Start a Project</a><br/>
      </div>
    </div>

    <? if($type=='keyword'): ?>
      <br/><br/>
      <? $this->load->view('scalable-content/keyword-list') ?>
    <? endif ?>

    <br/><br/>

    <div id="freelancers" class="span-24 prepend-top append-bottom">
      <h2>Top <?=(isset($freelancer_title) ? '<strong>'.$freelancer_title.'</strong>' : '<strong>'.ucwords($keyword).'</strong> Freelancers' ) ?></h2>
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
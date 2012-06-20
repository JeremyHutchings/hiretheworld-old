<div id="seo-page" class="container">
  <?= form_hidden('expand-img', site_url('application/images/icon/expand.png')) ?>
  <?= form_hidden('collapse-img', site_url('application/images/icon/collapse.png')) ?>
  <? if(!empty($skill_id)): ?>
    <?= form_hidden('skill_id', $skill_id) ?>
  <? endif ?>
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
        <a href="<?= site_url('freelance/jobs/create') ?>" class="btn-project action align-right large wide">Start a Project</a><br/>
      </div>
    </div>

    <? if($type=='keyword'): ?>
      <? $this->load->view('scalable-content/keyword-list') ?>
    <? endif ?>

    <?
      /*
      * The credibility bar is being used fo MV testing and
      * it only goes on every page except for wordpress.
      * The piece of JS that wraps the bar is used for
      * google to do Multivariant testing
      */
    ?>
    <? if( strtolower($keyword) != 'wordpress' ): ?>
      <!-- google mv testing code -->
      <script>utmx_section("credibility-bar")</script>
        <script type="text/javascript">
          if(typeof _kmq != "undefined") {
            _kmq.push(['record', 'Skillpage-with-bar']);
          }
        </script>
        <div id="credibility-bar">
          <?
            // Path to cloudfront images
            $img_path = 'https://ddx0up2kmekjw.cloudfront.net/images';
            include('mkt/static/includes/widgets/video.php');
            include('mkt/static/includes/widgets/workers-countries-top.php');
            include('mkt/static/includes/widgets/get-started.php');
          ?>
        </div>
      </noscript>
    <? endif ?>
    <div id="freelancers" class="span-24 prepend-top append-bottom">
      <div class="span-24">
        <div class="span-17"><h2>Top 9 <?=(isset($freelancer_title) ? '<strong>'.$freelancer_title.'</strong>' : '<strong>'.ucwords($keyword).'</strong> Freelancers' ) ?> <span class="total hint">(<?= $userCount ?> total)</span></h2></div>
        <div class="freelancer-search right span-7 last hidden">
              <form id="search-form" method="post" action="<?= site_url('browse/people/search/') ?>">
              <?= form_input('search',$filter_parameters['search'],'class="required span-4" placeholder="I am looking for a..."') ?>
              <a class="action small" id="search-button" href="#">Search</a>
              <?= form_close() ?>
          </form>
        </div>
      </div>
      <div class="span-24">
        <? foreach ($users as $index => $user): $user = $userObject->read($user->id) ?>
          <div class="span-8 <?=($index % 3 == 2 ? ' last' : '') ?>">
            <?= getMiniProfile($user, true, false) ?>
          </div>
        <? endforeach ?>
      </div>
      <div class="span-24 freelancer-btns">
        <a class="action silver medium browse span-6" href="<?= site_url('browse/people') ?>">Browse Freelancers</a><a class="span-6 action medium" href="<?= site_url('freelance/jobs/create') ?>">Start a Project</a>
      </div>
    </div>

    <div class="span-24">
      <? $this->load->view('includes/featured-in') ?>
    </div>

    <div id="projects" class="span-24 prepend-top append-bottom">
      <h2>Recent <?=ucwords($keyword) ?> Projects:</h2>
      <? foreach ($jobs as $index => $job): $job = $jobObject->read($job->id)?>
        <div class="span-12<?=($index % 2 == 0 ? '' : ' last') ?>">
          <?=$job->getPosting(($type == 'niche' ? false : true)) ?>
        </div>
      <? endforeach ?>
    </div>

    <? if($type=='skill'): ?>
      <? $this->load->view('scalable-content/keyword-list') ?>
    <? endif ?>

  </div>
</div>
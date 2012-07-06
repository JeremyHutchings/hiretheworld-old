<?
  $owner = $job->owner();
  $hired = $job->assignments();
  $assignment = $this->load->model_temp('assignment', true);
  $category = $job->category();

  // Only show the marketting material if at least one person was hired for this job
  if( count($hired) )
    // Currently, just feature the first hiree.
    $assignment->load($hired[0]);
?>

<? if( $assignment->exists() || true ) : ?>
  <?
    $freelancer = $assignment->provider();
    $mini_profile = array(
      'user' => $freelancer,
      'limit' => 100,
      'showStats' => true
    );

    $subheading = '<a href="'.site_url('/profile/'.$owner->user_name).'" title="'.$owner->displayName().'">'.$owner->displayName(false).'</a> hired <a href="'.site_url('/profile/'.$freelancer->user_name).'" title="'.$freelancer->displayName().'">'.$freelancer->displayName(false).'</a> &amp; got the project done for only '.$job->terms(true, true).'!';
    $subheading_active = '<a href="'.site_url('/profile/'.$owner->user_name).'" title="'.$owner->displayName().'">'.$owner->displayName(false).'</a> hired <a href="'.site_url('/profile/'.$freelancer->user_name).'" title="'.$freelancer->displayName().'">'.$freelancer->displayName(false).'</a> for ' . $job->category()->name . ' on HiretheWorld.';
  ?>

  <div class="span-24 append-bottom prepend-top border mkt-header frame clearfix">

    <? // If the feedback is "good enough" // ?>
    <? if( $assignment->feedbackScore('provider') >= 4 && $assignment->feedbackCommentsProvider() ) : ?>
      <h2 class="align-left"><?=$subheading?></h2>
      <div class="span-12 last mkt-assignment-info">
        <div class="employer-testimonial span-10">
          <div class="testimonial-box span-7 frame grey last">
            <p>
              <?= $assignment->feedbackCommentsProvider() ?>
            </p>
          </div>
          <div class="testimonial-avatar span-2 last">
            <img class="avatar" src="<?= $owner->avatar(60) ?>" alt="" />
          </div>
          <h6 class="right"><?= $owner->displayName() ?></h6>
        </div>

        <div class="mkt-mini-profile span-10">
          <? $this->load->view('/includes/mini-profile/mini-profile-expand', $mini_profile) ?>
        </div>
      </div>

    <? // Job finished but low rating => crediblity stuff ?>
    <? // Checking for > 0 to make sure feedback is provided ?>
    <? elseif ($assignment->feedbackScore('provider') < 4 && $assignment->feedbackScore('provider') > 0 ) : ?>
      <h2 class="align-left"><?=$subheading_active?></h2>
      <div class="span-12 last mkt-assignment-info align-center">
        <br />
        <div class=" prepend-top" id="workers-countries-widget">
          <h3><a href="<?= site_url('browse/people/') ?>">Get instant access to<br />freelancers in <strong class="number"><? include('mkt/static/includes/credibility_numbers/countries.txt') ?></strong> countries</a></h3>
          <br /><br />
          <a href="<?= site_url('browse/people/') ?>"><img src="<?= site_url('mkt/images/home4/htw-users-chart.png') ?>" /></a>
        </div>
        <br /><br />
        <hr />
        <div class="featured">
          <span>As featured in:</span>
          <br />
          <ul>
            <li><a title="Financial Post" href="http://business.financialpost.com/2011/09/26/from-geek-speak-to-global-business/"><img src="<?= site_url('mkt/images/featured/financial-post-bw.png') ?>" class="prepend-top" width="150" /></a></li>
            <li><a title="Business News Network" href="http://watch.bnn.ca/#clip406607"><img src="<?= site_url('mkt/images/featured/business-news-network-bw.png') ?>" class="prepend-top" width="50" /></a></li>
            <li><a title="The Vancouver Sun" href="http://www.vancouversun.com/technology/Video+Hiretheworld/5451455/story.html"><img src="<?= site_url('mkt/images/featured/vancouver-sun-bw.png') ?>" class="prepend-top" width="150" /></a></li>
            <li class="last"><a title="CTV" href="http://youtu.be/cZLNmqiSmg0"><img src="<?= site_url('mkt/images/featured/ctv-bw.png') ?>" class="prepend-top" width="65" /></a></li>
          </ul>
        </div>
      </div>

    <? // Job is on going or finished with no feedback  ?>
    <? else : ?>
      <div class="span-12 last mkt-assignment-info">
        <h2 class="span-12 align-left"><?= $assignment->isActive() ? $subheading_active : $subheading ?></h2>
        <div class="span-11">
          <? $this->load->view('/includes/mini-profile/mini-profile-expand', $mini_profile) ?>
        </div>
      </div>
    <? endif ?>

    <div class="span-11 last mkt-cta align-center">
      <div class="span-11 center" id="video-widget">
        <h3><a href="#" class="play-video" video-id="a6Gx0nBIxzA">Watch this quick video &amp; see how easy <br /> it is to get your projects done online:</a></h3>
        <br />
        <a href="#" class="play-video" video-id="a6Gx0nBIxzA">
          <img width="350" src="<?=site_url('mkt/images/home5/').'hp-video.png' ?>" />
        </a>
      </div>

      <a href="<?= site_url('freelance/jobs/create') ?>" class="btn-project action last large wide">Start a Project Now</a>

      <? $contact_options = array(
        'float' => false,
        'last' => false,
        'message' => 'or, talk to the outsouring experts:'
        // 'message' => 'Get free outsourcing advice!'
        ); ?>

      <? // $this->load->view('/includes/new-contact-us', $contact_options) ?>

      <!--
      <div class="divider span-11">
        <div>or contact us</div>
      </div>

      <div class="contact-us align-left">
        <div class="span-1">
          <img src="<?=HTW?>application/images/contact-bar-phone.png" alt="Phone Us: " />
        </div>
        <div class="span-3 last">
          <p class="first">1-888-771-9675</p><br />
          <p class="second">9am - 5pm PST</p>
        </div>
        <div class="span-1">
          <a href="<?= site_url('contact-us/') ?>"><img src="<?=HTW?>application/images/contact-bar-mail.png" alt=" via email"/></a>
        </div>
          <a href="<?=HTW?>contact-us/"><div class="span-3-5 last">
          <p href="<?= site_url('contact-us/') ?>" class="first">Message us here</p><br />
          <p class="second">anytime</p>
        </div>
        </a>
      </div>
      -->

    </div>
  </div>
<? endif ?>

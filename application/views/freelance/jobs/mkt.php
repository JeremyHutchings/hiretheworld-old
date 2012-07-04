<?
  $owner = $job->owner();
  $hired = $job->assignments('completed');
  $assignment = $this->load->model_temp('assignment', true);
  $category = $job->category();

  if( count($hired) == 1 )
    $assignment->load($hired[0]);
?>

<? if( $assignment->exists() ) : ?>

  <?
    $freelancer = $assignment->provider();
    $mini_profile = array(
      'user' => $freelancer,
      'limit' => 100
    );
  ?>

  <div class="span-24 append-bottom prepend-top border mkt-header frame clearfix">

    <? // If the feedback is "good enough" // ?>
    <? if( $assignment->feedbackScore('provider') > 4 && $assignment->feedbackCommentsProvider() ) : ?>
      <h2 class="align-left">
        <a href="<?= site_url('/profile/' . $owner->user_name) ?>" title="<?= $owner->displayName() ?>"><?= $owner->displayName() ?></a> hired <a href="<?= site_url('/profile/' . $freelancer->user_name) ?>" title="<?= $freelancer->displayName() ?>"><?= $freelancer->displayName() ?></a> &amp; completed a succesful <?= $category->name ?> project together on HiretheWorld.
      </h2>
      <div class="span-12 last mkt-assignment-info">
        <div class="employer-testimonial span-10">
          <div class="testimonial-box span-7 last">
            <p>
              <? //<?= $assignment->feedbackCommentsProvider() ?>
              Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec nec
              augue ligula. Quisque eu diam orci, et facilisis nisi. scelerisque
              sagittis enim nulla et urna. In nisi urna, suscipit a tempor
              ullamcorper, porttitor sit amet turpis
            </p>
          </div>
          <div class="testimonial-avatar span-2 last">
            <!-- <img class="avatar" src="<?= $owner->avatar(60) ?>" alt="<?= $owner->displayName() ?>" /> -->
            <img src="http://lorempixel.com/60/60/" class="avatar" />
          </div>
        </div>

        <div class="mkt-mini-profile span-10">
          <? $this->load->view('/includes/mini-profile/mini-profile-expand', $mini_profile) ?>
        </div>
      </div>
    <? else : ?>
      <div class="span-12 last mkt-assignment-info">
        <h2 class="span-12 align-left">
          <a href="<?= site_url('/profile/' . $owner->user_name) ?>" title="<?= $owner->displayName() ?>"><?= $owner->displayName() ?></a> hired <a href="<?= site_url('/profile/' . $freelancer->user_name) ?>" title="<?= $freelancer->displayName() ?>"><?= $freelancer->displayName() ?></a> &amp; completed a succesful <?= $category->name ?> project together on HiretheWorld.
        </h2>
        <div class="span-11">
          <? $this->load->view('/includes/mini-profile/mini-profile-expand', $mini_profile) ?>
        </div>
      </div>
    <? endif ?>

    <div class="span-11 last mkt-cta align-center">
      <div class="span-11 prepend-top center" id="video-widget">
        <h3><a href="#" class="play-video" video-id="a6Gx0nBIxzA">See How it Works</a></h3>
        <a href="#" class="play-video" video-id="a6Gx0nBIxzA"><img width="350" src="<?=site_url('mkt/images/home5/').'hp-video.png' ?>" /></a>
      </div>
      <a href="<?= site_url('freelance/jobs/create') ?>" class="btn-project action last large wide">Start a Project</a>
    </div>
  </div>
<? endif ?>

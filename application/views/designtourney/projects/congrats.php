<div id="content">
  <div class="container">
    <div class="container span-24 congrats prepend-top">
      <h2 class="title span-24">Congratulations <?= $this->auth_user->first_name ?>!</h2>
      <p class="span-24 desc">
        You just got yourself an awesome new <?= $project->type() ?> Design! If you enjoyed the process
        and you or a friend needs something designed, use this code to take 10% off
        the price of another contest!
      </p>

      <div class="promo span-24">
        <div class="coupon clearfix">
          <div class="code"><?= $promo->code ?></div>
        </div>
        <div class="code-note span-24">
          This code can be used for multiple contests, but it does expire on <strong><?= date('F d Y', strtotime($promo->expiry)) ?></strong>
          so be sure to act fast!
        </div>
        <a href="<?= site_url('designtourney/projects/wrap-up/'.$this->project->id) ?>" class="action cnt-btn">Yes, I've saved my code</a>
      </div>

      <p class="span-24 examples-note">
        Check out some examples of how our other clients have used design contests:
      </p>

      <? $ci = &get_instance() ?>
      <? $project_1 =  $ci->load->model_temp('project', true) ?>
      <? $project_2 =  $ci->load->model_temp('project', true) ?>
      <? $user = $ci->load->model_temp('htw_user', true) ?>

      <? foreach($examples as $example_ower => $projects) : ?>
        <? $project_1->load($projects[0]) ?>
        <? $project_2->load($projects[1]) ?>

        <? $name_1 = !empty($project_1->organization_name) ? $project_1->organization_name : $project_1->name ?>
        <? $name_2 = !empty($project_2->organization_name) ? $project_2->organization_name : $project_2->name ?>

        <? $user->read($example_ower) ?>


        <div class="example-project span-24 frame border">
          <span class="owner-info span-9">
            <?= ucwords($user->displayName(false)) ?> got a great <strong><?= $project_1->type() ?></strong> designed for <?= $name_1 ?>
            <br />
            <br />
            Then he got a cool <strong><?= $project_2->type() ?></strong> designed!.
          </span>


          <div class="project-images">
            <div class="project-image">
              <div class="badge <?= strtolower($project_1->type(true)) ?>">&nbsp;</div>
              <img src="<?= $project_1->winners(1)->entry()->file()->thumb() ?>"/>
            </div>
            <div class="arrow"></div>
            <div class="project-image">
              <div class="badge <?= strtolower($project_2->type(true)) ?>">&nbsp;</div>
              <img src="<?= $project_2->winners(1)->entry()->file()->thumb() ?>"/>
            </div>
          </div>
        </div>
      <? endforeach ?>
    </div>
  </div>
</div>
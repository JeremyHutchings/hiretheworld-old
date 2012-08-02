<div id="content">
  <div class="container">
    <div id="page-title" class="container span-24">
      <h1 itemprop="name"><?= $project->_html->name ?></h1>
    </div>
    <div class="container span-24 congrats">
      <h2 class="title span-24">Congratulations <?= $this->auth_user->displayName(false) ?>!</h2>
      <p>
        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur
        adipiscing mi vel quam pulvinar dapibus. Curabitur egestas suscipit sem,
        quis eleifend libero rutrum vitae. Integer nec metus massa. Maecenas
        mollis quam ullamcorper turpis faucibus et convallis risus volutpat.
        Donec nibh eros, facilisis a eleifend at, elementum vitae quam. Suspendisse
        potenti. Quisque congue urna eget turpis porta lobortis.
      </p>

      <div class="center promo">
        <div class="coupon">
          <h3>10% OFF ANY DESIGN CONTEST</h3>

          <div class="code">
            Your code: <span class="blue-txt"><?= $promo->code ?></span>
          </div>
        </div>
        <div class="code-note">
          * Your promo code is valid until <strong><?= date('M/d/Y', strtotime($promo->expiry)) ?></strong>.
        </div>
      </div>


      <div class="divider">
        <span>Examples</span>
      </div>

      <? $ci = &get_instance() ?>
      <? $project_1 =  $ci->load->model_temp('project', true) ?>
      <? $project_2 =  $ci->load->model_temp('project', true) ?>
      <? $user = $ci->load->model_temp('htw_user', true) ?>

      <? foreach($examples as $example_ower => $projects) : ?>
        <? $project_1->load($projects[0]) ?>
        <? $project_2->load($projects[1]) ?>

        <? $name_1 = !empty($project_1->organization_name) ? $project_1->organization_name : $project_1->name ?>
        <? $name_2 = !empty($project_2->organization_name) ? $project_2->organization_name : $project_2->name ?>

        <? $prefix = ($project_1->project_type_id == $project_2->project_type_id) ? 'another' : 'a' ?>

        <? $user->read($example_ower) ?>

        <span class="owner-info">
          <?= ucwords($user->displayName(false)) ?> ran a successful <strong><?= $project_1->type() ?></strong> Design Contest for <?= $name_1 ?>,
          and later did <?= $prefix ?> <strong><?= $project_2->type() ?></strong> Design Contest for <?= $name_2 ?>.
        </span>


        <div class="project-images">
          <img src="<?= $project_1->winners(1)->entry()->file()->thumb() ?>"/>
          <div class="image-divider"></div>
          <img src="<?= $project_2->winners(1)->entry()->file()->thumb() ?>"/>
        </div>
      <? endforeach ?>


      <a href="<?= site_url('designtourney/projects/wrap-up/'.$this->project->id) ?>" class="action silver cnt-btn">Continue to my files</a>
    </div>
  </div>
</div>
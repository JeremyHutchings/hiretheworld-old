<div id="content">
  <div class="container">
    <div class="row">
      <div class="span12 space-above">
        <div class="well well-small">
          <div class="row">
            <div class="congrats">
              <h2 class="title span-full">Congratulations <?= $this->auth_user->first_name ?>!</h2>
              <p class="span desc">
                You just got yourself an awesome new <?= $project->type() ?> Design! If you enjoyed the process
                and you or a friend needs something designed, use this code to take 10% off
                the price of another contest!
              </p>

              <div class="promo span">
                <div class="coupon clearfix">
                  <div class="code"><?= $promo->code ?></div>
                </div>
                <div class="code-note">
                  This code can be used for multiple contests, but it does expire on <strong><?= date('F d Y', strtotime($promo->expiry)) ?></strong>
                  so be sure to act fast!
                </div>
                <a href="<?= site_url('designtourney/projects/wrap-up/'.$this->project->id) ?>" class="action cnt-btn btn btn-success">Yes, I've saved my code</a>
              </div>

              <p class="span-full examples-note">
                Check out some examples of how our other clients have used design contests:
              </p>

              <? $ci = &get_instance() ?>
              <? $project_model =  $ci->load->model_temp('project', true) ?>
              <? $user = $ci->load->model_temp('htw_user', true) ?>
              <? $this->load->helper('image') ?>

              <? foreach($examples as $example_ower => $projects) : ?>
                <?
                  $user->read($example_ower);
                  $image_class = count($projects) > 2 ? 'small' : '';
                  $project_model->load($projects[0]);
                  $name = !empty($project_model->organization_name) ? $project_model->organization_name : $project_model->name;

                  $images = '';
                  $designs = '';
                  $first_design = '';

                  foreach($projects as $i => $p)
                  {
                    $project_model->load($p);
                    $project_model->start_date = null;
                    $project_model->initializeProject($project_model->project_type_id, $project_model->budget_type_id);

                    $budgetType = $project_model->budgetType('Budget');

                    $min = money(
                      $project_model->minimumPrize(null, true) *
                      $budgetType->prize_multiplier +
                      $budgetType->fee, true );

                    $images .= '
                      <div class="project-image ' . $image_class . '">
                        <div class="badge '. strtolower($project_model->type(true)). '" style="background: url(' . pricing_badge(strtoupper($project_model->type()), 'FROM ' . $min) . ') no-repeat">&nbsp;</div>
                        <img src="' . $project_model->winners(1)->entry()->file()->thumb() . '"/>
                      </div>';

                    if( $i != count($projects) - 1)
                    {
                      $images .= '<div class="arrow"></div>';
                    }

                    if( $i > 0 )
                    {
                      $designs .= (($i > 1) ? ' and a ' : '' ) . '<strong>' . $project_model->type() . '</strong>';
                    }
                    else
                    {
                      $first_design = $project_model->type();
                    }
                  }
                ?>

                <div class="row">
                  <div class="example-project span frame border">
                    <span class="owner-info span3 <?= $image_class ?>">
                      <?= ucwords($user->displayName(false)) ?> got a great <strong><?= $first_design?></strong> designed for <?= $name ?>
                      <br />
                      <br />
                      Then he got a cool <?= $designs ?> designed!.
                    </span>

                    <div class="project-images">
                      <?= $images ?>
                    </div>
                  </div>
                </div>

              <? endforeach ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
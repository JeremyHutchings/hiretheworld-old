<div id="add-ons">
  <div id="content">
    <div class="container">
      <div class="span-23 prepend-top append-bottom border frame">
        <?= form_hidden('project_id', $project->id); ?>

        <form id="addons-form" method="post" action="<?= site_url('designtourney/projects/payment/'.$project->id.'/true') ?>">
          <? // count if any features have been added, only show Added Features
             // section if feature(s) were added, only show Add Features section if
             // more to add  ?>
          <? $addedFeatures = 0; ?>
          <? foreach( $project->features('not-existing') as $feature ): ?>
            <? if ($project->has($feature)): ?>
             <? $addedFeatures++; ?>
            <? endif ?>
          <? endforeach ?>

          <? if ($project->extended): ?>
           <? $addedFeatures++; ?>
          <? endif ?>

          <? if ($addedFeatures < (count( $project->features('not-existing'))) || 1): ?>
            <div class="span-22 prepend-top">
              <h3 class="title features">Add features</h3>
            </div>
            <div class="span-22 category-description">
              Add any of these features to ensure a great contest with maximized results!
            </div>
            <div class="span-23">
              <? foreach( $project->features('existing') as $feature ): ?>
                <? if (!$project->has($feature) ): ?>
                  <?= form_checkbox(array('name'=>'features['.$feature['id'].']', 'id'=>'features['.$feature['id'].']','value'=>$feature['id'],'checked'=>false, 'class' => 'hidden')) ?>
                  <? $add_classes =  $project->has($feature) ? 'added silver' : '' ?>
                  <? $add_label =  $project->has($feature) ? 'ADDED' : 'ADD' ?>
                  <? $add_icon = $project->has($feature) ? 'check' : 'add' ?>
                  <div class="addon-box span-10">
                    <div class="addon-name"><?= $feature['name'] ?></div>
                    <div class="addon-price">Free</div>
                    <div class="addon-description"><?= $feature['description'] ?></div>
                    <a href="#" class="action add-btn multi-click <?= $add_classes ?>">
                      <div class="icon <?= $add_icon ?>"></div>
                      <div class="text"><?= $add_label ?></div>
                    </a>
                  </div>
                <? endif ?>
              <? endforeach ?>

              <? foreach( $project->features('not-existing') as $feature ): ?>
                <? if($feature['can_edit']) : ?>
                  <? $add_classes =  $project->has($feature) || ($project->has('nda') and $feature['code'] == 'see') ? 'added silver disabled' : '' ?>
                  <? $add_label =  $project->has($feature) || ($project->has('nda') and $feature['code'] == 'see') ? 'ADDED' : 'ADD' ?>
                  <? $add_icon = $project->has($feature) || ($project->has('nda') and $feature['code'] == 'see')  ? 'check' : 'add' ?>
                  <div class="addon-box span-10" id="<?= $feature['code'] ?>">
                    <?= form_checkbox(array('name'=>'features['.$feature['id'].']', 'id'=>$feature['code'], 'value'=>$feature['id'], 'checked'=>false, 'class' => 'hidden' )) ?>
                    <div class="addon-name">
                      <? if( $feature['code'] == 'nda' ) : ?>
                        Stealth Mode
                      <? else : ?>
                        <?= $feature['name'] ?>
                      <? endif ?>
                    </div>
                    <div class="addon-price"><?= money($feature['price'],true) ?></div>
                    <div class="addon-description">
                      <?= $feature['description'] ?>
                      <? if( ($feature['code']=='nda') and (!$project->has('nda')) ): ?>
                          Note: Non-Disclosure includes Search Engine Exclusion
                      <? endif ?>
                      <? if( $feature['code'] == 'see' ): ?>
                        <?
                          // If we're looking at SEE, then display a note about
                          // inclusion in stealth mode
                        ?>
                        <br />
                        Search Engine Exclusion is included in Stealth Mode.
                      <? endif ?>

                    </div>
                    <a href="#" class="action add-btn multi-click <?= $add_classes ?>">
                      <div class="icon <?= $add_icon ?>"></div>
                      <div class="text"><?= $add_label ?></div>
                    </a>
                  </div>
                <? endif ?>
              <? endforeach ?>

              <? $add_classes =  $project->extended ? 'added silver disabled' : '' ?>
              <? $add_label =  $project->extended ? 'ADDED' : 'ADD' ?>
              <? $add_icon = $project->extended ? 'check' : 'add' ?>
              <div class="addon-box span-10">
                <?= form_checkbox(array('name'=>'extend','id'=>'extend','value'=>1,'checked'=>false, 'class'=> 'hidden')) ?>
                <div class="addon-name">Extend your contest</div>
                <div class="addon-price"><?= money(project::$_EXTENSION_FEE,true) ?></div>
                <div class="addon-description"><?= 'Extend your contest for ' . project::$_EXTENSION_LENGTH . ' days if you need more time to pick a winner or you want to see more entries come in' ?></div>
                <a href="#" class="action add-btn multi-click <?= $add_classes ?>">
                  <div class="icon <?= $add_icon ?>"></div>
                  <div class="text"><?= $add_label ?></div>
                </a>
              </div>
            </div>
          <? endif ?>

          <div class="span-22 last">

            <div class="span-22 prepnd-top-large">
              <h3 class="title prizes">Add prizes</h3>
            </div>

            <div class="span-22 category-description">
              Add prizes for more &amp; better entries, or to buy extra designs.
            </div>

            <div class="span-10 addon-box no-border">
              <p class="category-description small">
                Larger prizes will attract a higher quality and quantity of
                designers. You can increase the 1st place prize or award additional
                prizes of any size to encourage participation.
              </p>
              <p class="category-description small append-bottom last">
                <?
                  $budgetType = $project->budgetType();
                  $projectType = $project->projectType();
                  $min_prize = round( $budgetType['prize_multiplier'] * $project->minimumPrize() );
                ?>
                <?= form_hidden('min_prize_amount', $min_prize); ?>
                <strong>Ownership:</strong> For your <?= $budgetType['name'].' '.( $projectType->name == 'Web Page' ? $project->getAnswer( $project->question('number_of_pages')->id ).' page ' : '' ).$projectType->name ?> Design Contest, you will automatically obtain ownership of a second design if you offer a secondary prize equal to or greater than <?= money( $min_prize, true ) ?>.
              </p>
            </div>


            <div class="addon-box span-10">
              <div class="span-10"><strong><p class="hint">The prize 1 amount was invoiced when you first started the contest. All additions here will be invoiced separately.</p></strong></div>

              <? foreach( $project->prizes() as $prize ): ?>
                <div class="span-10 append-bottom last prize">
                  <div class="span-2">
                    <?= form_label('Prize '.$prize->prize_rank) ?>
                  </div>
                  <div class="span-4">
                    <?= form_input('prize['.$prize->prize_rank.']',$prize->amount,'class="required prize-box span-3 number" id="prize_' . $prize->prize_rank . '" min="'.$prize->amount.'" max="5000"') ?>
                  </div>
                  <div class="span-3 last hidden">
                    <a href="#" class="remove-prize">remove</a>
                  </div>
                </div>
              <? endforeach ?>

              <div class="span-11 last">
                <a href="#" id="add-prizes" class="action multi-click">Add prize</a>
              </div>
            </div>
          </div>
          <hr class="prepend-top span-22"/>
          <h2>Payment Details</h2>

          <div class="amounts prepend-top">
            <div class="span-10 amount-title">Subtotal</div>
            <div class="span-10 amount" id="subtotal">$0.00</div>

            <div class="span-10 amount-title">Tax</div>
            <div class="span-10 amount" id="tax">$0.00</div>

            <div id="credits-div" class="hidden">
              <div class="span-10 amount-title">Existing Credits</div>
              <div class="span-10 amount" id="credits">- $0.00</div>
            </div>

            <div class="span-10 amount-title"><strong>Total</strong></div>
            <div class="span-10 amount" id="total">$0.00</div>
          </div>

          <div class="span-22 prepnd-top-large ">
            <?= form_hidden('feature_selected','') ?>
            <a href="<?= createProjectURL($project) ?>" class="left action multi-click cancel-btn">Cancel</a>
          </div>

          <?= form_hidden('previous_prize', $project->combinedPrizeAmounts()) ?>
        </form>

        <div id="payment-choice" class="hidden">
          <div class="span-24 prepend-top">
            <a href="<?= site_url('designtourney/projects/pay/'.$project->id.'/credit card/features') ?>" id="pay-with-cc" class="action multi-click">Pay with Credit Card</a>
            <a href="#" id="pay-with-paypal" class="action multi-click">Pay with Paypal</a>
            <div id="paypal-container">
            </div>
          </div>
          <div class="span-24">
            <div class="span-5 prepend-1" title="Pay using Visa or Master">
              <img src="<?= site_url('application/images/visa.png') ?>" alt="Visa" />
              <img src="<?= site_url('application/images/master.png') ?>" alt="Master" />
            </div>
            <div class="span-5 append-13 last" title="Pay using American Express or checkout through PayPal">
              <img src="<?= site_url('application/images/amex.png') ?>" alt="AMEX" />
              <img src="<?= site_url('application/images/paypal.png') ?>" alt="PayPal" />
            </div>
          </div>
        </div>

        <div id="no-payment-container" class="hidden">
          <div class="span-22 prepend-top">
            <form id="publish-form" method="post" action="<?= site_url('designtourney/projects/pay/'.$project->id.'/credit card/features') ?>">
              <?= form_hidden('email',$this->auth_user->email_address) ?>
              <?= form_hidden('orderNumber','Design-Contest-'.time()) ?>
              <?= form_hidden('amount',0) ?>
              <?= form_hidden('addOns','') ?>
            </form>
            <a href="#" class="action" id="publish-contest">Purchase Add-Ons</a>
          </div>
        </div>

        <div id="payment-box" class="span-22 hidden container">
          <form id="payment-form" method="post" action="#">
            <?= $this->load->view('forms/payment_methods.php') ?>
            <div class="span-22 prepend-top last">
              <a href="#" class="action" id="submit-payment">Submit Payment</a>
            </div>
            <?= form_hidden('email',$this->auth_user->email_address) ?>
            <?= form_hidden('orderNumber','Design-Contest-'.time()) ?>
            <?= form_hidden('amount',0) ?>
            <?= form_hidden('addOns','') ?>
          </form>
        </div>

      </div>
    </div>
  </div>
</div>

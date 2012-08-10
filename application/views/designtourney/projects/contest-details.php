<div id="contest-details">
  <?= form_hidden('project_type',$project_type->name) ?>
  <div class="span-24 frame border">
    <div class="span-18 last ribbon-img blue">
      <span class="ribbon-img-left"></span>
      <h1> You are creating <?=_htmltransform($project_type->name)?> Design Contest <?= $project_type->name == 'Web Page' ? "(Uncoded) " : ""; ?></h1>
      <p>Not what you want? <a href="<?= site_url('designtourney/projects/new/?step=1', true) ?>" id="go-back">Go back and choose a different design contest.</a></p>
      <span class="ribbon-img-right"></span>
    </div>
    <div class="boxContent">
      <div class="span-24 prepend-top append-bottom express-pay-or-custom-feature-set">
        <div class="span-9">
          <h5>Express pay with our most popular setting:</h5>
        </div>
        <div class="span-11 last button-container silver">
          <div class="span-5">
            <h5>Standard Contest</h5>
            Total: <span class="subtotal-amount"><?= money( $project->amount( false ) ) ?></span>
          </div>
          <div class="span-5 last">
            <a href="#" class="action confirm right">Start Your Contest</a>
          </div>
        </div>
      </div>

      <div class="span-24 express-pay-or-custom-feature-set">
        <h5><span>OR</span> Choose &amp; customize your settings:</h5>
      </div>

      <div class="span-22 budget-level">
        <table>
          <thead>
            <tr>
              <th class="first">
                Choose your feature set:
                <img class="satisfaction-guarantee-ribbon" src="/application/images/100percent-satisfaction-guarantee-ribbon.png" />
              </th>
              <th>
                <div class="budget-type">Budget</div class="budget-type">
                <div class="budget-level-top">
                  <? $budget = $project->budgetType( 'budget' ); ?>
                  <div class="price"><?= money( $project->minimumPrize() * $budget->prize_multiplier + $budget->fee, true ) ?></div>
                </div>
                <div class="budget-level-bottom">
                </div>
              </th>
              <th class="popular">
                <div class="budget-type">Standard</div class="budget-type">
                <div class="budget-level-top">
                  <? $standard = $project->budgetType( 'standard' ); ?>
                  <div class="price"><?=  money( $project->minimumPrize() * $project->budgetType( 'standard' )->prize_multiplier + $standard->fee, true )  ?></div>
                  <p class="popular">Most Popular</p>
                </div>
                <div class="budget-level-bottom popular">
                </div>
              </th>
              <th>
                <div class="budget-type">Pro</div class="budget-type">
                <div class="budget-level-top">
                  <? $pro = $project->budgetType( 'pro' ); ?>
                  <div class="price"><?=  money( $project->minimumPrize() * $project->budgetType( 'pro' )->prize_multiplier + $pro->fee, true )  ?></div>
                </div>
                <div class="budget-level-bottom">
                </div>
              </th>
            </tr>
          </thead>
          <tfoot>
            <tr>
              <td class="feature"></td>
              <td class="feature-col first"></td>
              <td class="feature-col popular"></td>
              <td class="feature-col last"></td>
            </tr>
          </tfoot>
          <tbody>
            <tr class="trailer">
              <td class="feature"></td>
              <td class="opt feature-col first">
                <a class="continue-budget action wrap standalone" href="#" id="continue-budget">Continue with Budget</a>
              </td>
              <td class="inc feature-col popular">
                <a class="continue-standard action wrap standalone" href="#" id="continue-standard">Continue with <span class="larger">Standard</span></a>
              </td>
              <td class="inc feature-col">
                <a class="continue-pro action wrap standalone" href="#" id="continue-pro">Continue with Pro</a>
              </td>
            </tr>
            <tr>
              <td class="feature"><span>Legal Contract <?= zenhelp('contract', 'Unlike traditional design firms, purchasing a design through us grants you exclusive ownership rights. We take care of all that paperwork for you.') ?></span></td>
              <td class="inc feature-col first"><img src="/application/images/checkmark.png" alt="Included" /></td>
              <td class="inc feature-col popular"><img src="/application/images/checkmark.png" alt="Included" /></td>
              <td class="inc feature-col last"><img src="/application/images/checkmark.png" alt="Included" /></td>
            </tr>
            <tr>
              <td class="feature"><span>Promotion to Top Designers <?= zenhelp('promotion', 'Your contest is featured in a private message we send to contestants.') ?></span></td>
              <td class="opt feature-col first">Optional</td>
              <td class="inc feature-col popular"><img src="/application/images/checkmark.png" alt="Included" /></td>
              <td class="inc feature-col"><img src="/application/images/checkmark.png" alt="Included" /></td>
            </tr>
            <tr>
              <td class="feature"><span>Dedicated Support <?= zenhelp('support', 'A dedicated account manager will monitor your contest for the best result possible.') ?></span></td>
              <td class="opt feature-col first">Basic support</td>
              <td class="inc feature-col popular"><img src="/application/images/checkmark.png" alt="Included" /></td>
              <td class="inc feature-col"><img src="/application/images/checkmark.png" alt="Included" /></td>
            </tr>
            <tr>
              <td class="feature"><span>Flexible Timeline <?= zenhelp('timeline', 'A longer contest will generally yield more designs, but a shorter contest can be useful if you are facing a looming deadline.') ?></span></td>
              <td class="opt feature-col first">Optional</td>
              <td class="inc feature-col popular">Optional</td>
              <td class="inc feature-col"><img src="/application/images/checkmark.png" alt="Included" /></td>
            </tr>
            <tr>
              <td class="feature"><span>Quality of Designers <?= zenhelp('quality', 'All of our designers are incredibly talented but our elite designers are in such demand that they have to prioritize contests with the largest prizes.') ?></span></td>
              <td class="opt feature-col first">Good</td>
              <td class="inc feature-col popular">Great</td>
              <td class="inc feature-col">Best</td>
            </tr>
            <tr>
              <td class="feature"><span>Average Number of Designs <?= zenhelp('designs', 'A bigger prize attracts more designers and more designs.') ?></span></td>
              <td class="opt feature-col first">70+ designs</td>
              <td class="inc feature-col popular">100+ designs</td>
              <td class="inc feature-col">Lots</td>
            </tr>
            <tr>
              <td class="feature"><span>Promotion Priority <?= zenhelp('promotion', 'Our communications to designers prioritize contests with larger prizes.') ?></span></td>
              <td class="opt feature-col first">Third</td>
              <td class="inc feature-col popular">Second</td>
              <td class="inc feature-col">First</td>
            </tr>
            <tr class="trailer">
              <td class="feature"></td>
              <td class="opt feature-col first">
                <a class="continue-budget action wrap standalone" href="#">Continue with Budget</a>
              </td>
              <td class="inc feature-col popular">
                <a class="continue-standard action wrap standalone" href="#">Continue with <span class="larger">Standard</span></a>
              </td>
              <td class="inc feature-col">
                <a class="continue-pro action wrap standalone" href="#">Continue with Pro</a>
              </td>
            </tr>
            <tr class="trailer">
              <td class="feature"></td>
              <td class="opt feature-col first">
                <a class="add-feature" id="features-budget" href="#">Add Additional Features to this Package</a>
              </td>
              <td class="inc feature-col popular">
                <a class="add-feature" id="features-standard" href="#">Add Additional Features to this Package</a>
              </td>
              <td class="inc feature-col">
                <a class="add-feature" id="features-pro" href="#">Add Additional Features to this Package</a>
              </td>
            </tr>
          </tbody>
        </table>

        <div class="span-22 last append-bottom contest-feature-set">
          <div class="span-7"><h5>Choose Your Feature Set:</h5></div>
          <div class="span-5 center">
            <?php
              echo form_radio(array('name'=>'budget_type_id', 'id'=>'budget', 'value'=>$project->budgetType('budget')->id, 'checked'=>$project->budget_type_id == $project->budgetType('budget')->id));
              echo form_hidden('prize_amount',round( $project->minimumPrize() * $project->budgetType( 'budget' )->prize_multiplier ));
              echo form_label('Budget', 'budget');
            ?>
          </div>
          <div class="span-5 center">
            <?php
              echo form_radio(array('name'=>'budget_type_id', 'id'=>'standard', 'value'=>$project->budgetType('standard')->id, 'checked'=>$project->budget_type_id == $project->budgetType('standard')->id));
              echo form_hidden('prize_amount',round( $project->minimumPrize() * $project->budgetType( 'standard' )->prize_multiplier ));
              echo form_label('Standard', 'standard');
            ?>
          </div>
          <div class="span-5 center">
            <?php
              echo form_radio(array('name'=>'budget_type_id', 'id'=>'pro', 'value'=>$project->budgetType('pro')->id, 'checked'=>$project->budget_type_id == $project->budgetType('pro')->id));
              echo form_hidden('prize_amount',round( $project->minimumPrize() * $project->budgetType( 'pro' )->prize_multiplier ));
              echo form_label('Pro', 'pro');
            ?>
          </div>
        </div>
        <hr class="contest-additional-features" />
      </div>

      <div class="span-23 contest-additional-features">

        <? $this->new_contest = true ?>

        <? $this->load->view('designtourney/projects/addons/features.php', $this) ?>

        <? $this->load->view('designtourney/projects/addons/prizes.php', $this) ?>

        <div class="span-5">
          <h3>Total: <span class="subtotal-amount"><?= money( $project->amount( false ) ) ?></span><br /></h3>
        </div>

      </div>
      <div class="span-24 align-left prepend-top append-bottom contest-additional-features">
        <a href="#" class="action multi-click save silver cancel">Save for Later</a>
        <a href="#" id="from-contest-details" class="action confirm last">Continue</a>
      </div>
    </div>
    <div class="contest-additional-features satisfaction-guaranteed-banner append-bottom span-24">
      <img src="<?=site_url("application/images/banner-satisfaction-guarantee.png")?>"/>
    </div>
  </div>
</div>

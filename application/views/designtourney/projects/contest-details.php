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



        <? /*
        <h2>Contest Preferences. You have selected a <span id="contest-budget-type-label"><? $budgetType = $project->budgetType(); echo $budgetType['name'] ?></span> <strong><?=_htmltransform($project_type->name)?> Contest <?= $project_type->name == 'Web Page' ? "(Uncoded)" : ""; ?></strong></h2>
        <p>Customize your settings below or choose a different feature set.</p>

        <h3>Privacy Options</h3>
        <p>Is your company currently in stealth mode? Customize your contest to meet
        the unique needs of your business.</p>

        <div class="span-1">
          <? $nda = $project->feature('nda', true) ?>
          <?= form_checkbox( array( 'name' => 'features['.$nda->id.']', 'id' => $nda->code, 'value' => $nda->id, 'checked' => $project->has('nda') ) ); ?>
        </div>
        <div class="span-22 append-bottom last">
          <?= form_label('Stealth Mode ('.( $project->inBudgetType('nda')? 'Included' : money($nda->price, true) ).')', $nda->code); ?>
          <?= zenhelp('stealth', 'Stealth mode requires every designer to sign a Non Disclosure Agreement prior to accessing your contest. Your contest is also excluded from search engines like Google and Bing.') ?>
        </div>

        <div class="span-1">
          <? $see = $project->feature('see', true) ?>
          <?= form_checkbox( array( 'name' => 'features['.$see->id.']', 'id' => $see->code, 'value' => $see->id, 'checked' => $project->has('see') ) ); ?>
        </div>
        <div class="span-22 last append-bottom">
          <?= form_label('Search Engine Exclusion ('.( $project->inBudgetType('see')? 'Included' : 'Included in Stealth Mode or available separately for ' . money($see->price, true) ).')', $see->code) ?>
          <?= zenhelp('search', 'Want to keep your contest out of Google and Bing searches? This gadget can do that.') ?>
        </div>

        <hr class="space" />
        <p>Want to keep all of your entries between you and the designer?</p>

        <div class="span-1">
          <? $ps = $project->feature('ps', true) ?>
          <?= form_checkbox( array( 'name' => 'features['.$ps->id.']', 'id' => $ps->code, 'value' => $ps->id, 'checked' => $project->has('ps') ) ); ?>
        </div>
        <div class="span-22 append-bottom last">
          <? $ps = $project->feature('ps', true) ?>
          <?= form_label('Blind Contest ('.( $project->inBudgetType('ps')? 'Included' : money($ps->price, true) ).')', $ps->code); ?>
          <?= zenhelp('blind', 'A blind contest prevents contestants from viewing each others\' entries. This ensures that each of your designs are completely unique, but requires you to provide regular feedback so that designers will understand when they\'re on the right track. All entries will be made public at the end of the contest.') ?>
        </div>

        <h3>Promotion Options</h3>
        <hr class="space" />

        <div class="span-1">
          <? $ptd = $project->feature('ptd', true) ?>
          <?= form_checkbox( array( 'name' => 'features['.$ptd->id.']', 'id' => $ptd->code, 'value' => $ptd->id, 'checked' => $project->has('ptd') ) ); ?>
        </div>
        <div class="span-22 append-bottom last">
          <?= form_label('Email notification to our top designers ('.( $project->inBudgetType('ptd')? 'Included' : money($ptd->price, true) ).')', $ptd->code); ?>
          <?= zenhelp('email', 'Generates more awareness of your contest, maximizing the quantity and quality of your entries.') ?>
        </div>
        */ ?>

        <? /*
        <? $tl = $project->feature('tl', true); ?>
        <h3>Contest Timeline <?= zenhelp('timeline', 'In a Standard Contest, the contest length is 7 days. However if you need a faster contest or would like to take more time then you may choose a custom length between 3 to 11 days. (' . ($project->inBudgetType('tl')) ? 'Included' : money($tl->price, true) . ')') ?></h3>
        <br/><br/>
          <div class="span-11 value-slider-container last">
            <div id="length" class="value-slider"></div>
            <div id="length-labels"></div>
          </div>
          <div class="contest-timeline-label">
            Your Contest Length is: <span class="contest-timeline-length"><span id="contest-timeline-length-days">7</span> Days (<span id="contest-timeline-length-value">Included</span>)</span>
          </div>

        <div class="span-11 contest-length"></div>
        <?= form_hidden ('length', $project->length ) ?>
        */ ?>

        <? $this->load->view('designtourney/projects/addons/prizes.php', $this) ?>

        <? /*
        <hr class="space" />
        <h3>Prize Options <?= zenhelp('prize', 'Larger prizes will attract a higher quality and quantity of designers. You can increase the 1st place prize or award additional prizes of any size to encourage participation.') ?></h3>
        <?
          $budgetType = $project->budgetType();
          $min_prize = round( $budgetType['prize_multiplier'] * $project->minimumPrize() );
          $number_of_pages = '';
          if ($project_type->name == 'Web Page')
            $number_of_pages = $project->getAnswer( $project->question('number_of_pages')->id );
        ?>
        <?= form_hidden('page_count', $number_of_pages) ?>
        <p id="prize-note">Ownership: For your <?= $budgetType['name'].' '.( $project_type->name == 'Web Page' ? $number_of_pages.' page ' : '' ).$project_type->name ?> Design Contest, you will automatically obtain ownership of a second design if you offer a secondary prize equal to or greater than <?= money( $min_prize, true ) ?></p>


        <div class="span-11 prizes prepend-1">
          <div id="prizeList">
            <? if( count( $project->prizes() ) == 0 ): ?>
              <?= form_label('1st Place Prize $', 'prize_1', array('class' => 'span-3 clear bold')) . form_input(array('name'=>'prize[1]', 'id'=>'prize_1', 'value'=>'', 'class'=>'number span-2')); ?>
            <? else: ?>
              <? $count = 1; ?>
              <? foreach ($project->prizes() as $prize): ?>
                <?= form_label(ordinal($count) . ' Place Prize $','prize_'. $count, array('class' => 'span-3 clear bold')) . form_input(array('name'=>'prize['.$count.']', 'id'=>'prize_'.$count, 'value'=>$prize->amount, 'class'=>'number span-2')); ?>
                <? $count++; ?>
              <? endforeach ?>
            <? endif ?>
            </div>
          <a id="add-prizes" class="span-4 clear" href="#">Add more prizes</a>
        </div>
        */ ?>
        <div class="span-5">
          <h3>Total: <span class="subtotal-amount"><?= money( $project->amount( false ) ) ?></span><br /></h3>
        </div>
        <!-- <div class="span-10 last" id="guage">
          <img src="<?= site_url('application/images/gauge-low.png') ?>"/>
        </div> -->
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
  <?
    $lc = $project->feature('lc', true);
    $gt = $project->feature('gt', true);
    $tp = $project->feature('tp', true);
  ?>
  <?/*<?= form_hidden( 'features['.$lc->id.']', $lc->id ) ?>
  <?= form_hidden( 'features['.$gt->id.']', $gt->id ) ?>
  <?= form_hidden( 'features['.$tp->id.']', $tp->id ) */?>
</div>

<div id="add-ons">
  <div id="content">
    <div class="container">
      <div class="span-24 prepend-top append-bottom">
        <form id="addons-form" method="post" action="<?= site_url('designtourney/projects/payment/'.$project->id.'/true') ?>">
          <div class="span-12">
            <div class="span-12">
              <h3>Add features</h3>
            </div>
            <div class="span-12">
              Add any of these features to ensure a great contest with maximized results!
            </div>
            <div class="span-12 prepend-top">
              <? foreach( $project->features('existing') as $feature ): ?>
                <? if( !$project->has($feature) ): ?>
                  <div class="span-12">
                    <div class="span-1">
                      <?= form_checkbox(array('name'=>'features['.$feature['id'].']', 'id'=>'features['.$feature['id'].']','value'=>$feature['id'],'checked'=>false)) ?>
                    </div>
                    <div class="span-11 last">
                      <?= form_label($feature['name'].' ( free )', 'features['.$feature['id'].']') ?>
                    </div>
                  </div>
                <? endif ?>
              <? endforeach ?>
              <? foreach( $project->features('not-existing') as $feature ): ?>
                <? if( !$project->has($feature) and !( $project->has('nda') and $feature['code'] == 'see' ) and $feature['can_edit'] ): ?>
                  <div class="span-12">
                    <div class="span-1">
                      <?= form_checkbox(array('name'=>'features['.$feature['id'].']', 'id'=>$feature['code'], 'value'=>$feature['id'], 'checked'=>false )) ?>
                    </div>
                    <div class="span-11 last">
                      <?= form_label($feature['name'].' ( '.money($feature['price'],true).' )', $feature['code']) ?>: <?= $feature['description'] ?>
                    </div>
                  </div>
                <? endif ?>
              <? endforeach ?>
              <? if( !$project->extended ): ?>
                <div class="span-12 append-bottom">
                  <div class="span-1">
                    <?= form_checkbox(array('name'=>'extend','id'=>'extend','value'=>1,'checked'=>false)) ?>
                  </div>
                  <div class="span-11 last">
                    <?= form_label('Extend your contest'.' ( '.money(project::$_EXTENSION_FEE,true).' )','extend') ?> : Extend your contest for <?= project::$_EXTENSION_LENGTH ?> days if you need more time to pick a winner or you want to see more entries come in.
                  </div>
                </div>
              <? endif ?>
            </div>
          </div>
          <div class="span-11 prepend-1 last">
            <div class="span-11 last">
              <h3>Add prizes</h3>
            </div>
            <div class="span-11 append-bottom last">
              Increasing the prize and adding secondary prizes will attract more designers and get you more designs.
            </div>

            <div class="span-11 append-bottom last">
              <?
                $budgetType = $project->budgetType();
                $projectType = $project->projectType();
                $min_prize = round( $budgetType['prize_multiplier'] * $project->minimumPrize() );
              ?>
              <?= form_hidden('min_prize_amount', $min_prize); ?>
              <strong>Ownership:</strong> For your <?= $budgetType['name'].' '.( $projectType->name == 'Web Page' ? $number_of_pages.' page ' : '' ).$projectType->name ?> Design Contest, you will automatically obtain ownership of a second design if you offer a secondary prize equal to or greater than <?= money( $min_prize, true ) ?>.

            </div>
            <? foreach( $project->prizes() as $prize ): ?>
              <div class="span-11 append-bottom last prize">
                <div class="span-2">
                  <?= form_label('Prize '.$prize->prize_rank) ?>
                </div>
                <div class="span-4 last">
                  <?= form_input('prize['.$prize->prize_rank.']',$prize->amount,'class="required span-3 number" id="prize_' . $prize->prize_rank . '" min="'.$prize->amount.'"') ?>
                </div>
                <div class="span-5 last hidden">
                  <a href="#" class="remove-prize">remove</a>
                </div>
              </div>
            <? endforeach ?>
            <div class="span-11 last">
              <a href="#" id="add-prizes">( + ) Add prize</a>
            </div>
            <!--
            <div class="span-11 prepend-top last">
              <? $budgetType = $project->budgetType() ?>
              <b>Note:</b> You will automatically obtain ownership of a second design if you offer a secondary prize equal to or greater than
              <?= money($budgetType['prize_multiplier'] * $project->minimumPrize(), true) ?>.
            </div>
            -->
          </div>
          <div class="span-24 prepend-top append-bottom align-right">
            <?= form_hidden('feature_selected','') ?>
            <a href="#" class="action" id="continue">Continue</a>
          </div>
          <?= form_hidden('previous_prize', $project->combinedPrizeAmounts()) ?>
        </form>
      </div>
    </div>
  </div>
</div>

<div id="add-ons">
  <div id="content">
    <div class="container">
      <div class="span-24 prepend-top append-bottom">

        <form id="addons-form" method="post" action="<?= site_url('designtourney/projects/payment/'.$project->id.'/true') ?>">
     
        <div class="span-12">

          <div class="span-12">

          <!-- count if any features have been added, only show Added Features section if feature(s) were added, only show Add Features section if more to add -->
          <? $addedFeatures = 0; ?>
          <? foreach( $project->features('not-existing') as $feature ): ?>
            <? if (($project->has($feature)) and ($feature['code']!='see') ): ?>
             <? $addedFeatures++; ?>
            <? endif ?>
            <? if( $feature['code']=='see') : ?>
             <? $addedFeatures++; ?>
            <? endif ?>            
          <? endforeach ?>

          <? if ($project->extended): ?>
           <? $addedFeatures++; ?>
          <? endif ?>

          <? if ($addedFeatures < (count( $project->features('not-existing')))): ?>

            <div class="span-12">
              <h3>Add features</h3>
            </div>
            <div class="span-13">
              Add any of these features to ensure a great contest with maximized results!
            </div>
            <div class="span-12">
              <? foreach( $project->features('existing') as $feature ): ?>
                <? if( !$project->has($feature) ): ?>
                  <div class="span-13">
                    <div class="span-1">
                      <?= form_checkbox(array('name'=>'features['.$feature['id'].']', 'id'=>'features['.$feature['id'].']','value'=>$feature['id'],'checked'=>false)) ?>
                    </div>
                    <div class="span-12 last">
                      <?= form_label($feature['name'].' ( free )', 'features['.$feature['id'].']') ?>
                    </div>
                  </div>
                <? endif ?>
              <? endforeach ?>
              <? foreach( $project->features('not-existing') as $feature ): ?>
                <? if( !$project->has($feature) and !( $project->has('nda') and $feature['code'] == 'see' ) and ($feature['can_edit'] || $this->auth_user->isHacked()) ): ?>
                  <div class="span-13">
                    <div class="span-1">
                      <?= form_checkbox(array('name'=>'features['.$feature['id'].']', 'id'=>$feature['code'], 'value'=>$feature['id'], 'checked'=>false )) ?>
                    </div>
                    <div class="span-12 last">
                      <? if( $feature['code'] == 'nda' ): ?>
                        <?= form_label('Stealth Mode ( '.money($feature['price'],true).' )', $feature['code']) ?>
                      <? else: ?>
                      <?= form_label($feature['name'].' ( '.money($feature['price'],true).' )', $feature['code']) ?>
                      <? endif ?>
                      <?= zenhelp(false, $feature['description']) ?>
                      <? if( $feature['code'] == 'see' ): ?>
                        <?
                          // If we're looking at SEE, then display a note about
                          // inclusion in stealth mode
                        ?>
                        <br />
                        Search Engine Exlusion is included in Stealth Mode, or available separately for <?= money($feature['price'],true) ?>
                      <? endif ?>
                    </div>
                  </div>
                <? endif ?>
                <? if( ($feature['code']=='nda') and (!$project->has('nda')) ): ?>
                  <div class="prepend-1">
                  <? echo("Note: Non-Disclosure includes Search Engine Exclusion") ?>
                  </div>
                <? endif ?>
              <? endforeach ?>

              <? if( !$project->extended ): ?>
                <div class="span-13 append-bottom">
                  <div class="span-1">
                    <?= form_checkbox(array('name'=>'extend','id'=>'extend','value'=>1,'checked'=>false)) ?>
                  </div>
                  <div class="span-12 last">
                    <?= form_label('Extend your contest'.' ( '.money(project::$_EXTENSION_FEE,true).' )','extend') ?>
                    <?= zenhelp(false, 'Extend your contest for ' . project::$_EXTENSION_LENGTH . ' days if you need more time to pick a winner or you want to see more entries come in.') ?>
                  </div>
                </div>
              <? endif ?>
            </div>
          <? endif ?>

            <!-- Added Features: lists the already upgraded items when employer revisits the upgrade page -->

            <? if ( $addedFeatures > 0 ): ?>

              <div class="span-12">
                <div class="span-12">
                  <h3>Added features</h3>
                </div>
              <div class="span-12">
                You have already added the following feature upgrades to your contest:
              </div>

                <? foreach( $project->features('not-existing') as $feature ): ?>
                  <? if( ($project->has($feature)) and ($feature['code']!='see') ): ?>
                      <div class="span-12">
                        <div class="span-1">
                          <?= form_checkbox(array('checked'=>true, 'disabled'=>true )) ?>
                        </div>
                        <div class="span-11 last">
                          <?= form_label($feature['name'].' ( '.money($feature['price'],true).' )', $feature['code']) ?>
                          <?= zenhelp(false, $feature['description']) ?>
                        </div>
                      </div>
                  <? endif ?>

                  <? if( ($feature['code']=='nda') and ($project->has('nda')) ): ?>
                    <div class="prepend-1">
                    <? echo("Note: Non-Disclosure includes Search Engine Exclusion") ?>
                    </div>
                  <? endif ?>

                  <? if( $feature['code']=='see') : ?>
                    <div class="span-12">
                      <div class="span-1">
                        <?= form_checkbox(array('name'=>'features['.$feature['id'].']', 'id'=>$feature['code'], 'value'=>$feature['id'], 'checked'=>true,'disabled'=>true )) ?>
                      </div>
                      <div class="span-11 last">
                        <?= form_label($feature['name'].' ( '.money($feature['price'],true).' )', $feature['code']) ?>
                        <?= zenhelp(false, $feature['description']) ?>
                      </div>
                    </div>
                  <? endif ?>

<!--                  <? if( $project->has('nda') and $feature['code'] == 'see'  ): ?>
                    <div class="span-12">
                      <div class="span-1">
                        <?= form_checkbox(array('name'=>'features['.$feature['id'].']', 'id'=>$feature['code'], 'value'=>$feature['id'], 'checked'=>true,'disabled'=>true )) ?>
                      </div>
                      <div class="span-11 last">
                        <?= form_label($feature['name'].' ( '.money($feature['price'],true).' )', $feature['code']) ?>
                        <?= zenhelp(false, $feature['description']) ?>
                      </div>
                    </div>
                  <? endif ?>
-->                <? endforeach ?>

                <? if( $project->extended ): ?>
                  <div class="span-12 append-bottom">
                    <div class="span-1">
                      <?= form_checkbox(array('name'=>'extend','id'=>'extend','value'=>1,'checked'=>true,'disabled'=>true)) ?>
                    </div>
                    <div class="span-11 last">
                      <?= form_label('Extend your contest'.' ( '.money(project::$_EXTENSION_FEE,true).' )','extend') ?>
                      <?= zenhelp(false, 'Extend your contest for ' . project::$_EXTENSION_LENGTH . ' days if you need more time to pick a winner or you want to see more entries come in.') ?>
                    </div>
                  </div>
                <? endif ?>
              </div>
            <? endif ?>
            </div>
           </div>

              <div class="span-11 prepend-1 last">
                <div class="span-11 last">
                  <h3>
                    Add prizes
                    <?= zenhelp(false, 'Larger prizes will attract a higher quality and quantity of designers. You can increase the 1st place prize or award additional prizes of any size to encourage participation.') ?>
                  </h3>
                </div>

            <div class="span-10 append-bottom last">
                  <?
                    $budgetType = $project->budgetType();
                    $projectType = $project->projectType();
                    $min_prize = round( $budgetType['prize_multiplier'] * $project->minimumPrize() );
                  ?>
                  <?= form_hidden('min_prize_amount', $min_prize); ?>
                  <strong>Ownership:</strong> For your <?= $budgetType['name'].' '.( $projectType->name == 'Web Page' ? $project->getAnswer( $project->question('number_of_pages')->id ).' page ' : '' ).$projectType->name ?> Design Contest, you will automatically obtain ownership of a second design if you offer a secondary prize equal to or greater than <?= money( $min_prize, true ) ?>.
                </div>

                <? foreach( $project->prizes() as $prize ): ?>
              <div class="span-10 append-bottom last prize">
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
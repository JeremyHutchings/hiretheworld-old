<? $new_contest = isset($new_contest) ? $new_contest : false ?>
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


  <div class="addon-box span-10 prizes no-height">

    <? if( !$new_contest ) : ?>
      <div class="span-10"><strong><p class="hint">The prize 1 amount was invoiced when you first started the contest. All additions here will be invoiced separately.</p></strong></div>
    <? endif ?>

    <div id="prizeList">

      <? if( count( $project->prizes() ) == 0 ): ?>
        <?= form_label('1st Place Prize $', 'prize_1', array('class' => 'span-3 clear bold')) ?>
        <?= form_input(array('name'=>'prize[1]', 'id'=>'prize_1', 'value'=>'', 'class'=>'number span-2')); ?>
      <? else: ?>
        <? $count = 1; ?>
        <? foreach ($project->prizes() as $prize): ?>
          <? $min = $new_contest ? ($count == 1 ? $min_prize : 0) : $prize->amount ?>
          <div class="prize">
            <?= form_label(ordinal($count) . ' Place Prize','prize_'. $count, array('class' => 'span-3 clear bold')) ?>
            <div class="prize-slider addon-prize value-slider span-5" maxval="5000" minval="<?= $min ?>" value="<?= $count == 1 && empty($prize->amount) ? $min_prize : $prize->amount ?>"></div>
            <div class="prize-value"><?= money($prize->amount, true) ?></div>
            <?= form_hidden('prize['.$count.']', $prize->amount); ?>
          </div>
          <? $count++ ?>
          <? /*
          <div class="prize">
            <?= form_label(ordinal($count) . ' Place Prize $','prize_'. $count, array('class' => 'span-3 clear bold')) ?>
            <?= form_hidden(array('name'=>'prize['.$count.']', 'id'=>'prize_'.$count, 'value'=>$prize->amount, 'class'=>'number span-2')); ?>
            <? $count++; ?>
            <div class="span-3 last hidden">
              <a href="#" class="remove-prize">remove</a>
            </div>
          </div>
           */ ?>
        <? endforeach ?>
      <? endif ?>
    </div>

    <? foreach( $project->prizes() as $prize ): ?>
      <? /*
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
      */ ?>
    <? endforeach ?>

    <div class="span-11 last">
      <a href="#" id="add-prizes" class="action multi-click">Add prize</a>
    </div>
  </div>
</div>
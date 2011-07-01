    <div class=" prepend-1 span-21 last prepend-top" id="features-prices">
      <div class="span-21 last">
        <div class="span-8">
          &nbsp;
        </div>
        <? foreach( project::$_BUDGET_TYPES as $budgetType): ?>
          <div class="<?=( $budgetType['name'] == 'Pro')? 'span-5':'span-4'?> last text-center">
            <h4><?= $budgetType['name'] ?></h4>
          </div>
        <? endforeach ?>
      </div>
      <hr />
      <div class="span-21 last">
        <div class="span-8 feature">
          <strong>Listing Fee</strong>
        </div>
        <? foreach( project::$_BUDGET_TYPES as $budgetType): ?>
          <div class="<?=( $budgetType['name'] == 'Pro')? 'span-5':'span-4'?> last text-center <?= $budgetType['name'] ?>">
            <strong><?= money($budgetType['fee'],true) ?></strong>
          </div>
        <? endforeach ?>
        <hr />
      </div>
      <div class="span-21 last">
        <? foreach( project::$_FEATURES as $feature ): ?>
          <div class="span-8 feature">
            <strong><?= $feature['name'] ?></strong> ( <a href="#" class="help" title="<?= $feature['description'] ?>">?</a> )
          </div>
          <? foreach( project::$_BUDGET_TYPES as $budgetType ): ?>
            <div class="<?=( $budgetType['name'] == 'Pro')? 'span-5':'span-4'?> last text-center <?= $budgetType['name'] ?>">
              <? if( in_array($feature['id'],$budgetType['features']) ): ?>
                <img src="<?= HTW.'system/application/images/check.png' ?>" alt="checked" />
              <? else: ?>
                <em>optional</em>
              <? endif ?>
            </div>
          <? endforeach ?>
          <hr />
        <? endforeach ?>
      </div>
      <div class="span-21 last">
        <div class="span-8 feature">
          <strong>Minimum Award</strong>
        </div>
        <? foreach( project::$_BUDGET_TYPES as $budgetType ): ?>
          <div class="<?=( $budgetType['name'] == 'Pro')? 'span-5':'span-4'?> last text-center min-award multiplier-<?= $budgetType['prize_multiplier'] ?> <?= $budgetType['name'] ?>"></div>
        <? endforeach ?>
        <hr />
      </div>
      <div class="span-21 last">
        <div class="span-8 feature">
          <strong>Contest Length</strong>
        </div>
        <? foreach( project::$_BUDGET_TYPES as $budgetType ): ?>
          <div class="<?=( $budgetType['name'] == 'Pro')? 'span-5':'span-4'?> last text-center <?= $budgetType['name'] ?>">
            <?= $budgetType['min_length'] ?> - <?= $budgetType['max_length'] ?> days
          </div>
        <? endforeach ?>
        <hr />
      </div>
      <div class="span-21 last prepend-top">
        <div class="span-8">
          &nbsp;
        </div>
        <? foreach( project::$_BUDGET_TYPES as $budgetType ): ?>
          <div class="<?=( $budgetType['name'] == 'Pro')? 'span-5':'span-4'?> link-<?= $budgetType['name'] ?> last text-center">
            <a href="" class="multiplier-<?= $budgetType['prize_multiplier'] ?>">Continue as <strong><?= $budgetType['name'] ?></strong></a>
          </div>
        <? endforeach ?>
      </div>

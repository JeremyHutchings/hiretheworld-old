<div id="seo-page" class="container">
  <div class="span-24">
    <h1>Get your<?=(empty($geographic) ? '' : ' '.ucwords(strtolower($geographic))).(empty($niche) ? '' : ' '.ucwords(strtolower($niche))).(empty($type) ? '' : ' '.ucwords(strtolower($type))) ?> design!</h1>
    <div id="main-contests" class="span-24 prepend-top append-bottom">
      <? foreach ($main_contests as $index => $contest): $contestObject->read($contest)?>
        <? $winners = $contestObject->getUniqueEntries() ?>
        <div class="span-24) ?>">
          <div class="span-24">
            <?=getPosting($contestObject->systemproject(), false) ?>
          </div>
          <div class="span-24">
            <? foreach ($winners as $winner): ?> 
              <? if(!empty($winners)): ?>
                <? $entryObject->read($winner->id) ?>
                <img src="<?= $entryObject->file()->thumb() ?>" width="100" height="100"/>
              <? endif ?> 
            <? endforeach ?>
          </div>
        </div>
      <? endforeach ?>
    </div>

    <div id="contests" class="span-24 prepend-top append-bottom">
      <h2>More Examples</h2>
      <? foreach ($contests as $index => $contest): $contestObject->read($contest)?>
        <? $winners = $contestObject->getUniqueEntries() ?>
        <div class="span-12<?=($index % 2 == 0 ? '' : ' last') ?>">
          <div class="span-12">
            <?=getPosting($contestObject->systemproject(), false) ?>
          </div>
          <div class="span-12">
            <? foreach ($winners as $winner): ?> 
              <? if(!empty($winners)): ?>
                <? $entryObject->read($winner->id) ?>
                <img src="<?= $entryObject->file()->thumb() ?>" width="100" height="100"/>
              <? endif ?> 
            <? endforeach ?>
          </div>
        </div>
      <? endforeach ?>
    </div>
  </div>
</div>
<? foreach($contests as $c): ?>
  <? $this->project->read($c) ?>
  <div class="prepend-half contest_winner contest_<?=$c?>">
    <img width=200 height=200 src="<?= $this->project->winners(1)->entry()->file()->thumb() ?>"/>
    <input type="checkbox" value=<?=$c?> class="contest_selection_checkbox"/>
  </div>
<? endforeach ?>

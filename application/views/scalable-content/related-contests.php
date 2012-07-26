<div id="related-contest-page" class="container">
  <h1>Related Design Contests</h1>
  <div class="span-24">
    <? foreach ($ids as $url => $id): ?>
      <? $this->project->read($id) ?>
      <div class="span-24 prepend-top"> <?=getContestPosting($this->project, 'small', $url)?></div>
    <? endforeach ?>
  </div>
</div>
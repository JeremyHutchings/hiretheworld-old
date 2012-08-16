<div id="related-contest-page" class="container">
  <h1>Related Design Contests</h1>
  <div class="span-24">
    <div class="pagination right"><?= $this->pagination->create_links(); ?></div>
    <? foreach ($ids as $url => $id): ?>
      <? $this->project->read($id) ?>
      <div class="span-24 prepend-top"> <?=getContestPosting($this->project, 'small', site_url('design-contests/'.$url))?></div>
    <? endforeach ?>
    <div class="pagination right"><?= $this->pagination->create_links(); ?></div>
  </div>
</div>
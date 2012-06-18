<div id="browse">
  <div id="content" class="container prepend-top">
    <div class="span-6">
      <? if(!$ajax): ?>
        <? $this->load->view('projects/browse/browse-filter') ?>
      <? endif ?>
    </div>
    <h1>Browse Projects</h1>
    <div class="span-18 last" id="user-list">
      <? if($this->pagination->total_rows > 0): ?>
        <div><?=$userCount ?> <?=($userCount == 1 ? 'person' : 'people')?> found
        <span class="pagination right"><?= $this->pagination->create_links(); ?></span></div>
        <?= form_hidden('page_number',$page_number) ?>
        <?= form_hidden('filter_name',$filter_name) ?>
        <? foreach ($users as $user): $user = $userObject->read($user->user_id) ?>
         
        <? endforeach ?>
        <div class="pagination right"><?= $this->pagination->create_links(); ?></div>
      <? else: ?>
        <div>No matches found</div>
      <? endif ?>
    </div>
  </div>
</div>
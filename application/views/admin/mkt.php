<? if(count($niches_for_landing_page) > 0): ?>
<div id="niches_for_landing_page" class="prepend-top append-bottom">
  <?= form_label('Niches with 6 or more samples but no landing page: ', 'niches_for_landing_page') ?>
  <?= form_dropdown('niches_for_landing_page', prepare_for_dropdown($niches_for_landing_page)) ?>
</div>
<? endif ?>
<div id="tabbar" class="span-18 prepend-top">
  <ul id='tabs' class="buttons dark-grey">
    <li class="first <?= (isset($projects) && !isset($downloads)) ? ' current' : '' ?>"><a href="<?= site_url('admin/mkt/contest/'.$selected.'/1/'.$nicheFilter) ?>">Contests</a></li>
    <li class="<?= isset($jobs) ? ' current' : '' ?>"><a href="<?= site_url('admin/mkt/job/'.$selected.'/1/'.$nicheFilter) ?>">Jobs</a></li>
    <li class="<?= isset($users) ? 'current' : '' ?>"><a href="<?= site_url('admin/mkt/users/'.$selected.'/1/'.$nicheFilter) ?>">Users</a></li>
    <li class="last <?= isset($downloads) ? 'current' : '' ?>"><a href="<?= site_url('admin/mkt/downloads/'.$selected.'/1/'.$nicheFilter) ?>">Downloads</a></li>
  </ul>
</div>

<div class="niche-box">
  <a href="#" id="niche-button" class="action small right multi-click">Add Niche</a>
  <hr class="space"/>
  <div class="niche-error"> </div>
  <div class="niche-input hidden">
    <?= form_open('admin/addNiche') ?>
    <?= form_label('Niche Name:', 'name') ?><br/>
    <?= form_input(array('name' => 'name', 'id' => 'name')) ?>
    <?= form_label('Niche URL:', 'niche_url') ?><br/>
    <?= form_input(array('name' => 'niche_url', 'id' => 'niche_url')) ?>
    <?= form_label('Niche Category:', 'niche_category') ?>
    <?= form_dropdown('niche_category', $nicheCategories) ?>
    <?= form_label('Niche Type:', 'niche_type') ?>
    <?= form_dropdown('niche_type', $nicheTypes) ?>
    <?= form_hidden('url', $url) ?>
    <?= form_submit(array('name' => 'Add','value' => 'Add', 'id' => 'niche_add')) ?>
    <?= form_close() ?>
  </div>
</div>
<?
  $section = 'contest';
  if(isset($jobs))
    $section = 'job';
  if(isset($users))
    $section = 'users';
  if(isset($downloads))
    $section = 'downloads';
?>

<div class="span-18">
  <br />
  <?= form_open('') ?>
  <?= form_label('Show Items Waiting For Selection For Marketing', 'not_selected') ?>
  <?= form_radio(array('name' => 'not_selected', 'id' => 'selected', 'checked' => ($selected == 'waiting'))); ?>
  <?= form_hidden('url_not_selected', site_url('admin/mkt/'.$section.'/waiting/1')); ?>
  <br />
  <?= form_label('Show Items Selected For Marketing', 'selected') ?>
  <?= form_radio(array('name' => 'selected', 'id' => 'selected', 'checked' => ($selected == 'selected'))); ?>
  <?= form_hidden('url_selected', site_url('admin/mkt/'.$section.'/selected/1')); ?>
  <br />
  <?= form_label('Show Items Rejected For Marketing', 'rejected') ?>
  <?= form_radio(array('name' => 'rejected', 'id' => 'selected', 'checked' => ($selected == 'rejected'))); ?>
  <?= form_hidden('url_rejected', site_url('admin/mkt/'.$section.'/rejected/1')); ?>
  <? if($section == 'contest'): ?>
    <br />
    <?= form_label('Show Items On The First Page Of The Gallery', 'first') ?>
    <?= form_radio(array('name' => 'first', 'id' => 'selected', 'checked' => ($selected == 'first'))); ?>
    <?= form_hidden('url_rejected', site_url('admin/mkt/'.$section.'/first/1')); ?>
    <? if($first_page > 10): ?>
      <div class="span-18">
        <h4 class="error">You have selected more than 10 items selected for the first page, please remove <?=$first_page-10 ?></h4>
      </div>
    <? endif ?>
  <? endif ?>
  <?= form_close() ?>
</div>
<? if($selected=='selected'): ?>
  <br/>
  <div class="span-18">
    <?= form_open($url) ?>
    <?= form_label('Filter by niche:', 'nicheFilter') ?>
    <?= form_dropdown('nicheFilter',$niches, (isset($nicheFilter) ? $nicheFilter : array('0'))) ?>
    <?= form_submit('nicheFilterSubmit', 'Filter') ?>
    <?= form_close() ?>
  </div>
<? endif ?>

<?
  if(isset($projects) && !isset($downloads))
    $this->load->view('admin/mkt-contest');
  elseif(isset($jobs))
    $this->load->view('admin/mkt-jobs');
  elseif(isset($users))
    $this->load->view('admin/mkt-users');
  elseif(isset($downloads))
    $this->load->view('admin/mkt-downloads');
?>

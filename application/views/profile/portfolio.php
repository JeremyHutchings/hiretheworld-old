<? if ($owns): ?>
  <div class="portfolio-action-btns">
    <a href="#new-set-modal" class="btn btn-large btn-primary" data-toggle="modal"><i class="icon-plus"></i> Create a Set</a>
  </div>
  <div id="new-set-modal" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
      <h3 id="myModalLabel">What would you like to call this set?</h3>
    </div>
    <div class="modal-body">
      <form id="new-set-form" method="post" action="/portfolios/newSet">
        <?= form_input('title','', 'class="input-xlarge" maxlength="255"') ?>
      </form>
    </div>
    <div class="modal-footer">
      <button class="btn" data-dismiss="modal" aria-hidden="true">Cancel</button>
      <button class="btn btn-primary" type="submit" id="new-set-submit">Create a Set</button>
    </div>
  </div>
<? endif ?>

<div id="tag-cloud">
  <a class="tag<?= (isset($filter_by_tag_id))?'':' current' ?>" href="<?= site_url('/profile/'.$user->user_name) ?>" title="Show All">All</a>
  <?
    foreach ($portfolio_tags as $tag)
    {
      $count = (isset($tag->tag_count) && $tag->tag_count > 1) ? $count = ' <span class="tag-count">'.$tag->tag_count.'</span>' : '';
      $url = site_url('profile/'.$user->user_name).'tag/'.$tag->tag_name.'/'.$tag->tag_type;

      if (isset($filter_by_tag_id) && $tag->tag_id == $filter_by_tag_id) {
        $current = ' current';
        $all_tag_link = '<a rel="tag" href="/tags/grid/'.$tag->tag_url.'" title="See all designs, from everyone, tagged with '.$tag->tag_name.'">All designs tagged '.$tag->tag_name.'</a> ';
      } else {
        $current = '';
      }
      echo '<a class="tag'.$current.'" href="'.$url.'" title="Filter by '.$tag->tag_name.'">'.$tag->tag_name.$count.'</a> ';
    }

    if (isset($filter_by_tag_id) && isset($all_tag_link))
    {
      echo $all_tag_link;
    }
  ?>
</div>

<div id="boxes-container" class="clearfix">
  <? foreach($portfolio as $set): ?>
    <? $thing['set'] = $set; ?>
    <? $this->load->view('portfolio/set-meat', $thing) ?>
  <? endforeach ?>
  <? if (count($portfolio) == 0): ?>
    <div id="empty-portfolio">
      <p class="text-center">You don't have any portfolio sets yet. <a href="<?= site_url("browse/projects/OPEN/") ?>">Enter some contests</a> and have them automatically generated when the contest completes, or create your own sets!</p>
    </div>
  <? endif ?>
</div>

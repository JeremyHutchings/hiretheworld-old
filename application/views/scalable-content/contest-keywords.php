<?
  /* get the names for the niches and types for the tag cloud links */
  $keyword_list = array();
  foreach ($keywords as $word) {
    $niche = $type = null;
    if(!empty($word->niche_id))
      $niche = $this->db->select('niche_name')->where('id', $word->niche_id)->get('mkt_metadata_niches')->row()->niche_name;
    if(!empty($word->contest_type_id))
      $type = $this->db->select('name')->where('id', $word->contest_type_id)->get('dt_project_types')->row()->name;
    $keyword_list[$word->url_fragment] = (empty($word->geographic) ? '' : ' '.ucwords($word->geographic)).(empty($niche) ? '' : ' '.ucwords($niche)).(empty($type) ? '' : ' '.ucwords($type));
  }
?>

<ul class="tagcloud">
  <? foreach ($keyword_list as $url => $text): ?>
    <li><a class="taglink" href="<?=site_url('design-contests/'.$url) ?>">
          <?=$text ?> Design
        </a></li>
  <? endforeach ?>
  <? if(!empty($more_keywords)): ?>
    <li><a class="taglink" href="<?=$more_keywords ?>">
          more...
        </a></li>
<? endif ?>
</ul>
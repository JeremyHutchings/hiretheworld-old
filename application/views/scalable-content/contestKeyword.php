<div id="seo-page" class="container">
  <div class="span-24">
    <hr class="space"/>
    <? foreach ($urls as $url): ?>
    <? 
    if(!empty($url->niche_id))
      $niche = $this->db->select('niche_name')->where('id', $url->niche_id)->get('mkt_metadata_niches')->row()->niche_name;
    else
      $niche = null;
    if(!empty($url->contest_type_id))
      $type = $this->db->select('name')->where('id', $url->contest_type_id)->get('dt_project_types')->row()->name;
    else
      $type = null;
    ?>
      <a href="<?=site_url('scalable_content/contestPage/'.$url->url_fragment)?>" class="action large">
        <?=(empty($url->geographic) ? '' : ' '.ucwords(strtolower($url->geographic))).(empty($niche) ? '' : ' '.ucwords(strtolower($niche))).(empty($type) ? '' : ' '.ucwords(strtolower($type))) ?> Design
      </a>
      <hr class="space"/>
    <? endforeach ?>
  </div>
</div>
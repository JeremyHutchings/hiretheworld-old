<? $ci = &get_instance();
   if(!empty($page_data['page_config']["contest_ids"]))
   {
     $ci->load->helper('project_posting');
     $contestObject = $ci->load->model_temp('project', true);
     foreach (explode(",", $page_data['page_config']["contest_ids"]) as $id) 
     {
       $contestObject->read(intval($id));
       $contests[] = $contestObject->id;
     } 
   }
   $niche = '';
   $project_type = '';
   $keyword_data['keywords'] = array();
   if(is_numeric($page_data['page_config']["project_type_id"]))
   {
     $type_data = $ci->db->where('id', $page_data['page_config']["project_type_id"])->get('dt_project_types')->row();
     if(!empty($type_data))
       $project_type = $type_data->name;
   }

   if(is_numeric($page_data['page_config']["niche"]))
   {
    $niche_data = $ci->db->where('id', $page_data['page_config']["niche"])->get('mkt_metadata_niches')->row();

    if(!empty($niche_data))
    {
      $niche = $niche_data->niche_name;
      if(!empty($page_data['page_config']["geographic"]) && is_numeric($page_data['page_config']["project_type_id"]))
        $weighting = 'IF(niche_id = '.$page_data['page_config']["niche"].', IF(geographic = "'.$page_data['page_config']["geographic"].'", 3, 2), IF(contest_type_id = "'.$page_data['page_config']["project_type_id"].'", 1, 0)) as weighting';
      elseif(!empty($page_data['page_config']["geographic"]))
        $weighting = 'IF(niche_id = '.$page_data['page_config']["niche"].', IF(geographic = "'.$page_data['page_config']["geographic"].'", 2, 1), 0) as weighting';
      elseif(is_numeric($page_data['page_config']["project_type_id"]))
        $weighting = 'IF(niche_id = '.$page_data['page_config']["niche"].', IF(contest_type_id = "'.$page_data['page_config']["project_type_id"].'", 2, 1), 0) as weighting';
      else
        $weighting = 'IF(niche_id = '.$page_data['page_config']["niche"].', 1, 0) as weighting';
      $keyword_data['keywords'] = $ci->db->select('seo_contest.*, '.$weighting, false)->order_by('weighting DESC, c2 DESC')->limit(20)->get('seo_contest')->result();
    }
   }
   elseif(!empty($page_data['page_config']["geographic"]))
   {
      if(is_numeric($page_data['page_config']["project_type_id"]))
        $weighting = 'IF(geographic = "'.$page_data['page_config']["geographic"].'", IF(contest_type_id = "'.$page_data['page_config']["project_type_id"].'", 2, 1), 0) as weighting';
      else
        $weighting = 'IF(geographic = "'.$page_data['page_config']["geographic"].'", 1, 0) as weighting';

      $keyword_data['keywords'] = $ci->db->select('seo_contest.*, '.$weighting, false)->order_by('weighting DESC, c2 DESC')->limit(20)->get('seo_contest')->result();
   }
   elseif(!empty($project_type))
   {
      $weighting = 'IF(contest_type_id = '.$page_data['page_config']["project_type_id"].', 1, 0) as weighting';
      $keyword_data['keywords'] = $ci->db->select('seo_contest.*, '.$weighting, false)->order_by('weighting DESC, c2 DESC')->limit(20)->get('seo_contest')->result();
   }
   
?>
<? $call_to_action = site_url("/designtourney/projects/new/").(!is_numeric($page_data['page_config']["project_type_id"]) ? '' : '?pti='.$page_data['page_config']["project_type_id"].'&amp;step=2') ?>
<div id="content" class="how-it-works contests">
      <div id="contest-page" class="container">
        <h1><?=page_text($page_data['page_text'], "header_1", $mode) ?></h1>
        <p class="page-description"><em><?=page_text($page_data['page_text'], "header_2", $mode) ?></em></p>

        <div class="span-13 last prepend-top left">
          <img src="<?=(empty($page_data['page_config']['main_image']) ? '' : $page_data['page_config']['main_image']) ?>" alt="<?=(empty($page_data['page_config']['main_image_alt']) ? '' : $page_data['page_config']['main_image_alt']) ?>" width="478px" height="410px">
        </div>

        <div class="span-10 append-1">
          <p class="small prepend-top"><?=page_text($page_data['page_text'], "content_block_1", $mode, "textarea") ?></p>
          <p class="small"><?=page_text($page_data['page_text'], "content_block_2", $mode, "textarea") ?></p>

          <p class="small">Using the HiretheWorld process means:</p>
          <ul class="small">
            <li><?=page_text($page_data['page_text'], "list_item_1", $mode, "textarea") ?></li>
            <li><?=page_text($page_data['page_text'], "list_item_2", $mode, "textarea") ?></li>
            <li><?=page_text($page_data['page_text'], "list_item_3", $mode, "textarea") ?></li>
          </ul>
        </div>

      <hr>

      <div class="span-24 append-bottom credibility">
      <h2>What do you get when you use HiretheWorld for your <?= $niche ?> <?= $project_type ?> project?</h2>
      <div class="span-8">
        <h4>Experience</h4>
        <p class="number"><? include('mkt/static/includes/credibility_numbers/entries.txt') ?></p>
        <p>Designs Completed Total</p>
      </div>
      <div class="span-8 v-divider last">
        <h4>Choice</h4>
        <p class="number"><? include('mkt/static/includes/credibility_numbers/entries-per-contest.txt') ?></p>
        <p>Average Designs/Contests</p>
      </div>
      <div class="span-8 v-divider last">
        <a href="<?=$call_to_action ?>" class="action large start-btn">Get Started Now</a>
      </div>
    </div>
    <hr>
    <div class="span-24 append-bottom">
      <h2>Other <?= $niche ?> <?= $project_type ?> Design Contests</h2>
      <div class="span-16 last">
        <? $this->load->view('scalable-content/contest-keywords', $keyword_data) ?>
      </div>
      <div class="span-7 v-divider last map">
        <h3><a href="<?= site_url('browse/people') ?>">Designers in <strong class="number"><? include('mkt/static/includes/credibility_numbers/countries.txt') ?></strong> countries</a></h3>
        <a href="<?= site_url('browse/people') ?>"><img src="<?=site_url('mkt/images/home4/htw-users-chart.png') ?>" /></a>
      </div>
    </div>
    <hr>
    <div class="span-24 append-bottom">
      <? $this->load->view('includes/featured-in') ?>
    </div>
    <hr>

    <? if(!empty($contests)): ?>
      <div id="contests" class="span-24 append-bottom">
        <h2>More Example <?= $niche ?> <?= $project_type ?> Contests</h2>
        <? foreach ($contests as $index => $contest): $contestObject->read($contest)?>
          <div class="span-24 prepend-top">
            <?=getContestPosting($contestObject) ?>
          </div>
        <? endforeach ?>
      </div>
    <? endif ?>

    <? $this->load->view('includes/did-you-know') ?>

        <div class="center">
          <a href="<?=$call_to_action ?>" class="action large">Get Your Perfect <?= $niche ?> <?= $project_type ?> Now!</a>
        </div>
      </div> <!-- end container  -->
    </div>
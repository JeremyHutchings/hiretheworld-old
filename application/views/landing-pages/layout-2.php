<? if(!empty($page_data['page_config']["contest_ids"]))
   {
     $ci = &get_instance();
     $ci->load->helper('project_posting');
     $contestObject = $ci->load->model_temp('project', true);
     foreach (explode(",", $page_data['page_config']["contest_ids"]) as $id) 
     {
       $contestObject->read(intval($id));
       $contests[] = $contestObject->id;
     } 
   } 
?>
<? $call_to_action = site_url("/designtourney/projects/new/").(!is_numeric($page_data['page_config']["project_type_id"]) ? '' : '?pti='.$page_data['page_config']["project_type_id"].'&amp;step=2') ?>
<div id="content" class="how-it-works contests">
      <div class="container">
        <div class="span-24 center">
          <h2 class="sub"><?=page_text($page_data['page_text'], "header_1", $mode) ?></h2>
          <h1><?=page_text($page_data['page_text'], "header_2", $mode) ?></h1>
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
        <div class="span-13 last prepend-top center">
          <img src="<?=$page_data['page_config']['main_image'] ?>" alt="<?=$page_data['page_config']['main_image_alt'] ?>" width="478px" height="410px">
          <div class="quiet prepend-top">
            <p class="small">As featured in:<br>
            <img src="https://ddx0up2kmekjw.cloudfront.net/images/generic/as-featured-in.png">
            </p>
          </div>
        </div>

        <div class="span-18 center prepend-3 prepend-top">
          <p><?=page_text($page_data['page_text'], "content_block_middle", $mode, "textarea") ?></p>
            <h2>Join our thousands of satisfied customers...</h2>
          <div class="button-container short"><a href="<?=$call_to_action ?>" class="action align-right large long">Get Your Perfect <?= page_text($page_data['page_config'], "niche", 'show') ?> Now!</a></div>
        </div>

        <div class="mini-how-it-works button-container silver span-24 append-bottom">
          <div class="top span-24">
            <h3 class="small">You can run a <?= page_text($page_data['page_config'], "niche", 'show') ?> design contests in three simple steps:</h3>
            <img src="https://ddx0up2kmekjw.cloudfront.net/images/satisfaction-guarantee.png" class="guarantee" alt="100% satisfaction guarantee by HiretheWorld">
          </div>
          <div class="bottom span-24">
            <ol>
              <li>
                <div class="number">1</div>
                <div class="text"><?=page_text($page_data['page_text'], "step_1", $mode, 'textarea') ?></div>
              </li>
              <li>
                <div class="number">2</div>
                <div class="text"><?=page_text($page_data['page_text'], "step_2", $mode, 'textarea') ?></div>
              </li>
              <li>
                <div class="number">3</div>
                <div class="text"><?=page_text($page_data['page_text'], "step_3", $mode, 'textarea') ?></div>
              </li>
            </ol>
          </div>
        </div>

      <div class="span-24 append-bottom credibility">
      <h2>What do you get when you use HiretheWorld for your <?= page_text($page_data['page_config'], "niche", 'show') ?> project?</h2>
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
        <a href="http://localhost/designtourney/projects/new/" class="action large start-btn">Get Started Now</a>
      </div>
    </div>
    <hr>
    <div class="span-24 append-bottom">
      <? $this->load->view('includes/featured-in') ?>
    </div>
    <hr>

    <? if(!empty($contests)): ?>
      <div id="contests" class="span-24 append-bottom">
        <h2>More Example Contests</h2>
        <? foreach ($contests as $index => $contest): $contestObject->read($contest)?>
          <div class="span-24 prepend-top">
            <?=getContestPosting($contestObject) ?>
          </div>
        <? endforeach ?>
      </div>
    <? endif ?>

    <? $this->load->view('includes/did-you-know') ?>

        <div class="center">
          <a href="<?=$call_to_action ?>" class="action large">Get Your Perfect <?= page_text($page_data['page_config'], "niche", 'show') ?> Now!</a>
        </div>
      </div> <!-- end container  -->
    </div>
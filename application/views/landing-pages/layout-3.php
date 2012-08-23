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
   $price = '265';
   $keyword_data['keywords'] = array();
   if(is_numeric($page_data['page_config']["project_type_id"]))
   {
     $type_data = $ci->db->where('id', $page_data['page_config']["project_type_id"])->get('dt_project_types')->row();
     if(!empty($type_data))
       $price = $type_data->minimum_price + 65;
   }
?>
<? $call_to_action = site_url("/designtourney/projects/new/").(!is_numeric($page_data['page_config']["project_type_id"]) ? '' : '?pti='.$page_data['page_config']["project_type_id"].'&amp;step=2') ?>
<div id="content" class="layout-3">
      <div class="container">
        <div class="span-24 center">
          <h1><?=page_text($page_data['page_text'], "header_1", $mode) ?></h1>
          <h2 class="sub"><?=page_text($page_data['page_text'], "header_2", $mode) ?></h2>
        </div>

        <div class="span-24 last center">
          <img src="<?=(empty($page_data['page_config']['main_image']) ? '' : $page_data['page_config']['main_image']) ?>" alt="<?=(empty($page_data['page_config']['main_image_alt']) ? '' : $page_data['page_config']['main_image_alt']) ?>" width="628px" height="356px">
        </div>

        <div class="span-24">
          <div class="span-14">
            <p><?=page_text($page_data['page_text'], "content_block_middle", $mode, "textarea") ?></p>
          </div>
          <div class="span-8 v-divider last">
            <a href="<?=$call_to_action ?>" class="action large start-btn">Get Started Now</a>
          </div>
        </div>

        <div class="how-it-works span-24 prepend-top append-bottom">
          <div class="top span-24">
            <h2 class="left">How it Works</h2>
            <p class="v-divider right">Don't wait for a design company to deliver your <?= page_text($page_data['page_config'], "niche", 'show') ?><br/>Tell our community what you need and get results fast</p>
            <img src="https://ddx0up2kmekjw.cloudfront.net/images/design-powered-by/step123.png" />
          </div>
          <div class="bottom prepend-top span-24">
            <div class="step-1 center span-8">
              <h3 class="yellow">Fill in the brief</h3>
              <img src="https://ddx0up2kmekjw.cloudfront.net/images/design-powered-by/clock-2.png" />
              <p>A few minutes:<br/>Fill out the design brief<br/>describing your book.</p>
            </div>
            <div class="step-2 center span-8">
              <h3 class="yellow">Get 100+ designs</h3>
              <img src="https://ddx0up2kmekjw.cloudfront.net/images/design-powered-by/earth-2.png" />
              <p>A few hours: <br/>Start seeing designs from all over the world. Get 100+ designs customized to your project.</p>
            </div>
            <div class="step-3 center span-8 last">
              <h3 class="yellow">Choose what you love</h3>
              <img src="https://ddx0up2kmekjw.cloudfront.net/images/design-powered-by/bookcover.png" />
              <p>A few days:<br/> Watch as the community adjusts<br/>to your feedback. Only pay for your favorite design.</p>
            </div>
          </div>
        </div>

        <div class="span-24 prepend-top append-1">
          <div class="span-12">
            <p><?=page_text($page_data['page_text'], "content_block_1", $mode, "textarea") ?></p>
            <p class="prepend-top"><?=page_text($page_data['page_text'], "content_block_2", $mode, "textarea") ?></p>
          </div>
          <div class="span-12 last">
            <p>Using the HiretheWorld process means:</p>
            <ul class="small">
              <li><?=page_text($page_data['page_text'], "list_item_1", $mode, "textarea") ?></li>
              <li><?=page_text($page_data['page_text'], "list_item_2", $mode, "textarea") ?></li>
              <li><?=page_text($page_data['page_text'], "list_item_3", $mode, "textarea") ?></li>
            </ul>
          </div>
          <h3 class="center">Join our thousands of satisfied customers...</h3>
          <div class="button-container short center"><a href="<?=$call_to_action ?>" class="action align-right large long">Get Your Perfect <?= page_text($page_data['page_config'], "niche", 'show') ?> Now!</a></div>
        </div>

        <? include('mkt/static/includes/how-it-works/map.php'); ?>

        <div class="span-24 append-bottom">
          <? $this->load->view('includes/featured-in') ?>
        </div>

        <? if(!empty($contests)): ?>
          <div id="contests" class="span-24 append-bottom">
            <h2 class="left">World Class Design at<br/><span class="yellow">Affordable Prices</span></h2>
            <p class="v-divider right contest-description">Getting quality  <?= page_text($page_data['page_config'], "niche", 'show') ?> design can be<br/>Expensive - but it doesn't have to be<br/>Our bookcover contests start at <strong class="yellow">$<?=$price ?></strong></p>
            <? foreach ($contests as $index => $contest): $contestObject->read($contest)?>
              <div class="span-24 prepend-top">
                <?=getContestPosting($contestObject) ?>
              </div>
            <? endforeach ?>
          </div>
        <? endif ?>

        <div class="span-24">
          <h2 class="left yellow prepend-top">Risk Free</h2>
          <p class="v-divider right">We're a pretty confident bunch, but if you don't find your dream<br/>design, our <strong class="yellow">moneyback guarantee</strong> has you covered. We refund <br/>100% of your prize amount if you aren't satisfied with the results.</p>
          <img src="<?=(empty($page_data['page_config']['bottom_image']) ? '' : $page_data['page_config']['bottom_image']) ?>" class="prepend-top" width="950px" height="400px">
        </div>

        <div class="span-24 center">
          <h2>Have Fun Watching <span class="yellow">Your Ideas</span> Come to Life!</h2>
          <a href="<?=$call_to_action ?>" class="action large">Get Your Perfect <?= page_text($page_data['page_config'], "niche", 'show') ?> Now!</a>
        </div>
      </div> <!-- end container  -->
    </div>
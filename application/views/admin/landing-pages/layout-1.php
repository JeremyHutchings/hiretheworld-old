<? if(!empty($page_data['page_config']["contest_ids"]))
   {
     $ci = &get_instance();
     $contest = $ci->load->model_temp('project', true);
     $winner = $ci->load->model_temp('entry');
     foreach (explode(",", $page_data['page_config']["contest_ids"]) as $id) 
     {
       $contest->read(intval($id));
       $winner->read($contest->winners(1)->entry_id);
       $contests[] = array('url' => createProjectURL($contest), 'img' => $winner->file()->thumb(), 'title' => $contest->name);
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

        <div class="span-24 center">
          <h2>Take a look at some of our successful <?= page_text($page_data['page_config'], "niche", 'show') ?> contests!</h2>
        </div>
        <div class="span-24 center screenshots">
          <div class="three">
            <? if(!empty($contests)): ?>
              <? foreach ($contests as $index => $contest): ?>
                <a href="<?=$contest['url'] ?>"><img src="<?=$contest['img'] ?>" alt="<?=$contest['title'] ?>" width="208px" height="227px" class="screenshot<?=$index == count($contests)-1 ? ' last' : '' ?>"></a>
              <? endforeach ?>
            <? endif ?>
            <br class="clear">
          </div>
        </div>

      <div class="span-24 prepend-top append-bottom did-you-know">
        <h2>Did you know?</h2>
        <h3>Our clients use design contests for all of their graphic design needs, including:</h3>
        <table class="span-24">
          <tbody><tr>
            <td id="logo-design">
              <a class="container-block" href="https://www.hiretheworld.com/logo-design"><b>Logo Design</b><img src="/mkt/images/how-it-works/did-you-know/did-you-know-logo.png"></a>
            </td>
            <td id="web-design">
              <a class="container-block" href="https://www.hiretheworld.com/website-design"><b>Website Design</b><img src="/mkt/images/how-it-works/did-you-know/did-you-know-web.png"></a>
            </td>
            <td id="stationery-design" class="last">
              <a class="container-block" href="https://www.hiretheworld.com/stationery-design"><b>Stationery Design</b><img src="/mkt/images/how-it-works/did-you-know/did-you-know-stationery.png"></a>
            </td>
          </tr>
          <tr class="bottom">
            <td id="book-cover-design">
              <a class="container-block" href="https://www.hiretheworld.com/book-cover-design"><b>Book Cover Design</b><img src="/mkt/images/how-it-works/did-you-know/did-you-know-book.png"></a>
            </td>
            <td id="print-design">
              <a class="container-block" href="https://www.hiretheworld.com/print-design"><b>Print Design</b><img src="/mkt/images/how-it-works/did-you-know/did-you-know-print.png"></a>
            </td>
            <td id="packaging-design" class="last">
              <a class="container-block" href="https://www.hiretheworld.com/packaging-design"><b>Packaging Design</b><img src="/mkt/images/how-it-works/did-you-know/did-you-know-packaging.png"></a>
            </td>
          </tr>
        </tbody></table>
        <div>Banner Ad Design, Twitter Page Design, Clothing Design, Button &amp; Icon Design, and more!</div>
      </div>

        <div class="span-24 questions append-bottom prepend-top">
          <h3>Frequently Asked Questions regarding our book cover design process:</h3>
          <div class="span-12 append-bottom">
            <strong>Can I use the same process for more than just book cover design?</strong><br>
            <span class="blue-exclamation">Yes!</span>
            Many happy customers use the same simple process to create great flyers, promotional posters and websites. Check out other types of graphic design contests below.
          </div>
          <div class="span-12 last append-bottom">
            <strong>How many design entries will I get to choose from?</strong><br>
            At the moment we average over 125 designs per contest. This number varies depending on the prize amount and goes up dramatically if you are actively providing quality feedback. More feedback = more designs!
          </div>
          <div class="span-12">
            <strong>If I just want to work with one designer, is that ok?</strong><br>
            <span class="blue-exclamation">Yes!</span>
            If you have a favorite graphic designer that you would like to have dedicate his full time to your book cover project, you can do that by either hiring them directly via their profile or by posting a project and inviting them to apply.
          </div>
          <div class="span-12 last">
            <strong>I really like a specific concept, but need to get a few tweaks done... is that ok?</strong><br>
            <span class="blue-exclamation">Yes!</span>
            After you select the winner of your contest you can ask for finishing touches from the winning designer until you are 100% satisfied.
          </div>
        </div>

        <div class="center">
          <a href="<?=$call_to_action ?>" class="action large">Get Your Perfect <?= page_text($page_data['page_config'], "niche", 'show') ?> Now!</a>
        </div>
      </div> <!-- end container  -->
    </div>
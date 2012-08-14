<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"
      xmlns:og="http://ogp.me/ns#"
      xmlns:fb="http://www.facebook.com/2008/fbml"
      xml:lang="en" lang="en">

  <head>
  <?
    $page_description = '';
    $page_title = 'How It Works: Budget Levels';
    $current = 'budget';
    include('mkt/static/includes/common-meta-tags.php');
    echo '<link rel="stylesheet" href="'.$css_path.'/budget-level.css" type="text/css" />';
    echo '<link rel="stylesheet" type="text/css" href="'.$css_path.'/as-featured-in.css" />';
    include('mkt/static/includes/jquery.html');
    include('mkt/static/includes/tip-tip.html');
  ?>
  </head>

  <body <?= $corp_microdata ?>>
    <? include('mkt/static/includes/header.php'); ?>
    <div id="content" class="how-it-works <?=$current?>">
      <div class="container">
        <div class="span-24 center">
          <h1>100% Money Back Guarantee</h1>
          <!-- <p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean ac magna. Duis ultricies cursus nisi.</p> -->
        </div>

        <div class="span-24 budget-level">
          <table>
            <thead>
              <tr>
                <th class="first">&nbsp;</th>
                <th>
                  <div class="budget-type">Budget</div class="budget-type">
                  <div class="budget-level-top">
                    <div class="price">$265</div>
                  </div>
                  <div class="budget-level-bottom">
                  </div>
                </th>
                <th class="popular">
                  <div class="budget-type">Standard</div class="budget-type">
                  <div class="budget-level-top">
                    <div class="price">$475</div>
                    <p class="popular">Most Popular</p>
                  </div>
                  <div class="budget-level-bottom popular">
                  </div>
                </th>
                <th>
                  <div class="budget-type">Pro</div class="budget-type">
                  <div class="budget-level-top">
                    <div class="price">$769</div>
                  </div>
                  <div class="budget-level-bottom">
                  </div>
                </th>
              </tr>
            </thead>
            <tfoot>
                <td class="feature"></td>
                <td class="feature-col first"></td>
                <td class="feature-col popular"></td>
                <td class="feature-col last"></td>
            </tfoot>
            <tbody>
              <tr>
                <td class="feature"><span class="tip" title="Unlike traditional design firms, purchasing a design through us grants you exclusive ownership rights. We take care of all that paperwork for you.">Legal Contract</span></td>
                <td class="inc feature-col first"><img src="<?=$img_path?>/budget-level/check-mark.png" alt="Included" /></td>
                <td class="inc feature-col popular"><img src="<?=$img_path?>/budget-level/check-mark.png" alt="Included" /></td>
                <td class="inc feature-col last"><img src="<?=$img_path?>/budget-level/check-mark.png" alt="Included" /></td>
              </tr>
              <tr>
                <td class="feature"><span class="tip" title="Contests with larger prizes attract higher quality, more experienced designers.">Quality of Designers</span></td>
                <td class="opt feature-col first">Good</td>
                <td class="inc feature-col popular">Great</td>
                <td class="inc feature-col">Best</td>
              </tr>
              <tr>
                <td class="feature"><span class="tip" title="The greater the incentive you provide, the more designs you can expect to recieve.">Number of Designs Expected</span></td>
                <td class="opt feature-col first">40+ designs</td>
                <td class="inc feature-col popular">60+ designs</td>
                <td class="inc feature-col">90+ designs</td>
              </tr>
              <tr>
                <td class="feature"><span class="tip" title="Email notification to our top designers which increases quality and quantity of entries. This is included by default in a Standard or Pro contest.">Promotion to Top Designers</span></td>
                <td class="opt feature-col first">Optional</td>
                <td class="inc feature-col popular"><img src="<?=$img_path?>/budget-level/check-mark.png" alt="Included" /></td>
                <td class="inc feature-col last"><img src="<?=$img_path?>/budget-level/check-mark.png" alt="Included" /></td>
              </tr>
              <tr>
                <td class="feature"><span class="tip" title="Want to get your contest in front of more designers?">Promotion Priority</span></td>
                <td class="opt feature-col first">Last</td>
                <td class="inc feature-col popular">Second</td>
                <td class="inc feature-col">First</td>
              </tr>
              <tr>
                <td class="feature"><span class="tip" title="Seven days provides a reasonable amount of time for designs to roll in - but if you're in a rush or you want to give time for more entries and more feedback - go Pro.">Contest Length</span></td>
                <td class="opt feature-col first">7 days</td>
                <td class="inc feature-col popular">7 days</td>
                <td class="inc feature-col">3 &ndash; 11 days</td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="span-24 center">
          <a class="action large" href="/designtourney/projects/new/">Start a Contest Now</a>
        </div>

        <div class="span-24 ">
          <div class="button-container silver center">
            <h2>Not sure which feature set to choose?</h2>
            <p>Call our sales team 1.888.771.9675 or <a href="mailto:sales@hiretheworld.com">Email Us</a></p>
            <p class="small">9am-4:30pm PST Mon-Fri</p>
          </div>
        </div>

        <!--<div class="span-22 prepend-1 append-1 bottom-box last">
          <h2>Questions?</h2>
          <div class="span-10 append-1">
            <h3>Why do I have to pay a listing fee?</h3>
            <p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean ac magna. Duis ultricies cursus nisi. Maecenas fermentum lacus sed enim. Quisque metus. Aliquam erat volutpat. Nunc id nisi. Duis ligula magna, rhoncus a, sagittis a, hendrerit non, neque.</p>

            <h3>Why do I have to sign a legal contract?</h3>
            <p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean ac magna. Duis ultricies cursus nisi. Maecenas fermentum lacus sed enim. Quisque metus. Aliquam erat volutpat. Nunc id nisi. Duis ligula magna, rhoncus a, sagittis a, hendrerit non, neque.</p>

            <h3>If I have questions, who can I call?</h3>
            <p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean ac magna. Duis ultricies cursus nisi. Maecenas fermentum lacus sed enim. Quisque metus.</p>
          </div>
          <div class="span-10">
            <h3>Can I change my feature set later on?</h3>
            <p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean ac magna. Duis ultricies cursus nisi. Maecenas fermentum lacus sed enim. Quisque metus. Aliquam erat volutpat. Nunc id nisi. Duis ligula magna, rhoncus a, sagittis a, hendrerit non, neque.</p>

            <h3>Do I need a credit card to sign up?</h3>
            <p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean ac magna. Duis ultricies cursus nisi. Maecenas fermentum lacus sed enim. Quisque metus.</p>

            <h3>Are custom plans available?</h3>
            <p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean ac magna. Duis ultricies cursus nisi. Maecenas fermentum lacus sed enim. Quisque metus. Aliquam erat volutpat. Nunc id nisi. Duis ligula magna, rhoncus a, sagittis a, hendrerit non, neque. In euismod tellus ac lorem. Maecenas mauris nunc, aliquam in, luctus volutpat, varius at, mauris. Aliquam semper, sapien non tempor laoreet, risus lectus iaculis ipsum, vel ornare eros turpis nec diam.</p>
          </div>
        </div>-->

        <div class="span-24 append-bottom  center">
          <? include('mkt/static/includes/as-featured-in-home3.php'); ?>
        </div>

      </div> <!-- end container  -->
    </div>
    <? include('mkt/static/includes/footer.php'); ?>
  </body>
</html>


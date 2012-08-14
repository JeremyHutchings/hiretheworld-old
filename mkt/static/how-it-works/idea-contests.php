<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"
      xmlns:og="http://ogp.me/ns#"
      xmlns:fb="http://www.facebook.com/2008/fbml"
      xml:lang="en" lang="en">

  <head>
  <?
    $page_title = 'Idea Contests';
    $page_description = 'Tap into the minds of the world&#8217;s most creative people to unlock hundreds of unique ideas for your business challenges, like company names, product names and taglines.';
    $current = 'idea';
    include('mkt/static/includes/common-meta-tags.php');
  ?>
    <link rel="stylesheet" type="text/css" href="<?=$css_path?>/how-it-works.css" />
    <link rel="stylesheet" type="text/css" href="<?=$css_path?>/as-featured-in.css" />
  </head>

  <body <?= $corp_microdata ?>>
    <? include('mkt/static/includes/header.php'); ?>
    <div id="content" class="how-it-works <?=$current?>">
      <div class="container" style="position: relative;">
        <div class="span-24 ">
          <h1>Start an Idea Contest</h1>
          <div class="span-14 append-1">
            <p>Tap into the minds of the world's most creative people to unlock hundreds of unique ideas for your business challenges, like <strong>company names</strong>, <strong>product names</strong> and <strong>taglines</strong>.</p>
          </div>
          <div class="span-9 prepend-top center last">
            <a href="/users/signup/?register_action=start-an-idea-contest" class="action align-right top-right">start your contest now</a>
          </div>
        </div>
        <div class="callout">
          <h4><a href="/users/signup/?register_action=register-as-freelancer">are you<br /> full of ideas?</a></h4>
          <a href="/users/signup/?register_action=register-as-freelancer">Sign up now to start competing in contests!</a>
        </div>
        <div class="span-24 middle-box">
          <h2>Three simple steps to solve your problem</h2>
          <div class="span-11 prepend-1"><img src="<?=$img_path?>/how-it-works/idea/idea-top-mac.png" alt="" class="right" /></div>
          <div class="span-11 append-1 last text">
            <h3>1. Describe your business challenge.</h3>
            <p>Coming up with a good idea on your own is difficult. But our creative network makes it easy! Simply describe the problem you face in as much (or as little) detail as you like to point our network in the right direction.</p>
          </div>

          <div class="span-11 prepend-1 text">
            <h3>2. Receive hundreds of Imaginative Ideas</h3>
            <p>Sit back and relax as solutions tailored specifically to your company&#8217;s challenge are submitted.</p>
          </div>
          <div class="span-11 append-1 last">
            <img src="<?=$img_path?>/how-it-works/idea/lightbulb-world.png" alt="" />
          </div>

          <div class="span-11 prepend-1">
            <img src="<?=$img_path?>/how-it-works/idea/lightbulb-winner.png" alt="" class="right" />
          </div>
          <div class="span-11 append-1 last text">
            <h3>3. Choose your favorite Idea</h3>
            <p>Ask your friends and family to vote on submissions using our sharing tools and pick a winner! You obtain 100% ownership of the idea after purchase.</p>
          </div>
        </div>

        <div class="span-24 ">
          <h2>Top Features of Idea Contests</h2>
          <div class="benefits">
            <span class="satisfaction-guaranteed"></span>
            <table>
              <tr>
                <td><em>100%</em></td>
                <td>confidentiality</td>
              </tr>
              <tr>
                <td><em>1000s</em></td>
                <td>of members with idea to solve your problems</td>
              </tr>
              <tr>
                <td><em>0</em></td>
                <td>paperwork - we take care of the required contracts for you</td>
              </tr>
              <tr class="last">
                <td><img src="<?=$img_path?>/how-it-works/star-icon.png" alt="" /></td>
                <td>the process is fast, effective and a lot of fun!</td>
              </tr>
            </table>
          </div>
        </div>

        <div class="span-24 ">
          <div class="button-container center">
            <a href="/users/signup/?register_action=start-an-idea-contest" class="action align-right large long">start your contest now</a>
          </div>
        </div>

        <div class="span-24 append-bottom  center">
          <? include('mkt/static/includes/as-featured-in-home3.php'); ?>
        </div>

      </div> <!-- end container  -->
    </div>
    <? include('mkt/static/includes/footer.php'); ?>
  </body>
</html>


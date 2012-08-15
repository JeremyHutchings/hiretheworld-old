<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"
      xmlns:og="http://ogp.me/ns#"
      xmlns:fb="http://www.facebook.com/2008/fbml"
      xml:lang="en" lang="en">

  <head>
  <?
    $page_title = 'How Contests Work: HiretheWorld provides an easy 3 step process';
    $page_description = "We help you host a creative contest, where thousands of designers compete to create design, naming and video results you'll love, guaranteed.";
    $current = 'contractors';

    include('mkt/static/includes/common-meta-tags.php');
  ?>
    <link rel="stylesheet" type="text/css" href="<?=$css_path?>/how-it-works.css" />
    <link rel="stylesheet" href="<?=$css_path?>/did-you-know.css" type="text/css" />
  </head>

  <body <?= $corp_microdata ?>>
    <? include('mkt/static/includes/header.php'); ?>
    <div id="how-it-works-contractors" class="container prepend-top">
      <h1 class="left">How Find Work - Works</h1>
      <h3 class="left span-21">If you are a freelancer looking for new projects or clients join our HTW community of professional freelancers and start making money right away!</h3>
      <a href="<?= site_url('how-it-works/projects-employers') ?>" id="earn-money" class="right">Looking to hire?</a>
      <div class="span-24 frame border how-it-works slider prepend-top append-bottom">
        <ul id="nav" class="center five-elements">
          <li class="frist"><a href="#" id="profile" class="first"><div class="first">Create Your<br />Profile</div></a></li>
          <li><a href="#" id="magnify"><div>Find Clients</div></a></li>
          <li><a href="#" id="conversation"><div>Collaborate</div></a></li>
          <li><a href="#" id="graph"><div>Track Progress</div></a></li>
          <li class="last"><a href="#" id="money" class="last"><div>Get Paid</div></a></li>
        </ul>
        <div class="slideshow">
          <? include('mkt/static/includes/slides/how_it_works_contractors_slides.php'); ?>
        </div>
      </div>
      <div class="span-24 prepend-top append-bottom did-you-know">
        <h2>Suggested Projects You Can Work On:</h3>
        <table class="span-24 prepend-top">
          <tr>
            <td id="logo-design">
              <a class="container-block" href="<?= site_url('freelance/jobs/create/null/25') ?>"><b>Graphic Design</b>
                <table class="examples-table">
                  <tr>
                    <td><a href="#">I need a logo design for my brand or business...</a></td>
                  </tr>
                  <tr>
                    <td><a href="#">Design a website mockup...</a></td>
                  </tr>
                  <tr>
                    <td><a href="#">Design stationery for my brand or business...</a></td>
                  </tr>
                  <tr>
                    <td><a href="#">Design a banner...</a></td>
                  </tr>
                  <tr>
                    <td><a href="#">I need a brochure designed...</a></td>
                  </tr>
                  <tr>
                    <td><a href="#">I need graphic design...</a></td>
                  </tr>
                </table>
              </a>
            </td>
            <td id="web-design">
              <a class="container-block" href="<?= site_url('freelance/jobs/create/null/1') ?>"><b>Websites, IT &amp; Software</b>
                <table class="examples-table">
                  <tr></tr>
                  <tr>
                    <td><a href="#">I need a website...</a></td>
                  </tr>
                  <tr>
                    <td><a href="#">I need a web store...</a></td>
                  </tr>
                  <tr>
                    <td><a href="#">Get customers to my website...</a></td>
                  </tr>
                  <tr>
                    <td><a href="#">I need a small business webpage...</a></td>
                  </tr>
                  <tr>
                    <td><a href="#">I need a custom blog...</a></td>
                  </tr>
                  <tr>
                    <td><a href="#">Develop my Joomla project...</a></td>
                  </tr>
                </table>
              </a>
            </td>
            <td id="book-cover-design" class="last">
              <a class="container-block" href="<?= site_url('freelance/jobs/create/null/5') ?>"><b>Office &amp; Admin Support</b>
                <table class="examples-table">
                  <tr>
                    <td><a href="#">Collect data from the internet...</a></td>
                  </tr>
                  <tr>
                    <td><a href="#">Help with my book keeping...</a></td>
                  </tr>
                  <tr>
                    <td><a href="#">Post some ads regularly...</a></td>
                  </tr>
                  <tr>
                    <td><a href="#">Hire a virtual assistant...</a></td>
                  </tr>
                  <tr>
                    <td><a href="#">I have a detailed and repeatable task...</a></td>
                  </tr>
                  <tr>
                    <td><a href="#">Work in Excel...</a></td>
                  </tr>
                </table>
              </a>
            </td>
          </tr>
          <tr class="bottom">
            <td id="stationery-design">
              <a class="container-block" href="<?= site_url('freelance/jobs/create/null/4') ?>"><b>Writing &amp; Research</b>
                <table class="examples-table">
                  <tr>
                    <td><a href="#">I need blog writers...</a></td>
                  </tr>
                  <tr>
                    <td><a href="#">Edit my book or essay...</a></td>
                  </tr>
                  <tr>
                    <td><a href="#">Please translate this for me...</a></td>
                  </tr>
                  <tr>
                    <td><a href="#">Help with data entry...</a></td>
                  </tr>
                  <tr>
                    <td><a href="#">Transcribe my video or podcast...</a></td>
                  </tr>
                  <tr>
                    <td><a href="#">Write articles on specific topics...</a></td>
                  </tr>
                </table>
              </a>
            </td>
            <td id="packaging-design">
              <a class="container-block" href="<?= site_url('freelance/jobs/create/null/8') ?>"><b>Sales &amp; Marketing</b>
                <table class="examples-table">
                  <tr>
                    <td><a href="#">Help with my internet marketing...</a></td>
                  </tr>
                  <tr>
                    <td><a href="#">Optimize my site for search (SEO)...</a></td>
                  </tr>
                  <tr>
                    <td><a href="#">Build my twitter following...</a></td>
                  </tr>
                  <tr>
                    <td><a href="#">Generate sales through social media...</a></td>
                  </tr>
                  <tr>
                    <td><a href="#">Get leads for my business...</a></td>
                  </tr>
                  <tr>
                    <td><a href="#">Help me get more sales...</a></td>
                  </tr>
                </table>
              </a>
            </td>
            <td id="print-design" class="last">
              <a class="container-block" href="<?= site_url('freelance/jobs/create/null/6') ?>"><b>Video &amp; Multimedia</b>
                <table class="examples-table">
                  <tr></tr>
                  <tr>
                    <td><a href="#">Create a how-to video...</a></td>
                  </tr>
                  <tr>
                    <td><a href="#">Edit raw footage for me...</a></td>
                  </tr>
                  <tr>
                    <td><a href="#">Create an animation...</a></td>
                  </tr>
                  <tr>
                    <td><a href="#">Build a slideshow presentation...</a></td>
                  </tr>
                  <tr>
                    <td><a href="#">Transcribe my video...</a></td>
                  </tr>
                  <tr>
                    <td><a href="#">Add animation to my video...</a></td>
                  </tr>
                </table>
              </a>
            </td>
          </tr>
        </table>
      </div>
      <div id="featured-contractors" class="span-24 prepend-top append-bottom">
        <h2 class="append-bottom">Featured HiretheWorld Freelancers</h2>
        <div class="span-8">
          <? echo '<iframe scrolling="no" height="250px" src="https://www.hiretheworld.com/api/get_mini_profile/moonflower/true/true/false/"></iframe>';?>
        </div>
        <div class="span-8">
          <? echo '<iframe scrolling="no" height="250px" src="https://www.hiretheworld.com/api/get_mini_profile/les-graphistes/true/true/false/"></iframe>';?>
        </div>
        <div class="span-8 last">
          <? echo '<iframe scrolling="no" height="250px" src="https://www.hiretheworld.com/api/get_mini_profile/zesthar/true/true/false/"></iframe>';?>
        </div>
      </div>
    </div>
    <? include('mkt/static/includes/footer.php'); ?>
    <? include('mkt/static/includes/how-it-works-includes.html'); ?>
  </body>
</html>
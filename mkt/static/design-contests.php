<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"
      xmlns:og="http://ogp.me/ns#"
      xmlns:fb="http://www.facebook.com/2008/fbml"
      xml:lang="en" lang="en">

  <head>
    <?
      $page_title = 'Logo Design, Website Design and Other Custom Designs';
      $page_description = 'Hiretheworld is a global service marketplace that allows businesses and individuals to hire, manage, and pay remote freelancers or teams. Submit a free job posting and hire professionals from over 100 countries.';
      $recent = true;
      include('mkt/static/includes/common-meta-tags.php');
    ?>
    <link rel="stylesheet" type="text/css" href="<?=$css_path?>/as-featured-in.css" />
    <link rel="stylesheet" href="<?=$css_path?>/design-contests.css" type="text/css" />
    <link rel="stylesheet" href="<?=$css_path?>/contact-us.css" type="text/css" />

    <!--[if lt IE 8]><link rel="stylesheet" type="text/css" href="<?=$css_path?>/home2-ie7.css" /><![endif]-->
    <!--[if IE 8]><link rel="stylesheet" type="text/css" href="<?=$css_path?>/home2-ie8.css" /><![endif]-->
  </head>
  <body <?= $corp_microdata ?>>
    <? include('mkt/static/includes/header.php'); ?>

    <div id="content" class="<?=$current?> design-contests container">
      <div class="last right contact-us">
        <div class="span-1">
            <img src="<?=HTW?>application/images/contact-bar-phone.png" alt="Phone Us: " />
        </div>
        <div class="span-3 last">
            <p class="first">1-888-771-9675</p><br />
            <p class="second">9am - 5pm PST</p>
        </div>
        <div class="span-1">
              <a href="<?=HTW?>contact-us/"><img src="<?=HTW?>application/images/contact-bar-mail.png" alt=" via email"/></a>
        </div>
        <a href="<?=HTW?>contact-us/"><div class="span-3-5 last">
              <p href="<?=HTW?>contact-us/" class="first">Message us here</p><br />
              <p class="second">anytime</p>
        </div>
        </a>
      </div>

      <div id="slides" class="section border top-box">
        <img src="<?=$img_path?>/sliders-left.png" class="hidden slider-left" />
        <img src="<?=$img_path?>/sliders-right.png" class="hidden slider-right" />
        <div class="slideshow">
          <div id="logo-design" class="slide cta first">
            <? include('mkt/static/includes/slides/design-contests/logo.php'); ?>
          </div>
          <div id="website-design" class="slide cta">
            <? include('mkt/static/includes/slides/design-contests/website.php'); ?>
          </div>
          <div id="stationery-design" class="slide cta">
            <? include('mkt/static/includes/slides/design-contests/stationery.php'); ?>
          </div>
          <div id="print-design" class="slide cta">
            <? include('mkt/static/includes/slides/design-contests/print.php'); ?>
          </div>
          <div id="book-design" class="slide cta">
            <? include('mkt/static/includes/slides/design-contests/book.php'); ?>
          </div>
          <div id="packaging-design" class="slide cta">
            <? include('mkt/static/includes/slides/design-contests/packaging.php'); ?>
          </div>
        </div>
        <img src="/application/images/banner-satisfaction-guarantee.png" alt="100% Statisfaction Guaranteed!" class="guarantee" title="If your contest does not receive at least 25 submissions, we will refund 100% of the prize amount to you. If your contest receives 25+ submissions but you are not satisfied with the results, we will refund 85% of the prize amount to you."/>
        <div id="nav-subsections">
          <strong class="first last"> </strong>
        </div>
        <div id="nav">
          <a href="#" class="first">Logo<br/>Design</a>
          <a href="#">Website<br/>Design</a>
          <a href="#">Stationery<br/>Design</a>
          <a href="#">Print<br/>Design</a>
          <a href="#">Book Cover<br/>Design</a>
          <a href="#" class="final">Packaging<br/>Design</a>
        </div>
      </div>

      <? include('mkt/static/includes/analytics/design-contest-landing-page-retargetting.html'); ?>

      <div class="span-24 testimonials append-bottom">
       <div class="span-8 stats">
          <strong class="number"><? include('mkt/static/includes/credibility_numbers/entries.txt') ?></strong><br/>Designs Uploaded
          <br/><br/>
          <strong class="number"><? include('mkt/static/includes/credibility_numbers/entries-per-contest.txt') ?></strong><br/>Average Designs/Contest
          <br/><br/>
          <strong class="number"><? include('mkt/static/includes/credibility_numbers/designers-per-contest.txt') ?></strong><br/>Average Designers/Contest
        </div>
        <a href="/designtourney/project/ReaList-Realty-International-Ltd/entries/172/">
          <div class="span-8">
            <div class="logo center">
              <img src="<?=$img_path?>/testimonials/testimonials-realistrealty.png" width="209" height="86"/>
            </div>
            <div class="span-8 last prepend-top contest-info">
              <img src="<?=$img_path?>/testimonials/nadine.png" height="50" width="50" class="owner-pic"/>
              <div class="span-2 name">Nadine Shemilt</div>
              <div class="span-4 last details center">
                <div class="paid span-2">
                  <div class="unit">paid</div>
                  <div class="amount">$265</div>
                </div>
                <div class="designs span-2 last">
                  <div class="unit">designs</div>
                  <div class="amount">182</div>
                </div>
              </div>
            </div>
            <div class="span-8 last quotebox">
              <div class="span-7 last quote">
              "Using a single logo designer was too expensive and time consuming.  With a design contest, we had logos we loved in hours. The hardest part was choosing our favorite."
              </div>
            </div>
          </div>
        </a>
        <a href="/designtourney/project/Elite-Gaming-Entertainment/entries/62/">
          <div class="span-8 last">
            <div class="logo center">
              <img src="<?=$img_path?>/testimonials/testimonials-elitegaming.png" width="180" height="105"/>
            </div>
            <div class="span-8 last prepend-top contest-info">
              <img src="<?=$img_path?>/testimonials/bobbie.png" height="50" width="50" class="owner-pic"/>
              <div class="span-2 name">Bobbie Buckle</div>
              <div class="span-4 last details center">
                <div class="paid span-2">
                  <div class="unit">paid</div>
                  <div class="amount">$265</div>
                </div>
                <div class="designs span-2 last">
                  <div class="unit">designs</div>
                  <div class="amount">126</div>
                </div>
              </div>
            </div>
            <div class="span-8 last quotebox">
              <div class="span-7 last quote">
              "The whole process was a lot of fun and I got tons of ideas and concepts that I would never have considered on my own. This is one of the best decisions I made for my business."
              </div>
            </div>
          </div>
        </a>
      </div>

      <? if($recent): ?>
        <div class="span-24 recent-contests append-bottom">
          <h3>Recent Design Contests</h3>

          <? include('mkt/static/includes/contests/sample-contests-list-all.php'); ?>

        </div>
      <? endif ?>
      <div class="span-24 section long center">
        <? include('mkt/static/includes/as-featured-in-home3.php'); ?>
      </div>

    </div><!-- end container  -->

    <?
      include('mkt/static/includes/footer.php');
      include('mkt/static/includes/design_contest_js_includes.html');
    ?>
  </body>
</html>

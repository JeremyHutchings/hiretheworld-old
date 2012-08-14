<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"
      xmlns:og="http://ogp.me/ns#"
      xmlns:fb="http://www.facebook.com/2008/fbml"
      xml:lang="en" lang="en">

  <head>
  <?
    $page_title = "Freelance: Access the world's best online talent";
    $page_description = "HiretheWorld provides you with a quick and easy way to connect with top professionals in graphic design, web design, administrative support &amp; more!";
    $current = 'freelance';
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
          <h1>Access the world's best online talent</h1>
          <div class="span-15 append-1">
            <p>HiretheWorld provides you with a quick and easy way to connect with top designers in all areas of visual media and presentation!</p>
          </div>
          <!-- <div class="span-8 prepend-top center last">
            <a href="/freelance/jobs/create" class="action-right top-right">Start a project now</a>
            <p class="quiet clear center" style="padding: 5px 0 0 35px;">It's free!</p>
          </div> -->
         <!--  </div>
          <div class="callout">
            <h4><a href="/users/signup/?register_action=register-as-freelancer">are you a freelancer<br /> looking for work?</a></h4>
            <a href="/users/signup/?register_action=register-as-freelancer">Sign up now to start working!</a>
          </div> -->
          <div class="span-24 middle-box">
            <h2>Hiring a designer is as easy as 1-2-3</h2>
            <div class="span-11 prepend-1"><img src="<?=$img_path?>/how-it-works/freelance/ipad.png" alt="" class="right" /></div>
            <div class="span-11 append-1 last text">
              <h3>1. Post your job description</h3>
              <p>In a few short minutes, describe the work you need done, set an appropriate price, and publish it to the World. Our easy-to-use job posting form is set up to help you create an effective job posting that is catered to attract quality applicants.</p>
            </div>

            <div class="span-11 prepend-1 text">
              <h3>2. Talk to the best in the world</h3>
              <p>Interview expert designers who apply - and invite the best freelancers in the World to your job posting. Our state-of-the-art freelance engine allows for instant communication between yourself and freelancer designers.</p>
            </div>
            <div class="span-11 append-1 last">
              <img src="<?=$img_path?>/how-it-works/freelance/globe.png" alt="" />
            </div>

            <div class="span-11 prepend-1">
              <img src="<?=$img_path?>/how-it-works/freelance/check-boxes.png" alt="" class="right" />
            </div>
            <div class="span-11 append-1 last text">
              <h3>3. Get your work Done</h3>
              <p>Hire the designer who best fit your needs, track their progress - then pay for results. We have efficient management tools geared towards saving you time, available at your fingertips.</p>
            </div>
          </div>

          <div class="span-24 ">
            <h2>Top Features of Hiring a Designer</h2>
            <div class="benefits">
              <span class="satisfaction-guaranteed"></span>
              <table>
                <tr>
                  <td><em>1</em></td>
                  <td>site to hire, manage and pay</td>
                </tr>
                <tr>
                  <td><em>1000s</em></td>
                  <td>of talented professionals from over 140 countries</td>
                </tr>
                <tr>
                  <td><em>0</em></td>
                  <td>paperwork - we take care of the required contracts for you</td>
                </tr>
                <tr class="last">
                  <td><img src="<?=$img_path?>/how-it-works/stats-icon.png" alt="Thumbs Up" /></td>
                  <td>grow your business with flexible staffing</td>
                </tr>
                <tr class="last">
                  <td><img src="<?=$img_path?>/how-it-works/star-icon.png" alt="Thumbs Up" /></td>
                  <td>build professional relationships with trusted team members</td>
                </tr>
              </table>
            </div>
          </div>

          <div class="span-24 ">
            <div class="button-container center">
              <h2>Grow your business Today</h2>
              <a href="/browse/people/" class="action silver large long">browse designers</a>
            <a href="/start-a-design-project/" class="action-right large long">Start a design project</a>
            </div>
          </div>

          <div class="span-24 append-bottom  center">
            <? include('mkt/static/includes/as-featured-in-home3.php'); ?>
          </div>

        </div> <!-- end container  -->
      </div>
    </div>
    <? include('mkt/static/includes/footer.php'); ?>
  </body>
</html>


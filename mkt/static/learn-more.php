<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"
      xmlns:og="http://ogp.me/ns#"
      xmlns:fb="http://www.facebook.com/2008/fbml"
      xml:lang="en" lang="en">

  <head>
    <?
      $page_title = 'How it Works';
      $cta = "Start a Project";
      $page_description = 'Hiretheworld is a global service marketplace that allows businesses and individuals to hire, manage, and pay remote freelancers or teams. Submit a free job posting and hire professionals from over 100 countries.';
      include('mkt/static/includes/common-meta-tags.php');
    ?>
    <link rel="stylesheet" type="text/css" href="<?=$css_path?>/landing-page.css" />
    <script type="text/javascript" src="<?= site_url('mkt/application/scripts/home/learn-more.js', true) ?>"> </script>
    <script src="//www.youtube.com/player_api"></script>
    <link href='//fonts.googleapis.com/css?family=Permanent+Marker|PT+Sans:400,700,400italic,700italic|PT+Serif:400,700,400italic,700italic|Gochi+Hand' rel='stylesheet' type='text/css'>

    <script type="text/javascript">
      if(typeof _kmq != "undefined") {
        _kmq.push(['record', 'Visited Learn More Page']);
      }
    </script>
  </head>
  <body <?= $corp_microdata ?>>
    <? include('mkt/static/includes/header-light.php'); ?>

    <div id="content" class="container landing-page">

      <div class="span-24">
        <div class="span-12"><? include('mkt/static/learn-more/intro.html'); ?></div>
        <div class="span-12 last">
          <div id="ytplayer"></div>
        </div>
      </div>

      <div class="span-24">
        <div class="span-17 append-1"><? include('mkt/static/learn-more/main-content.html'); ?></div>
        <div class="span-6 last sidebar">
          <div class="widget contact">
            <h4>Need Help?</h4>
            <p><img src="/mkt/images/team-pics/evan_duxbury_80x80.jpg" alt="" class="avatar" width="80px" height="80px" />We're here to make this easy! Have a free, no obligation chat with one of our friendly outsourcing experts:</p>
            <p>
              Call: <span title="Call us anytime. We're around from 9am - 5pm PST, but you can leave a message anytime and we'll get right back to you ;)">1-888-771-9675</span><br />
              Email: <span><a href="mailto:evan@hiretheworld.com">evan@hiretheworld.com</a></span>
            </p>
          </div>
          <h4>Hear what our customers are saying:</h4>
          <div class="widget">
            <div class="testimonial">
              <p>"The whole process was a lot of fun and I got tons of ideas and concepts that I would never have considered on my own. This is one of the best decisions I made for my business."</p>
              <div class="author">
                <img src="<?=$img_path?>/testimonials/bobbie.png" height="30px" width="30px" class="avatar" alt="">
                <span class="author-name">Bobbie Buckle</span><br/>
                <span class="author-title">Small Business owner &amp; Serial Entrepreneur</span>
              </div>
              <hr />
            </div>
            <div class="testimonial">
              <p>"I was working long hours – trying to figure out my bookkeeping, graphic design, web page maintenance, writing blog articles, SEO and of course patient research. I was blown away, overwhelmed and soon realized I was juggling far more than I could handle."</p>
              <p>"My experience with HiretheWorld has been great. The organization itself has provided phenomenal service while I’ve also been able to find workers who are experts at what they do and can get the job done efficiently and effectively. <strong>I have more time to focus on the things that matter most and what I do best</strong> – working with my patients"</p>
              <div class="author">
                <img src="<?=$img_path?>/learn-more/dr-melanie.jpg" alt="" class="avatar" width="30px" height="30px" />
                <span class="author-name">Dr Mélanie DesChâtelets, MD</span><br/>
                <span class="author-title">Naturopathic Doctor</span>
              </div>
              <hr />
            </div>
            <div class="testimonial last">
              <p>"My online workforce continues to save me time and money. I wish I'd known about HiretheWorld years ago."</p>
              <div class="author">
                <img src="<?=$img_path?>/learn-more/joyce-smith.jpg" alt="" class="avatar" width="30px" height="30px" />
                <span class="author-name">Joyce Smith</span><br/>
                <span class="author-title">CGA, CFP, President &amp; CEO, JASMITH Business Solutions Group</span>
              </div>
            </div>
          </div>
          <div class="widget">
            <ul class="sharing">
              <li></li>
              <li><a href="http://twitter.com/hiretheworld" id="twitter" target="_blank" title="HiretheWorld on Twitter" alt="HiretheWorld on Twitter"></a></li>
              <li><a href="https://www.facebook.com/hiretheworld" id="facebook" target="_blank" title="HiretheWorld on Facebook" alt="HiretheWorld on Facebook"></a></li>
              <li><a href="https://plus.google.com/103333971498824555615/posts" id="googleplus" target="_blank" title="HiretheWorld on Google+" alt="HiretheWorld on Google+"></a></li>
              <li><a href="http://www.youtube.com/hiretheworld" id="youtube" target="_blank" title="HiretheWorld on Youtube" alt="HiretheWorld on Youtube"></a></li>
              <li><a href="http://www.linkedin.com/company/hiretheworld-com" id="linkedin" target="_blank" title="HiretheWorld on LinkedIn" alt="HiretheWorld on LinkedIn"></a></li>
            </ul>
          </div>
<!--           <div class="widget">
            As Featured In:
          <img src="http://dummyimage.com/230x50/ccc/fff&text=Logo" id="logo" alt="" />
          <img src="http://dummyimage.com/230x50/ccc/fff&text=Logo" id="logo" alt="" />
          <img src="http://dummyimage.com/230x50/ccc/fff&text=Logo" id="logo" alt="" />
          <img src="http://dummyimage.com/230x50/ccc/fff&text=Logo" id="logo" alt="" />
          <img src="http://dummyimage.com/230x50/ccc/fff&text=Logo" id="logo" alt="" />
          </div> -->
        </div>
      </div>

      <? include('mkt/static/includes/cta-widget-triple.html'); ?>

    </div>

    <? include('mkt/static/includes/footer-light.php'); ?>

  </body>
</html>

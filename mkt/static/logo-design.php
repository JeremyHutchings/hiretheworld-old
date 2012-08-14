<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"
      xmlns:og="http://ogp.me/ns#"
      xmlns:fb="http://www.facebook.com/2008/fbml"
      xml:lang="en" lang="en">

  <head>
  <?
    $page_title = 'Hire the World&#8217;s Best Logo Designers';
    $page_description = "Start a logo design contest in just 5 minutes and get hundreds of designs from thousands of designers. Find that one design that&#8217;s perfect for you!";
    $current = 'design';
    $category = 'logo';
    $project_type_id = 1;

    include('mkt/static/includes/jquery.html');
    include('mkt/static/includes/tip-tip.html');
    // include('mkt/static/includes/tooltip.html');
    include('mkt/static/includes/logo-sample-pagination.html');

    include('mkt/static/includes/common-meta-tags.php');
  ?>
    <link rel="stylesheet" href="<?=$css_path?>/logo-design.css" type="text/css" />
    <link rel="stylesheet" href="<?=$css_path?>/did-you-know.css" type="text/css" />
  </head>

  <body <?= $corp_microdata ?>>
    <? include('mkt/static/includes/header.php'); ?>
    <div id="content" >
      <div class="container contests">
        <div class="span-24 top-box">
          <div class="center">
            <h1>Hire the World's Best Logo Designers</h1>
            <h2 class="sub">Starting at just $265, you can get over 100 finished logo concepts<br /> for your business</h2>
          </div>
          <div class="span-13 append-1 prepend-top">
            <p class="small">Whether you're a start up venture or a home based business, every operation needs a logo.  But how do you get a great logo at an amazing price?  By running a logo design contest for your business!  You get:</p>

            <ul class="small">
              <li><em>Great Value:</em> Our global community of professional designers will submit hundreds of logos customized to your personal preference, but you <strong>only pay for the one perfect logo</strong> you love.</li>
              <li><em>Fast Results:</em> <strong>Within hours</strong> from starting your design contest you'll start getting great looking logos customized for your business.</li>
              <li><em>Risk Free Process:</em> Since you get to choose from multiple designers you don't have to worry about not getting the style you like.  In addition, your contest is backed by our <strong>100% Satisfaction Guarantee</strong>.</li>
            </ul>

            <div class="quiet prepend-top">
              <p class="small">As featured in:<br/>
              <img src="<?=$img_path?>/generic/as-featured-in.png"/>
              </p>
            </div>

          </div>

          <div class="span-10 last center prepend-top">
            <div class="logo-sample center append-bottom">
              <h3 class="small">Sample Logo Designs</h3>
            </div>
            <div class="pagination last links center">
              <span class="current white-slide" name="url('<?=$img_path?>/generic/sample-logo-ElToroLoco.png')">1</span>
              <span class="white-slide" name="url('<?=$img_path?>/generic/sample-logo-OMGBuying.png')">2</span>
              <span class="yellow-slide" name="url('<?=$img_path?>/generic/sample-logo-Playerize.png')">3</span>
              <span class="black-slide" name="url('<?=$img_path?>/generic/sample-logo-Infinity.png')">4</span>
              <span class="white-slide" name="url('<?=$img_path?>/generic/sample-logo-RHMassageTherapy.png')">5</span>
            </div>
            <h5>Join our thousands of satisfied customers...</h5>
            <a class="action medium" href="/designtourney/projects/new/?pti=<?= $project_type_id ?>&amp;step=2">Get Your Perfect Logo Now!</a>
          </div>
        </div>

        <div class="mini-how-it-works button-container silver span-24 append-bottom">
          <div class="top span-24">
            <h3 class="small">You can run a Logo design contests in three simple steps:</h3>
            <img src="<?=$img_path?>/satisfaction-guarantee.png" class="guarantee" alt="100% satisfaction guarantee by HiretheWorld"/>
          </div>
          <div class="bottom span-24">
            <ol>
              <li>
                <div class="number">1</div>
                <div class="text">Take 5 minutes to tell our designers exactly what you want. <br/>
                <span class="tip-bottom" title="The design brief requires you to fill in some basic information to help our designers create your perfect design. This process is simple and takes less than 5 minutes. It includes: <br/>
                <ul><li>Choosing your preferred design style and describing some basic information about your organization and target audience </li>
                <li>Selecting a budget and timeline for your design project</li></ul>"><a href="<?= site_url('how-it-works/contests-employers') ?>">More details here</a></span>
                </div>
              </li>
              <li>
                <div class="number">2</div>
                <div class="text">Within hours you start to receive logos and can provide feedback. <br/>
                <span class="tip-bottom" title="Once your contest starts you'll begin receiving custom designs within hours.
                Tell our community which designs you like and which ones you don't with our easy star rating feedback system.
                The community will adapt their designs to your preferences.<br/><br/>
                We find that a lot of our customers find it difficult to describe what they like, but know almost immediately what they don't like, that's part of the advantage of the HiretheWorld design process."><a href="<?= site_url('how-it-works/contests-employers') ?>">More details here</a></span>
                </div>
              </li>
              <li>
                <div class="number">3</div>
                <div class="text">Once you have your perfect logo, download it and use it immediately. <br/>
                <span class="tip-bottom" title="At the end of the contest you select your winning design and download the original vector files.
                  You may also continue working with the designer for a few finishing touches or hire the designer directly for other design projects you may need to get done. "><a href="<?= site_url('how-it-works/contests-employers') ?>">More details here</a></span>
                </div>
              </li>
            </ol>
          </div>
        </div>

        <div class="span-24 testimonials append-bottom">
          <h3>Check out what some of our happy customers are saying...</h3>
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
          <a href="/designtourney/project/Hiretheworld.com/entries/173/">
            <div class="span-8">
              <div class="logo center">
                <img src="<?=$img_path?>/testimonials/testimonials-hiretheworld.png" width="262" height="60"/>
              </div>
              <div class="span-8 last prepend-top contest-info">
                <img src="<?=$img_path?>/testimonials/terry.png" height="50" width="50" class="owner-pic"/>
                <div class="span-2 name">Terry Beech</div>
                <div class="span-4 last details center">
                  <div class="paid span-2">
                    <div class="unit">paid</div>
                    <div class="amount">$265</div>
                  </div>
                  <div class="designs span-2 last">
                    <div class="unit">designs</div>
                    <div class="amount">301</div>
                  </div>
                </div>
              </div>
              <div class="span-8 last quotebox">
                <div class="span-7 last quote">
                "We have an amazing full time graphic designer, but even she can't realistically compete against the thousands of designers in our community. A design contest is simply a better process."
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

        <div class="button-container center">
          <a class="action large" href="/designtourney/projects/new/?pti=<?= $project_type_id ?>&amp;step=2">Get Your Perfect Logo Now!</a>
        </div>

        <div class="span-24 examples">
          <h3>Great Logo Designs Purchased Through the Logo Contest Process:</h3>
          <div class="span-12 example-logo">
            <a href="/designtourney/project/Goldy-Toys-Logo/entries/434">
              <img src="<?=$img_path?>/generic/case-studies-goldytoys.png"/>
            </a>
          </div>
          <div class="span-12 example-logo last">
            <a href="/designtourney/project/Logo-for-online-retail-aggregator-website/entries/573">
              <img src="<?=$img_path?>/generic/case-studies-lovethestore.png"/>
            </a>
            </a>
          </div>
          <div class="span-12 example-logo">
            <a href="/designtourney/project/Whistler-Capital-Conference/entries/372/">
              <img src="<?=$img_path?>/generic/case-studies-WhistlerConference.png"/>
            </a>
          </div>
          <div class="span-12 example-logo last">
            <a href="/designtourney/project/Music-of-the-Nineties-Logo/entries/386">
              <img src="<?=$img_path?>/generic/case-studies-musicofthe90s.png"/>
            </a>
          </div>
        </div>

        <div class="button-container center">
          <a class="action large" href="/designtourney/projects/new/?pti=<?= $project_type_id ?>&amp;step=2">Get Your Perfect Logo Now!</a>
        </div>

        <div class="span-24 recent-contests append-bottom">
          <h3>Recent Logo Contests</h3>

          <? include('mkt/static/includes/contests/sample-contests-list.php'); ?>

        </div>
       <? include('mkt/static/includes/did-you-know-design.php'); ?>
        <div class="span-24 questions append-bottom prepend-top">
          <h3>Frequently Asked Questions about how to get your own unique logo design:</h3>
          <div class="span-12 append-bottom">
            <strong>Can I use the same design contest process for more than just logo design?</strong><br />
            <span class="blue-exclamation">Yes!</span>
            We've had many happy customers use our process to create great business websites as well as business cards and stationery.  Check out other types of design contests below.
          </div>
          <div class="span-12 last append-bottom">
            <strong>How many design entries will I get to choose from?</strong><br />
            At the moment we average over 125 designs per contest.  This number varies depending on the prize amount and goes up dramatically if you are actively providing quality feedback.  More feedback = more designs!
          </div>
          <div class="span-12">
            <strong>If I just want to work with one designer, is that ok?</strong><br />
            <span class="blue-exclamation">Yes!</span>
            If you have a favorite graphic designer that you would like to have dedicate his full time to your logo project, you can do that by either hiring them directly via their profile or by posting a project and inviting them to apply.
          </div>
          <div class="span-12 last">
            <strong>I really like a specific concept, but need to get a few tweaks done... is that ok?</strong><br />
            <span class="blue-exclamation">Yes!</span>
            After you select the winner of your contest you can ask for finishing touches from the winning designer until you are 100% satisfied.
          </div>
        </div>

        <div class="center">
          <a class="action large" href="/designtourney/projects/new/?pti=<?= $project_type_id ?>&amp;step=2">Get Your Perfect Logo Now!</a>
        </div>

      </div> <!-- end container  -->
    </div>
    <? include('mkt/static/includes/footer.php'); ?>

  </body>
</html>


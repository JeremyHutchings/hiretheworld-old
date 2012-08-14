<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"
      xmlns:og="http://ogp.me/ns#"
      xmlns:fb="http://www.facebook.com/2008/fbml"
      xml:lang="en" lang="en">

  <head>
  <?
    $page_title = 'How It Works: Pricing';
    $page_description = '';
    $current = 'pricing';
    include('mkt/static/includes/common-meta-tags.php');
  ?>
    <link rel="stylesheet" type="text/css" href="<?=$css_path?>/pricing.css" />
    <link rel="stylesheet" href="<?=$css_path?>/did-you-know.css" type="text/css" />
    <link rel="stylesheet" type="text/css" href="<?=$css_path?>/contact-us.css" />

  </head>

  <body>
    <? include('mkt/static/includes/header.php'); ?>
    <div id="content" class="<?=$current?>">
      <div id="pricing" class="container">
        <div class="span-24 page-head">
          <div class="span-15">
            <h1>Pricing</h1>
          </div>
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
        </div>

        <div class="span-24 contest frame border">
          <h2>Start a Graphic Design Contest</h2>
          <p>A "<strong>Design Contest</strong>" is a fun and easy tool we've developed that helps you engage our entire design community simultaneously. The pricing below includes a starting prize amount and is inclusive of all required fees.</p>

          <div class="span-24 prepend-top append-bottom did-you-know">
            <table class="span-24">
              <tr>
                <td id="logo-design">
                  <div class="price-265"></div>
                  <a class="container-block" href="<?= site_url('logo-design') ?>"><b>Logo Design</b><img src="/mkt/images/how-it-works/did-you-know/did-you-know-logo.png" /></a>
                </td>
                <td id="web-design">
                  <div class="price-665"></div>
                  <a class="container-block" href="<?= site_url('website-design') ?>"><b>Website Design</b><img src="/mkt/images/how-it-works/did-you-know/did-you-know-web.png" /></a>
                </td>
                <td id="stationery-design" class="last">
                  <div class="price-265"></div>
                  <a class="container-block" href="<?= site_url('business-card-design') ?>"><b>Business Card Design</b><img src="/mkt/images/how-it-works/did-you-know/did-you-know-stationery.png" /></a>
                </td>
              </tr>
              <tr class="bottom">
                <td id="book-cover-design">
                  <div class="price-365"></div>
                  <a class="container-block" href="<?= site_url('book-cover-design') ?>"><b>Book Cover Design</b><img src="/mkt/images/how-it-works/did-you-know/did-you-know-book.png" /></a>
                </td>
                <td id="print-design">
                  <div class="price-365"></div>
                  <a class="container-block" href="<?= site_url('print-design') ?>"><b>Print Design</b><img src="/mkt/images/how-it-works/did-you-know/did-you-know-print.png" /></a>
                </td>
                <td id="packaging-design" class="last">
                  <div class="price-565"></div>
                  <a class="container-block" href="<?= site_url('packaging-design') ?>"><b>Packaging Design</b><img src="/mkt/images/how-it-works/did-you-know/did-you-know-packaging.png" /></a>
                </td>
              </tr>
            </table>
          </div>
          <div class="did-you-know empty hidden">
            <table class="span-24">
              <tr>
                <td id="clothing">
                  <div class="price-265"></div>
                  <a class="container-block" href="<?= site_url('graphic-design') ?>"><b>Clothing</b></a>
                </td>
                <td id="twitter">
                  <div class="price-265"></div>
                  <a class="container-block" href="<?= site_url('graphic-design') ?>"><b>Twitter Background</b></a>
                </td>
                <td id="buttons" class="last">
                  <div class="price-265"></div>
                  <a class="container-block" href="<?= site_url('graphic-design') ?>"><b>Buttons &amp; Icons</b></a>
                </td>
              </tr>
              <tr class="bottom">
                <td id="banner">
                  <div class="price-265"></div>
                  <a class="container-block" href="<?= site_url('graphic-design') ?>"><b>Banner Ad</b></a>
                </td>
                <td id="custom">
                  <div class="price-265"></div>
                  <a class="container-block" href="<?= site_url('graphic-design') ?>"><b>Custom</b></a>
                </td>
                <td id="none" class="last">
                </td>
              </tr>
            </table>
          </div>
          <div class="center">
            <a href="#" class="more-design"><b>More Design Contests</b></a>
            <hr class="space">
            <a href="<?= site_url('designtourney/projects/new') ?>" class="action large">Start a Contest</a>
          </div>
          <hr class="space">
          <hr/>
          <div class="span-11 button-container silver about">
            <img src="/application/images/100percent-satisfaction-guarantee-ribbon.png" alt="100% Satisfaction Guaranteed" class="garuntee"/>
            <p>If your contest does not receive at least 25 submissions, we will refund 100% of the prize. If your contest receives 25+ submissions but you are not satisfied with the results, we will refund 85% of the prize.</p>
          </div>
          <div class="span-11 right button-container silver about">
            <img src="/mkt/images/pricing/phone.png" alt="Contact Us!" class="phone"/>
            <p>Aren't sure how to start? Give us a call.<br/>We're always happy to hear from you.<br/><b>1-888-771-9675</b></p>
          </div>
        </div>

        <div class="span-24 frame border projects">
          <h2>Hire a Designer</h2>
          <div class="span-10">
            <div class="span-6 paper">
              <div class="paper-badge"></div>
              <div class="span-6 paper-text">
                <p class="paper-title">Did you know? You<br/>can now work with an<br/>individual designer on<br/>your own custom project and it's <b>100% free</b>!</p>
                <p>No surprises or hidden fees, the price you negotiate with your worker is what you pay.</p>
                <p>Our design community contributes both their time and a small part of their earnings to help us develop new tools to make working online even better.</p>
              </div>
           </div>
          </div>
          <div class="span-14 last projects-right">
            <a href="<?= site_url('start-a-design-project') ?>" class="action large">Start a Design Project</a>
          </div>
        </div>

      </div> <!-- end container  -->
    </div>
    <? include('mkt/static/includes/footer.php'); ?>
    <? include('application/views/includes/olark.php'); ?>
  </body>

  <script type="text/javascript">
    $(function() {
      $('.more-design').click(function(ev){
        ev.preventDefault();
        $('.did-you-know.empty').show();
        $(this).hide();
      });
    });
  </script>

</html>


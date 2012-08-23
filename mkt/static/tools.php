<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"
      xmlns:og="http://ogp.me/ns#"
      xmlns:fb="http://www.facebook.com/2008/fbml"
      xml:lang="en" lang="en">

  <head>
  <?
    $page_title = 'Tools';
    $page_description = 'HiretheWorld Outsourcing Tools: Virtual Design Studio, your automatic billing and management tool for hourly work.';
    $current = 'tools';
    include('mkt/static/includes/common-meta-tags.php');
  ?>
    <link rel="stylesheet" type="text/css" href="<?=$css_path?>/tools.css" />
    <link rel="stylesheet" type="text/css" href="<?=$css_path?>/contact-us.css" />

  </head>

  <body>
    <? include('mkt/static/includes/header.php'); ?>
    <div id="content" class="<?=$current?>">
      <div id="tools" class="container">
        <div class="span-24 page-head">
          <div class="span-15">
            <h1>Tools</h1>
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
        <div class="span-24 frame border virtual-office">
          <div class="span-24 top">
            <h2>Virtual Design Studio</h2>
            <p>Your automatic billing tool<br/>for hourly work.</p>
            <a href="https://s3.amazonaws.com/htw/static/virtual_design_studio.msi" class="action medium multi-click">Download Now<b><p class="small">For Windows</p></a>
            <p class="also-available">Also available for <a href="https://s3.amazonaws.com/htw/static/virtual_design_studio.tar.gz">Linux</a> and <a href="https://s3.amazonaws.com/htw/static/virtual_design_studio.dmg">Mac OS X</a>
          </div>
          <hr/>
          <div class="span-24 vo-details">
            <div class="span-6 auto">
              <h3>AutoBilling</h3>
              <p>Employers are billed weekly for the hours you recorded in the Virtual Design Studio. No more uncertainty about when you'll be paid.</p>
            </div>
            <div class="span-6 guaranteed">
              <h3>Guaranteed Payment</h3>
              <p>Payment is guaranteed for hours recorded in the Virtual Design Studio so you can work with confidence.</p>
            </div>
            <div class="span-6 relationship last">
              <h3>Stronger Employer Relationships</h3>
              <p>Share and discuss screenshots as work is completed to correct misunderstandings and deliver awesome results.</p>
            </div>
          </div>
        </div>
        <div class="span-24 about">
          <p>For Windows: Windows XP or higher (XP, Vista, 7, 8, Server 2003, Server 2008, or Server 2012) and Java 1.6 or higher (Java SE 6, or Java SE 7)</p>
          <p>For Mac: Snow Leopard, Lion, Mountain Lion, or updated 64 bit Leopard</p>
          <p>For Others(Linux, BSD, Solaris, etc.): Java 1.6 or higher</p>
        </div>
      </div> <!-- end container  -->
    </div>
    <? include('mkt/static/includes/footer.php'); ?>
  </body>
</html>


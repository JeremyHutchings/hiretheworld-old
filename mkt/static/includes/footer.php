<div class="nav-footer prepend-top">
  <div class="footer-top-bg">
    <div class="container">
      <div class="footer-top span-24">
        <span class="span-7 logo">
          <a href="<?= site_url('') ?>" class="logo"><img class="logo" src="<?= site_url('mkt/images/logo-footer.png') ?>" alt="htw-logo"/></a>
        </span>
          <b class="span-4">Press</b>
          <b class="span-4">Help</b>
          <b class="span-4">Community</b>
          <b class="span-3">Socialize</b>
      </div>
    </div>
  </div>
  <div class="footer-bottom-bg">
    <div class="container" style="position: relative;">
      <div class="span-6 mkt-text">
        <p>Currently active in <? include('mkt/static/includes/credibility_numbers/countries.txt') ?> countries, HiretheWorld is an award winning, online resource that connects a network of thousands of creative professionals with employers on a global scale.</p>
        <p>The HiretheWorld small business suite allows entrepreneurs to quickly, easily and affordably get <a href="<?= site_url('graphic-design/examples/all') ?>">professional quality designs for their websites and logos</a>.</p>
      </div>
      <div class="span-16 last footer-mid-top">
        <ul class="span-4">
          <li><a href="<?= site_url('blog/about-us') ?>">About Us</a></li>
          <? if (isset($type) && $type == 'designer'): ?>
            <li><a href="<?= site_url('blog/category/designers') ?>">Blog</a></li>
          <? else: ?>
            <li><a href="<?= site_url('blog') ?>">Blog</a></li>
          <? endif ?>
          <li><a href="<?= site_url('blog/category/press-release') ?>">Press Releases</a></li>
          <li><a href="<?= site_url('blog/media-center') ?>">Media Kit</a></li>
        </ul>
        <ul class="span-4">
          <li><a href="http://hiretheworld.zendesk.com" target="_blank">Help Center</a></li>
          <li><a href="<?= site_url('tools') ?>">Virtual Design Studio</a></li>
          <li><a href="<?= site_url('referrals/affiliate-program') ?>">Affiliate Program</a></li>
          <li><a href="<?= site_url('contact-us') ?>">Contact Us</a></li>
        </ul>
        <ul class="span-4">
          <li><a href="<?= site_url('forum') ?>">Forum</a></li>
          <li><a href="<?= site_url('browse/people/') ?>">Browse Designers</a></li>
          <li><a href="<?= site_url('skills/') ?>">Browse Skills</a></li>
          <li><a href="<?= site_url('browse/projects/') ?>">Browse Projects</a></li>
        </ul>
        <ul class="span-3 sharing last">
          <li><a href="http://twitter.com/#!/hiretheworld" id="twitter" target="_blank">Twitter</a></li>
          <li><a href="https://www.facebook.com/hiretheworld" id="facebook" target="_blank">Facebook</a></li>
          <li><a href="https://plus.google.com/103333971498824555615/posts" id="googleplus" target="_blank" rel="publisher">Google+</a></li>
          <li><a href="http://www.youtube.com/hiretheworld" id="youtube" target="_blank">YouTube</a></li>
          <li><a href="http://www.linkedin.com/company/hiretheworld-com" id="linkedin" target="_blank">LinkedIn</a></li>
        </ul>
      </div>
      <hr />
      <div class="span-16 last footer-mid-bottom">
        <ul class="span-4 ">
          <li><a href="<?= site_url('graphic-design/examples/all') ?>">Design Contest Examples</a></li>
          <li><a href="<?= site_url('start-a-design-project') ?>">Start a Design Project</a></li>
        </ul>
        <ul class="span-4 ">
          <li><a href="<?= site_url('book-cover-design') ?>">Book Cover Design</a></li>
          <li><a href="<?= site_url('nanaimo-logo-design-contest/') ?>">Nanaimo Logo Design</a></li>
        </ul>
      </div>
      <div id="copyright" class="span-24 last footer-mid-htwinfo">
        <hr /><br/>
        <span class="span-4">&copy; Copyright 2012 HiretheWorld</span>
        <span class="span-4"><a href="http://www.vanmade.ca/" taget="_blank">Proudly made in Vancouver</a></span>
        <span class="span-3 right"><a href="http://hiretheworld.zendesk.com/entries/20691726-what-is-hiretheworld-s-privacy-policy" target="_blank">Privacy Policy</a></span>
      </div>
    </div>
  </div>
</div>
<?
  if( $_SERVER['REMOTE_ADDR'] != '24.84.201.210' && ENVIRONMENT == 'production' )
  {
    include('mkt/static/includes/google-analytics.html');
    include('mkt/static/includes/crazy-egg.html');
  }
?>
    <!-- Google Code for Design contest landing page -->
    <!-- Remarketing tags may not be associated with personally identifiable information or placed on pages related to sensitive categories. For instructions on adding this tag and more information on the above requirements, read the setup guide: google.com/ads/remarketingsetup -->
    <script type="text/javascript">
    /* <![CDATA[ */
    var google_conversion_id = 1025899625;
    var google_conversion_label = "1AWaCImQ9AIQ6fiX6QM";
    var google_custom_params = window.google_tag_params;
    var google_remarketing_only = true;
    /* ]]> */
    </script>
    <script type="text/javascript" src="//www.googleadservices.com/pagead/conversion.js">
    </script>
    <noscript>
    <div style="display:inline;">
    <img height="1" width="1" style="border-style:none;" alt="" src="//googleads.g.doubleclick.net/pagead/viewthroughconversion/1025899625/?value=0&amp;label=1AWaCImQ9AIQ6fiX6QM&amp;guid=ON&amp;script=0"/>
    </div>
    </noscript>
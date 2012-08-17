<div class="nav-footer prepend-top">
  <div class="footer-top-bg">
    <div class="container">
      <div class="footer-top span-24">
        <? if(!empty($external_domain)): ?>
        <div class="external-domain">
          <p><?=$external_domain ?>
           <b> Powered By</b>
         </p>
        </div>
      <? endif ?>
        <span class="span-7 logo">
          <a href="<?= site_url('') ?>" class="logo"><img class="logo" src="<?= site_url('mkt/images/logo-footer.png') ?>" alt="htw-logo"/></a>
        </span>
      </div>
    </div>
  </div>
  <div class="footer-bottom-bg">
    <div class="container" style="position: relative;">
      <div class="span-6 mkt-text">
        <p>Currently active in <? include('mkt/static/includes/credibility_numbers/countries.txt') ?> countries, HiretheWorld is an award winning, online resource that connects a network of thousands of creative professionals with employers on a global scale.</p>
      </div>
      <div id="copyright" class="span-16 last footer-mid-htwinfo" style="padding-top: 2em;">
        <span class="span-12">&copy; Copyright 2012 HiretheWorld</span>
        <a style="display: inline;" href="http://hiretheworld.zendesk.com/entries/20691726-what-is-hiretheworld-s-privacy-policy" target="_blank">Privacy Policy</a> |
        <a style="display: inline;" href="http://hiretheworld.zendesk.com/" target="_blank">Help</a>
      </div>
    </div>
  </div>
</div>
<?
  if( $_SERVER['REMOTE_ADDR'] != '24.84.201.210' && ENVIRONMENT == 'production' )
  {
    if (empty($external_domain)) {
      // Only output this is we're on the hiretheworld.com mkt wrapper
      include('mkt/static/includes/google-analytics.html');
    }
    include('mkt/static/includes/crazy-egg.html');
  }
?>

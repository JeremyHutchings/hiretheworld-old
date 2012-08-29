<div class="span12 footer">
  <div class="row">
    <div class="span12">
      <div class="row">
        <a href="<?=site_url('') ?>"><div class="brand span3"></div></a>
        <b class="span2 hidden-phone">PRESS</b>
        <b class="span2 hidden-phone">HELP</b>
        <b class="span2 hidden-phone">COMMUNITY</b>
        <b class="span3 hidden-phone">SOCIALIZE</b>
      </div>
    </div>
  </div>
  <div class="row">
    <div class="span12">
      <div class="row">
        <ul class="span3">
          <li><a href="<?= site_url('how-it-works/contests-employers') ?>">How it Works</a></li>
          <li><a href="<?= site_url('graphic-design/examples/all') ?>">Design Gallery</a></li>
          <li><a href="<?= site_url('designtourney/projects/new/') ?>">Pricing</a></li>
        </ul>
        <ul class="span2">
          <li class="title visible-phone"><b class="span2">PRESS</b></li>
          <li><a href="<?= site_url('blog/about-us') ?>">About Us</a></li>
          <? if (isset($type) && $type == 'designer'): ?>
            <li><a href="<?= site_url('blog/category/designers') ?>">Blog</a></li>
          <? else: ?>
            <li><a href="<?= site_url('blog') ?>">Blog</a></li>
          <? endif ?>
          <li><a href="<?= site_url('blog/category/press-release') ?>">Press Releases</a></li>
          <li><a href="<?= site_url('blog/media-center') ?>">Media Kit</a></li>
        </ul>
        <ul class="span2">
          <li class="title visible-phone"><b class="span2">HELP</b></li>
          <li><a href="http://hiretheworld.zendesk.com" target="_blank">Help Center</a></li>
          <li><a href="<?= site_url('tools') ?>">Virtual Design Studio</a></li>
          <li><a href="<?= site_url('referrals/affiliate-program') ?>">Affiliate Program</a></li>
          <li><a href="<?= site_url('contact-us') ?>">Contact Us</a></li>
        </ul>
        <ul class="span2">
          <li class="title visible-phone"><b class="span2">COMMUNITY</b></li>
          <li><a href="<?= site_url('forum') ?>">Forum</a></li>
          <li><a href="<?= site_url('browse/people/') ?>">Browse Designers</a></li>
          <li><a href="<?= site_url('skills/') ?>">Browse Skills</a></li>
          <li><a href="<?= site_url('browse/projects/') ?>">Browse Projects</a></li>
        </ul>
        <ul class="span2 sharing">
          <li class="title visible-phone"><b class="span2">SOCIALIZE</b></li>
          <li><a href="http://twitter.com/#!/hiretheworld" class="twitter" target="_blank">Twitter</a></li>
          <li><a href="https://www.facebook.com/hiretheworld" class="facebook" target="_blank">Facebook</a></li>
          <li><a href="https://plus.google.com/103333971498824555615/posts" class="googleplus" target="_blank" rel="publisher">Google+</a></li>
          <li><a href="http://www.youtube.com/hiretheworld" class="youtube" target="_blank">YouTube</a></li>
          <li><a href="http://www.linkedin.com/company/hiretheworld-com" class="linkedin" target="_blank">LinkedIn</a></li>
        </ul>
      </div>
      <div class="row">
        <div id="copyright" class="span12 footer-bottom">
          <div class="row">
            <span class="span3">&copy; COPYWRITE 2012 HIRETHEWORLD.COM</span>
            <span class="span3"><a href="http://www.vanmade.ca/" taget="_blank">Proudly made in Vancouver</a></span>
            <span class="span2 pull-right"><a href="http://hiretheworld.zendesk.com/entries/20691726-what-is-hiretheworld-s-privacy-policy" target="_blank">Privacy Policy</a></span>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="span8 footer-bottom">
          <div class="row">
            <ul class="span2">
              <li><a href="<?= site_url('graphic-design/examples/all') ?>">Design Contest Examples</a></li>
              <li><a href="<?= site_url('start-a-design-project') ?>">Start a Design Project</a></li>
            </ul>
            <ul class="span2">
              <li><a href="<?= site_url('book-cover-design') ?>">Book Cover Design</a></li>
              <li><a href="<?= site_url('nanaimo-logo-design-contest/') ?>">Nanaimo Logo Design</a></li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
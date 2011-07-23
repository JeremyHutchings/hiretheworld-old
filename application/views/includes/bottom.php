<?
  if ($this->auth_user->loggedIn())
  {
    // if logged in...
?>
<div id="footer">
  <div id="banner">
    <div class="span-6 logo">
      <a href="<?= HTW ?>"><img src="<?= site_url('application/images/htw-logo.png') ?>" alt="hire the world logo" /></a>
    </div>
    <div class="span-6 social">
      <a href="http://www.facebook.com/hiretheworld"><img src="<?= site_url('application/images/icons-social-media-facebook.png') ?>" alt="facebook icon" /><img src="<?= site_url('application/images/facebook-us.png') ?>" alt="twitter icon" onMouseOver="src='<?= site_url('application/images/facebook-us-hover.png') ?>'" onMouseOut="src='<?= site_url('application/images/facebook-us.png') ?>'" /></a>
    </div>
    <div class="span-6 social">
      <a href="http://www.twitter.com/hiretheworld"><img src="<?= site_url('application/images/icons-social-media-twitter.png') ?>" alt="twitter icon" /><img src="<?= site_url('application/images/tweet-us.png') ?>" alt="twitter icon" onMouseOver="src='<?= site_url('application/images/tweet-us-hover.png') ?>'" onMouseOut="src='<?= site_url('application/images/tweet-us.png') ?>'" /></a>
    </div>
  </div>
  <div id="sitemap">
    <div id="navigation">
      <div class="span-5 general">
        <ul>
          <li><a href="<?= HTW.'how-it-works/' ?>">HOW IT WORKS</a></li>
          <li><a href="<?= HTW.'blog/' ?>" target="_blank">BLOG</a></li>
          <li><a href="<?= HTW.'careers/' ?>" target="_blank">CAREERS</a></li>
          <li><a href="http://hiretheworld.zendesk.com" target="_blank">HELP CENTER</a></li>
          <li><a href="<?= HTW.'contact-us/' ?>">CONTACT US</a></li>
        </ul>
      </div>
      <div class="span-5 contests">
        <ul>
          <li class="heading">DESIGN CONTESTS</li>
          <li><a href="<?= HTW.'designtourney/projects/list/identity/logo/1/1/' ?>">Logo</a></li>
          <li><a href="<?= HTW.'designtourney/projects/list/web/small-website/4/1/' ?>">Website</a></li>
          <li><a href="<?= HTW.'designtourney/projects/list/print/print/17/1/' ?>">Print Advertising</a></li>
          <li><a href="<?= HTW.'designtourney/projects/list/clothing/chest-wear/22/1/' ?>">Clothing</a></li>
          <li><a href="<?= HTW.'designtourney/projects/list/identity/stationery/13/1/' ?>">Stationery</a></li>
          <li><a href="<?= HTW.'designtourney/projects/' ?>">More&hellip;</a></li>
        </ul>
      </div>
      <? if (false): ?>
      <div class="span-5 contests">
        <ul>
          <li class="heading">VIDEO CONTESTS</li>
          <li><a href="<?= HTW.'users/register/?start-a-contest=1' ?>">Information</a></li>
          <li><a href="<?= HTW.'designtourney/projects/open/' ?>">How-to</a></li>
          <li><a href="<?= HTW.'designtourney/projects/' ?>">Community</a></li>
          <li><a href="<?= HTW.'users/register/?start-a-contest=1' ?>">Viral</a></li>
          <li><a href="<?= HTW.'designtourney/projects/' ?>">More&hellip;</a></li>
        </ul>
      </div>
      <div class="span-5 contests">
        <ul>
          <li class="heading">IDEA CONTESTS</li>
          <li><a href="<?= HTW.'users/register/?start-a-contest=1' ?>">Business Naming</a></li>
          <li><a href="<?= HTW.'designtourney/projects/open/' ?>">Domain Name Search</a></li>
          <li><a href="<?= HTW.'designtourney/projects/' ?>">Concept Competition</a></li>
          <li><a href="<?= HTW.'users/register/?start-a-contest=1' ?>">Group Problem Solving</a></li>
          <li><a href="<?= HTW.'designtourney/projects/' ?>">More&hellip;</a></li>
        </ul>
      </div>
      <div class="span-4 contests last">
        <ul>
          <li class="heading">FREELANCE JOBS</li>
          <? if ( isset( $footer_jobs ) ): ?>
            <? foreach ($footer_jobs as $job): ?>
              <li><a href="<?= HTW.'freelance/jobs/view/'.$job->id ?>"><?= _htmltransform($job->title) ?></a></li>
            <? endforeach ?>
          <? endif; ?>
          <li><a href="<?= HTW.'freelance/jobs/browse-by-category/ ' ?>">More&hellip;</a></li>
        </ul>
      </div>
      <? endif; ?>
      <span class="span-24 prepend-top" id="copyright">
        Copyright HiretheWorld.com 2011
      </span>
    </div>
  </div>
</div>
<?
  } // if logged in
  else
  {
    // if not logged in

    // load marketing footer
    $current = 'browse';
    include('mkt/static/includes/common_variables.php');
    include('mkt/static/includes/footer.php');
  }
?>
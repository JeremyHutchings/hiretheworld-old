<div id="new-project">
  <div id="header-yellow">
    <div class="container">
      <h1>Select Your Contest Type:</h1>
      <div class="coming-soon-arrow">
        <img src="<?= site_url('application/images/coming-soon-arrow.png') ?>" alt="coming soon arrow" />
      </div>
      <div id="sub-tabs" class="icons">
        <ul>
          <li class="design"><a href="<?= site_url('designtourney/projects/new/') ?>">Design Contests</a></li>
          <li class="idea"><a href="<?= site_url('idea-contests/projects/new/') ?>">Idea Contests</a></li>
          <li class="current video"><a href="<?= site_url('viral-contests/contests/new/') ?>">Video Contests</a></li>
          <li class="sound"><a href="#">Sound Contests</a></li>
        </ul>
      </div>
    </div>
  </div>
  <div id="content" class="prepend-top">
    <div class="container">
      <h2 class="prepend-top append-bottom">Choose the video project you want to get started:</h2>
      <div class="span-11">
        <div class="portalBlock choice">
          <div class="portalHeader">
            Video Contest
          </div>
          <div class="portalContent">
            <ul class="benefits">
              <li>How-to Videos, Information Videos, Comedy Videos&hellip;</li>
              <li>Get Videos from Hundred of Professional Videographers</li>
              <li>Gain 100% Ownership of the Rights to Your Video</li>
              <li>The process is Fast, Effective, and Fun!</li>
            </ul>
            <p class="fee">
              Listing fee is 20% of the total prize amount.
            </p>
            <? if ( false ): // disable video contests for now ?>
              <a href="<?= site_url('viral-contests/contests/create/video') ?>" class="action large right"><span class="direction">Start a Video Contest</span></a>
            <? else: ?>
              <div class="align-right bold">
                Coming Soon!
              </div>
            <? endif; ?>
          </div>
        </div>
      </div>
      <div class="span-11 prepend-2 last">
        <div class="portalBlock choice">
          <div class="portalHeader">
            Viral Video Contest
          </div>
          <div class="portalContent">
            <ul class="benefits">
              <li>A Viral Video Campaign that Never Ends</li>
              <li>Customized Analytic Tracking for Your Audience</li>
              <li>Geo-targeted promotion Criteria</li>
              <li>Only Videos Approved by You Will Go Public</li>
              <li>Incentivize Contestants to Share Their Videos</li>
            </ul>
            <p class="fee">
              Listing fee is 20% of the total prize amount.
            </p>
            <a href="<?= site_url('viral-contests/contests/create/viral') ?>" class="action right"><span class="direction">Start a Viral Video Contest</span></a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

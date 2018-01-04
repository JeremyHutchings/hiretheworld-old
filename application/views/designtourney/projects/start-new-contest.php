<div id="coming-soon-announcement" class="modal hide">
  <p class="modal-body">
    HiretheWorld.com is undergoing a revamp of our services and payment systems and will re-open in the new year. If you're interested in designing for us, please <a href="<?= site_url('users/signup') ?>">sign up</a>. If you're interested in working with us, please <a href="<?= site_url('contact-us') ?>">contact us</a>. 
  </p>
</div>
<div id="start-new-contest">
  <div class="container">
    <!--- Page Header Starts -->
    <div class="page-header">
      <div class="row">
        <h1 class="span10">Post Your Design Contest</h1>
        <div class="span2 text-right guarantee-badge">
          <img src="https://ddx0up2kmekjw.cloudfront.net/images/new-wrapper/money-back.png" alt="100% Money Back Guarantee" />
        </div>

      </div>
    </div>

    <!-- Progress Steps Start -->
    <div class="row" id="steps">
      <div class="active span">
        <span class="step first">1</span>
        What Do You Want?
      </div>
      <div class="inactive span">
        <span class="step">2</span>
        Design Brief
      </div>
      <div class="inactive span">
        <span class="step">3</span>
        Review &amp; Finalize
      </div>
    </div>

    <!-- Select a project type -->
    <div class="row" id="project-types">
      <div class="span12">
        <div class="well well-white" id="brief-data">
          <div class="row">
            <div class="span11">
              <h3>Choose a Project Type</h3>
            </div>
          </div>
          <? require_once('mkt/static/new-wrapper/includes/contest-types.php'); ?>
        </div>

        <!-- Contact Us -->
        <div class="row tips" id="contact-us">
          <p class="span2 offset3 handwriting slanted arrow-right-on-bb visible-desktop">
                Got questions?
          <p class="span3 text-center" style="margin-left: -15px">
            <a href="<?= site_url('contact-us') ?>" style="color: #dcdcdc;">Contact Us</a>
            <!-- <br />
            <small>9am to 5pm PST</small> -->
          </p>
          <p class="span2 handwriting arrow-left-on-bb text-center visible-desktop">
            We're here to help!
          </p>
        </div>
      </div>
    </div>

    <!-- Just some space at the bottom -->
    <div class="span big-space"></div>
  </div>
</div>
<div id="start-new-contest">
  <div class="container">
    <!--- Page Header Starts -->
    <div class="page-header">
      <div class="row">
        <h1 class="span10">Post Your <?= $project_type_name ?> Design Contest</h1>
        <div class="span2 text-right guarantee-badge">
          <img src="https://ddx0up2kmekjw.cloudfront.net/images/new-wrapper/money-back.png" alt="100% Money Back Guarantee" />
        </div>

      </div>
    </div>

    <!-- Progress Steps Start -->
    <div class="row" id="steps">
      <div class="inactive span">
        <span class="step first">1</span>
        What Do You Need?
      </div>
      <div class="inactive span">
        <span class="step">2</span>
        Design Brief
      </div>
      <div class="active span">
        <span class="step">3</span>
        Review &amp; Finalize
      </div>
    </div>

    <div class="row" id="project-brief-step-three">
      <div class="span12">
        <div class="well well-white" id="brief-data">
          <div class="row">
            <p class="span5 return">
              <a href="<?= site_url('start-a-design-contest/'.$project_type_url_name.'/'.$project->id.'/?step=2') ?>"><i class="icon-back"></i> Want to change the project brief?</a>
            </p>
          </div>
          <div class="row">
            <div class="span3">
              <h3>Project Summary</h3>
            </div>
          </div>

          <div class="row">
            <div class="span11">
              <div class="well">
                <h3>
                  <small>Project Name</small>
                  <br />
                  <?= $project->name ?>
                </h3>
              </div>
            </div>
          </div>

          <!-- Project name -->
          <div class="row">
          </div>

          <div class="row">
            <div class="pull-right">
              <a href="<?= site_url('start-a-design-contest/'.$project_type_url_name) ?>" data-step="2" class="btn btn-success btn-xlarge save-and-continue">Save and Continue</a>
            </div>
          </div>
        </div>

        <!-- Contact Us -->
        <div class="row tips" id="contact-us">
          <p class="span2 offset3 handwriting slanted arrow-right">
                Got questions?
          <p class="phone-number span2">
            1 888 771 9675
            <br />
            <small>9am to 5pm PST</small>
          </p>
          <p class="span2 handwriting arrow-left visible-desktop">
            We're here to help!
          </p>
        </div>
      </div>
    </div>

    <!-- Just some space at the bottom -->
    <div class="span big-space"></div>
  </div>
</div>
<div id="dashboard" class="container prepend-top">
  <div class="span-5">
    <? $this->load->view('includes/sidebar', $sidebar); ?>
  </div>
  <div class="span-19 contests last align-center">
    <div class="span-19 contests last">
      <h2 class="last">Welcome to HiretheWorld</h2>
        <hr class="space" />
      <h3 class="align-center last">Your shiny new HiretheWorld account lets you work <em>or</em> get work done - <strong>when</strong> you want, <strong>where</strong> you want and <strong>how</strong> you want.</h3>
      <hr class="space">
      <div class="span-19 frame grey align-center append-bottom last">
        <hr class="space" />
        <div class="text-padding">
          <h4 class="prepend-top">We have two innovative ways to get your work done online: A Creative Contest, where hundreds of talented professionals strive to submit work that best meets your needs - or you can hire an individual contractor to complete any task that can be done online.</h3>
        </div>
        <a class="action large" href="<?= site_url('freelance/jobs/mine/active') ?>" title="Get Work Done">Get Your Work Done Now</a>
        <hr class="space" />
      </div>
      <div class="span-19 frame grey align-center last">
        <hr class="space" />
        <div class="text-padding">
          <h4 class="prepend-top">We also have two great ways to find work: look through $1000s of dollars worth of contracts available online right now, then just <em>apply and start earning</em>. Don’t see a job that fits you? Use our job filter to subscribe to your ideal contract and <em>we’ll alert you</em> when your perfect jobs get posted.</h3>
        </div>
        <a class="action large" href="<?= site_url('home/freelance') ?>" title="Browse Jobs and Contests">Start Working &amp; Earning Money</a>
        <hr class="space" />
      </div>
    </div>
  </div>
</div>
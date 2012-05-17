<div id="dashboard" class="container prepend-top">
  <div class="span-5">
    <? $this->load->view('includes/sidebar', $sidebar); ?>
  </div>

  <div class="span-19 last align-center">
    <h2 class="last">Welcome to HiretheWorld</h2>
    <hr class="space" />
    <h3 class="align-center">Your shiny new HiretheWorld account lets you work with talented people around the world.</h3>
    <hr class="space">
    <h3 class="align-center">Let's get started!</h3>
    <hr class="space">
    <hr class="space">
    <hr class="space" />

    <? 
      if( $this->auth_user->mustSee('destiny_page') )
      {
        $employerURL = site_url('users/start/hiring');
        $freelancerURL = site_url('users/start/working');
      }
      else
      {
        $employerURL = site_url('freelance/jobs/mine/active');
        $freelancerURL = site_url('home/freelance');
      }
    ?>

    <div class="span-17 prepend-2 last">
     <div class="frame grey choose-role">
        <hr class="space" />
        <h3 class="bold">I'm an Employer</h3>
        <hr class="space" />
        <hr class="space" />
        <a class="action" href="<?= $employerURL ?>" title="Get Work Done" id="btn_start_hiring">Start Hiring</a>
        <hr class="space" />
      </div>

      <div class="frame grey choose-role">
        <hr class="space" />
        <h3 class="bold">I'm a Freelancer</h3>
        <hr class="space" />
        <hr class="space" />
        <a class="action" href="<?= $freelancerURL ?>" title="Start Working" id="btn_start_working">Start Working</a>
        <hr class="space" />
      </div>
    </div>

      <hr class="space" />
      <hr class="space" />
      <h3 class="align-center bold">Yes, you can do both!</h3><br/>
      <h3 class="align-center">This is just to get you started, but don't worry - you can both earn money by working, or hire people to get things done, anytime.</h3>
  </div>
</div>
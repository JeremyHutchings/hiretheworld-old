<div id="content" class="container">
  <div id="changes">
    <div class="outer-box">
      <div id="both-top">
        <h1>Big Changes are Coming to HiretheWorld!</h1>
        <div id="date">July 9, 2012</div>
        <hr />
      </div>

      <? if($user->hasRole('provider') && !$user->hasRole('client')): ?>
        <div id="freelancer">
          <p>Our company has made a name for itself by focusing on customer service and on delivering amazing results. To take our service to the next level, we’ve decided to focus on what we do best: <b>Graphic Design</b>.</p>
          <p>Beginning July 9th, 2012, any existing projects that fall outside of the design category will continue uninterrupted, but it will not be possible to start or get hired for new projects that aren’t design related.</p>
          <p>For those of you who aren’t designers, we regret that we won’t be connecting you with awesome employers for the next little while, but we do anticipate re-opening the other categories in the future and we are looking forward to staying connected.</p>
          <p class="last">For those of you who are designers, we anticipate rapid growth in both our network of employers and in our community of design talent so hold onto your hats as we usher in a new era of design excellence.</p>
        </div>
      <? else: ?>
        <div id="employer">
          <p>Our company has made a name for itself by focusing on customer service and on delivering amazing results. To take our service to the next level, we’ve decided to focus on what we do best: <b>Graphic Design</b>.</p>
          <p>As of July 9th 2012, you will begin to see a number of site improvements as we make it quicker and easier for you to find the right designer to get your job done and done well.</p>
          <p>Any existing projects that fall outside of the design category will continue uninterrupted, but it will not be possible to start new projects that aren’t design related.</p>
          <p class="last">We sincerely apologize for any inconvenience this may cause, but we hope that these improvements will mean a higher level of service that establish us as your preferred source for freelance designers.</p>
        </div>
      <? endif ?>
      <div id="both-bottom">
        <hr />
        <b class="text"> If you have any questions about our transition and what it means for you, please feel free to call (1-888-771-9675), skype (evan.hiretheworld), or email us (<a href="mailto:support@hiretheworld.com">support@hiretheworld.com</a>).</b>
        <br />
      </div>
    </div>
    <a class="agree-btn action multi-click" href="<?= site_url('home/dashboard') ?>">Proceed to the Site</a>
  </div>
</div>
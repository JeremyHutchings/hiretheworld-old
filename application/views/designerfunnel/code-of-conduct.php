<div id="copyright-policy-container">
  <div class="container">

    <h1>Community Code of Conduct</h1>

    <div class="row rule">
      <div class="span5 offset1">
        <span class="numero">1.</span> Have Fun, Be Respectful, and Stay Professional
        <p>We strive to provide a safe and fun place to be creative. Being respectful of employers, other designers, and to our HiretheWorld team is the most important guideline to follow!</p>
      </div>
      <div class="span5" id="code-of-conduct-image-1"></div>
    </div>

    <div class="row rule">
      <div class="span5 offset1">
        <span class="numero">2.</span> Stock Images and Clip Art Policy
        <p>a) Do not submit stock art, free vectors, or any kind of clip art to our logo, illustration, button, or icon contests!</p>
        <p>b) Declare all uses of stock images when you submit designs and double check the license to ensure the contest holder can legally use your images for their intent. Designers are liable for any cost or damages incurred by the contest holder and therefore we do not recommend ever using any stock photography in your designs.</p>
      </div>
      <div class="span5" id="code-of-conduct-image-2"></div>
    </div>

    <div class="row rule">
      <div class="span5 offset1">
        <span class="numero">3.</span> Public Commenting Boards
        <p>Public commenting boards have been created for the contest holder's benefit and should always contain positive and professional comments. Complaints, accusations, or discussions amongst designers are all examples of violations. Answers to the Contest Holder's questions, compliments to other designer's work and relevant questions are all very welcome!</p>
      </div>
      <div class="span5" id="code-of-conduct-image-3"></div>
    </div>

    <div class="row text-center">
      <form method="post" action="<?= site_url('designer_funnel/processCodeOfConductAgree')?>">
        <?= form_hidden('id', $this->auth_user->id) ?>
        <div class="span2 inline">
          <button class="btn btn-success btn-large btn-block">I Agree</button>
        </div>
      </form>
    </div>

    <div class="text-center bold">
      Read the full <a href="http://help.hiretheworld.com/entries/20247661-designer-code-of-conduct">Code of Conduct here</a>
    </div>

  </div>
</div>

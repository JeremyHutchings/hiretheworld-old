<div id="content" class="container">
  <div id="expectations">
    <h1>HiretheWorld's Community Expectations</h1>
    <p class="description">To keep our community fair and competitive, we need to ensure all of our
      members understand what is expected of them. Any members who are unable to
      respect these guidelines will face consequences ranging from a warning to an
      indefinite suspension. Please keep these guidelines in mind and help us make
      HiretheWorld an awesome place to work!</p>

    <div class="warng red">
      <p>Please note that you will not be able to apply to projects until you accept these terms.</p>
    </div>

    <div class="insidehr">
      <form id="expectations-form" action="<?= site_url("users/agreeToTerms/$application_id") ?>" method="post">
        <div class="heading">
          <? $this->load->helper('form'); ?>
          <?= form_checkbox(array('name'=>'cbox-1', 'id'=>'cbox-1', 'class'=>'required')); ?>
          <?= form_label('<b>I agree to receive all payments through HiretheWorld.</b>','cbox-1'); ?>
        </div>

        <div class="pgraph">
          <p>
            Accepting or encouraging payment outside of HiretheWorld and failure to
            report any attempt by another member to pay or accept payment outside of
            HiretheWorld is a violation that severely damages the HiretheWorld community.
          </p>
          <p class="last"><strong>Note:</strong> Your commitment to keep payments
            going through HiretheWorld continues for the length of your relationship
            with clients found on HTW.</p>
        </div>

        <div class="heading">
            <?= form_checkbox(array('name'=>'cbox-2', 'id'=>'cbox-2', 'class'=>'required')); ?>
            <?= form_label('<b>I agree to refrain from posting contact information in my cover letter.</b>','cbox-2'); ?>
        </div>

        <div class="pgraph">
          <p>
            This includes messaging systems (Skype, Gchat etc.), phone number, email,
            contact information in any uploaded files, and external links to other sites.
          </p>
          <p class="last"><strong>Note:</strong> Sharing this information after
            receiving a message from the employer is welcome.</p>
        </div>
      </div>
    </form>

    <form id="disagree" action="<?= site_url("users/disagreeToTerms/$job_id") ?>"> </form>

    <a class="agree-btn action medium wide multi-click" href="#">Yes, I Agree</a>
    <a class="disagree-btn" href="#">Skip This</a>
  </div>
  <br />
</div>
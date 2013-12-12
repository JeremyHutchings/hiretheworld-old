<div id="copyright-policy-container">
  <div class="container">

    <h1>Copyright Infringement Policy</h1>

    <div class="row rule">
      <div class="span5 offset1">
        <span class="numero">1.</span> Logo, icon and illustration contests must by 100% original and cannot use <a href="http://help.hiretheworld.com/entries/472469-can-i-use-stock-art-or-other-peoples-royalty-free-designs-in-my-design" title="Stock Images Policy">stock images, even if they are sourced</a>.
      </div>
      <div class="span5" id="copyright-image-1"></div>
    </div>

    <div class="row rule">
      <div class="span5 offset1">
        <span class="numero">2.</span> Copying is illegal, unprofessional and not tolerated by our community. To better explain what we consider copyright infringement, we have provided <a href="http://help.hiretheworld.com/entries/21309414-design-concept-originality-policy" title="Design concept Originality Policy">Concept Originality</a> policies and examples.
      </div>
      <div class="span5" id="copyright-image-2"></div>
    </div>

    <div class="row rule">
      <div class="span5 offset1">
        <span class="numero">3.</span> Please report violations using our <a href="http://help.hiretheworld.com/entries/21309029-how-to-report-a-copied-design-copyright-infringement-policy" title="Reporting Tool">Reporting Tool</a>. Do not use the public discussion boards.
      </div>
      <div class="span5" id="copyright-image-3"></div>
    </div>

    <div class="row">

      <div class="span3 offset2 handwriting" id="thanks">
        Thanks for helping us spread the message that <span class="not-cool">copying isn't cool!</span>
      </div>

      <form method="post" action="<?= site_url('designer_funnel/processCopyrightAgree')?>" class="span2">
        <?= form_hidden('id', $this->auth_user->id) ?>
        <button class="btn btn-success btn-large btn-block">I Agree</button>
      </form>

    </div>

    <div class="text-center bold">
      I understand and agree to HiretheWorld's<br />
      <a href="<?= site_url('copyright-policy') ?>">copyright infringement policy</a>
    </div>

  </div>
</div>

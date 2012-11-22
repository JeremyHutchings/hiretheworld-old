<?
  if( $this->auth_user->owns($complaint->origEntry()) )
  {
    $complainer_text = 'You';
    $copier_text = $complaint->copiedEntry()->designer()->displayName(false).'\'s';
    $copier_text_2 = 'your';
    $copier_text_3 = $complaint->copiedEntry()->designer()->displayName();
    $copier_text_4 = 'their';
  }
  else
  {
    $complainer_text = $complaint->origEntry()->designer()->displayName();
    $copier_text = 'your';
    $copier_text_2 = 'their';
    $copier_text_3 = 'You';
    $copier_text_4 = 'your';
  }
?>
<div id="show-complaint">
  <div class="container">
    <div class="page-header">
      <h1>Copyright Infringement #<?= $complaint->id ?></h1>
    </div>
    <div class="row">
      <div class="span12">
        <div class="well well-white">
          <p>
            <strong>
              <?= $complainer_text ?> indicated that <?= $copier_text ?> entry #<?= $complaint->copiedEntry()->number ?> in the "<?= $complaint->origEntry()->project()->name ?>" contest is a copy of <?= $copier_text_2 ?> entry #<?= $complaint->origEntry()->number ?>.
            </strong>
          </p>
          <div class="row">
            <div class="thumbnail span5">
              <img src="<?= $complaint->origEntry()->file()->thumb() ?>" />
              <div class="caption">
                <strong>
                  Entry #<?= $complaint->origEntry()->number ?> by <?= $complainer_text ?>
                </strong>
              </div>
            </div>
            <div class="thumbnail span5">
              <img src="<?= $complaint->copiedEntry()->file()->thumb() ?>" />
              <div class="caption">
                <strong>
                  Entry #<?= $complaint->copiedEntry()->number ?> by <?= $copier_text_3 ?>
                </strong>
              </div>
            </div>
          </div>
          <div class="row">
            <p class="span5">
              <strong>
                Details of Allegations by <?= $complainer_text ?>:<br />
                <?= nl2br( $complaint->orig_designer_comment ) ?>
              </strong>
            </p>
            <p class="span5">
              <strong>
                <? if( $complaint->copiedEntry()->withdrawn || $complaint->copiedEntry()->deleted ): ?>
                  <?= $copier_text_3 ?> withdrew <?= $copier_text_4 ?> entry!
                <? elseif( !empty($complaint->accused_designer_comment) ): ?>
                  Response to Allegations by <?= $copier_text_3 ?>:<br />
                  <?= nl2br( $complaint->accused_designer_comment ) ?>
                <? else: ?>
                  <?= $copier_text_3 ?> has not replied yet!
                <? endif ?>
              </strong>
            </p>
          </div>
          <hr />
          <div class="row">
            <? if( $this->auth_user->owns( $complaint->copiedEntry() ) && !$complaint->copiedEntry()->withdrawn && !$complaint->copiedEntry()->deleted && empty($complaint->accused_designer_comment) ): ?>
              <h3 class="span11">My entry is 100% original and my own work</h3>
              <div class="span11">
                If your work is 100% original and your own, please <a href="#" id="show-response-box">submit a statement of defense here</a>. We will put this defense on file. If this image wins the contest we will then review the claim. Please be aware that users who commit copyright infringement will be banned from the site.
              </div>
              <div class="span11">
                <form id="response-form" method="post" action="<?= site_url('designtourney/projects/saveComplaintResponse') ?>" class="hide">
                  <textarea id="comment" name="comment" placeholder="Describe the allegations" class="span8 required" rows="3"></textarea>
                  <div class="row">
                    <div class="span offset5">
                      <button type="submit" class="btn btn-xlarge btn-primary pull-right">Submit Response</button>
                    </div>
                  </div>
                  <input type="hidden" name="complaint_id" value="<?= $complaint->id ?>" />
                </form>
              </div>
              <h3 class="span11">My entry is not original. I will withdraw it</h3>
              <div class="span11">
                your work is not original artwork please <a href="<?= site_url('designtourney/entries/delete/'.$complaint->copiedEntry()->id) ?>" id="delete-entry">withdraw the offending entry</a>. We will log the complaint internally but will not take any action. Your account will remain valid and you can continue to design. We must insist however that you only produce and upload original artwork in our design contests.
              </div>
            <? endif ?>
          </div>
       </div>
     </div>
  </div>
</div>
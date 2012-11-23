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
              <? if( empty($complaint->orig_entry_url) ): ?>
                Our community thinks that entry #<?= $complaint->copiedEntry()->number ?> in the "<a href="<?= createProjectUrl( $complaint->copiedEntry()->project() ) ?>"><?= $complaint->copiedEntry()->project()->name ?></a>" contest is a copy of entry #<?= $complaint->origEntry()->number ?> by <?= $complaint->origEntry()->designer()->displayName() ?>.
              <? else: ?>
                Our community thinks that entry #<?= $complaint->copiedEntry()->number ?> in the "<a href="<?= createProjectUrl( $complaint->copiedEntry()->project() ) ?>"><?= $complaint->copiedEntry()->project()->name ?></a>" contest is a copy of another image found at <?= auto_link($complaint->orig_entry_url) ?>.
              <? endif ?>
            </strong>
          </p>
          <div class="row">
            <div class="thumbnail span5">
              <? if( empty($complaint->orig_entry_url) ): ?>
                <img src="<?= $complaint->origEntry()->file()->thumb() ?>" />
              <? else: ?>
                <img src="<?= $complaint->orig_entry_url ?>" style="height: 350px; height: 350px;" />
              <? endif ?>
              <div class="caption">
                <strong>
                  <? if( empty($complaint->orig_entry_url) ): ?>
                    Entry #<?= $complaint->origEntry()->number ?> by <?= $complaint->origEntry()->designer()->displayName() ?>
                  <? else: ?>
                    Image found at another URL
                  <? endif ?>
                </strong>
              </div>
            </div>
            <div class="thumbnail span5">
              <img src="<?= $complaint->copiedEntry()->file()->thumb() ?>" />
              <div class="caption">
                <strong>
                  Entry #<?= $complaint->copiedEntry()->number ?> by <?= $complaint->copiedEntry()->designer()->displayName() ?>
                </strong>
              </div>
            </div>
          </div>
          <div class="row">
            <p class="span5">
              <strong>
                Details of Allegations:<br />
                <?= nl2br( $complaint->orig_designer_comment ) ?>
              </strong>
            </p>
            <p class="span5">
              <strong>
                <? if( $complaint->copiedEntry()->withdrawn || $complaint->copiedEntry()->deleted ): ?>
                  <?= $complaint->copiedEntry()->designer()->displayName() ?> withdrew their entry!
                <? elseif( !empty($complaint->accused_designer_comment) ): ?>
                  Response to Allegations by <?= $complaint->copiedEntry()->designer()->displayName() ?>:<br />
                  <?= nl2br( $complaint->accused_designer_comment ) ?>
                <? else: ?>
                  <?= $complaint->copiedEntry()->designer()->displayName() ?> has not replied yet!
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
            <? if( $this->auth_user->hasAdmin() ): ?>
              <a href="<?= site_url('admin/resolveComplaint/'.$complaint->id) ?>">reslove complaint</a>
            <? endif ?>
          </div>
       </div>
     </div>
  </div>
</div>
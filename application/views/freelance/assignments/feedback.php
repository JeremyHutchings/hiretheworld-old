<div id="header-yellow">
  <div class="container">
    <h1><?= $page_title ?></h1>
  </div>
</div>
<div id="content" class="container">
  <form class="span-15 last" id="form" action="<?= HTW.('freelance/assignments/feedbackSubmit/'.$assignment->id) ?>" method="post">
    <div class="portalBlock span-24 prepend-top" id="feedback">
      <div class="portalHeader span-24">
        <h3>Feedback</h3>
      </div>
      <div class="portalContent note" style="clear: both">
        We hope you had a pleasant experience using HireTheWorld. Please fill out the following short feedback on your employer and our services.
        <br>Shortly after completing this feedback form, the final payment for this job will be transferred to your account. Thank you.
      </div>
      <div class="portalContent span-24">

        <div class="span-22 prepend-1 prepend-top last">
          <div class="span-7 header-lg align-right">
            <?= form_label('Employer Feedback:') ?>
          </div>
          <div class="span-13 last">
            <? foreach( $client_ratings as $rating ): ?>
              <div class="span-12 last">
                <div class="span-3">
                  <?= _htmltransform($rating->name) ?>:
                </div>
                <div class="span-9 last">
                  <? for( $i=1; $i<=5; $i++ ): ?>
                    <?= form_radio('client_rating['.$rating->id.']',$i,set_radio('client_rating['.$rating->id.']',$i),'class="rating required"') ?>
                  <? endfor ?>
                </div>
              </div>
            <? endforeach ?>
          </div>
        </div>

        <div class="span-22 prepend-1 prepend-top last">
          <div class="span-7 header-lg align-right">
            <?= form_label('Employer Comments:') ?>
          </div>
          <div class="span-10 last">
            <?= form_textarea('comments_for_client','','class="span-9 last"') ?>
          </div>
        </div>

        <div class="span-22 prepend-1 prepend-top last">
          <div class="span-7 header-lg align-right">
            <?= form_label('Site Feedback:') ?>
          </div>
          <div class="span-13 last">
            <? foreach( $site_ratings as $rating ): ?>
              <div class="span-10 last">
                <div class="span-6">
                  <?= _htmltransform($rating->name) ?>:
                </div>
                <div class="span-4 last">
                  <? for( $i=1; $i<=5; $i++ ): ?>
                    <?= form_radio('site_rating['.$rating->id.']',$i,false,'class="rating required"') ?>
                  <? endfor ?>
                </div>
              </div>
            <? endforeach ?>
          </div>
        </div>

        <div class="span-22 prepend-1 prepend-top last">
          <div class="span-7 header-lg align-right">
            <?= form_label('Site Comments:') ?>
          </div>
          <div class="span-10 last">
            <?= form_textarea('site_comments','','class="span-9 last"') ?>
          </div>
        </div>

      </div>
    </div>

    <div class="span-24 align-right last append-bottom prepend-top">
      <a class="btn-submit action large" href="#">Submit Feedback</a>
      <a class="action large" href="<?= HTW.'freelance/assignments/view/'.$assignment->id ?>">Cancel</a>
    </div>

  </form>
</div>

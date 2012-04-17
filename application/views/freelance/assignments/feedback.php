<div id="content" class="container end-contract">
  <div id="page-title" class="span-24 prepend-top">
    <h1>Give Feedback to <?= $assignment->client()->_html->displayName() ?></h1>
  </div>

  <p class="span-24 prepend-top">
    We hope you had a pleasant experience using HireTheWorld. Please fill out the following short feedback on your employer and our services.
    <br>Shortly after completing this feedback form, the final payment for this project will be transferred to your account. Thank you.
  </p>

  <form id="form" action="<?= site_url('freelance/assignments/processFeedback/'.$assignment->id) ?>" method="post">
    <div class="block span-24 last">
      <div class="header header-xlg">
        <img class="avatar" itemprop="image" src="<?= $assignment->client()->avatar() ?>" alt="<?= $assignment->client()->_html->displayName() ?>" />
        Feedback for <?= $assignment->client()->_html->displayName() ?>
      </div>

      <div class="content">
        <div class="span-10 last">
        <? foreach( $client_ratings as $rating ): ?>
          <div class="span-10 last">
            <div class="span-5 last header-lg append-bottom">
              <?= _htmltransform($rating->name) ?>
            </div>
            <div class="span-5 last append-bottom">
              <? for( $i=1; $i<=5; $i++ ): ?>
                <?= form_radio('client_rating['.$rating->id.']', $i, set_radio('client_rating['.$rating->id.']', $i), 'class="rating required"') ?>
              <? endfor ?>
            </div>
          </div>
        <? endforeach ?>
        </div>

        <div class="span-13 last">
          <div class="header-lg">
            <?= form_label('Additional Comments:', 'comments_for_client') ?><br/>
          </div>
          <?= form_textarea('comments_for_client','') ?>
        </div>
      </div>
    </div>

    <div class="block span-24 last prepend-top">
      <div class="htw avatar">&nbsp;</div>
      <div class="header header-xlg">Feedback for HiretheWorld</div>

      <div class="content">
        <div class="span-10 last">
        <? foreach( $site_ratings as $rating ): ?>
          <div class="span-10 last">
            <div class="span-5 last header-lg append-bottom">
              <?= _htmltransform($rating->name) ?>
            </div>
            <div class="span-5 last append-bottom">
              <? for( $i=1; $i<=5; $i++ ): ?>
                <?= form_radio('site_rating['.$rating->id.']',$i,false,'class="rating required"') ?>
              <? endfor ?>
            </div>
          </div>
        <? endforeach ?>
        </div>

        <div class="span-13 last">
          <div class="header-lg">
            <?= form_label('Additional Comments:', 'site_comments') ?><br/>
          </div>
          <?= form_textarea('site_comments','') ?>
        </div>
      </div>
    </div>

    <div class="span-24 align-right last append-bottom prepend-top">
      <a class="action silver" href="<?= site_url('freelance/assignments/view/'.$assignment->id) ?>">Cancel</a>
      <a class="btn-submit action" id="btn-submit" href="#">Submit Feedback</a>
    </div>
  </form>
</div>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
  <head>
  <!-- Styles  -->
  </head>
  <body>
    <div class="container">
      <!-- Header Starts -->
      <div>
        <img class="m_logo" src="<?= HTW.'application/images/htw_b_sm.png'?>" alt="HiretheWorld" />
      </div>
      <div>
        <header>
          <h1> Here is this week's newsletter! </h1>
        </header>
        <div class="newsletter">
          <p>
            We're back this week with some major improvements! Amazing new features, hot contests &amp; big winners!
          </p>
          <div class="new_features">
            <h2> New Comment Design </h2>
            <p>
              Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aliquam quis nulla mauris.
            </p>
          </div>
          <div class="mkt_contest">
            <h2> Past Great Contests </h2>
            <? foreach( $contests as $contest ): ?>
              <p>
                <?= "$".$contest->prize_amount." ".$contest->niche_name." Contest with ".$contest->num_entries." entries: " ?>
                <a href=<?= site_url('designtourney/project/' . url_title($contest->name) . '/entries/' . $contest->contest_id)?> ><?= $contest->name ?></a><br />
                <a href=<?= site_url('designtourney/entries/view/'.$contest->entry_id) ?> >Winning entry</a> by <a href=<?= site_url('profile/'.$contest->winner_name) ?> ><?= $contest->winner_name ?></a>
              <br />
            <? endforeach ?>
          </div>
        </div>
        <? if( !isset($exclude_footer) ): ?>
          <p>Cheers,</p>
          <p><strong><em><a href="<?= HTW ?>">HiretheWorld</a></em></strong></p>
          <p>Don't forget to <a href="http://twitter.com/hiretheworld" title="HiretheWorld on Twitter">follow us on <em>Twitter</em></a>.</p>
          <p><em>This message was sent automatically. Please do not reply to this message.</em></p>
          <p>You can change your notification settings by <a href="<?= HTW.'users/login' ?>">logging into your account</a> and going to your <a href="<?= HTW.'notifications/settings' ?>">notification</a> settings.</p>
        <? endif ?>
      </div>
    </div>
  </body>
</html>

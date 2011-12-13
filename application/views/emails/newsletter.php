<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
  <head>
  <!-- Styles  -->
  </head>
  <body>
    <div class="container">
      <!-- Header Starts -->
      <table border="1">
        <tr>
          <td>
            <img class="m_logo" src="<?= HTW.'application/images/htw_b_sm.png'?>" alt="HiretheWorld" />
          </td>
        </tr>
      </table>
      <div class="newsletter">
        <table border="1">
          <tr>
            <td>
              <p> Hi *|EMAIL|*, </p>
              <p>
                It's been a while, but we're back this month with amazing new features, highlighting recent contests and jobs, and our hottest freelancers!
              </p>
            </td>
          </tr>
        </table>
        <table border="1">
          <div class="new_features">
            <tr>
              <th><h2> New Features</h2></th>
            </tr>
            <tr>
              <th><h3> Revamped Hiring Process </h3></th>
            </tr>
            <tr>
              <td>
                With completely revamping our process for hiring freelancers, we've made some major improvements in our goal to make using HiretheWorld as easy and efficent as possible.
                <br />
                Check out our preview below and <a href=<?= site_url('freelance/jobs/create') ?> ><strong>Post A Job</strong></a> yourself to see it in action!
              </td>
            </tr>
          </div>
          <div class="mkt_contest">
            <tr>
              <th><h2> Recent Design Contests </h2></th>
            </tr>
            <? foreach( $contests as $contest ): ?>
              <tr>
                <td>
                  <?= "$".$contest->prize_amount." ".$contest->niche_name." Design Contest with ".$contest->num_entries." designs: " ?>
                  <a href=<?= site_url('designtourney/project/' . url_title($contest->name) . '/entries/' . $contest->contest_id)?> ><?= $contest->name ?></a><br />
                  <a href=<?= site_url('designtourney/entries/view/'.$contest->entry_id) ?> >Winning entry</a> by <a href=<?= site_url('profile/'.for_url($contest->winner_name)) ?> ><?= $contest->winner_name ?></a>
                </td>
              </tr>
            <? endforeach ?>
          </div>
          <div class="mkt_jobs">
            <tr>
              <th><h2> Recent Jobs </h2></th>
            </tr>
            <? foreach( $jobs as $job ): ?>
              <tr>
                <td>
                  <? if( !empty($job->niche_name) ): ?>
                    <?= "In ".$job->niche_name.": " ?>
                  <? else: ?>
                    <?= "In General: " ?>
                  <? endif ?>
                  <? if( $job->type == 'h'): ?>
                    <?= "$".$job->budget."/hour" ?>
                  <? elseif( $job->type == 'p'): ?>
                    <?= "$".$job->budget."/unit" ?>
                  <? else: ?>
                    <?= "$".$job->budget ?>
                  <? endif ?>
                  <?= " Job with ".$job->num_applicants." applicants" ?>
                  <a href=<?= site_url('freelance/jobs/view/'.$job->job_id) ?> ><?= $job->title ?></a>
                  </td>
                </tr>
            <? endforeach ?>
          </div>
        </table>
      </div>
      <? if( !isset($exclude_footer) ): ?>
        <p>Cheers,</p>
        <p><strong><em><a href="<?= HTW ?>">HiretheWorld</a></em></strong></p>
        <p>Don't forget to <a href="http://twitter.com/hiretheworld" title="HiretheWorld on Twitter">follow us on <em>Twitter</em></a>.</p>
        <p><em>This message was sent automatically. Please do not reply to this message.</em></p>
        <p>You can change your notification settings by <a href="<?= HTW.'users/login' ?>">logging into your account</a> and going to your <a href="<?= HTW.'notifications/settings' ?>">notification</a> settings.</p>
      <? endif ?>
    </div>
  </body>
</html>

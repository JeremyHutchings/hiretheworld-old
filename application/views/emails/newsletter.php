<table border="1">
  <div class="newsletter">
    <div class="header">
      <tr>
        <td>
          <h1>Header goes here</h1>
        </td>
      </tr>
    </div>
    <tr>
      <td>
        <p> Hi *|EMAIL|*, </p>
        <p>
          It's been a while, but we're back this month with amazing new features, highlighting recent contests and projects, and our hottest freelancers!
        </p>
      </td>
    </tr>
    <div class="new_features">
      <tr>
        <th><h2> New Features</h2></th>
      </tr>
      <tr>
        <td>
          <h3>Manage Applicants Even Easier</h3>
          <p>
            With completely revamping our process for hiring freelancers, we've made some major improvements in our goal to make using HiretheWorld as easy and efficent as possible.
          </p>
          <p><a href=<?= site_url('freelance/jobs/create') ?> ><strong>Post A Project Now!</strong></a></p>
          <h3>All New Messaging System</h3>
          <p>
            Our new applicant management interface makes it easier than ever to browse our network of talented professionals. The new layout ensures all the information you need is just a click away.
          </p>
          <p>
            One of the new tools available to help you manage your applicants is the chat window, which allows you to monitor multiple conversations in one screen.
          </p>
          <p><a href=<?= site_url('freelance/jobs/create') ?> ><strong>Post A Project Now!</strong></a></p>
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
        <th><h2> Recent Projects </h2></th>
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
    <tr>
      <td>
        <p> Thanks, <br />
            The HiretheWorld Team
        </p>
      </td>
    </tr>
    <div class="footer">
      <tr>
        <td>
          <h1>Footer goes here</h1>
        </td>
      </tr>
    </div>
  </div>
</table>
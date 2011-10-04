<div id="content" class="container prepend-top">
  <? // SIDEBAR ?>
  <div class="span-5">
    <? $this->load->view('includes/sidebar', $sidebar); ?>
  </div>

  <div id="page-content" class="span-18 last">  
    <? $cnt = $this->auth_user->numberOfJobsApplied('all'); ?>
    <? if( $cnt > 0 ): ?>

    <? // PAGE HEADER ?>
    <div id="page-header">
      <? // SUBNAVIGATION ?>
      <ul id="tabs" class="buttons dark-grey">
        <li class="first <?= ($filter_tab == 'hired') ? 'current' : '' ?>">
          <a href="<?= site_url('freelance/applications/mine/hired') ?>" title="Work In Progress">
            My Work<? $cnt = $this->auth_user->numberOfJobsApplied('hired'); if ($cnt>0) echo ' ('.$cnt.')'; ?>
          </a>
        </li>
        <li class="<?= ($filter_tab == 'open') ? 'current' : '' ?>">
          <a href="<?= site_url('freelance/applications/mine/open') ?>" title="Job Applications">
            Job Applications<? $cnt = $this->auth_user->numberOfJobsApplied('open'); if ($cnt>0) echo ' ('.$cnt.')'; ?>
          </a>
        </li>
        <li class="last <?= ($filter_tab == 'archive') ? 'current' : '' ?>">
          <a href="<?= site_url('freelance/applications/mine/archive') ?>" title="Archived Jobs and Job Applications">
            Archive<? $cnt = $this->auth_user->numberOfJobsApplied('archive'); if ($cnt>0) echo ' ('.$cnt.')'; ?>
          </a>
        </li>
      </ul>

      <a class="action-tab" href="<?= site_url('/browse/Freelance-Jobs:(FREELANCE)/') ?>" title="Browse Jobs">Browse Jobs</a>
    </div>

    <? // LIST CONTENT ?>
    <table class="records-list">
      <tbody>
      <? foreach($jobs as $job): ?>
      <? $job = $jobObject->load($job); ?>
      <? $application = $job->candidate($this->auth_user); ?>
        <tr>
          <td class="span-8">
            <? // CURRENT APPLICATION TITLE: use a 'div' tag to keep the table CSS background colour ?>
            <div class="title <?= $job->getTypeIcon() ?>">
              <a class="name" href="<?= site_url('freelance/jobs/view/'.$job->id) ?>"><?= $job->_html->title ?></a>
              <span class="category">
                <?= $job->subcategory()->category()->_html->name ?>s&nbsp;&raquo;&nbsp;<?= $job->subcategory()->_html->name ?>
              </span> 
            </div>
          </td>
          <td class="span-10">
            <? // CURRENT APPLICATION STATUS BAR ?>
            <span class="<?= $job->getStatusIcon() ?> icon-right status">Job Posting is <?= $job->status('posting') ?></span>
            <table class="statusbar small">
            <thead>
              <tr>
                <th class="span-4"><span class="icon-bid-small">your bid</span></th>
                <th class="span-9 last-child"><span class="icon-time-small">status</span></th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><?= $application->bidDescription('short') ?></td>
                <td class = "last-child"><?= $application->lastActivity() ?></td>
              </tr>
            </tbody>
            </table>
          </td>
        </tr>
      <? endforeach ?>
      </tbody>
    </table>

    <? else: ?>
      <h2 class="center last">HiretheWorld allows you to work <strong>when</strong> you want,<br/><strong>where</strong> you want and <strong>how</strong> you want.</h2>
      <h4 class="align-center last">Two great ways to work:</h4>
      <hr class="space">

      <div class="span-19 contests last">
        <div class="span-8 frame grey align-center">
          <h2 class="center"><em>Apply Now</em></h2>
          <img src="<?= site_url('/application/images/activate-contractor-images-1.png') ?>" />
          <h3 class="prepend-top">Look through the $1000s of dollars worth of contracts that are available online right now, <strong>apply - and start earning</strong>.</h3>
        </div>
        <div class="span-8 frame grey align-center">
          <h2 class="center"><em>Subscribe &amp; Earn</em></h2>
          <img src="<?= site_url('/application/images/activate-contractor-images-2.png') ?>" />
          <h3 class="prepend-top">Don’t see a job that fits you? Use our job filter to subscribe to your ideal contract and <strong>we’ll alert you</strong> when jobs are available.</h3>
        </div>
      </div>

      <div class="span-19 align-center prepend-top last">
        <a class="action medium center" href="<?= site_url('/browse/OPEN') ?>" title="Browse Jobs and Contests">Browse Jobs and Contests</a>
      </div>
    <? endif ?>
  </div>
</div>

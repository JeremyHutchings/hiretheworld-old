<div id="content" class="container prepend-top">
  <? // SIDEBAR ?>
  <div class="span-5">
    <? $this->load->view('includes/sidebar', $sidebar); ?>
  </div>

  <div class="span-19 last">  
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
          <td class="span-11">
            <? // CURRENT APPLICATION TITLE: use a 'div' tag to keep the table CSS background colour ?>
            <div class="title <?= $job->getTypeIcon() ?>">
              <a class="name" href="<?= site_url('freelance/jobs/view/'.$job->id) ?>"><?= $job->_html->title ?></a>
              <span class="category">
                <?= $job->subcategory()->category()->_html->name ?>s&nbsp;&raquo;&nbsp;<?= $job->subcategory()->_html->name ?>
              </span> 
            </div>
          </td>
          <td class="span-13">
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
    
      <h3 class="prepend-1 span-17 last append-bottom">HiretheWorld allows you to work <strong>when</strong> you want,<br/><strong>where</strong> you want and <strong>how</strong> you want. Here's how:</h3>
      <div class="prepend-2 span-8">
        <img src="<?= site_url('/application/images/activate-contractor-images-1.png') ?>" /><br/><br/>
        <h4>Browse through the thousands of dollars<br/> worth of contracts and contests that are available online right now and apply.</h4>
      </div>
      <div class="span-8">
        <img src="<?= site_url('/application/images/activate-contractor-images-2.png') ?>" /><br/><br/>
        <h4>Don't see anything that fits you? Use our filter<br/> to subscribe to your ideal contracts and contests and we'll contact you when they are available.</h4>
      </div>
      <div class="span-12 prepend-top">
        <a class="action-tab" href="<?= site_url('/browse/OPEN') ?>" title="Browse Jobs and Contests">Browse Jobs and Contests</a>
      </div>
    <? endif ?>
  </div>
</div>

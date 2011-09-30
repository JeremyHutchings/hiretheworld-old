<div id="content" class="container prepend-top">
  <? // SIDEBAR ?>
  <div class="span-5">
    <? $this->load->view('includes/sidebar', $sidebar); ?>
  </div>

  <div class="span-19 last">
    <? $cnt = $this->auth_user->numberOfJobs('all', true); ?>
    <? if( $cnt > 0 ): ?>

    <? // PAGE HEADER ?>
    <div id="page-header">
      <? // SUBNAVIGATION ?>
      <ul id="tabs" class="buttons dark-grey">
        <li class="first <?= ($filter_tab == 'all') ? 'current' : '' ?>">
          <a href="<?= site_url('freelance/jobs/mine/all') ?>" title="All Jobs">
            All Jobs<? if ($cnt>0) echo ' ('.$cnt.')'; ?>
          </a>
        </li>
        <li class="<?= ($filter_tab == 'active') ? 'current' : '' ?>">
          <a href="<?= site_url('freelance/jobs/mine/active') ?>" title="Jobs In Progress">
            Active Jobs<? $cnt = $this->auth_user->numberOfJobs('active', true); if ($cnt>0) echo ' ('.$cnt.')'; ?>
          </a>
        </li>
        <li class="<?= ($filter_tab == 'draft') ? 'current' : '' ?>">
          <a href="<?= site_url('freelance/jobs/mine/draft') ?>" title="Draft Job Postings">
            Drafts<? $cnt = $this->auth_user->numberOfJobs('draft', true); if ($cnt>0) echo ' ('.$cnt.')'; ?>
          </a>
        </li>
        <li class="last <?= ($filter_tab == 'archive') ? 'current' : '' ?>">
          <a href="<?= site_url('freelance/jobs/mine/archive') ?>" title="Archive">
            Archive<? $cnt = $this->auth_user->numberOfJobs('archive', true); if ($cnt>0) echo ' ('.$cnt.')'; ?>
          </a>
        </li>
     </ul>

      <a class="action-tab" href="<?= site_url('freelance/jobs/create/') ?>" title="Post a Job">Post a Job</a>
    </div>

    <? // LIST CONTENT ?>
    <table class="records-list">
      <tbody>
      <? foreach($jobs as $job): $job = $jobObject->load($job) ?>
        <tr>
          <td class="job-posting">
            <div class="span-8 last">
              <? // CURRENT JOB TITLE: use a 'div' tag to keep the table CSS background colour ?>
              <div class="title <?= $job->getTypeIcon() ?>">
                <a class="name" href="<?= site_url('freelance/jobs/view/'.$job->id) ?>"><?= $job->_html->title ?></a>
                <span class="category">
                  <?= $job->subcategory()->category()->_html->name ?>s&nbsp;&raquo;&nbsp;<?= $job->subcategory()->_html->name ?>
                </span>
              </div>
            </div>
            <div class="span-11 last">
              <? // CURRENT JOB STATUS BAR ?>
              <span class="<?= $job->getStatusIcon() ?> icon-right status">Job Posting is <?= $job->status('posting') ?></span>
              <table class="statusbar small">
                <thead>
                  <tr>
                    <th class="span-3"><span class="icon-bid-small">terms</span></th>
                    <th class="span-2"><span class="icon-entries-small">applicants</span></th>
                    <th class="span-6 last-child"><span class="icon-time-small">status</span></th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td><?= $job->terms('short') ?></td>
                    <td><?= $job->numberOfCandidates('active') ?></td>
                    <td class = "last-child"><?= $job->lastActivity() ?></td>
                  </tr>
                </tbody>
              </table>
            </div>
            <? if( $job->is('hired') or $job->is('ended') ): ?>
              <? foreach( $job->assignments() as $assignment ): ?>
              <?
                $assignment = $assignmentObject->load($assignment);
                $person = $assignment->provider();
                $badge = $person->htwApproved();
              ?>
              <div class="contract span-17 last">
                <div class="avatar span-1">
                  <a href="<?= site_url('freelance/assignments/view/'.$assignment->id) ?>">
                    <img src="<?= $person->avatar() ?>" class="avatar" />
                    <? if( $badge ): ?>
                      <img src="<?= $badge->small_url(); ?>" class="approval_badge" />
                    <? endif ?>
                  </a>
                </div>
                <div class="contract-title span-5 last">
                  <a href="<?= site_url('freelance/assignments/view/'.$assignment->id) ?>" title="View Contract">
                    <?= $person->_html->displayName(false) ?>
                    <? if( $assignment->application()->provider_title ): ?>
                      <?= ', '.$assignment->application()->_html->provider_title ?>
                    <? endif ?>
                  </a>
                  <br/>Paid to Date: <?= money($assignment->paidToDate($this->auth_user)) ?>
                </div>
                <div class="span-10 last">
                  <strong>Terms: </strong><?= $assignment->terms($this->auth_user, 'full') ?><br />
                  <strong>Status: </strong><?= $assignment->application()->lastActivity() ?>
                </div>
              </div>
              <? endforeach ?>
            <? endif ?>
          </td>
        </tr>
      <? endforeach ?>
      </tbody>
    </table>

    <? else: ?>
          <h2 class="center last">HiretheWorld allows you to work <strong>when</strong> you want,<br/><strong>where</strong> you want and <strong>how</strong> you want.</h3>
      <h3 class="center last">Two great ways to work:</h4>
      <hr class="space">

      <div class="span-19 contests last">
        <div class="span-8 frame grey align-center">
          <h2 class="center"><em>Creative Contests</em></h2>
          <img src="/mkt/images/contests-vs-freelance/contestants-example.jpg" />
          <h3 class="prepend-top"><em>Hundreds</em> of <em>talented professionals</em> <br/> each striving to submit work that best meets your needs.</h3>
        </div>
        <div class="span-8 frame grey align-center">
          <h2 class="center"><em>Hire a Contractor</em></h2>
          <img src="/mkt/images/contests-vs-freelance/freelancer-example.jpg" />
          <h3 class="prepend-top">A <em>specialized</em> <br/> contractor to complete any task that can be done online.  </h3>
        </div>
      </div>

      <div class="span-19 contests align-center prepend-top last">
        <div class="span-8 frame align-center">
          <a class="action-right medium center" href="<?= site_url('/start-a-contest/') ?>">Start a Contest Today</a>
        </div>
        <div class="span-8 frame align-center">
          <a class="action-right medium center" href="<?= site_url('/users/register/?register_action=post-a-job') ?>">Post a Job for Free</a>
        </div>
      </div>

      <div class="span-19 align-center contests prepend-top last">
        <div class="span-8 frame align-center">
          <h3 class="space-image">Why would I use a Creative Contest?</h3>
              <div class="span-2 spacing-image last">
                <img src="/mkt/images/contests-vs-freelance/icons-creativity.png" />
              </div>
              <div class="span-6 spacing last">
                <strong>Creativity -</strong> If you aren't sure exactly what you want, tap into the imagination of thousands of professionals
              </div>

              <div class="span-2 spacing-image last">
                <img src="/mkt/images/contests-vs-freelance/icons-selection.png" alt="" />
              </div>
              <div class="span-6 spacing last">
                <strong>Selection -</strong> Contests average 125 submissions for your viewing pleasure submitted by hundreds <br />of designers from around the world.
              </div>

              <div class="span-2 spacing-image last">
                <img src="/mkt/images/contests-vs-freelance/icons-fun.png" alt="" />
              </div>
              <div class="span-6 spacing last">
                <strong>Fun -</strong> Get your friends and coworkers involved to help you decide on the best design for your company
              </div>
          </div>
        <div class="span-8 frame align-center">
           <h3 class="space-image">Why would I Hire a Contractor?</h3>
              <div class="span-2 spacing-imagelast">
                <img src="/mkt/images/contests-vs-freelance/icons-precise.png" alt="" />
              </div>
              <div class="span-6 spacing last">
                <strong>Precise Results -</strong> If you know exactly what you want, watch as your job description is completed to the letter
              </div>

              <div class="span-2 spacing-image last">
                <img src="/mkt/images/contests-vs-freelance/icons-affordability.png" alt="" />
              </div>
              <div class="span-6 spacing last">
                <strong>Affordability -</strong> A competitive bidding system guarantees you receive the global market rate for your job
              </div>

              <div class="span-2 spacing-image last">
                <img src="/mkt/images/contests-vs-freelance/icons-versatility.png" alt="" />

              </div>
              <div class="span-6 spacing last">
                <strong>Versatility -</strong> Gain access to specialized talent from any industry, perfect for iterative jobs whose scope will evolve over time
              </div>
        </div>
      </div>
    <? endif ?>
  </div>
</div>

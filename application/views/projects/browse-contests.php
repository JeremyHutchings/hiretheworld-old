<div id="content" class="browse-contests-container">
  <div class="container">

    <div class="row">
      <div class="page-header">
        <h1 class="span12">Browse Contests</h1>
      </div>
    </div>

    <div class="row">
      <div class="span12">
        <div class="well well-white">
          <div class="well-inner">

            <div class="row">
              <div class="span12">
                <?= form_dropdown('categories', $categories_url, $category, 'class="categories" id="categories"') ?>
                <?= form_input('search', $search, 'class="span6 search" id="search" placeholder="Search"') ?>
              </div>
            </div>

            <div class="row">
              <div class="span12 header text-center">
                <div class="row">
                  <div class="span6 text-left">
                    <div class="project-name">
                      Project Name
                    </div>
                  </div>
                  <div class="span1">
                    &nbsp;
                  </div>
                  <div class="span2">
                    Time Left
                  </div>
                  <div class="span1-5">
                    Entries
                  </div>
                  <div class="span1-5">
                    Prize
                  </div>
                </div>
              </div>
            </div>

            <? foreach ($projects as $key => $project_data): ?>
              <?
                $systemProject->load($project_data);

                $project = $systemProject->project_factory();

                $timeLeft = remainingTimeString($systemProject->project_date);
                $timeLeft = ($timeLeft === '0') ? 'Closed' : $timeLeft;
              ?>
              <div class="row">
                <div class="span12 element text-center <?= ($systemProject->project_display) ? 'highlight' : '' ?>">
                  <div class="row">
                    <div class="span6 text-left">
                      <div class="project-name">
                        <div class="element-block">
                          <div class="span5-5">
                            <a href="<?= createProjectURL($project) ?>"><?= $systemProject->project_name ?></a>
                            <span class="category"><?= $categories[$systemProject->project_subcategory_id] ?></span>
                            <? if ($project->isHoNUnlocked() && ($project->hot_or_not_public != NULL || ($project->hot_or_not_designers != NULL && $dt_user->designedFor($project)))): ?>
                            <div><a href="<?= hot_or_not_share($project, '') ?>" class="design-jury" title="Design Jury<br>Help rate the entries">Design Jury Open</a></div>
                            <? endif ?>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="span1">
                      <div class="element-block">
                        <? if ($systemProject->project_display): ?>
                          <img src="<?= site_url('application/images/icon/browse-icons-star.png') ?>">
                        <? endif ?>
                        <? if ($systemProject->project_auth_required): ?>
                          <img src="<?= site_url('application/images/icon/browse-icons-lock.png') ?>">
                        <? endif ?>
                        <? if ($project->has('ps')): ?>
                          <img src="<?= site_url('application/images/icon/browse-icons-blind.png') ?>" title="Blind Contest<br>Designs hidden during contest">
                        <? endif ?>
                      </div>
                    </div>
                    <div class="span2">
                      <div class="element-block">
                        <span title="Contest ends <?= format_GMT($systemProject->project_date) ?> GMT"><?= $timeLeft ?></span>
                      </div>
                    </div>
                    <div class="span1-5">
                      <div class="element-block">
                        <?= $systemProject->project_entries ?>
                      </div>
                    </div>
                    <div class="span1-5">
                      <div class="element-block">
                        <div class="span1-5">
                          <? if ($systemProject->project_featured): ?>
                            <img class="pro" src="<?= site_url('application/images/icon/browse-icons-pro.png') ?>"><br/>
                          <? endif ?>
                          $<?= (int)$systemProject->project_total ?>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            <? endforeach ?>

            <div class="pagination">
              <?= $this->pagination->create_links() ?>
            </div>

          </div>
        </div>
      </div>
    </div>

  </div>
</div>

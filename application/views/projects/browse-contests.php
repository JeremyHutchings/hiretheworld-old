<?
  /**
   * anonymous function only used in this view
   *
   * $sort_field is the current sort field to create a sort url for.
   * The returned object has the following field:
   * - field: copy of $sort_field
   * - class: css class name
   * - url: created by site_url with the new sort state.
   * - direction: new direction to sort on
   *
   * @param string
   * @return object
   */
  $create_sort_control = function ($sort_field) use ($category, $search, $sort, $direction, $sort_default_direction)
  {
    $url_search = (empty($search)) ? '*' : $search;

    $sort_class = 'sort-none';
    $caret = '';

    if ($sort_field == $sort)
    {
      $sort_class = "sort-{$direction}";
      $new_direction = ($direction == 'up') ? 'down' : 'up';
      $caret = ' <i class="icon-caret-' . $direction . '"></i>';
    }
    else
    {
      $new_direction = $sort_default_direction[$sort_field];
    }

    return (object)array(
      'field' => $sort_field,
      'class' => $sort_class,
      'url' => site_url("browse/projects/{$category}/{$url_search}/{$sort_field}/{$new_direction}"),
      'direction' => $new_direction,
      'caret' => $caret
    );
  };
?>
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
                <?= form_hidden('sort', $sort); ?>
                <?= form_hidden('direction', $direction); ?>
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
                    <? $sort_ctl = $create_sort_control('time'); ?>
                    <a class="<?= $sort_ctl->class ?> browse-sort" sort_field="<?= $sort_ctl->field ?>" sort_direction="<?= $sort_ctl->direction ?>" href="<?= $sort_ctl->url ?>">Time Left<?= $sort_ctl->caret ?></a>
                  </div>
                  <div class="span1-5">
                    <? $sort_ctl = $create_sort_control('entries'); ?>
                    <a class="<?= $sort_ctl->class ?> browse-sort" sort_field="<?= $sort_ctl->field ?>" sort_direction="<?= $sort_ctl->direction ?>" href="<?= $sort_ctl->url ?>">Entries<?= $sort_ctl->caret ?></a>
                  </div>
                  <div class="span1-5">
                    <? $sort_ctl = $create_sort_control('prize'); ?>
                    <div class="prize-offset">
                      <a class="<?= $sort_ctl->class ?> browse-sort" sort_field="<?= $sort_ctl->field ?>" sort_direction="<?= $sort_ctl->direction ?>" href="<?= $sort_ctl->url ?>">Prize<?= $sort_ctl->caret ?></a>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <? foreach ($projects as $key => $project_data): ?>
              <?
                $systemProject->load($project_data);

                $project = $systemProject->project_factory();

                $timeLeft = remainingTimeString($systemProject->project_date);
                if ($timeLeft === '0') {
                  $timeLeft = 'Closed';
                  $ends = 'ended';
                } else {
                  $ends = 'ends';
                }
              ?>
              <div class="row">
                <div class="span12 element text-center <?= ($systemProject->project_display) ? 'highlight' : '' ?> <?= ($timeLeft == 0) ? 'ended' : '' ?>">
                  <div class="row">
                    <div class="span6 text-left">
                      <div class="project-name">
                        <div class="element-block">
                          <div class="span5-5">
                            <a href="<?= createProjectURL($project) ?>"><?= ((!$this->auth_user->exists()) && $systemProject->project_auth_required) ? "Private {$categories[$systemProject->project_subcategory_id]} Design Contest" : $systemProject->project_name ?></a>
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
                        <? if ($systemProject->project_featured): ?>
                          <i class="icon-star icon-large" title="Featured Contest"></i>
                        <? endif ?>
                        <? if ($systemProject->project_auth_required): ?>
                          <i class="icon-lock icon-large" title="You must be logged in to view this contest"></i>
                        <? endif ?>
                        <? if ($project->has('ps')): ?>
                          <i class="icon-eye-close icon-large" title="Blind Contest<br>Designs hidden during contest"></i>
                        <? endif ?>
                      </div>
                    </div>
                    <div class="span2">
                      <div class="element-block">
                        <span title="Contest <?= $ends.' '.format_GMT($systemProject->project_date) ?> GMT"><?= $timeLeft ?></span>
                      </div>
                    </div>
                    <div class="span1-5">
                      <div class="element-block">
                        <?= $systemProject->project_entries ?>
                      </div>
                    </div>
                    <div class="span1-5">
                      <div class="element-block">
                        <div class="span1-5 prize-offset">
                          <?
                            $budgetType = (object) $project->budgetType();
                          ?>
                          <? if( $budgetType->code == 'Pro' ): ?>
                            <img class="pro" src="<?= site_url('application/images/elite-badge.png') ?>" alt="Elite Project">
                          <? elseif( $budgetType->code == 'Standard' ): ?>
                            <img class="pro" src="<?= site_url('application/images/pro-badge.png') ?>" alt="Professional Project">
                          <? else: ?>
                            <img class="pro" src="<?= site_url('application/images/budget-badge.png') ?>" alt="Budget Project">
                          <? endif ?>
                          <? if( $this->auth_user->isProvider() ): ?>
                            <br />
                            $<?= (int) round($systemProject->project_total - $project->tourneyCharge()) ?>
                          <? endif ?>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            <? endforeach ?>

            <div class="pagination pagination-centered">
              <?= $this->pagination->create_links() ?>
            </div>

          </div>
        </div>
      </div>
    </div>

  </div>
</div>

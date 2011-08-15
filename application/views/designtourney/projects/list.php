<div id="header-yellow">
  <div class="container">
    <? if( $projectTypeObject->exists() ): ?>
      <h1><?= ucfirst($status) ?> Design Contests &raquo; <?= $projectTypeObject->category()->_html->name ?> &raquo; <?= $projectTypeObject->_html->name ?></h1>
    <? else : ?>
      <h1><?= ucfirst($status) ?> Design Contests</h1>
    <? endif ?>
    <div class="span-24 text-right last append-bottom">
      <? if( $status == 'open' ): ?>
        <? if( $projectTypeObject->exists() ): ?>
          <div class="span-14 last space-bottom">
            <a href="<?= str_replace('open','list',current_url()) ?>" class="font-white">Show Open and Closed "<?= $projectTypeObject->_html->name ?>" Design Contests</a>
          </div>
        <? endif ?>
        <div class="span-14 last">
          <a href="<?= HTW.'designtourney/projects' ?>" class="font-white">Show All Open and Closed Design Contests</a>
        </div>
      <? else: ?>
        <? if( $projectTypeObject->exists() ): ?>
          <div class="span-14 space-bottom last">
            <a href="<?= str_replace('list','open',current_url()) ?>" class="font-white">Show Open "<?= $projectTypeObject->_html->name ?>" Design Contests Only</a>
          </div>
        <? endif ?>
        <div class="span-14 last">
          <a href="<?= HTW.'designtourney/projects/open' ?>" class="font-white">Show All Open Design Contests</a>
        </div>
      <? endif ?>
      <div class="span-10 last">
        <? if( !$this->auth_user->loggedIn() ): ?>
            <a href="<?= site_url('users/register/?register_action=start-a-contest') ?>" class="action large right">Register and Start Your Contest Now!</a>
        <? else: ?>
          <a href="<?= site_url('designtourney/projects/new') ?>" class="action large right">Start Your Contest Now!</a>
        <? endif ?>
      </div>
    </div>
    <div class="span-24 last append-bottom">
      <a href="#" id="filter_link" class="font-white">Filter by Contest Type</a>
    </div>
    <div class="span-24 last hidden filter">
      <? foreach($categories as $category): ?>
        <?
          $category = $categoryObject->load($category);
          $projectTypes = $category->projectTypes();
        ?>
        <div class="span-6 project-category append-bottom">
          <h5 class="font-white"><?= $category->_html->name ?></h5>
          <? foreach($projectTypes as $projectType): ?>
            <? $projectType = $projectTypeObject->load($projectType); ?>
            <div class="span-5 space-bottom">
              <? if( $status == 'open' ): ?>
                <a href="<?= HTW.'designtourney/projects/open/'.strtolower($category->_html->name).'/'.strtolower(url_title($projectType->name)).'/'.$projectType->id.'/1' ?>" title="<?= $projectType->_html->name.' design' ?>" class="font-white"><?=$projectType->_html->name ?></a>
              <? else: ?>
                <a href="<?= HTW.'designtourney/projects/list/'.strtolower($category->_html->name).'/'.strtolower(url_title($projectType->name)).'/'.$projectType->id.'/1' ?>" title="<?= $projectType->_html->name.' design' ?>" class="font-white"><?=$projectType->_html->name ?></a>
              <? endif ?>
            </div>
            <div class="span-1 last font-white"><?= $projectType->numberOfProjects($status) ?></div>
          <? endforeach ?>
        </div>
      <? endforeach ?>
    </div>
    <div id="sub-tabs" class="span-24 last">
      <ul>
        <li class="current"><a href="#">Design Contests</a></li>
        <li><a href="<?= HTW . "idea-contests/projects"?>">Idea Contests</a></li>
        <? if ( false ): ?>
          <li><a href="<?= site_url('viral-contests/contests') ?>">Viral Contests</a></li>
        <? endif ?>
      </ul>
    </div>
  </div>
</div>
<div id="content">
  <div class="container">
    <? if( $projectObject->numberOfPaidProjects($project_type_id,$status,$category_type) > 0 ): ?>
      <div class="span-24 last append-bottom">
        <div class="pagination right prepend-top"><?= $this->pagination->create_links() ?></div>
      </div>
    <? endif ?>
    <div class="span-24 last append-bottom prepend-top">
      <table class="span-24 last">
        <tr>
          <th class="span-14 first">Project</th>
          <th class="span-3">Type</th>
          <th class="span-3">Ends In</th>
          <th class="span-2">Prizes</th>
          <th class="span-2 last">Entries</th>
        </tr>
        <? foreach($projects as $project): $project = $projectObject->load($project) ?>
          <tr>
            <td class="span-9">
                <strong><a href="<?= site_url( contest_uri( $project ) . 'project/'.url_title($project->name).'/entries/'.$project->id ) ?>" class="font-dark"><?= $project->_html->name ?></a></strong>
                <br />
                <?= $project->_html->public_description ?>
              <?
                if( $date = diff($project->end_date()) )
                {
                  if($date->days > 0 and $date->hours > 0)
                    if($date->days == 1 and $date->hours == 1)
                      $remaining_time = $date->days.' day '.$date->hours.' hour';
                    elseif($date->days == 1 and $date->hours != 1)
                      $remaining_time = $date->days.' day '.$date->hours.' hours';
                    elseif($date->days != 1 and $date->hours == 1)
                      $remaining_time = $date->days.' days '.$date->hours.' hour';
                    else
                      $remaining_time = $date->days.' days '.$date->hours.' hours';
                  elseif($date->days > 0)
                    if($date->days == 1)
                      $remaining_time = $date->days.' day';
                    else
                      $remaining_time = $date->days.' days';
                  elseif($date->hours > 0)
                    if($date->hours == 1 )
                      $remaining_time = $date->hours.' hour';
                    else
                      $remaining_time = $date->hours.' hours';
                  elseif($date->minutes > 0)
                    if($date->minutes == 1 )
                      $remaining_time = $date->minutes.' minutes';
                    else
                      $remaining_time = $date->minutes.' minutes';
                  else
                    $remaining_time = $project->status();
                }
              ?>
            </td>
            <td class="span-3">
              <?= $project->projectType()->_html->name ?>
              <? if( $project->projectType()->_html->name == 'Small Website' or $project->projectType()->_html->name == 'Large Website' ): ?>
                <br />( <?= $project->number_of_pages ?> pages )
              <? endif ?>
            </td>
            <td class="span-3"><?= $remaining_time ?></td>
            <td class="span-2">$<?= number_format($project->combinedPrizeAmounts(),2) ?></td>
            <td class="span-2 last"><?= $project->numberOfEntries() ?></td>
          </tr>
        <? endforeach ?>
      </table>
    </div>
    <? if( $projectObject->numberOfPaidProjects($project_type_id,$status, $category_type) > 0 ): ?>
      <div class="span-24 last">
        <div class="pagination right"><?= $this->pagination->create_links() ?></div>
      </div>
    <? endif ?>
  </div>
</div>

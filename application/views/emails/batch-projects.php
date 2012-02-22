<?
  // buffer all list output because we want to show total dollar stats
  // before showing the list
  $buf = '';
  $categories = array();

  // sort pending entries by log (because we don't have a better way
  // to sort for now TODO:)
  ksort($logEntries);
  foreach ($logEntries as $entry)
  {
    foreach ($entry->identities as $filterName) {
      $filter = $this->userfilter;
      $filter->readUserFilter($user->user_name, $filterName);
      $catList = json_decode($filter->subcategory_list_freelance, true);
      foreach ($catList as $key => $value) {
        if($key==0){
          foreach (array(1,4,5,6,8,25) as $cat) {
            $categoryObject->read($cat);
            if(!isset($categories[$categoryObject->_html->name]['count']))
              $categories[$categoryObject->_html->name]['count']=0;
          }
          break;
        }
        $categoryObject->read($key);
        if(!isset($categories[$categoryObject->_html->name]['count']))
              $categories[$categoryObject->_html->name]['count']=0;
      }
    }

    $this->SystemLog->load($entry->data, true, true);
    $proj = $this->SystemLog->_logged_object;
    $proj->obj = $proj->project_factory();

    $breadcrumbs = UserFilter::subcategoryBreadcrumbs($proj->project_type, $proj->project_subcategory_id);

    if ($proj->project_type == $this->config->item('sites')->freelance)
    {
      $perHourLabel = '';

      if ($proj->obj->isHourly())
      {
        $proj_type_string = '/hour';
        $perHourLabel = ' / hr';
      }
      elseif ($proj->obj->isFixed())
      {
        $proj_type_string = ' - fixed';
      }
      elseif( $proj->obj->isPerUnit() )
      {
        $proj_type_string = '/'.(empty($proj->obj->unit_name) ? 'unit' : $proj->obj->unit_name);
        $perHourLabel = ' / '.(empty($proj->obj->unit_name) ? 'unit' : $proj->obj->unit_name);
      }

      $proj_url = site_url(url_title($breadcrumbs[1]->text)."/projects/".url_title($proj->_html->project_name)."/view/".$proj->obj->id);
      $proj_end_date = '';
      $budgetLabel = 'Budget';

    $money = money($proj->project_total, true);

    $categories[$breadcrumbs[1]->text]['count']+=1;
    $categories[$breadcrumbs[1]->text]['url']=site_url('browse/' . $breadcrumbs[1]->auto);
    $categories[$breadcrumbs[1]->text]['jobs'][]=
    "
    <p><a href=\"$proj_url\">{$proj->_html->project_name}</a> ($money{$proj_type_string}) ".($proj->obj->project_get_featured() ? '<b>FEATURED</b>' : '')."</p>
    <p>".substr($proj->obj->description,0,150).(strlen($proj->obj->description)>150 ? '...' : '')." <a href=\"$proj_url\">(details)</a></p>
    ";
    }
  } // foreach ($logEntries)
?>

<? if( !empty( $user->first_name ) ): ?>
  <p>Hi <?= $user->first_name ?>,</p>
<? else: ?>
  <p>Hi <?= $user->user_name ?></p>
<? endif ?>
<p>
  Here are the newest projects posted to HiretheWorld. <b>(that match your notification preferences)</b></p>
<a href="<?= site_url('settings/notifications') ?>">Click here to customize your notifications preferences</a>

<p>
  <b><a href="<?= site_url('browse/Design-Contests~(DESIGN)') ?>">Design Contests:</a></b> <?= money( round($prizeTotal, -2),true ) ?> available across <?= $contestCount ?> contests
  </p>
  <b><a href="<?= site_url('browse/Freelance-Jobs~(FREELANCE)') ?>">Open Projects:</a></b>
  <? foreach ($categories as $name => $category): ?>
    <?='<a href="'.$category['url'].'">'.$name.' ('.$category['count'].')</a>'.($name == end(array_keys($categories)) ? '<br/><br/>' : ' |') ?>
  <? endforeach ?>

  <? foreach ($categories as $name => $category): ?>
    <?='<br/><b><a href="'.$category['url'].'">'.$name.'</a></b><br/><br/>' ?>
    <? foreach ($category['jobs'] as $job): ?>
      <?= $job ?>
    <? endforeach ?>
  <? endforeach ?>

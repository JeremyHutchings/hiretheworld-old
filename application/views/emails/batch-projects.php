<?php
  // buffer all list output because we want to show total dollar stats
  // before showing the list
  $buf = '';
  $categories = array();
  $newContests = 0;

  // sort pending entries by log (because we don't have a better way
  // to sort for now TODO:)
  ksort($logEntries);
  foreach ($logEntries as $entry)
  {
    foreach ($entry->identities as $filterName)
    {
      $userfilter->readUserFilter($user->user_name, $filterName);
      $catList = json_decode($userfilter->subcategory_list_freelance, true);

      // catlist might not be valid anymore, so detect for it and continue
      // if it's not valid
      if (empty($catList))
      {
        continue;
      }

      foreach ($catList as $key => $value)
      {
        if($key==0)
        {
          $fr_categories = $categoryObject->all(category::$_TYPES['category'], true);
          foreach ($fr_categories as $fr_cat)
          {
            $cat = $fr_cat->id;
            $categoryObject->read($cat);
            if(!isset($categories[$categoryObject->_html->name]['count']))
            {
              $categories[$categoryObject->_html->name]['count']=0;
              $categories[$categoryObject->_html->name]['url']= site_url('browse/projects/'.$categoryObject->category_url);
              $categories[$categoryObject->_html->name]['jobs']=array();
            }
          }

          break;
        }

        $categoryObject->read($key);
        if(!isset($categories[$categoryObject->_html->name]['count']))
        {
          $categories[$categoryObject->_html->name]['count']=0;
          $categories[$categoryObject->_html->name]['url']= site_url('browse/projects/'.$categoryObject->category_url);
          $categories[$categoryObject->_html->name]['jobs']=array();
        }

      }

      $categoryObject->read($key);
      if(!isset($categories[$categoryObject->_html->name]['count']))
      {
        $categories[$categoryObject->_html->name]['count']=0;
        $categories[$categoryObject->_html->name]['url']= site_url('browse').url_title($categoryObject->_html->name) . "~(F{$categoryObject->id})";
        $categories[$categoryObject->_html->name]['jobs']=array();
      }

    }

    $this->SystemLog->load($entry->data, true, true);
    $proj = $this->SystemLog->_logged_object;
    $proj->obj = $proj->project_factory();

    $breadcrumbs = UserFilter::subcategoryBreadcrumbs($proj->project_type, $proj->project_subcategory_id);

    if ($proj->project_type == $this->config->item('sites')->freelance)
    {
      // there are no freelance jobs any more so there's currently
      // no point in showing 0 available jobs
      if (0)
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

        $budget = $proj->obj->budget == null ? 'Flexible' : money($proj->project_total, true);

        // breadcrumbs->text might not be valid anymore because of the
        // categories --> skills change
        if (empty($breadcrumbs[1]->text))
        {
          continue;
        }

        if( isset($categories[$breadcrumbs[1]->text]['count']) )
        {
          $categories[$breadcrumbs[1]->text]['count'] += 1;

          if($proj->obj->project_get_featured())
          {
            $categories[$breadcrumbs[1]->text]['jobs'] = array_merge(array(
            "<table><tr><td style=\"font-family: Arial, sans-serif\"><b><a href=\"$proj_url\" style=\"font-family: Arial, sans-serif\">{$proj->_html->project_name}</a> ($budget{$proj_type_string}) </b></td><td bgcolor=\"#ffff00\" style=\"font-family: Arial, sans-serif\"><b>FEATURED</b></td></tr></table>
            ".mb_substr($proj->obj->description,0,150).(mb_strlen($proj->obj->description)>150 ? '...' : '')." <a href=\"$proj_url\">(details)</a><br/><br/>
            "), $categories[$breadcrumbs[1]->text]['jobs']);
          }
          else
          {
            $categories[$breadcrumbs[1]->text]['jobs'][]=
            "<table><tr><td style=\"font-family: Arial, sans-serif\"><b><a href=\"$proj_url\" style=\"font-family: Arial, sans-serif\">{$proj->_html->project_name}</a> ($budget{$proj_type_string}) </b></td></tr></table>
            ".mb_substr($proj->obj->description,0,150).(mb_strlen($proj->obj->description)>150 ? '...' : '')." <a href=\"$proj_url\">(details)</a><br/><br/>
            ";
          }

        }

      }

    }
    else
    {
      $newContests++;
    }
  } // foreach ($logEntries)
?>

<? if( !empty( $user->first_name ) ): ?>
  <p>Hi <?= $user->first_name ?>,</p>
<? else: ?>
  <p>Hi <?= $user->user_name ?></p>
<? endif ?>
<? if( $process_frequency !== false ): ?>
  <p>
    <strong>Important: You haven't <a href="<?= site_url('users/login') ?>">logged into your HiretheWorld account</a> for a while. You will now be receiving these project summary emails <?= $process_frequency ?>. If you would like to go back to your original preference, all you would have to do is <a href="<?= site_url('users/login') ?>">log into your HiretheWorld account</a>.</strong>
  </p>
<? endif ?>
<p>
  Here are the newest projects posted to HiretheWorld. <b>(that match your notification preferences)</b>
</p>
<a href="<?= site_url('settings/notifications') ?>">Click here to customize your notifications preferences</a>

<? if($contestCount): ?>
  <p>
    <b><a href="<?= site_url('browse/projects/DESIGN') ?>">Design Contests:</a></b> <?= money( round($prizeTotal, -2),true ) ?> available across <?= $contestCount ?> contests <?=($newContests!=0 ? "(".$newContests." new)" : "") ?>
  </p>

  <table width="100%" cellpadding="3" cellspacing="3" style="width: 100%; border-top: 1px solid #000; border-left: 1px solid #000; border-right: 1px solid #000; background: #fff;">
  <? foreach ($contest_array as $item): ?>
    <?
      $link = str_replace(' ','-',$item->name);
      if( empty($item->entries) )
        $item->entries = 0;
    ?>
    <tr>
      <td style="border-bottom: 1px solid #000;"><a href="<?= createProjectURL($item->id) ?>"><?= $item->name ?></a></td>
      <td style="border-bottom: 1px solid #000;"><?= $item->type ?> Design</td>
      <td style="border-bottom: 1px solid #000;">$<?= $item->total ?> in Prizes</td>
      <td style="border-bottom: 1px solid #000;"><?= $item->entries ?> entries</td>
    </tr>
  <? endforeach ?>
  </table>
  <br />

<? endif ?>
<?
  // there are no freelance jobs any more so there's currently
  // no point in showing 0 available jobs
?>
<? if(0 && count($categories)): ?>
  <b><a href="<?= site_url('browse/projects/FREELANCE') ?>">Open Projects:</a></b>
  <? foreach ($categories as $name => $category): ?>
    <?='<a href="'.$category['url'].'">'.$name.' ('.$category['count'].')</a>'.($name == end(array_keys($categories)) ? '<br/><br/>' : ' |') ?>
  <? endforeach ?>

  <? foreach ($categories as $name => $category): ?>
    <? if(count($category['jobs'])): ?>
      <?='<br/><table width = "750" height="30" bgcolor="#dfdfdf" style="font-size:120%"><tr><td><b><a href="'.$category['url'].'" style="text-decoration:none; color:#000001; font-family: Arial, sans-serif">'.$name.'</a></b></td></tr></table><br/>' ?>
      <? foreach ($category['jobs'] as $job): ?>
        <?= $job ?>
      <? endforeach ?>
    <? endif ?>
  <? endforeach ?>
<? endif ?>
<br/>

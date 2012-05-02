<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/*
* Returns a url that gets passed to all social
* sharing widgets. The url is produced for projects,
* Contests, users and entries
*/
function share_url( $object )
{
  if( strstr(get_class($object), 'User') )
    return site_url('profile/'. $object->user_name);
  elseif( strstr(get_class($object), 'Entry') )
  {
    $project_type = pre_ci_run_db_routing_helper_url_segment( $object->project()->projectType()->name.' design' );
    $project_title = pre_ci_run_db_routing_helper_url_segment( $object->project()->name );
    $designer_name = pre_ci_run_db_routing_helper_url_segment( $object->designer()->user_name );
    return site_url($project_type.'/contests/'.$project_title.'/'.$designer_name.'/entry/'.$object->id);
  }
  elseif( strstr(get_class($object), 'Project') )
  {
    $project_type = pre_ci_run_db_routing_helper_url_segment( $object->projectType()->name.' design'  );
    $project_title = pre_ci_run_db_routing_helper_url_segment( $object->name );
    return site_url($project_type.'/contests/'.$project_title.'/'.$object->id);
  }
  elseif( strstr(get_class($object), 'Job') )
  {
    $project_type = pre_ci_run_db_routing_helper_url_segment( $object->subcategory()->category()->name );
    $project_title = pre_ci_run_db_routing_helper_url_segment( $object->title );
    return site_url($project_type.'/projects/'.$project_title.'/view/'.$object->id);
  }
}

/**
 * Returns Design Jury beautfied link for a project
 *
 * @param  object  $project
 * @param  integer $hon_code
 * @return string
 */
function hot_or_not_share( $project, $hon_code )
{
  $project_type = pre_ci_run_db_routing_helper_url_segment( $project->projectType()->name.' design'  );
  $project_title = pre_ci_run_db_routing_helper_url_segment( $project->name );
  return site_url($project_type.'/contests/'.$project_title.'/'.$project->id . '/graphic-design-jury/' . $hon_code);
}

/*
* Sets open grap data to be used
* in the main template
*/
function set_OG_data( $object, &$data )
{
  $ci = &get_instance();
  if( !is_object($object) && $object == 'sign-up' )
  {
    $user = $ci->load->model_temp('htw_user');
    $user = $user->read($data['user_id']);
    if(empty($user) || !$user->exists() || $user->private)
      $data['og_title'] = 'Sign-up for HiretheWorld and get professional online work done!';
    else
      $data['og_title'] = $user->displayName(false).' wants you to join them on HiretheWorld!';
    $data['og_img'] = site_url('/application/images/og_logo.png');
    $data['og_description'] = '1000\'s of online freelancers are ready to work on your project at HiretheWorld';
  }
  elseif( strstr(get_class($object), 'User') )
  {
    $data['og_type'] = 'profile';
    $skills = $object->getFeaturedSkills();
    $data['og_img'] = $object->avatar(120);
    if( count( $skills ) )
      $data['og_title'] = 'Hire freelancer '.$object->displayName(false).' to help work on your '.$skills[0]->name.' projects';
    else
      $data['og_title'] = 'Hire freelancer '.$object->displayName(false).' to help work on your projects';
    $data['og_description'] = '1000\'s of online freelancers are ready to work on your project at HiretheWorld';
  }
  elseif( strstr(get_class($object), 'Entry') )
  {
    $project_type = $object->project()->projectType()->name;
    $data['og_img'] = $object->file()->thumb();
    $data['og_title'] = $project_type.' design '.'created by professional graphic designer '. $object->designer()->displayName(false);
    $data['og_description'] = '1000\'s of online freelancers are ready to work on your project at HiretheWorld';
  }
  elseif( strstr(get_class($object), 'Project') )
  {
    $project_type = $object->projectType()->name;

    // If we have not selected all the winners for a project
    if( !$object->winnersSelected() )
    {
      if( $object->numberOfEntries(null, array('dt_entries.deleted' => 0)) > 0 )
      {
        if( $object->numberOfEntries('rated') > 0 )
        {
          $data['og_img'] = $object->highestRatedEntry()->file()->thumb();
        }
        else
        {
          $entry = $ci->load->model_temp('entry');
          foreach( $object->entries(null, 1, array('deleted'=>0, 'withdrawn'=>0), null, null, 'rating', 3) as $entry_row )
          {
            $entry->load( $entry_row );
            $data['og_img'][] = $entry->file()->thumb();
          }
        }
      }
      else
        $data['og_img'] = site_url('/application/images/og_logo.png');
    }
    else
    {
      $winner = $ci->load->model_temp('projectwinner');
      $winner->load( $object->winners(1) );
      $data['og_img'] = $winner->entry()->file()->thumb();
    }
    if( !$object->ended() )
    {
      if( isset($data['hot_or_not_code']) )
      {
        $data['og_title'] = 'Desigh Jury for ' . $project_type.' design contest being held by '.$object->owner()->displayName(false);
        $data['og_description'] = $object->owner()->displayName(false).' is looking for feedback on their '.$project_type.' design contest. Rate their entries through the "Design Jury" feature.';
      }
      else
      {
        $data['og_title'] = $project_type.' design contest being held by '.$object->owner()->displayName(false);
        $data['og_description'] = $object->owner()->displayName(false).'\'s '.$project_type.' design contest is accepting entries for their '.money($object->combinedPrizeAmounts(), true).' prize';
      }
    }
    else
    {
      $data['og_title'] = 'Great '.$project_type.' design contest held by '.$object->owner()->displayName(false);
      $data['og_description'] = $object->owner()->displayName(false).'\'s '.$project_type.' contest cost '.money($object->combinedPrizeAmounts(), true).' and received '.$object->numberOfEntries(null, array('dt_entries.deleted' => 0)).' entries from designers from all over the world!';
    }

  }
  elseif( strstr(get_class($object), 'Job') )
  {
    $project_type = $object->subcategory()->name;
    $data['og_img'] = site_url('/application/images/og_logo.png');
    if( $object->is('open') )
    {
      $data['og_title'] = 'Project '.$object->title.' is being done on HiretheWorld.com';
      if( $object->isFixed() )
        $data['og_description'] = 'This '.$project_type.' project is live and accepting applicants for a fixed budget of '.money($object->budget);
      elseif( $object->isHourly() )
        $data['og_description'] = 'This '.$project_type.' project is live and accepting applicants for an hourly budget of '.money($object->budget).' per hour';
      else
        $data['og_description'] = 'This '.$project_type.' project is live and accepting applicants for a budget of '.money($object->budget).' per '. ( empty( $object->unit_name ) ) ? 'unit' : $object->unit_name;
    }
    else
    {
      $data['og_title'] = 'Project '.$object->title.' was done on HiretheWorld.com';
      if( $object->isFixed() )
        $data['og_description'] = 'This '.$project_type.' project was completed for a fixed budget of '.money($object->budget);
      elseif( $object->isHourly() )
        $data['og_description'] = 'This '.$project_type.' project was completed for an hourly budget of '.money($object->budget).' per hour';
      else
        $data['og_description'] = 'This '.$project_type.' project was completed for a budget of '.money($object->budget).' per '. ( empty( $object->unit_name ) ) ? 'unit' : $object->unit_name;
    }
  }
}

?>
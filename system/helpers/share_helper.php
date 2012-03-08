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

/*
* Sets open grap data to be used
* in the main template
*/
function set_OG_data( $object, &$data )
{
  if( strstr(get_class($object), 'User') )
  {
    $data['og_img'] = $object->avatar();
    $data['og_title'] = 'Check out '.$object->displayName().' on HiretheWorld.';
    $data['og_description'] = $object->displayName(false).' is available for hire';
    if( count( $skills = $object->getFeaturedSkills() ) > 0 )
    {
      $data['og_description'] .= ', they are skilled in ';
      $count = 0;
      foreach( $skills as $skill )
      {
        $count++;
        if ( $count > 3 )
          break;
        $data['og_description'] .= $skill->name.', ';
      }
      $data['og_description'] .='and more';
    }
    $data['og_title'] .= ' '.$data['og_description'];
    return $data;
  }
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

?>
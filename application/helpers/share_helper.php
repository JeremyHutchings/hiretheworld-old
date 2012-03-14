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
  $ci = &get_instance();
  if( strstr(get_class($object), 'User') )
  {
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
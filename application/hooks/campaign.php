<?php
function get_campaign()
{
  $ci = & get_instance();
  if( $ci->input->get('c') )
  {
    $ci->load->model('campaign','campaign',true);
    $ci->campaign->readByCode( $ci->input->get('c') );
    if( $ci->campaign->exists() and !$ci->campaign->expired() )
    {
      // set a cookie that expires a year from now
      if( ENVIRONMENT == 'production' )
        $cookie = array('name'=>'campaign','value'=>$ci->campaign->id,'expire'=>31556926,'secure'=>true);
      else
        $cookie = array('name'=>'campaign','value'=>$ci->campaign->id,'expire'=>31556926,'secure'=>false);
      $ci->input->set_cookie($cookie); 
      $ci->session->set_userdata('campaign',$ci->campaign->id);
    }
  }
  elseif( $ci->input->cookie('campaign') )
  {
    $ci->load->model('campaign','campaign',true);
    $ci->campaign->read( $ci->input->cookie('campaign') );
    if( $ci->campaign->exists() and !$ci->campaign->expired() )
    {
      // set a cookie that expires a year from now
      if( ENVIRONMENT == 'production' )
        $cookie = array('name'=>'campaign','value'=>$ci->campaign->id,'expire'=>31556926,'secure'=>true);
      else
        $cookie = array('name'=>'campaign','value'=>$ci->campaign->id,'expire'=>31556926,'secure'=>false);
      $ci->input->set_cookie($cookie); 
      $ci->session->set_userdata('campaign',$ci->campaign->id);
    }
  }
}

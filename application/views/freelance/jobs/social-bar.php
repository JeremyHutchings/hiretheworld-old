<?
if( !$job->has('sej') and !$job->private and $job->published() )
{
  $data['assets']['share_ref'] = 'project-description';
  $data['assets']['share_link'] = share_url( $job );
  $data['object_type'] = 'job';
  $data['object_id'] = $job->id;
  $this->session->set_userdata('social_ref', 'project-description');
  // If the employer has not shared on two networks, then set incentives message

  if( $this->auth_user->owns($job) )
  {
    $sc = $job->socialClicks( array('by_network'=>true, 'start_date'=>$job->publish_date) );
    if( $job->hasIncentive() )
    {

    }
    else
    {
      if( count( $sc ) == 0 )
      {
        $data['incentives_class'] = 'incentives-start refresh';
        $data['incentives_html'] = '<a href="#" class="incentives-link"><strong>Share your project and get free upgrades.</strong> <br />Click here for details</a>';
      }
      elseif( count( $sc ) == 1 )
      {
        $network = socialclick::getType( $sc[0]->type );
        $data['incentives_class'] = 'incentives-inprogress refresh';
        $data['incentives_html'] = '<a href="#" class="incentives-link"><strong>You shared on '.$network->name.'!</strong> <br />If you share on one more network, you get a free uprade!</a>';
      }
      else
      {
        $data['incentives_class'] = 'incentives-inprogress refresh';
        $data['incentives_html'] = '<a href="#" class="incentives-link"><strong>Click here to claim your free upgrade!</a></strong>';
      }
      if( count($sc) < 2 )
        $data['incentives_fallr_content'] = '<p>Sharing your project with your network benefits you and our community of freelancers. Share your project on two social networks and get one of the following upgrades for free</p><ul><li><strong>Feature your project posting</strong></li><li><strong>A $5 credit towards your next payment</strong></li></ul>';
      else
        $data['incentives_fallr_content'] = '<form id="incentives-form" method="post" action="'.site_url('freelance/jobs/addIncentive').'"><p>I would like to: </p><p><input type="radio" id="ff" value="ff" name="incentive_id" class="required" /><label for="ff">Feature my project for free</label></p><p><input type="radio" id="c5" value="c5" name="incentive_id" class="required" /><label for="c5">Receive a $5 credit in my HiretheWorld Account</label></p><input type="hidden" name="job_id" value="'.$job->id.'" /><input type="hidden" name="redirect" value="'.current_url().'" /></form>';
    }

  }
  $this->load->view('includes/social-widgets/social-widget-vert', $data);
}
?>

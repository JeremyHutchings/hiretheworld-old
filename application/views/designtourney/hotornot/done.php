<?= form_hidden('project_id', $project->id); ?>
<?= form_hidden('code', $code); ?>
<div id="container" class="container hot-or-not-done">
  <h1>You're done! Thank you for rating.</h1>
  <h2>Share this contest to get more ratings</h2>
  <?
    if( $project->hot_or_not_public == 1 )
    {
      $data['assets']['share_ref'] = 'hot-or-not-page';
      $data['assets']['share_link'] = hot_or_not_share( $project, $project->code );
      $this->session->set_userdata('social_ref', 'hot-or-not-page');
      $this->load->view('includes/social-widgets/social-widget-hor', $data);
    }
  ?>
  <div id="entries"></div>
  <div class="span-24 action-btn-wrapper">
    <a class="action large" href="<?= site_url('designtourney/projects/new') ?>">Start Your Own Contest Now!</a>
  </div>
 </div>
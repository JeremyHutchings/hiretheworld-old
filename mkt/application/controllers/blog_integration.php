<?
class Blog_Integration extends CI_Controller {

  function getHeader($user=NULL)
  {
    parent::__construct();
    $this->load->helper( array('form','date') );
    if( $this->auth_user->loggedIn() )
    {
      $this->load->model('fr_user','fr_user',true);
      $this->load->model('dt_user','dt_user',true);
      $this->fr_user->read($this->auth_user->id);
      $this->dt_user->read($this->auth_user->id);
      $this->load->model('notification','notification',true);
      $this->load->model('assignment','assignment',true);
      $this->load->model('project','project',true);

      if( $this->auth_user->isClient() )
      {
        $this->load->model('job','job',true);
        $data['jobs'] = $this->fr_user->recentJobs('open');
        $data['jobObject'] = $this->job;
      }
      else
      {
        $this->load->model('candidate','candidate',true);
        $data['applications'] = $this->candidate->recentApplications($this->auth_user);
        $data['applicationObject'] = $this->candidate;
      }
      $data['now'] = date('Y-m-d H:i:s',now());
      $data['assignments'] = $this->fr_user->recentAssignments();
      $data['contests'] = $this->dt_user->recentProjects();
      $data['htw_user'] = $this->auth_user;
      $data['dt_user'] = $this->dt_user;
      $data['fr_user'] = $this->fr_user;
      $data['contestObject'] = $this->project;
      $data['notifications'] = $this->notification->forUser( $this->auth_user,5 );
      $data['notificationObject'] = $this->notification;
      $data['assignmentObject'] = $this->assignment;
      $data['view'] = 'users/home';
      $data['assets'] = get_assets('blog');
      $data['page_title'] ='My Home';
      $data['page_description'] = '';
      $output = $this->load->view('includes/top', $data, true);
    }
    else
    {
      $this->load->model('dt_user','dt_user',true);
      $this->dt_user->read($this->auth_user->id);
      $data['dt_user'] = $this->dt_user;
      $this->load->helper(array('url','s3_auth'));
      $this->load->model('project','project',true);
      $this->load->model('entry','entry',true);
      $data['projects'] = $this->project->featured();
      $data['projectObject'] = $this->project;
      $data['entryObject'] = $this->entry;
      $data['entries'] = $this->entry->featured(0,6);
      $data['view'] = 'getHeader';
      $data['assets'] = get_assets('blog');
      $data['page_title'] ='Logo Design, Website Design and Other Custom Designs';
      $data['page_description'] = '';
      $output = $this->load->view('includes/top', $data, true);
    }
    echo $output;
  }

  function getFooter($user=NULL)
  {
    parent::__construct();
    $this->load->helper( array('form','date') );
    if( $this->auth_user->loggedIn() )
    {
      $this->load->model('fr_user','fr_user',true);
      $this->load->model('dt_user','dt_user',true);
      $this->fr_user->read($this->auth_user->id);
      $this->dt_user->read($this->auth_user->id);
      $this->load->model('notification','notification',true);
      $this->load->model('assignment','assignment',true);
      $this->load->model('project','project',true);

      if( $this->auth_user->isClient() )
      {
        $this->load->model('job','job',true);
        $data['jobs'] = $this->fr_user->recentJobs('open');
        $data['jobObject'] = $this->job;
      }
      else
      {
        $this->load->model('candidate','candidate',true);
        $data['applications'] = $this->candidate->recentApplications($this->auth_user);
        $data['applicationObject'] = $this->candidate;
      }
      $data['now'] = date('Y-m-d H:i:s',now());
      $data['assignments'] = $this->fr_user->recentAssignments();
      $data['contests'] = $this->dt_user->recentProjects();
      $data['htw_user'] = $this->auth_user;
      $data['dt_user'] = $this->dt_user;
      $data['fr_user'] = $this->fr_user;
      $data['contestObject'] = $this->project;
      $data['notifications'] = $this->notification->forUser( $this->auth_user,5 );
      $data['notificationObject'] = $this->notification;
      $data['assignmentObject'] = $this->assignment;
      $data['view'] = 'users/home';
      $data['assets'] = get_assets('blog');
      $data['page_title'] ='My Home';
      $data['page_description'] = '';
      $output = $this->load->view('includes/bottom', $data, true);
    }
    else
    {
      $this->load->model('dt_user','dt_user',true);
      $this->dt_user->read($this->auth_user->id);
      $data['dt_user'] = $this->dt_user;
      $this->load->helper(array('url','s3_auth'));
      $this->load->model('project','project',true);
      $this->load->model('entry','entry',true);
      $data['projects'] = $this->project->featured();
      $data['projectObject'] = $this->project;
      $data['entryObject'] = $this->entry;
      $data['entries'] = $this->entry->featured(0,6);
      $data['view'] = 'getHeader';
      $data['assets'] = get_assets('blog');
      $data['page_title'] ='Logo Design, Website Design and Other Custom Designs';
      $data['page_description'] = '';
      $output = $this->load->view('includes/bottom', $data, true);
    }
    echo $output;
  }

  function getCSS($user=NULL)
  {
    parent::__construct();
    $this->load->helper( array('form','date') );
    if( $this->auth_user->loggedIn() )
    {
      $this->load->model('fr_user','fr_user',true);
      $this->load->model('dt_user','dt_user',true);
      $this->fr_user->read($this->auth_user->id);
      $this->dt_user->read($this->auth_user->id);
      $this->load->model('notification','notification',true);
      $this->load->model('assignment','assignment',true);
      $this->load->model('project','project',true);

      if( $this->auth_user->isClient() )
      {
        $this->load->model('job','job',true);
        $data['jobs'] = $this->fr_user->recentJobs('open');
        $data['jobObject'] = $this->job;
      }
      else
      {
        $this->load->model('candidate','candidate',true);
        $data['applications'] = $this->candidate->recentApplications($this->auth_user);
        $data['applicationObject'] = $this->candidate;
      }
      $data['now'] = date('Y-m-d H:i:s',now());
      $data['assignments'] = $this->fr_user->recentAssignments();
      $data['contests'] = $this->dt_user->recentProjects();
      $data['htw_user'] = $this->auth_user;
      $data['dt_user'] = $this->dt_user;
      $data['fr_user'] = $this->fr_user;
      $data['contestObject'] = $this->project;
      $data['notifications'] = $this->notification->forUser( $this->auth_user,5 );
      $data['notificationObject'] = $this->notification;
      $data['assignmentObject'] = $this->assignment;
      $data['view'] = 'users/home';
      $data['assets'] = get_assets('blog');
      $data['page_title'] ='My Home';
      $data['page_description'] = '';
      $output = $this->load->view('includes/css',$data, true);
    }
    else
    {
      $this->load->model('dt_user','dt_user',true);
      $this->dt_user->read($this->auth_user->id);
      $data['dt_user'] = $this->dt_user;
      $this->load->helper(array('url','s3_auth'));
      $this->load->model('project','project',true);
      $this->load->model('entry','entry',true);
      $data['projects'] = $this->project->featured();
      $data['projectObject'] = $this->project;
      $data['entryObject'] = $this->entry;
      $data['entries'] = $this->entry->featured(0,6);
      $data['view'] = 'getHeader';
      $data['assets'] = get_assets('blog');
      $data['page_title'] ='Logo Design, Website Design and Other Custom Designs';
      $data['page_description'] = '';
      $output = $this->load->view('includes/css',$data, true);
    }
    echo $output;
  }

  function getJavascript($user=NULL)
  {
    parent::__construct();
    $this->load->helper( array('form','date') );
    if( $this->auth_user->loggedIn() )
    {
      $this->load->model('fr_user','fr_user',true);
      $this->load->model('dt_user','dt_user',true);
      $this->fr_user->read($this->auth_user->id);
      $this->dt_user->read($this->auth_user->id);
      $this->load->model('notification','notification',true);
      $this->load->model('assignment','assignment',true);
      $this->load->model('project','project',true);

      if( $this->auth_user->isClient() )
      {
        $this->load->model('job','job',true);
        $data['jobs'] = $this->fr_user->recentJobs('open');
        $data['jobObject'] = $this->job;
      }
      else
      {
        $this->load->model('candidate','candidate',true);
        $data['applications'] = $this->candidate->recentApplications($this->auth_user);
        $data['applicationObject'] = $this->candidate;
      }
      $data['now'] = date('Y-m-d H:i:s',now());
      $data['assignments'] = $this->fr_user->recentAssignments();
      $data['contests'] = $this->dt_user->recentProjects();
      $data['htw_user'] = $this->auth_user;
      $data['dt_user'] = $this->dt_user;
      $data['fr_user'] = $this->fr_user;
      $data['contestObject'] = $this->project;
      $data['notifications'] = $this->notification->forUser( $this->auth_user,5 );
      $data['notificationObject'] = $this->notification;
      $data['assignmentObject'] = $this->assignment;
      $data['view'] = 'users/home';
      $data['assets'] = get_assets('blog');
      $data['page_title'] ='My Home';
      $data['page_description'] = '';
      $output = $this->load->view('includes/basic_javascript', $data, true);
    }
    else
    {
      $this->load->model('dt_user','dt_user',true);
      $this->dt_user->read($this->auth_user->id);
      $data['dt_user'] = $this->dt_user;
      $this->load->helper(array('url','s3_auth'));
      $this->load->model('project','project',true);
      $this->load->model('entry','entry',true);
      $data['projects'] = $this->project->featured();
      $data['projectObject'] = $this->project;
      $data['entryObject'] = $this->entry;
      $data['entries'] = $this->entry->featured(0,6);
      $data['view'] = 'getHeader';
      $data['assets'] = get_assets('blog');
      $data['page_title'] ='Logo Design, Website Design and Other Custom Designs';
      $data['page_description'] = '';
      $output = $this->load->view('includes/basic_javascript', $data, true);
    }
    echo $output;
  }

}

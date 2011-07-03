<?
class Home extends Controller {

  function Home()
  {
    parent::Controller();
    $this->load->helper( array('form','date') );
  }

  function facebook()
  {
    $this->load->library('facebook');
    $opengraph =  array(
                'type'        => 'website',
                'title'       => 'My Awesome Site',
                'url'       => site_url(),
                'image'       => '',
                'description'   => 'The best site in the whole world'
              );

      $this->load->vars('opengraph', $opengraph);
      $this->load->view('facebook');

  }
  function facebook_login()
    {
      // This is the easiest way to keep your code up-to-date. Use git to checkout the
      // codeigniter-facebook repo to a location outside of your site directory.
      //
      // Add the 'application' directory from the repo as a package path:
      // $this->load->add_package_path('/var/www/haughin.com/codeigniter-facebook/application/');
      //
      // Then when you want to grab a fresh copy of the code, you can just run a git pull
      // on your codeigniter-facebook directory.

      if ( !$this->facebook->logged_in() )
      {
        // From now on, when we call login() or login_url(), the auth
        // will redirect back to this url.

        $this->facebook->set_callback(site_url('facebook_test'));

        // Header redirection to auth.

        $this->facebook->login();

        // You can alternatively create links in your HTML using
        // $this->facebook->login_url(); as the href parameter.
      }
      else
      {
        redirect('facebook_test');
      }
    }

    function facebook_logout()
    {
      $this->facebook->logout();
      redirect('facebook_test');
    }

  function index($user=NULL)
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
    $data['view'] = 'home/index';
    $data['assets'] = get_assets('home/index');
    $data['page_title'] ='Logo Design, Website Design and Other Custom Designs';
    $data['page_description'] = '';
    $this->load->view('includes/main',$data);
  }

  function howItWorks($section = 'design')
  {
    $data['view'] = 'home/how-it-works-'.$section;
    $data['assets'] = get_assets('home/howItWorks');
    if ($section == 'design')
    {
    $data['page_title'] = 'How Design Contests Work';
    }
    if ($section == 'freelance')
    {
    $data['page_title'] = 'How Freelance Jobs Work';
    }
    if ($section == 'idea')
    {
    $data['page_title'] = 'How Idea Contests Work';
    }
    if ($section == 'video')
    {
    $data['page_title'] = 'How Viral Video Contests Work';
    }

    $data['page_description'] = '';
    $this->load->view('includes/main',$data);
  }

  function help()
  {
    $data['view'] = 'home/help';
    $data['assets'] = get_assets('home/help');
    $data['page_title'] ='Frequently Asked Questions';
    $data['page_description'] = 'Find the answer to most of your questions about design contests here.';
    $this->load->view('includes/main',$data);
  }

  function careers()
  {
    $data['view'] = 'home/careers';
    $data['assets'] = get_assets('home/careers');
    $data['page_title'] ='Career Opportunities at Hiretheworld.com';
    $data['page_description'] = '';
    $this->load->view('includes/main',$data);
  }

  function contactUs()
  {
    $data['view'] = 'home/contact-us';
    $data['assets'] = get_assets('home/contactUs');
    $data['page_title'] ='Contact Us';
    $data['page_description'] = 'Contact us through our community or our helpdesk';
    $this->load->view('includes/main',$data);
  }

  function contactUsSubmit()
  {
    $url = "http://hiretheworld.zendesk.com/requests/embedded/create.json";

    $fields = $this->input->post();
    // These fields are the account information for Zendesk
    $fields['data-email-to']="dropbox@hiretheworld.zendesk.com";
    $fields['data-account-id']="68840";
    $fields['data-metric-modules']="Dropbox";

    //url-ify the data for the POST
    $fields_string = '';
    foreach($fields as $key=>$value) { $fields_string .= $key.'='.$value.'&'; }
    rtrim($fields_string,'&');

    //open connection
    $ch = curl_init();

    curl_setopt($ch,CURLOPT_URL,$url);
    curl_setopt($ch,CURLOPT_POST,count($fields));
    curl_setopt($ch,CURLOPT_POSTFIELDS,$fields_string);
    curl_setopt($ch,CURLOPT_RETURNTRANSFER,1);

    //execute post
    $result = curl_exec($ch);
    curl_close($ch);

    $status = json_decode($result);
    if (isset($status->error))
    {
      $this->session->set_usermsg(4,'Sorry, something went wrong and your question has not been submitted. Please try again.');
      redirect(HTW.'contact-us');
    }
    else
    {
      $this->session->set_usermsg(2,'Thank you, your question has been submitted and we will get back to you shortly.');
      redirect(HTW.'contact-us');
    }
  }

}
?>

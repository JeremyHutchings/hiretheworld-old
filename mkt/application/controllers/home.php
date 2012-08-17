<?
class Home extends CI_Controller {

  function __construct()
  {
    parent::__construct();
    $this->config->setSite('hiretheworld');
    $this->load->helper( array('form','date') );
  }

  function index($user=NULL)
  {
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
      redirect('how-it-works/contests-employers', 301);
      return; // patch to new mkt page

      $data['page_title'] = 'How Design Contests Work';
    }
    if ($section == 'freelance')
    {
      redirect('how-it-works/hire-a-freelance-contractor', 301);
      return; // patch to new mkt page

      $data['page_title'] = 'How Freelance Jobs Work';
    }
    if ($section == 'idea')
    {
      redirect('how-it-works/idea-contests', 301);
      return; // patch to new mkt page

      $data['page_title'] = 'How Idea Contests Work';
    }
    if ($section == 'video')
    {
      $data['page_title'] = 'How Viral Video Contests Work';
    }

    $data['page_description'] = '';
    $this->load->view('includes/main',$data);
  }
}
?>

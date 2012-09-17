<? if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Entries
 *
 * @uses CI_Controller
 * @package Idea-Contests
 */
class Entries extends CI_Controller {

  function __construct()
  {
    parent::__construct();
    $this->config->setSite('idea_contests');
    $this->load->helper(array('form', 's3_auth'));
    $this->load->library(array('upload'));
    $this->load->model('entry', 'entry', true);
  }

  function add($project_id)
  {
    if( $this->auth_user->loggedIn() )
    {
      if ( ($this->auth_user->hasCompleted('contact') and $this->auth_user->hasCompleted('email')) )
      {
        $this->load->model('project', 'project', true);
        $this->project->read( $project_id );

        if( $this->project->has('nda') and !$this->auth_user->signedNDA($this->project) )
        {
          $this->session->set_usermsg(4, 'You must sign the Non-Disclosure Agreement before submitting your entry.');
          redirect('idea-contests/projects/nda/'.$this->project->id);
          return;
        }
        elseif( $this->project->ended() )
        {
          $this->session->set_usermsg(4, 'Sorry, you can no longer submit entries because this contest is now closed.');
          redirect('idea-contests/project/'.url_title($this->project->name).'/entries/'.$this->project->id.'/');
          return;
        }

        $this->load->model('comment', 'comment', true);
        $this->load->model('dt_user', 'designer', true);

        $this->load->model('dt_user', 'author', true);
        $this->comment->project_id = $this->project->id;

        $data['comments'] = $this->project->comments();
        $data['author'] = $this->author;
        $data['entryObject'] = $this->entry;
        $data['commentObject'] = $this->comment;
        $data['project'] = $this->project;
        $data['page'] = 'add';
        $data['content_file'] = 'entries/form';
        $data['error'] = $this->upload->display_errors();
        $data['assets'] = get_assets('entries/add');
        $data['page_title'] = $this->entry->project()->name.' &raquo; Submit Idea';
        $data['page_description'] = '';
        $data['view'] = 'projects/view';

        $this->load->view('includes/main', $data);
      }
      else
      {
        $this->session->set_usermsg(9, 'Please complete registration before submiting an entry.');
        redirect('home');
        return;
      }

    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in to submit an entry.');
      redirect('users/login');
      return;
    }

  }

  function process()
  {
    if( $this->auth_user->loggedIn() )
    {
      $this->load->model('project', 'project', true);
      $this->project->read( $this->input->post('project_id') );
      if( $this->auth_user->owns( $this->project ) )
      {
        $this->session->set_usermsg(4, 'You can\'t submit an entry for your contest');
        redirect('projects/'. url_title($this->project->name). '/entries/'.$this->project->id);
        return;
      }
      elseif ( $this->auth_user->entriesPerProject( $this->project ) < 10 )
      {
        // Activate the freelancer and design contest account views
        $this->load->model('it_user', 'it_user', true);
        $this->it_user->read($this->auth_user->id);
        $this->it_user->addInterest();
        $this->auth_user->addType('Provider');

        $this->load->model('project', 'project', true);
        $this->project->read($this->input->post('project_id'));
        $this->entry->populate( $this->input );

        $this->entry->number = $this->entry->number();
        $this->entry->description = trim($this->entry->description);
        $this->entry->position = $this->project->numberOfEntries('unrated');

        $this->entry->date = dbtime();
        $this->entry->rating = 0;
        $this->entry->save();

        $this->load->model('notification', 'notification', true);
        $this->notification->newEntries($this->entry->project());

        $this->auth_user->watch($this->project);
        $this->session->set_usermsg(2, 'Your entry has been successfully submitted. Good luck!');
        redirect('idea-contests/project/' . url_title($this->project->name) . '/entries/' . $this->project->id);
        return;
      }
      else
      {
        $this->session->set_usermsg(4, 'You can submit a maximum of 10 entries per Idea Contest.  If you want to submit another entry, please delete one first!');
        redirect('idea-contests/entries/add/'.$this->input->post('project_id'));
        return;
      }

    }
    else
    {
      $this->session->set_usermsg(0, 'Please log in to submit an entry.');
      redirect('users/login');
      return;
    }

  }

  function view($id)
  {
    $this->load->model('paymentmethod', 'paymentMethod', true);
    $this->entry->read($id);
    if( !$this->auth_user->canView($this->entry) )
    {
      $this->session->set_usermsg(9, 'Sorry, you do not have access to view this entry.');
      redirect('users/login'); // checked message and aware of problems
      return;
    }
    else
    {
      $this->load->model('paymentmethod', 'paymentMethod', true);
      $this->load->model('country', 'country', true);
      $this->load->model('comment', 'comment', true);
      $this->load->model('entry', 'entryObject', true);
      $this->load->model('dt_user', 'author', true);
      $this->load->helper('s3_auth');

      $this->project = $this->entry->project();

      $this->comment->project_id = $this->project->id;
      $data['months'] = prepare_for_dropdown(paymentMethod::$_MONTHS);
      $data['years'] = payment_years();

      // #3333 reverted
      $data['countries'] = prepare_for_dropdown( $this->country->all(), 'name', 'code' );
      $data['comments'] = $this->comment->designs( $this->entry->designer() );
      $data['author'] = $this->author;
      $data['designer'] = $this->entry->designer();
      $data['single_entry'] = true;
      $data['entry'] = $this->entry;
      $data['entryObject'] = $this->entryObject;
      $data['commentObject'] = $this->comment;
      $data['paymentMethodObject'] = $this->paymentMethod;
      $data['project'] = $this->project;
      $data['entry_discussion'] = $this->load->view('projects/entry_discussion', $data, true);
      $data['page'] = 'entries';
      $data['assets'] = get_assets('entries/view');
      $data['view'] = 'entries/view';
      $data['page_title'] = $this->entry->project()->name.' &raquo; Idea Entry #'.$this->entry->number;
      $data['page_description'] = 'Original submission of idea entry #'.$this->entry->number.' by '.$this->entry->designer()->user_name.' for &quot;'.$this->entry->project()->name.'&quot; listed under '.$this->entry->project()->projectType()->category()->name.' - '.$this->entry->project()->projectType()->name.'.';
      $this->load->view('includes/main', $data);
    }
  }

  public function saveRating()
  {
    $this->load->model('project', 'project', true);
    $this->entry->read( $this->input->post('entry_id') );
    $this->project->read( $this->entry->project_id );
    if( $this->auth_user->owns( $this->entry->project() ) )
    {
      $this->entry->rating = $this->input->post('rating');
      $this->entry->save();
      $this->project->last_rated = date('Y-m-j H:i:s');
      $this->project->save();
      $data['response'] = true;
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as this contest\'s employer before rating its entries.');
      $data['response'] = false;
      $data['redirect'] = site_url('users/login');
    }
    $data['data'] = json_encode($data);
    $this->load->view('ajax-response', $data);
  }

  public function processMove($entry_id, $dragged_to_id, $new_position)
  {
    $this->load->model('entry', 'entry', true);
    $this->load->model('project', 'project', true);
    $this->entry->read($entry_id);
    $this->project->read($this->entry->project_id);
    $initial_rating = $this->entry->rating;
    $this->entry->reposition('removing');
    $this->entry->rating = substr($dragged_to_id, 4);
    $this->entry->position = $new_position;
    $this->entry->save();
    $this->entry->reposition();

    if($initial_rating != '-1' && $this->entry->rating == '-1')
    {
      $this->load->model('entry', 'entryObject', true);
      $entry = $this->entryObject->load($this->entry);
      $this->entry->watermark('not-interested');
      $bucket = $this->project->thumbsBucket();
      $container = $this->config->item('container_bucket');
      $data['data'] = htmlspecialchars_decode(get_link($container, $bucket.'/'.$entry->name())) . ' , ' . htmlspecialchars_decode(get_link($container, $this->project->thumbsBucket('small').'/'.$entry->name()));
    }
    elseif($initial_rating == '-1' && $this->entry->rating != '-1')
    {
      $this->load->model('entry', 'entryObject', true);
      $entry = $this->entryObject->load($this->entry);
      $this->load->library('s3');
      $container = $this->config->item('container_bucket');
      $bucket = $this->project->bucket();
      $image = $this->s3->getObject($entry->name(), $bucket);
      file_put_contents('./application/tmp/'.$entry->name(), $image);
      $image = str_replace("\\", "/", realpath('./application/tmp/'.$entry->name()));
      $entry->createThumb($image);
      unlink($image);
      $data['data'] = htmlspecialchars_decode(get_link($container, $this->project->thumbsBucket().'/'.$entry->name())) . ' , ' . htmlspecialchars_decode(get_link($container, $this->project->thumbsBucket('small').'/'.$entry->name()));
    }
    else
    {
      $data['data'] = true;
    }
    $this->project->last_rated = date('Y-m-j H:i:s');
    $this->project->save();
    $this->load->view('ajax-response', $data);
  }

  public function winner()
  {
    $this->history->exclude();
    $this->load->model('project', 'project', true);
    $this->entry->read( $this->input->post('id') );
    if( !$this->auth_user->owns($this->entry->project()) )
    {
      $this->session->set_usermsg(9, 'Please log in as this contest\'s employer before picking a contest winner.');
      redirect('users/login');
      return;
    }
    else
    {
      $this->project->read( $this->entry->project_id );
      if( !$this->project->status('Wrap Up') )
      {
        $this->project->status = project::$_STATUS['Wrap Up'];
        $this->project->save();
      }
      $this->entry->setWinner($this->input->post('prize_rank'));
      $budgetType = $this->project->budgetType();
      $data['project'] = $this->project;
      $data['minimum_prize'] = $this->project->minimumPrize() * $budgetType['prize_multiplier'];
      $data['prize_rank'] = $this->input->post('prize_rank');
      $data['file'] = get_link($this->config->item('container_bucket'), $this->project->thumbsBucket().'/'.$this->entry->name());

      $html = $this->load->view('contracts/transfer-of-rights', $data, true);
      $this->load->helper('pdf');
      pdf_create($html, 'design-contest-contract-'.$this->entry->id);

      $this->load->model('notification', 'notification', true);
      $this->notification->winner($this->entry, $this->entry->designer());

      $this->session->set_usermsg(2, 'Congratulations! The contest winner has now been notified via email.');
      if( $this->project->winnersSelected() )
      {
        redirect('idea-contests/projects/wrap-up/'.$this->project->id);
        return;
      }
      else
      {
        redirect('idea-contests/entries/rate/'.$this->project->id);
        return;
      }

    }

  }

  public function voteUp()
  {
    $this->entry->read( $this->input->post('id') );
    $this->entry->registerVote( $this->input->post('name') );
  }

  public function delete($id)
  {
    $this->entry->read( $id );
    if( !$this->auth_user->owns($this->entry) )
    {
      $this->session->set_usermsg(9, 'Please log in as this entry\'s provider before deleting it.');
      redirect('users/login'); // checked message and aware of problems
      return;
    }
    else
    {
      $this->entry->deleted = 1;
      // setting the rating to -99 so that it can be more easily sorted in idea contests and be pushed to the bottom
      $this->entry->rating = -99;
      $this->entry->save();
      $this->load->model('project', 'project', true);
      $this->project->read( $this->entry->project_id );

      $container = $this->config->item('container_bucket');
      $bucket = $this->project->thumbsBucket();

      $this->entry->watermark('withdrawn');

      $this->session->set_usermsg(2, 'You have successfully withdrawn your entry.');
      redirect($this->history->pop());
      return;
    }

  }

  public function generatePDF()
  {
    $this->load->model('project', 'project', true);
    $this->project->read( $this->input->post('project_id') );

    $config['upload_path'] = './application/firmlogos/';
    $config['allowed_types'] = 'gif|jpg|png';
    $config['max_size'] = '4096';
    $config['encrypt_name'] = true;

    $this->upload->initialize($config) ;
    if ( $this->upload->do_upload('upload'))
    {
      $file_data = $this->upload->data();
      unset($config);
      $this->load->library('image_lib');
      $config['image_library'] = 'GD2';
      $config['quality'] = 85;
      $config['source_image'] = $file_data['full_path'];
      $config['maintain_ratio'] = true;
      $config['width'] = 350;
      $config['height'] = 350;
      $this->image_lib->clear();
      $this->image_lib->initialize($config);
      $this->image_lib->resize();
      $data['logo'] = $file_data['file_name'];
      $this->auth_user->saveLogo($file_data);

    }
    elseif( $logo = $this->input->post('image') )
      $data['logo'] = $logo;

    $five = $this->input->post('5_star');
    $four = $this->input->post('4_star');
    $three = $this->input->post('3_star');
    $two = $this->input->post('2_star');
    $one = $this->input->post('1_star');
    $unrated = $this->input->post('unrated');
    $data['entries'] = $this->project->pdfEntries($five, $four, $three, $two, $one, $unrated);
    $data['object'] = $this->entry;
    $html = $this->load->view('entries/pdf-data', $data, true);
    $this->load->helper('pdf');
    pdf_create($html, 'entries-'.$this->project->id, true);
  }

  private function sendEmail($type, $data = null)
  {
    if( isset($this->email) )
      $this->email->clear();
      $config = array(
      'protocol' => 'smtp',
      'smtp_host' => 'ssl://edge27.inmotionhosting.com',
      'smtp_port' => 465,
      'smtp_user' => 'sendmail@hiretheworld.com',
      'smtp_pass' => 'i~Vd=d{tJWgS',
      'mailtype'=>'html',
      'newline' => "\r\n"
    );

    $this->load->library('email');
    $this->email->clear();
    $this->email->initialize($config);
    $this->email->from('noreply@hiretheworld.com', 'Hiretheworld Team');
    $this->email->to($data['user']->email_address);
    $this->email->bcc('noreply@hiretheworld.com');
    $this->email->reply_to('noreply@hiretheworld.com', 'Hiretheworld Team');

    if( $type == 'winner' )
    {
      $this->email->subject('You Won an Idea Contest');
      $data['view'] = 'emails/designer-wins';
      $this->email->message( $this->load->view('email', $data, true) );
    }
    $this->email->send();
  }

}

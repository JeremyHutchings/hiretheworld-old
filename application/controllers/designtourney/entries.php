<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * the entries controller
 *
 * Manages design contest entries
 *
 * @uses CI_Controller
 * @package Designtourney
 * @subpackage entries
 */
class Entries extends CI_Controller {

  function __construct()
  {
    parent::__construct();
    $this->config->setSite('designtourney');
    $this->load->helper(array('form', 'date', 's3_auth'));
    $this->load->library(array('upload'));
    $this->load->model('entry', 'entry', true);
  }

  protected function checkEntriesLimit()
  {
    if( !$this->project->inLastDay() and !$this->project->extended )
    {
      if( $this->auth_user->entriesPerProject( $this->project, true ) >= 10 )
      {
        $this->session->set_usermsg(4, 'Sorry, you can submit only a maximum of 10 entries per design contest per day. This is to avoid overwhelming the project owner and gives them time to give you feedback on your entries!');
        redirect(createProjectURL($this->project));

        // need to exit because this method is called from another method
        exit_cleanup();
      }

    }

  }

  function add($project_id)
  {
    $this->load->library('recaptcha');
    $this->lang->load('recaptcha');
    $this->load->model('project', 'project', true);
    $this->project->read( $project_id );

    $this->checkEntriesLimit();
    $budgetType = $this->project->budgetType();
    if( $this->project->ended() )
    {
      $this->session->set_usermsg(4, 'Sorry, you can no longer submit entries because this contest is now closed.');
      redirect(createProjectURL($this->project));
      return;
    }
    elseif( !$this->auth_user->canView($this->project) )
    {
      if( !$this->auth_user->loggedIn() )
      {
        $this->session->set_usermsg(3, 'This contest is Private. You must be logged in to submit an entry');
        redirect('users/login');
        return;
      }
      elseif( !$this->auth_user->signedNDA($this->project) )
      {
        $this->session->set_usermsg(3, 'You must sign the Non-Disclosure Agreement before submitting your entry.');
        redirect('designtourney/projects/nda/'.$this->project->id);
        return;
      }

    }
    elseif( $budgetType['code'] == 'Pro' && !$this->auth_user->isElite() )
    {
      if ($this->auth_user->exists())
      {
        redirect(createProjectURL($this->project));
        return;
      }
      else
      {
        $this->session->set_usermsg(3, 'Only "Elite" designers can participate in this contest. To find out more about the elite status, <a href="http://help.hiretheworld.com/entries/21338095-how-can-i-become-an-elite-designer" target="_blank">click here</a>');

        redirect('users/login');
        return;
      }

    }
    elseif( $this->auth_user->owns($this->project) )
    {
      $this->session->set_usermsg(4, 'Sorry, you can not submit entries to your own project.');
      redirect(createProjectURL($this->project));
      return;
    }

    // tags
    $this->load->model('tag', 'tag', true);
    $default_tags = extract_array_from_array($this->tag->getTagsByType(array(2, 3)), 'id', 'tag_url');
    $contest_tags = extract_array_from_array(Tag::getTagsForContest($this->project->spid), 'id', 'tag_url');
    $data['tags'] = $default_tags + $contest_tags;

    $last_entry = $this->project->latestEntryByDesigner($this->auth_user);
    $data['last_tags'] = ($last_entry) ? extract_array_from_array(Tag::getTagsForThing($last_entry->spid), 'id', 'tag_url') : array();

    $this->load->model('comment', 'comment', true);
    $this->load->model('dt_user', 'designer', true);

    $this->load->model('dt_user', 'author', true);
    $this->comment->project_id = $this->project->id;

    $this->load->model('country', 'country', true);
    // #3333 reverted
    $data['countries'] = prepare_for_dropdown( $this->country->all(), 'name', 'code' );

    if( $this->auth_user->address()->country()->code == 'CA' or $this->auth_user->address()->country()->code == 'US' )
    {
      $this->load->model('province', 'province', true);
      $data['provinces']  = $this->province->getByCountryCode($this->auth_user->address()->country()->code);
      $data['provinces'] = prepare_for_dropdown($data['provinces'], 'name', 'code');
    }

    $data['numberOfEntriesToday'] = $this->auth_user->entriesPerProject($this->project, true);
    $data['comments'] = $this->project->comments();
    $data['author'] = $this->author;
    $data['entryObject'] = $this->entry;
    $data['commentObject'] = $this->comment;
    $data['project'] = $this->project;
    $data['page'] = 'add';
    $data['content_file'] = 'entries/form';
    $data['error'] = $this->upload->display_errors();
    $data['assets'] = get_assets('entries/add');
    $data['page_title'] = $this->entry->project()->name.' &raquo; Submit Design';
    $data['page_description'] = '';
    $data['view'] = 'projects/view-v2';

    // If we're on production use the secure connection
    $data['captcha'] = $this->recaptcha->get_html('en', $this->input->server('HTTPS'));

    $this->load->view('includes/main', $data);
  }

  function process()
  {
    $this->load->model('project', 'project', true);
    $this->project->read($this->input->post('project_id'));

    $this->load->library('form_validation');
    if (!$this->auth_user->loggedIn())
    {
      $this->form_validation->set_rules('recaptcha_response_field', 'lang:recaptcha_field_name', 'required|check_captcha');
      $this->input->post();

      if ($this->form_validation->run() == FALSE)
      {
        $this->session->set_usermsg(4, 'reCaptcha entered incorrectly, please try again.');
        redirect('designtourney/entries/add/'.$this->project->id);
        return;
      }

    }

    // Saving user's contact info if necessary
    if( $this->input->post('save_user_info') )
    {
      $this->load->helper('user_helper');
      if( !processUserInfo() )
      {
        $this->session->set_usermsg(4, 'This user name or email address is already in use!');
        redirect('designtourney/entries/add/'.$this->project->id);
        return;
      }

    }

    if( !$this->auth_user->hasAgreedCodeOfConduct('designtourney') )
      $this->auth_user->isAgreeingCodeOfConduct('designtourney');

    $this->checkEntriesLimit();

    $disclaimer = '';
    if( $this->input->post('originality') == 'clip-stock' and $this->input->post('url') )
    {
      $price = 0;
      $disclaimer = "I have used Clip Art and Stock images in my design. \nSource URLs are: \n";

      $urls = $this->input->post('url');
      $units = $this->input->post('munit');
      $prices = $this->input->post('price');
      $must_purchase = $this->input->post('must_purchase');

      $br = '';
      for( $i = 0; $i < count($urls); $i++ )
      {
        $disclaimer .= $br.trim($urls[$i]);
        if( in_array($i, $must_purchase) )
        {
          $munit = trim( $units[$i] );
          $price = trim( $prices[$i] );
          if( $price != '' )
          {
            if ($munit == 'Credits')
            {
              $disclaimer .= ' ( Must be Purchased at '.$price.' Credits )';
            }

            else
            {
              $disclaimer .= ' ( Must be Purchased at $'.$price.' )';
            }

          }

          else
            $disclaimer .= ' ( Must be Purchased - Amount not specified )';
        }
        $br = "\n";
      }
    }

    // Activate the freelancer and design contest account views
    $this->load->model('dt_user', 'dt_user', true);
    $this->dt_user->read($this->auth_user->id);
    $this->dt_user->addInterest();
    $this->auth_user->addType('Provider');

    if( !empty( $_FILES ) and !empty($_FILES['upload']['name']) )
    {
      // Save entry
      $this->entry->populate( $this->input );
      $this->entry->designer_id = $this->auth_user->id;

      $this->entry->extension = '.png';
      $this->entry->number = $this->entry->number();
      $this->entry->position = $this->project->numberOfEntries('unrated');
      $this->entry->description = quotes_to_entities(strip_tags(trim($this->entry->description)));
      $this->entry->date = dbtime();
      $this->entry->rating = 0;
      $this->entry->disclaimer = $disclaimer;

      // Set all the votes to 0 when the entry is first created
      $this->entry->friends_rate_total = 0;
      $this->entry->friends_rate_num = 0;

      $this->entry->designers_rate_total = 0;
      $this->entry->designers_rate_num = 0;

      $this->entry->public_rate_total = 0;
      $this->entry->public_rate_num = 0;

      $this->entry->save();

      // save tags after entry is created
      if ($this->input->post('tags'))
      {
        $this->entry->saveTags($this->input->post('tags'));
      }

      // Upload file
      $this->load->model('file', 'file', true);
      $ret = $this->file->upload('upload', $this->entry, 'dce', 'jpg|jpeg|png|gif', false);
    }
    else
    {
      $this->session->set_usermsg(4, 'No file selected to upload.');
      redirect('designtourney/entries/add/'.$this->project->id);
      return;
    }

    if($ret['success'])
    {
      $data = $this->upload->data();

      if($this->entry->file()->isImage())
      {
        $this->entry->file()->createThumb(350, './application/files/entry.png');
        $this->entry->file()->createThumb(100, './application/files/entry-small.png', 'small_thumb_bucket');

        $this->load->model('notification', 'notification', true);
        $this->notification->newEntries($this->entry->project());

        $this->auth_user->watch($this->project);

        $this->load->model('designerfunnel', 'designerfunnel', true);
        $this->designerfunnel->read($this->auth_user->id);
        $this->designerfunnel->setCompleted('entry');

        $this->session->set_usermsg(2, 'Your entry has been successfully submitted. Good luck!');
        $this->history->push(createProjectURL($this->project));
      }
      else
      {
        $this->entry->delete();
        $this->session->set_usermsg(4, 'The file you attempted to upload is not an image. Please upload an image file.');
        $this->history->push('designtourney/entries/add/'.$this->input->post('project_id'));
      }
      $this->file->release();

      // Log that we successfully submitted a logo
      $ci = &get_instance();
      $ci->load->model_only('systemlog');
      $message_text = json_encode( array('entry_id'=>$this->entry->id, 'project_id'=>$this->project->id, 'project_type'=>$this->project->projectType()->name, 'entry_private'=>$this->entry->private) );
      systemlog::log( $this->auth_user->logGetGlobalClass(), 0, 'HTW_User', $this->auth_user->id, htw_user::$_LOG_TYPES['new_dc_entry'], $message_text, false, true );

      //send email if the after 15 entries the contest owner has given no feedback
      if($this->project->numberOfEntries() == 15)
      {
        $this->load->model(array('Subscription','SystemLog'));
        $this->Subscription->add($this->project->owner_id, 'Project', SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['feedback_reminder']), $this->project->id, 1, true, Subscription::generateTrigger(1));
        $this->project->logClassMessage(Project::$_LOG_TYPES['feedback_reminder']);
      }
    }
    else
    {
      $this->entry->delete();
      $this->session->set_usermsg(4, $this->upload->display_errors());
      $this->history->push('designtourney/entries/add/'.$this->input->post('project_id'));
    }

    redirect();
  }

  function view($id)
  {
    $this->load->model('paymentmethod', 'paymentMethod', true);
    $this->entry->read($id);

    // redirect to project if entry is deleted or withdrawn
    if ((!$this->auth_user->isAdministrator()) && ($this->entry->deleted || $this->entry->withdrawn))
    {
      $this->load->model('project', 'project', true);
      $this->project->read($this->entry->project_id);

      redirect(createProjectURL($this->project));
      return;
    }

    $this->project = $this->entry->project();

    // If a redirect from closed has been requested, do that instead
    if
    (
      !empty($this->project->owner_url) &&
      $this->project->owner_url_page_redirect &&
      !$this->auth_user->loggedIn()
    )
    {
      redirect($this->project->owner_url, false, false, 301);
      return;
    }

    if( !$this->auth_user->canView($this->entry) )
    {
      $this->session->set_usermsg(9, 'Sorry, you do not have access to view this entry.');
      redirect('users/login'); // checked message and aware of problems
      return;
    }

    $this->load->helper('s3_auth');
    $this->load->model('comment', 'comment', true);
    $this->load->model('country', 'country', true);
    $this->load->model('dt_user', 'author', true);

    $this->load->model('tag', 'tag', true);
    $data['tags'] = extract_array_from_array(Tag::getTagsForThing($this->entry->spid), 'id', 'tag_url');

    $this->comment->project_id = $this->project->id;
    $data['months'] = prepare_for_dropdown(paymentMethod::$_MONTHS);
    $data['years'] = payment_years();

    $data['countries'] = prepare_for_dropdown( $this->country->all(), 'name', 'code' );
    $data['comments'] = $this->comment->designs( $this->entry->designer(), array('comments.date'=>'desc'), $this->auth_user->isAdministrator() );
    $data['author'] = $this->author;
    $data['description'] = $this->entry->description;
    $data['disclaimer'] = $this->entry->disclaimer;
    $data['designer'] = $this->entry->designer();
    $data['single_entry'] = true;
    $data['entry'] = $this->entry;
    $data['commentObject'] = $this->comment;
    $data['paymentMethodObject'] = $this->paymentMethod;
    $data['project'] = $this->project;
    $data['page'] = 'entries';
    $data['mktBanner'] = false;
    $data['IncludeSessionID'] = true;

    $data['canonical'] = current_page();
    $data['assets'] = get_assets('entries/view');
    // $data['robots'] = 'noindex';
    $data['view'] = 'entries/view';
    $data['page_title'] = $this->project->projectType()->name.' Design Contests &raquo; '.$this->project->name.' &raquo; Design No. '. $this->entry->number .' by '.$this->entry->designer()->_html->user_name;
    $data['page_description'] = 'Original submission of design entry #'.$this->entry->number.' by '.$this->entry->designer()->_html->user_name.' for &quot;'.$this->entry->project()->_html->name.'&quot; listed under '.$this->entry->project()->projectType()->category()->_html->name.' - '.$this->entry->project()->projectType()->_html->name.'.';
    set_OG_data( $this->entry, $data );
    $this->load->view('includes/main', $data);
  }

  public function securityReport($id)
  {
    if (!$this->auth_user->hasAdmin())
    {
      $this->session->set_usermsg(9, 'Sorry, only administrators and Yoda can use this function.');
      redirect('users/login');
      return;
    }

    $this->entry->read($id);
    $this->project = $this->entry->project();

    $this->load->model('security_checks', 'security_checks', true);
    $summary = $this->security_checks->summarize();
    $sdata = $this->db->where('entry_id', $this->entry->project_get_project_id())->order_by('id', 'DESC')->limit(1)->get('security_checks')->row();
    if (empty($sdata))
    {
      $stored_score = 0;
      $this->security_checks->run_check(null, $this->entry->project_get_project_id());
    }
    else
    {
      $this->security_checks->load($sdata);
      $stored_score = $this->security_checks->confidence;
      $this->security_checks->rerun();
    }

    foreach ($summary as $key => &$value)
    {
      $value->global_pass_rate = $value->pass;

      switch ($this->security_checks->{"c{$value->name}"})
      {
        case -1 :
          $value->live_status = '<span class="security-fail">fail</span>';
          break;
        case  0 :
          $value->live_status = '<span class="security-not-run">not run</span>';
          break;
        case  1 :
          $value->live_status = '<span class="security-pass">pass</span>';
          break;
        default :
          $value->live_status = '<span class="security-error">error</span>';
      }

      unset($value->pass);
      unset($value->fail);
      unset($value->run);
      unset($value->notrun);
      unset($value->report);
    }

    $data['summary'] = $summary;

    $data['score'][0]['stored score'] = number_format($stored_score, 3);
    $data['score'][0]['live score'] = number_format($this->security_checks->confidence(), 3);
    $data['score'][0]['10th percentile'] = number_format($this->security_checks->confidence_at_percentile(0.10), 3);
    $data['score'][0]['16th percentile'] = number_format($this->security_checks->confidence_at_percentile(0.16), 3);
    $data['score'][0]['25th percentile'] = number_format($this->security_checks->confidence_at_percentile(0.25), 3);
    $data['score'][0]['50th percentile'] = number_format($this->security_checks->confidence_at_percentile(0.50), 3);
    $data['score'][0]['status'] = $this->security_checks->is_confident(null, true) ? '<span class="security-pass">pass</span>' : '<span class="security-fail">fail</span>';

    if ($this->security_checks->confidence == 0)
    {
      $data['score'][0]['status'] = '<span class="security-preview">preview only</span>';
    }

    $data['entry'] = $this->entry;
    $data['project'] = $this->project;

    $data['page'] = 'entries';
    $data['assets'] = get_assets('entries/security');
    $data['view'] = 'entries/security';
    $data['page_title'] = 'Verification Report';
    $data['page_description'] = 'Verification report for design entry #'.$this->entry->number.' by '.$this->entry->designer()->_html->user_name.' for &quot;'.$this->entry->project()->_html->name.'&quot; listed under '.$this->entry->project()->projectType()->category()->_html->name.' - '.$this->entry->project()->projectType()->_html->name.'.';
    $this->load->view('includes/main', $data);
  }

  public function saveRating()
  {
    $this->history->exclude();
    $this->session->keep_flashdata('message');
    $this->load->model('project', 'project', true);
    $this->entry->read( $this->input->post('id') );
    $this->project->read( $this->entry->project_id );
    if( !$this->auth_user->owns($this->project) )
    {
      $this->session->set_usermsg(9, 'Please log in as the contest holder before rating.');
      $data = 'users/login'; // checked message and aware of problems
    }
    else
    {
      $this->entry->populate( $this->input );
      $this->entry->save();
      $this->project->last_rated = date('Y-m-j H:i:s');
      $this->project->save();
      $data = true;
    }

    view_raw_response($data);
  }

  public function processMove($entry_id, $dragged_to_id, $new_position)
  {
    $this->load->model('entry', 'entry', true);
    $this->load->model('project', 'project', true);
    $this->entry->read($entry_id);
    $this->project->read($this->entry->project_id);

    if( !$this->auth_user->owns($this->project) )
    {
      // ignore unauthorized rating
      $this->session->set_usermsg(9, 'Please log in as the contest holder before rating.');
      $data = false;
    }
    else
    {
      $initial_rating = $this->entry->rating;
      $this->entry->reposition('removing');
      $this->entry->rating = substr($dragged_to_id, 4);
      $this->entry->position = $new_position;
      $this->entry->save();
      $this->entry->reposition();

      $this->project->last_rated = date('Y-m-j H:i:s');
      $this->project->save();

      $data = true;
    }

    view_raw_response($data);
  }

  public function winner()
  {
    ini_set('memory_limit', '64M');

    $this->load->library('operation');
    $this->load->helper('pdf');
    $this->load->helper('file');

    $this->load->model('file', 'file', true);
    $this->load->model('notification', 'notification', true);
    $this->load->model('project', 'project', true);

    $this->history->exclude();

    $this->entry->read( $this->input->post('id') );
    if( !$this->auth_user->owns($this->entry->project()) )
    {
      $this->session->set_usermsg(9, 'Please log in as this contest\'s employer before picking a contest winner.');
      redirect('users/login');
      return;
    }
    elseif ($this->entry->project()->systemProject()->project_has_unverified_funds)
    {
      $a = '<a href="' . site_url('/financials/payments/') . '">';
      $this->session->set_usermsg(3, 'This contest was funded with unverified funds.  Please verify your '.$a.'payment methods</a> before selecting a winner.');
      redirect('designtourney/projects/wrap-up/'.$this->entry->project()->id);
      return;
    }

    $this->project->read( $this->entry->project_id );
    if( !$this->project->status('Wrap Up') && !$this->project->refunded )
    {
      $this->project->changeStatus(project::$_STATUS['Wrap Up']);
    }
    $this->entry->setWinner($this->input->post('prize_rank'));
    $this->project->updateEntriesRanks();

    $ret = $this->operation->payDCWinner($this->entry->winner(), true);
    if( $ret['status'] == false )
    {
      $this->session->set_usermsg(4, 'Unable to select this entry as the winner');
      redirect('designtourney/projects/wrap-up/'.$this->project->id);
      return;
    }
    // If the prize is less than the required amount, or the contest is refunded
    // just release the prize to the freelancer
    $budgetType = $this->project->budgetType();
    $min_prize = $budgetType['prize_multiplier'] * $this->project->minimumPrize();
    $prize_rank = $this->input->post('prize_rank');
    if( !$this->project->winners($prize_rank)->mustConfirm() || $this->project->refunded )
    {
      $ret = $this->operation->payDCWinner($this->entry->winner(), false);
      if( $ret['status'] == false )
      {
        $this->session->set_usermsg(4, 'Unable to select this entry as the winner');
        redirect('designtourney/projects/wrap-up/'.$this->project->id);
        return;
      }

    }

    $data['project'] = $this->project;
    $data['minimum_prize'] = $min_prize;
    $data['prize_rank'] = $this->input->post('prize_rank');
    $data['file'] = $this->entry->file()->thumb();

    $html = $this->load->view('contracts/transfer-of-rights', $data, true);
    pdf_create($html, 'design-contest-contract-'.$this->entry->id);
    $original = "./application/tmp/design-contest-contract-".$this->entry->id.".pdf";

    $file_data = array();
    $file_data['orig_name'] = 'design-contest-contract-'.$this->entry->id.'.pdf';
    $file_data['file_name'] = 'design-contest-contract-'.$this->entry->id.'.pdf';
    $file_data['full_path'] = $original;

    $this->file->uploadFromServer($file_data, $this->entry->id, 'design_contest_contracts');

    //add to contest owners my freelancers page
    $this->project->owner()->addMyFreelancer($this->entry->designer_id);

    $this->notification->winner($this->entry, $this->entry->designer());
    $this->notification->pickWinner($this->entry);
    $this->session->set_usermsg(2, 'Congratulations! The contest winner has now been notified via email.');

    // add watchers to winning entry
    $this->entry->project()->owner()->watch($this->entry);
    $this->entry->designer()->watch($this->entry);

    if( $this->project->winnersSelected() )
    {
      redirect('designtourney/projects/wrap-up/'.$this->project->id);
      return;
    }
    else
    {
      redirect('designtourney/entries/rate/'.$this->project->id);
      return;
    }

  }

  public function voteUp()
  {
    $this->entry->read( $this->input->post('id') );
    $this->entry->registerVote( $this->input->post('name') );
    $this->session->set_userdata('voted_for_' . $this->input->post('id'), '1');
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

    $ci = &get_instance();
    $ci->load->model_only('systemlog');

    $diff = diff('now', $this->entry->date);
    if (($diff->days > 0) || ($diff->hours > 0))
    {
      $this->entry->withdrawn = 1;
      $action = 'withdrawn';
      $log_message = htw_user::$_LOG_TYPES['dc_entry_withdrawn'];

      $this->entry->file()->watermark('withdrawn', 'thumb');
    }
    else
    {
      $this->entry->deleted = 1;
      $action = 'deleted';
      $log_message = htw_user::$_LOG_TYPES['dc_entry_deleted'];
    }

    $this->entry->save();

    // If this entry was flagged for copyright,
    // set the flag to resolved
    if( $this->entry->isFlagged() )
    {
      $this->load->model('complaint');
      foreach( $this->entry->complaints() as $complaint )
      {
        $this->complaint->load( $complaint );
        $this->complaint->resolved = dbtime();
        $this->complaint->accused_comment_date = dbtime();
        $this->complaint->save();
      }
    }

    // Log that the entry was withdrawn or deleted
    $latest_log = systemlog::log( $this->auth_user->logGetGlobalClass(), 0, 'HTW_User', $this->auth_user->id, $log_message, json_encode(array('entry'=>$this->entry->id)), false, true );

    // Set the successor for the new_entry log message to the deleted or withdrawn one
    SystemLog::setSuccessor($latest_log->id, 'HTW_User', $this->auth_user->id, SystemLog::getMessageOffset('HTW_User', htw_user::$_LOG_TYPES['new_dc_entry']));
    $this->session->set_usermsg(2, "You have successfully $action your entry.");
    redirect(createProjectURL($this->entry->project_id));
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
    {
      $data['logo'] = $logo;
    }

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

}

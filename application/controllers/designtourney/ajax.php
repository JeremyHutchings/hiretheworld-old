<?
class Ajax extends CI_Controller {

	function __construct()
	{
		parent::__construct();	
	}
  
  function withdrawalFee($type)
  {
    $this->history->exclude();
    $this->load->model('withdrawal', 'withdrawal', true);
    $data['data'] = $this->withdrawal->fee($type); 
    $this->load->view('ajax-response', $data);
  }

  function recipients($type=null)
  {
    $this->history->exclude();
    if( isset($type) )
    {
      $result = $this->auth_user->withdrawalMethods($type);
      $data['data'] = json_encode($result);
      $this->load->view('ajax-response', $data);
    }
    
  }

  function provinces($country_code)
  {
    $this->load->model('province', 'province', true);
    $data['data'] = json_encode( $this->province->getByCountryCode($country_code) );
    $this->load->view('ajax-response', $data);
  }

  function minAward($id)
  {
    $this->load->model('projecttype', 'projectType', true);
    $this->projectType->read($id);
    $data['data'] = json_encode( $this->projectType->attributes() );
    $this->load->view('ajax-response', $data);  
  }
  
  public function sliderQuestions( $project_type_id ) 
  {
    $this->load->model( 'project','project',true );
    $this->project->populate( array('project_type_id'=>$project_type_id) );
    $sliderQuestions = $this->project->questions( false, 'slider' );
    $data['data'] = '';
    $hidden_fields = '';
    
    foreach( $sliderQuestions as $slider ) 
    {
      $label = explode ( ', ', $slider->question_text );
      $data['data'] .= 
        '<div class="span-23 last append-bottom">
          <div class="span-3">'.$label[0].'</div>
            <div id="question_'.$slider->id.'" class="span-8 value-slider center">
          </div>
          <div class="span-3">'.$label[1].'</div>
        </div>';
      $hidden_fields .=
        '<input type="hidden" name="question_'.$slider->id.'" value="50">';
    }
    
    $data['data'] .= $hidden_fields;
    
    $this->load->view( 'ajax-response', $data );
  }
  
  public function projectTypeInfo( $project_type_id )
  {
    $this->load->model( 'project','project',true );
    $this->project->populate( array('project_type_id'=>$project_type_id) );
    $data['project_type'] = $this->project->projectType();
    $data['data'] = json_encode( $this->projectType->attributes() );
    $this->load->view('ajax-response', $data);
  }
  
  public function createBrief( $project_type_id )
  { 
    $this->load->model('project');
    $this->load->model('projecttype');
    $this->load->model('contest_new_draft','draft',true);
    
    if( $this->input->cookie('htw_cookie') and $contest_draft = pre_ci_decode_decrypt_object( $this->input->cookie('htw_cookie') ) )
    {
      $this->draft->read( $contest_draft->id );
    } 
    else 
    {
      $this->draft->saved = date('Y-m-d H:i:s');
      $this->draft->project_type_id = $project_type_id;
      $this->draft->budget_type_id = 0;
      $this->draft->status = 1;
      $this->draft->save();
      
      $contest_cookie_name = 'htw_cookie';
      $contest_cookie_expire = 5 * 365 * 24 * 60 * 60;
      $contest_cookie = pre_ci_encode_encrypt_object( $this->draft->id );
      setcookie($contest_cookie_name, $contest_cookie, time() + $contest_cookie_expire, '/');
    }
    
    $data['draft'] = $this->draft;
        
    $this->load->helper( array('encoding', 'form') );
    $this->projecttype->read( $project_type_id );
    $this->project->populate( array('project_type_id'=>$project_type_id) );
    
    $data['mandatoryQuestions'] = $this->project->questions('mandatory');
    $data['optionalQuestions'] = $this->project->questions('optional');
    $data['sliderQuestions'] = $this->project->questions( false, 'slider' );
    $data['project_type'] = $this->projecttype;
    $data['draft'] = $this->draft;
    $data['styles'] = $this->getStyles();
    
    $this->load->view('designtourney/projects/create-brief', $data);
  }
  
  private function getStyles()
  {
    $this->load->model('style', 'style', true);
    return $this->style->all();
  }
  
  public function saveField ( $field, $value )
  {
    $this->load->model('contest_new_draft','draft', true);
    $data['data'] = json_encode ( $this->draft->saveField ( $field, $value ) );
    $this->load->view('ajax-response', $data);
  }
  
  public function saveBrief ()
  {
    $this->load->model('contest_new_draft','draft',true);
    // $this->load->model('file');
    // $this->load->library('upload', $config);
    
    if( $this->input->cookie('htw_cookie') and $contest_draft = pre_ci_decode_decrypt_object( $this->input->cookie('htw_cookie') ) )
      $this->draft->read( $contest_draft->id );
    
    $this->draft->saveAnswers();
    $this->draft->saveFields();
    $this->draft->saveStyles( $this->input->post('style_id') );
    $this->draft->saveFeatures();
    
    // $config['upload_path'] = './application/tmp/';
    // $config['max_size'] = '5120';
    // $config['encrypt_name'] = true;
    // $config['allowed_types'] = '*';

    // foreach($_FILES as $key=>$val)
    // {
      // if( !$this->upload->do_upload($key) )
        // $errors = $this->upload->display_errors();
      // else
      // {
        // $this->file->clear();
        // $this->file->type = $this->file->type('vcbf')->id;
        // $this->file->project_id = $this->contest->id;
        // $this->file->save( $this->upload->data(), false );
      // }
    // }
    
    // $data['data'] = json_encode ( $this->input->post('style_id') );
    $this->load->view('ajax-response', $data);   
  }
}	
?>

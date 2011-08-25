<?
/**
 * Ajax 
 * 
 * @uses CI_Controller
 * @package Designtourney
 */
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
  
  private function getStyles()
  {
    $this->load->model('style', 'style', true);
    return $this->style->all();
  }
  
  public function removeFile ( $file_id )
  {
    // only allow ajax removal of file
    if ( isset($_SERVER['HTTP_X_REQUESTED_WITH']) and $_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest' )
    {
      $this->load->model('file');
      $this->file->read( $file_id );
      $this->file->delete();
      $data['response'] = true;
    }
    $data['data'] = json_encode($data);
    $this->load->view('ajax-response', $data);
  }  
     
  public function saveBrief ()
  {
    $this->load->model('project');

    if( $this->input->cookie('htw_design_contest') and $contest_project = pre_ci_decode_decrypt_object( $this->input->cookie('htw_design_contest') ) )
      $this->project->read( $contest_project->id );
      
    $this->project->populate( $this->input );
    $this->project->status = project::$_STATUS['Draft'];
    $this->project->saved = date('Y-m-d H:i:s');
    $project_name = str_replace('project_type_name',$this->project->projectType()->name,$this->project->name); 
    $project_name = str_replace('company_name', $this->project->organization_name, $project_name); 
    $this->project->name = $project_name;
    $this->project->save();
    $data['project']['name'] = $this->project->_html->name;
       
    // contest-details page
    if ( $this->input->post('step') == 3 )
    {
      $paid_features = array();
      $free_features = array();
      foreach( $this->project->features('existing') as $feature )
      {
        if( $this->input->post('feature') and in_array($feature['id'], $this->input->post('feature')) )
          $free_features[] = $feature['id'];
      }
      foreach( $this->project->features('not-existing') as $feature )
      {
        if( $this->input->post('feature') and in_array($feature['id'], $this->input->post('feature')) )
          $paid_features[] = $feature['id'];
      }
      $budgetType = (object) $this->project->budgetType();
      if( $budgetType->min_length == $budgetType->max_length and ( $this->project->length > $budgetType->max_length or $this->project->length < $budgetType->min_length ) )
        $paid_features[] = $this->project->feature('tl', true)->id;
      $this->project->saveFeatures( $paid_features,$free_features );
      $this->project->savePrizes($this->input->post('prize'));
      $data['project']['amount'] = money($this->project->amount( false ));
    }

    // create-brief page
    if ( $this->input->post('step') == 2 )
    {
      $this->project->saveAnswers();
      $this->project->saveStyles( $this->input->post('style_id') );
      $config['upload_path'] = './application/tmp/';
      $config['max_size'] = '51200';
      $config['encrypt_name'] = true;
      $config['allowed_types'] = '*';
      $this->load->library('upload', $config);
      $this->load->model('file');

      foreach($_FILES as $key=>$val)
      { 
        if( !$this->upload->do_upload($key) )
        {
          $errors = $this->upload->display_errors();
        }
        else
        {
          $this->file->clear();
          $this->file->type = $this->file->type('dcbf')->id;
          $this->file->project_id = $this->project->id;
          $this->file->save( $this->upload->data(), false );
          $data['file']['link'] = $this->file->link();
          $data['file']['name'] = $this->file->name;
          $data['file']['id'] = $this->file->id;
        }
      }
    }
    
    $data['data'] = json_encode ( $data );
    $this->load->view('ajax-response', $data);   
  }
}	
?>

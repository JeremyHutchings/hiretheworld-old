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
}	
?>

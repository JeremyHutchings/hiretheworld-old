<?
class Pitch extends BaseModel
{
  // db attributes;
  var $id;
  var $title;
  var $description;
  var $file;
  var $additional_info;
  var $contest_id;
  var $status;
  var $user_id;
  var $submit_date;
  var $response_id;
  var $reason;

  // Any NON-DB Attribute MUST start with _
  var $_table;

  static $_FILES_BUCKET = 'vt-pitches-files';
  static $_STATUS = array(
    array('id'=>1,
          'name'=>'queued',
          'message'=>'This pitch is in the queue for approval. Please have patience as the client reads through all the pitches. Good luck.'),
    array('id'=>2,
          'name'=>'processed',
          'message'=>''),
    array('id'=>3,
          'name'=>'withdrawn',
          'message'=>'You\'ve withdrawn your pitch.')
    );
  static $_RESPONSE = array(
    array('id'=>1,
          'name'=>'great',
          'body'=>'This is a great idea and would have no problems being approved. I can\'t wait to see the completed video entry! '),
    array('id'=>2,
          'name'=>'soso',
          'body'=>'This idea has some interesting concepts but could use some alterations.'),
    array('id'=>3,
          'name'=>'bad',
          'body'=>'This idea would not get approved.')
    );

  function __construct()
  {
    parent::__construct();
    $this->_table = 'vt_pitches';
  }

  // public function file()
  // {
    // $ci = &get_instance();
    // $ci->load->helper('s3_auth');
    // $container = $this->config->item('container_bucket');
    // $bucket = self::$_FILES_BUCKET;
    // return get_link($container, $bucket.'/'.$this->file);
  // }
  
  /**
   * Returns the file corresponding to the job. @todo unverified
   *
   * @return $this->_custom_vars[$index] @todo unverified
   */   
  public function file()
  {
    $index = '_file_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $ci = & get_instance();
      $file = $ci->load->model_temp('file');
      $file->read( array('source_id' => $this->id, 'type' => $file->type('vcpf')->id) );
      $this->_custom_vars[$index] = $file;
    }
    return $this->_custom_vars[$index];
  }  

  public function saveSpecs($specs)
  {
    foreach( $specs as $spec )
      $this->db->insert('vt_pitches_specs', array('pitch_id'=>$this->id, 'spec_id'=>$spec->id));
  }

  // public function saveFile($file)
  // {
    // if( count($file) > 0 )
    // {
      // $CI = & get_instance();
      // $CI->load->library('s3');
      // $CI->load->helper('file');
      // $contents = file_get_contents($file['full_path']);
      // if( $CI->s3->putObject($file['file_name'], $contents, self::$_FILES_BUCKET, 'authenticated-read', get_mime_by_extension($file['full_path']), null, true) )
      // {
        // unlink($file['full_path']);
      // }
      // $this->file = $file['file_name'];
      // $this->save();
    // }
  // }

  public function user()
  {
    $index = '_user_'.$this->user_id;
    if( !isset($this->_custom_vars[$index] ) )
    {
      $ci = &get_instance();
      $ci->load->model('vt_user', $index, true);
      $ci->$index->read( $this->user_id );
      $this->$index = $ci->$index;
      $this->_custom_vars[$index] = true;
    }

    return $this->$index;
  }

  public function statusId($name)
  {
    foreach (self::$_STATUS as $status)
    {
      if ($name == $status['name'])
        return $status['id'];
    }
    return false;
  }

  public function statusName($id)
  {
    foreach (self::$_STATUS as $status)
    {
      if ($id == $status['id'])
        return $status['name'];
    }
    return false;
  }

  public function statusMessage($id)
  {
    foreach (self::$_STATUS as $status)
    {
      if ($id == $status['id'])
        return $status['message'];
    }
    return false;
  }

  public function responseName($id)
  {
    foreach (self::$_RESPONSE as $response)
    {
      if ($id == $response['id'])
        return $response['name'];
    }
    return false;
  }

  public function responseMessage($id)
  {
    foreach (self::$_RESPONSE as $response)
    {
      if ($id == $response['id'])
        return $response['body'];
    }
    return false;
  }

  public function contest()
  {
    $index = '_pitch_contest_'.$this->contest_id;
    if( !isset( $this->_custom_vars[$index] ) )
    {
      $ci = &get_instance();
      $ci->load->model('vt_contest', $index, true);
      $ci->$index->read( $this->contest_id );
      $this->_custom_vars[$index] = true;
      $this->$index = $ci->$index;
    }
    return $this->$index;
  }

  public function validateChild()
  {
    $valid = true;
    if( !$this->_ov->valid_id_not_required( $this->id ) )
    {
      $this->session->set_validationmsg('Invalid ID');
      $valid = false;
    }
    if( !$this->_ov->required( $this->title ) )
    {
      $this->session->set_validationmsg('Title is required');
      $valid = false;
    }
    elseif( !$this->_ov->max_length( $this->title, 75 ) )
    {
      $this->session->set_validationmsg('Title cannot exceed length of 75');
      $valid = false;
    }
    if( !$this->_ov->required( $this->description ) )
    {
      $this->session->set_validationmsg('Description is required');
      $valid = false;
    }
    elseif( !$this->_ov->max_length( $this->description, 1000 ) )
    {
      $this->session->set_validationmsg('Description cannot exceed length of 1000');
      $valid = false;
    }
    if( !$this->_ov->max_length( $this->file, 50 ) )
    {
      $this->session->set_validationmsg('File cannot exceed length of 50');
      $valid = false;
    }
    if( !$this->_ov->max_length( $this->additional_info, 1000 ) )
    {
      $this->session->set_validationmsg('Additional information cannot exceed length of 1000');
      $valid = false;
    }
    if( !$this->_ov->required( $this->contest_id ) )
    {
      $this->session->set_validationmsg('Contest required');
      $valid = false;
    }
    elseif( !$this->_ov->is_natural_no_zero( $this->contest_id ) )
    {
      $this->session->set_validationmsg('Invalid contest');
      $valid = false;
    }
    return $valid;
  }
}
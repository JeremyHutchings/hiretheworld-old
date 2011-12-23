<?php
/**
 * the file model
 *
 * This class manages the table of uploaded files (attachments).
 *
 * @package HTW
 * @todo verification of documentation
 */
class File extends BaseModel
{
  // db attributes;
  var $id;
  var $project_id;
  var $name;
  var $hashed_name;
  var $type;
  var $date;
  var $deleted;
  var $source_id;

  // Any NON-DB Attribute MUST start with _
  static $_TYPES = array(
    array(
      'id'=>1,
      'purpose'=>'vt_contest_brief_files',
      'code'=>'vcbf',
      'bucket'=>'vt-contests-files'
    ),
    array(
      'id'=>2,
      'purpose'=>'vt_contest_brief_logo',
      'code'=>'vcbl',
      'bucket'=>'vt-contests-logos'
    ),
    array(
      'id'=>3,
      'purpose'=>'htw_static_files',
      'code'=>'static',
      'bucket'=>'static'
    ),
    array(
      'id'=>4,
      'purpose'=>'design_contest_brief_files',
      'code'=>'dcbf',
      'bucket'=>'dt-projects-files'
    ),
    array(
      'id'=>5,
      'purpose'=>'freelance_job_posting_files',
      'code'=>'fjpf',
      'bucket'=>'fr-jobs-files'
    ),
    array(
      'id'=>6,
      'purpose'=>'design_contest_wrap_up',
      'code'=>'dcwu',
      'bucket'=>'dt-projects-winning-files'
    ),
    array(
      'id'=>7,
      'purpose'=>'freelance_job_application_files',
      'code'=>'fjaf',
      'bucket'=>'fr-candidates-files'
    ),
    array(
      'id'=>8,
      'purpose'=>'messages_files',
      'code'=>'mf',
      'bucket'=>'messages-files'
    ),
    array(
      'id'=>9,
      'purpose'=>'comment_files',
      'code'=>'cf',
      'bucket'=>'comment-files'
    ),
    array(
      'id'=>10,
      'purpose'=>'vt_contest_pitches_files',
      'code'=>'vcpf',
      'bucket'=>'vt-pitches-files'
    ),
    array(
      'id'=>11,
      'purpose'=>'portfolio_files',
      'code'=>'pf',
      'bucket'=>'porfolio-images'
    ),
    array(
      'id'=>12,
      'purpose'=>'idea_contest_brief_files',
      'code'=>'icbf',
      'bucket'=>'dt-projects-files'
    )
  );

  static $_HTW_FILES = array(
    array(
      'id'=>1,
      'contest_type'=>2,
      'name'=>'certified-freelancer.jpg',
      'type'=>3
    )
  );

  static $_LOG_TYPES = array(
    'wrapup_files_uploaded'       => 220,   //Wrapup files have been uploaded. Project id and entry id in message text
  );

  var $_table;
  function __construct()
  {
    parent::__construct();
    $this->_table = 'files';
  }

  /**
   * call parent::populate
   *
   * @param object|array $input
   */

  public function link()
  {
    $ci = & get_instance();
    $ci->load->helper('s3_auth');
    if ( $this->hashed_name )
      return get_link(config_item('container_bucket'), $this->type()->bucket.'/'.$this->hashed_name);
    return get_link(config_item('container_bucket'), $this->type()->bucket.'/'.$this->name);
  }

  /**
   * Returns a type object based on the given type parameter.
   *
   * @param string|int $type : string to search by code, int to search by id
   */
  public function type($param = null)
  {
    if( is_null($param) )
      $param = $this->type;
    foreach( self::$_TYPES as $type)
    {
      $type = (object)$type;
      if ( $param== $type->id or $param == $type->code or $param == $type->purpose )
        return $type;
    }
    return false;
  }

  public function save( $file_data = null, $authenticated = true )
  {
    if( isset($file_data) )
    {
      $this->name = $file_data['orig_name'];
      $this->hashed_name = $file_data['file_name'];

      $ci = &get_instance();
      $ci->load->library('s3');

      $ci->load->helper('file');
      $permission = $authenticated ? 'authenticated-read' : 'public-read';

      // increase the memory limit by (n) times the file upload size
      // - n > 1: currently 3 because memory is not handled very
      //   efficiently
      $file_size = filesize($file_data['full_path']);
      $memory_limit = ini_get('memory_limit');
      if (preg_match('/(\d+)M/u', $memory_limit, $matches))
      {
        $memory_limit = $matches[1] * 1024 * 1024;
      }

      $old_memory_limit = $memory_limit;
      $memory_limit += ($file_size * 3);
      ini_set('memory_limit', $memory_limit);

      // buffer file in memory to pass into the s3 library
      $contents = file_get_contents($file_data['full_path']);
      $file_type = get_mime_by_extension($file_data['full_path']);
      if ($ci->s3->putObject($this->hashed_name, $contents, $this->type()->bucket, $permission, $file_type, null, true))
      {
        // restore old memory limit to make sure we don't leak
        ini_set('memory_limit', $old_memory_limit);

        unlink($file_data['full_path']);
        $this->date = date('Y-m-d H:i:s');
        return parent::save();
      }

      // restore old memory limit to make sure we don't leak
      ini_set('memory_limit', $old_memory_limit);
    }
    elseif ( $this->exists() )
    {
      return parent::save();
    }
    return false;
  }

  public function source()
  {
    switch( $this->type()->code )
    {
      case 'dcwu':
        return $this->getRelatedModel('projectWinner', 'source_id');
      break;
    }
  }

  public function delete($deleteFromS3 = false)
  {
    $this->deleted = 1;

    if ( $deleteFromS3 == true ) {
      $ci = &get_instance();
      $ci->load->library('s3');
      if( $this->s3->deleteObject($this->hashed_name, $this->type()->bucket) )
      {
        return $this->save();
      }
    }
    else
    {
      return $this->save();
    }
    // Tried to delete from s3, failed. Save as deleted anyway.
    return $this->save();
  }

  public function validateChild()
  {
    $valid = true;
    return $valid;
  }

  public function htw_files( $contest_type )
  {
    $files = array();
    foreach (self::$_HTW_FILES as $file)
      if ($file['contest_type'] == $contest_type)
        array_push($files, $file);
    return $files;
  }

  public function belongsTo( $contest )
  {
    return $this->db->where( 'project_id', $contest->id )->where( 'id', $this->id )->get('files')->num_rows() == 1;
  }

  /**
   * returns a CSS icon class associated with this file's type
   */
  public function iconClass()
  {
    $extension = strtolower(substr(strrchr($this->name, '.'), 1));

    switch( strtolower(trim($extension)) )
    {
      case 'xls':
      case 'xlsx':
        return 'icon-file-excel';
      case 'doc':
      case 'docx':
        return 'icon-file-word';
      case 'ai':
        return 'icon-file-illustrator';
      case 'psd':
        return 'icon-file-photoshop';
      case 'pdf':
        return 'icon-file-pdf';
      case 'txt':
      case 'rtf':
        return 'icon-file-text';
      case 'zip':
        return 'icon-file-zip';
      case 'rar':
        return 'icon-file-rar';
      case 'mp3':
        return 'icon-file-mp3';
      default:
        return 'icon-file-generic';
    }
  }
}

<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the file model
 *
 * This class manages the table of uploaded files (attachments).
 *
 * @package HTW
 */
class File extends BaseModel
{
  // db attributes;
  public $id;
  public $name;
  public $hashed_name;
  public $type;
  public $date;
  public $deleted;
  public $source_id;
  public $status;
  public $temp_path;
  public $owner_id;
  public $mime_type;

  // Any NON-DB Attribute MUST start with _
  static $_SIZE_LIMIT = 71680; // 70 MB
  static $_UPLOAD_PATH = './application/tmp/';
  static $_TEMP_PATH = '/application/tmp/';

  // File owner objects.
  // @TODO clarify VT-Contest and Idea-Contest files
  static $_TYPES = array(
    array(
      'id'                  => 1,
      'purpose'             => 'vt_contest_brief_files',
      'code'                => 'vcbf',
      'bucket'              => 'vt-contests-files',
      'source'              => '',
      'retain_name'         => true,
      's3_acl'              => 'authenticated-read'
    ),
    array(
      'id'                  => 2,
      'purpose'             => 'vt_contest_brief_logo',
      'code'                => 'vcbl',
      'bucket'              => 'vt-contests-logos',
      'source'              => '',
      'convert'             => true,
      'retain_name'         => true,
      's3_acl'              => 'authenticated-read'
    ),
    array(
      'id'                  => 3,
      'purpose'             => 'htw_static_files',
      'code'                => 'static',
      'bucket'              => 'static',
      'source'              => '',
      'retain_name'         => true,
      's3_acl'              => 'public-read'
    ),
    array(
      'id'                  => 4,
      'purpose'             => 'design_contest_brief_files',
      'code'                => 'dcbf',
      'bucket'              => 'dt-projects-files',
      'source'              => 'project',
      'retain_name'         => true,
      's3_acl'              => 'authenticated-read'
    ),
    array(
      'id'                  => 5,
      'purpose'             => 'freelance_job_posting_files',
      'code'                => 'fjpf',
      'bucket'              => 'fr-jobs-files',
      'source'              => 'job',
      'retain_name'         => true,
      's3_acl'              => 'authenticated-read'
    ),
    array(
      'id'                  => 6,
      'purpose'             => 'design_contest_wrap_up',
      'code'                => 'dcwu',
      'bucket'              => 'dt-projects-winning-files',
      'source'              => 'ProjectWinner',
      'retain_name'         => true,
      's3_acl'              => 'authenticated-read'
    ),
    array(
      'id'                  => 7,
      'purpose'             => 'freelance_job_application_files',
      'code'                => 'fjaf',
      'bucket'              => 'fr-candidates-files',
      'source'              => 'contract',
      'retain_name'         => true,
      's3_acl'              => 'authenticated-read'
    ),
    array(
      'id'                  => 8,
      'purpose'             => 'messages_files',
      'code'                => 'mf',
      'bucket'              => 'messages-files',
      'source'              => 'message',
      'retain_name'         => true,
      's3_acl'              => 'authenticated-read'
    ),
    array(
      'id'                  => 9,
      'purpose'             => 'comment_files',
      'code'                => 'cf',
      'bucket'              => 'comment-files',
      'source'              => 'comment',
      'retain_name'         => true,
      's3_acl'              => 'authenticated-read'
    ),
    array(
      'id'                  => 10,
      'purpose'             => 'vt_contest_pitches_files',
      'code'                => 'vcpf',
      'bucket'              => 'vt-pitches-files',
      'source'              => '',
      'retain_name'         => true,
      's3_acl'              => 'authenticated-read'
    ),
    array(
      'id'                  => 11,
      'purpose'             => 'portfolio_files',
      'code'                => 'pf',
      'bucket'              => 'portfolio-images',
      'thumb_bucket'        => 'portfolio-images/thumbs',
      'source'              => 'portfolio',
      'convert'             => true,
      'retain_name'         => true,
      's3_acl'              => 'public-read'
    ),
    array(
      'id'                  => 12,
      'purpose'             => 'idea_contest_brief_files',
      'code'                => 'icbf',
      'bucket'              => 'dt-projects-files',
      'retain_name'         => true,
      's3_acl'              => 'authenticated-read'
    ),
    array(
      'id'                  => 13,
      'purpose'             => 'design_contest_entries',
      'code'                => 'dce',
      'bucket'              => 'dt-contest-entries',
      'thumb_bucket'        => 'dt-contest-entries/thumbs',
      'small_thumb_bucket'  => 'dt-contest-entries/thumbs/small',
      'convert'             => true,
      'retain_name'         => true,
      's3_acl'              => 'public-read'
    ),
    array(
      'id'                  => 14,
      'purpose'             => 'avatar',
      'code'                => 'avatar',
      'bucket'              => 'avatars',
      'thumb_bucket'        => 'avatars/thumbs',
      'convert'             => true,
      'retain_name'         => true,
      's3_acl'              => 'public-read'
    ),
    array(
      'id'                  => 15,
      'purpose'             => 'design_contest_contracts',
      'code'                => 'dt-contract',
      'bucket'              => 'projects-contracts',
      's3_acl'              => 'authenticated-read'
      ),
    array(
      'id'                  => 16,
      'purpose'             => 'work_diary_files',
      'code'                => 'wdf',
      'bucket'              => 'work-diary',
      'thumb_bucket'        => 'work-diary/thumbs',
      'convert'             => true,
      'retain_name'         => true,
      's3_acl'              => 'authenticated-read'
    ),
    array(
      'id'                  => 17,
      'purpose'             => 'client-software-windows',
      'code'                => 'client-software-windows',
      'bucket'              => 'client-software/windows',
      'retain_name'         => true,
      's3_acl'              => 'public-read'
      ),
    array(
      'id'                  => 18,
      'purpose'             => 'client-updater-windows',
      'code'                => 'client-updater-windows',
      'bucket'              => 'client-updater/windows',
      'retain_name'         => true,
      's3_acl'              => 'public-read'
      ),
    array(
      'id'                  => 19,
      'purpose'             => 'client-installer-windows',
      'code'                => 'client-installer-windows',
      'bucket'              => 'client-installer/windows',
      'retain_name'         => true,
      's3_acl'              => 'public-read'
      ),
    array(
      'id'                  => 20,
      'purpose'             => 'client-software-osx',
      'code'                => 'client-software-osx',
      'bucket'              => 'client-software/osx',
      'retain_name'         => true,
      's3_acl'              => 'public-read'
      ),
    array(
      'id'                  => 21,
      'purpose'             => 'client-updater-osx',
      'code'                => 'client-updater-osx',
      'bucket'              => 'client-updater/osx',
      'retain_name'         => true,
      's3_acl'              => 'public-read'
      ),
    array(
      'id'                  => 22,
      'purpose'             => 'client-installer-osx',
      'code'                => 'client-installer-osx',
      'bucket'              => 'client-installer/osx',
      'retain_name'         => true,
      's3_acl'              => 'public-read'
      ),
    array(
      'id'                  => 23,
      'purpose'             => 'client-software-x11',
      'code'                => 'client-software-x11',
      'bucket'              => 'client-software/x11',
      'retain_name'         => true,
      's3_acl'              => 'public-read'
      ),
    array(
      'id'                  => 24,
      'purpose'             => 'client-updater-x11',
      'code'                => 'client-updater-x11',
      'bucket'              => 'client-updater/x11',
      'retain_name'         => true,
      's3_acl'              => 'public-read'
      ),
    array(
      'id'                  => 25,
      'purpose'             => 'client-installer-x11',
      'code'                => 'client-installer-x11',
      'bucket'              => 'client-installer/x11',
      'retain_name'         => true,
      's3_acl'              => 'public-read'
      ),
    array(
      'id'                  => 26,
      'purpose'             => 'design_contest_entry_cropped_thumbnails',
      'code'                => 'dccf',
      'bucket'              => 'dt-contest-entries/cropped',
      'local_bucket_path'   => true,
      'retain_name'         => true,
      's3_acl'              => 'public-read'
    ),
 );

  static $_HTW_FILES = array(
    array(
      'id'            => 1,
      'contest_type'  => 2,
      'name'          => 'htw_logo.ai',
      'type'          => 3,
      'status'        => 3
    )
  );

  static $_LOG_TYPES = array(
    'wrapup_files_uploaded' => 220   //Wrapup files have been uploaded. Project id and entry id in message text
  );

  /**
   * @var {array} list of all possible statuses that a file can have
   */
  static $_STATUS = array(
    'ready'      => 0,  // file in the temp folder ready to be sent to S3
    'sent'       => 1,  // file was successfully sent to S3. We have the file in both places at this point
    'locked'     => 2,  // file is being held in the HTW server's temp folder for some additinal processing (such as making a thumbnail)
    'confirmed'  => 3,  // file is double-checked with S3 and removed from the local temp folder
    'broken'     => 4   // file doesn't exist on S3 nor in the local folder
  );

  public function __construct()
  {
    parent::__construct();
    $this->_table = 'files';
  }

  /**
   * checks if the file has a specific status
   *
   * @param  {mixed} $status : a status to check against
   *
   * @return {boolean}
   */
  public function is($status)
  {
    if( !$this->exists() ) return false;

    if( isset(self::$_STATUS[$status]) ) $status = self::$_STATUS[$status];

    return ( $this->status == $status );
  }

  /**
   * generates proper link to the file based on it's current status.
   * For confirmed files it will be a link to S3 bucket, for others a link to HTW temp folder
   *
   * @return string
   */
  public function link()
  {
    $ci = &get_instance();
    $ci->load->helper('s3_auth');

    $name = ($this->hashed_name) ? $this->hashed_name : $this->name;
    $type = $this->type();
    $auth = ($type->s3_acl == 'authenticated-read');

    if ($this->is('confirmed'))
    {
      return get_link(config_item('container_bucket'), $this->type()->bucket.'/'.$name, $auth);
    }
    elseif (isset($type->local_bucket_path) && $type->local_bucket_path)
    {
      return site_url(self::$_TEMP_PATH . $type->bucket) . $name;
    }
    else
    {
      return site_url(self::$_TEMP_PATH).$name;
    }

  }

  /**
   * works like method 'link', but returns the parts if the file is
   * 'confirmed', else return false
   */
  public function link_parts()
  {
    $ci = &get_instance();
    $ci->load->helper('s3_auth');

    if( $this->hashed_name ) $name = $this->hashed_name;
    else $name = $this->name;

    if( $this->is('confirmed') )
      return (object)array(
        'container' => config_item('container_bucket'),
        'resource' => $this->type()->bucket.'/'.$name
      );
    else
      return false;
  }

  /**
   * returns a link to the thumbnail image for the current file
   *
   * @param  {sting} $thumbBucketName : set this parameter if we need to use a non-default bucket
   * @return {string}
   */
  public function thumb($thumbBucketName = null)
  {
    if (!$this->exists())
    {
      return '';
    }

    $ci = &get_instance();
    $ci->load->helper('s3_auth');

    $name = (empty($this->hashed_name)) ? $this->name : $this->hashed_name;
    $thumbBucketName = (empty($thumbBucketName)) ? 'thumb_bucket' : $thumbBucketName;
    $auth = ($this->type()->s3_acl == 'authenticated-read');

    //if( $this->is('confirmed') )
      return get_link(config_item('container_bucket'), $this->type()->$thumbBucketName.'/'.$name, $auth);
    //else
    //  return site_url(self::$_TEMP_PATH).'thumb_'.$name;
  }

  /**
   * Returns a type object based on the given type parameter.
   *
   * @param string|int $type : string to search by code, int to search by id
   */
  public function type($param = null)
  {
    $param = (is_null($param)) ? $this->type : $param;

    $self = $this;
    return $this->scache(__METHOD__, function($param = null) use ($self) {
      foreach ($self::$_TYPES as $type)
      {
        if (($param == $type['id']) || ($param == $type['code']) || ($param == $type['purpose']))
        {
          return (object)$type;
        }

      }

      return false;
    }, array($param));
  }

  /**
   * creates an instance of the file source model class.
   * Checks the file type description for the source class.
   * If the class is not specified returns source id
   *
   * @return {mixed}
   */
  public function source()
  {
    $type = $this->type();
    if( !empty($type->source) )
      return $this->getRelatedModel($type->source, 'source_id');
    else
      return $this->source_id;
  }

  /**
   * checks if the given user owns current file
   *
   * @param  {user} $user : a user object or ID to check the ownership for
   *
   * @return {boolean}
   */
  public function ownedBy($user)
  {
    // Non-existing file doesn't belong to anybody
    if( !$this->exists() ) return false;

    // User object check: non-existing users can't own files
    $user_id = self::checkId($user);
    if( !$user_id ) return false;

    return ( $user_id == $this->owner_id );
  }

  /**
  * overwriting the CI function to use PHP's native finfo stuff.
  */
  public function get_mime_by_info($file)
  {
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($finfo, realpath($file));
    finfo_close($finfo);

    // Check for Office 2007+ files
    // Mime types from http://filext.com/faq/office_mime_types.php
    $zipTypes = array('application/zip', 'application/x-zip', 'application/x-zip-compressed');
    $extensions = array(
      'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
      'dotx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.template',
      'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
      'xltx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.template',
      'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
      'potx' => 'application/vnd.openxmlformats-officedocument.presentationml.template',
      'ppsx' => 'application/vnd.openxmlformats-officedocument.presentationml.slideshow'
    );
    $extension = pathinfo(realpath($file), PATHINFO_EXTENSION);
    if (in_array($mime_type, $zipTypes) && array_key_exists($extension, $extensions))
    {
      $mime_type = $extensions[$extension];
    }
    elseif ($mime_type == "application/pdf" && $extension == "ai")
    {
      $mime_type = "application/illustrator";
    }

    return $mime_type;
  }

  /**
   * converts an image to png format
   *
   * @param  {string} $file : file name of the image to be processed
   * @return {void}
   */
  private function convert_to_png($file)
  {
    $ci = &get_instance();
    $ci->load->library('image_lib');
    $ci->image_lib->clear();
    $config['quality'] = 100;
    $config['source_image'] = $file;

    $ci->image_lib->initialize($config);
    $ci->image_lib->convert();
    unlink( $file );
  }

  /**
   * fix mime type of object
   *
   * This should only be called if we have the physical file to detect
   * on, locally.
   *
   * Directly updates the database with new mime type if necessary.
   *
   * @param string
   */
  protected function fix_mime($path)
  {
    $mime_type = $this->get_mime_by_info($path);
    if ($this->mime_type != $mime_type)
    {
      // update object mime type
      $this->mime_type = $mime_type;

      // also directly update the database so that we don't save this
      // object if we don't intend to do so
      $ci = &get_instance();
      $ci->db->set('mime_type', $mime_type)->where('id', $this->id)->update('files');
    }

  }

  /**
   * Adds a watermark to the image
   *
   * @param string $type : Type of watermark to add to the image
   * @param string $size : Watermark the fullsize image, thumbnail or both
   */
  public function watermark($type, $size='both')
  {
    if($size == 'both')
    {
      $this->watermark($type, 'thumb');
      $size = 'normal';
    }
    if($size == 'normal')
      $bucket = $this->type()->bucket;
    else if($size == 'thumb')
      $bucket = $this->type()->thumb_bucket;
    else
      return 'Not a supported size';

    $ci = &get_instance();
    $ci->load->library('s3');

    if( $this->is('confirmed') && $size == 'normal' )
    {
      $image = $this->s3->getObject($this->hashed_name, $bucket);
      $dir = $this->source_id;
      mkdir(self::$_UPLOAD_PATH.$dir);
      $dir_created = true;
      $location = self::$_UPLOAD_PATH.$this->hashed_name;
      file_put_contents($location, $image);
    }
    elseif( $size == 'normal' )
    {
      $location = self::$_UPLOAD_PATH.$this->hashed_name;
    }

    elseif( $size == 'thumb' )
    {
      $image = $this->s3->getObject($this->hashed_name, $bucket);
      $dir = 'thumb_'.$this->source_id;
      mkdir(self::$_UPLOAD_PATH.$dir);
      $dir_created = true;
      $location = self::$_UPLOAD_PATH.'thumb_'.$this->hashed_name;
      file_put_contents($location, $image);
    }

    $config['image_library'] = 'gd2';
    $config['source_image'] = $location;
    $config['wm_overlay_path'] = './application/files/' . $type . '.png';
    $config['wm_type'] = 'overlay';
    $config['wm_opacity'] = '100';
    $config['quality'] = 100;

    $ci->load->library('image_lib');
    $ci->image_lib->clear();
    $ci->image_lib->initialize($config);
    $ci->image_lib->watermark();

    $contents = file_get_contents($location);
    $filetype = $this->get_mime_by_info($location);
    if( $ci->s3->putObject($this->hashed_name, $contents, $bucket, $this->type()->s3_acl, $filetype, null, null) )
      unlink($location);
    // If we created a temp directory, delete it
    if( !empty($dir_created) )
      rmdir(self::$_UPLOAD_PATH.$dir);
  }

  public function createThumb($size = 190, $watermark_image = null, $thumbBucketName = null)
  {
    if(is_numeric($watermark_image))
    {
      $width = $size;
      $height = $watermark_image;
      $watermark_image = null;
      $aspect = false;
    }
    else
    {
      $width = $size;
      $height = $size;
      $aspect = true;
    }

    $ci = &get_instance();
    $ci->load->library('s3');
    $ci->load->library('image_lib');

    if( $this->is('confirmed') )
    {
      $content = $ci->s3->getObject($this->hashed_name, $this->type()->bucket);
      $location = self::$_UPLOAD_PATH.$this->hashed_name;

      mkdir_p(dirname($location));
      file_put_contents($location, $content);
    }
    else
    {
      $location = self::$_UPLOAD_PATH.$this->hashed_name;
    }

    // fix mime type if necessary
    $this->fix_mime($location);

    $file_info = pathinfo($this->hashed_name);
    $thumb = self::$_UPLOAD_PATH.$file_info['dirname'].'/thumb_'.$file_info['basename'];

    // Resizes image to 190px max on height or width while maintaining aspect ratio
    unset($image_config);
    $image_config['image_library'] = 'gd2';
    $image_config['quality'] = 100;
    $image_config['source_image'] = $location;
    $image_config['new_image'] = $thumb;
    $image_config['width'] = $width;
    $image_config['height'] = $height;
    $image_config['maintain_ratio'] = $aspect;

    // Overlays the resized image onto a blank background
    if($watermark_image != null)
    {
      unset($watermark_config);
      $watermark_config['quality'] = 100;
      $watermark_config['source_image'] = $watermark_image;
      $watermark_config['wm_overlay_path'] = $thumb;
      $watermark_config['wm_opacity'] = 100;
      $watermark_config['wm_vrt_alignment'] = 'middle';
      $watermark_config['wm_hor_alignment'] = 'center';
      $watermark_config['new_image'] = $thumb;
    }

    if(!empty($thumbBucketName))
      $bucketname = $this->type()->$thumbBucketName;
    else
      $bucketname = $this->type()->thumb_bucket;

    $ci->image_lib->clear();
    $ci->image_lib->initialize($image_config);
    $success = false;
    if($ci->image_lib->resize())
    {
      if($watermark_image != null)
      {
        $ci->image_lib->clear();
        $ci->image_lib->initialize($watermark_config);
        $ci->image_lib->image_overlay();
      }
      $objectdata = file_get_contents($image_config['new_image']);
      $content_type = $this->get_mime_by_info($image_config['new_image']);

      if($ci->s3->putObject($this->hashed_name, $objectdata, $bucketname, $this->type()->s3_acl, $content_type, null, null))
        $success = true;
    }

    if ($success)
    {
      unlink($thumb);
    }

    if ($this->is('confirmed'))
    {
      rmdir_p($location);
    }

    return $success;
  }

  /**
   * uploads the file passed with the form data
   *
   * @param {string} $field : name of the input field containing file to be uploaded
   * @param {mixed} $source : object/ID of the model owning this file
   * @param {string} $purpose : file model type (a code referring to self::$_TYPES)
   * @param {string} $allowedTypes : pipe-separated list of file extensions allowed for this upload (optional, any type is allowed by default)
   * @param {bool} $autoRelease : true  - make the file available for the S3 sender when uploaded (default)
   *                              false - keep it on the server for additional processing and release after useing 'release()' method
   *
   * @return {array} : - success (true/false)
   *                   - file (array containing uploaded file name, id and current link to the file)
   *                   - error (if success is false)
   *                   - message (error message from the upload library if the process failed)
   */
  public function upload($field, $source, $purpose, $allowedTypes = '*', $autoRelease = true)
  {
    $this->clear();

    $config = array(
      'upload_path'   => self::$_UPLOAD_PATH,
      'max_size'      => self::$_SIZE_LIMIT,
      'encrypt_name'  => true,
      'allowed_types' => $allowedTypes
    );

    $ci = &get_instance();
    $ci->load->library('upload', $config);
    $this->upload->initialize($config);

    // Try to upload the file
    if( !$ci->upload->do_upload($field) )
    {
      $response = array(
        'success' => false,
        'error'   => 'file-upload',
        'file'    => null,
        'message' => $ci->upload->display_errors()
      );
    }
    else
    {
      $file_data = $this->upload->data();

      $response = $this->uploadFromServer($file_data, $source, $purpose, $autoRelease);
    }

    return $response;
  }

  /**
   * uploads the file from a file on the server
   */
  public function uploadFromServer($file_data, $source, $purpose, $autoRelease = true)
  {
    if( is_object($source) )
      $sourceId = $source->getPK();
    else $sourceId = $source;

    // Sometimes we need a temporary file to stay on the HTW server
    // a bit longer so that the application could perform an extra operation on it
    // (i.e. create a thumbnail). Since files are being uploaded to S3 asynchronously
    // we cannot guarantee that the file will stay in the temporary folder for a certain
    // time unless we explicitly tell it to stay: status = 'locked' (2)
    // If we do that, we must release the file after we done with it by using 'release()' method.
    if( $autoRelease )
      $this->status = self::$_STATUS['ready'];
    else
      $this->status = self::$_STATUS['locked'];

    $purpose = $this->type($purpose);

    $this->type = $purpose->id;
    $this->source_id = $sourceId;
    $this->owner_id = $this->auth_user->id;
    $this->date = dbtime();
    $this->name = preg_replace('/[^a-zA-Z0-9_\-\.~\/]+/', '_', $file_data['orig_name']);
    $this->hashed_name = $file_data['file_name'];
    $this->temp_path =  $file_data['full_path'];
    $this->mime_type = $this->get_mime_by_info( $this->temp_path );

    // IF we're dealing with an image that's not a png,
    // and the type wants us to convert it, then convert it to png
    if( $this->isImage() and !empty( $this->type()->convert ) and $this->type()->convert === true and $this->mime_type != 'image/png' )
    {
      $this->convert_to_png($file_data['full_path']);
      $this->temp_path = $file_data['file_path'].$file_data['raw_name'].'.png';
      $this->hashed_name = $file_data['raw_name'].'.png';
      $this->name = preg_replace("/\\.[^.\\s]{3,4}$/", "", $file_data['orig_name']).'.png';
    }

    // for $purpose that should retain names, change the hashed_name
    // field to contain the original filename
    if (isset($purpose->retain_name) && $purpose->retain_name)
    {
      if( $purpose->code == 'dce')
      {
        $ci = &get_instance();
        $entry = $ci->load->model_temp('entry');
        $entry->read( $this->source_id );
        $contest = $entry->project();
        $industries = $contest->industries();
        $name = $entry->id.'/';
        mkdir(self::$_UPLOAD_PATH.$name);
        $separator = '';
        if( $contest->owner()->address()->country()->exists() )
          $name .= strtolower(url_title($contest->owner()->address()->country()->name)).$separator;
        $separator = '-';
        foreach( $industries as $industry )
          $name .= $separator.$industry->niche_url;
        $name .= $separator.strtolower(url_title($contest->projectType()->name)).'-design';

        // limit name to 220 characters max
        $name = mb_substr( $name, 0, 200 );
        $name .= '.png';
        rename($this->temp_path, self::$_UPLOAD_PATH.$name);
        $this->temp_path = realpath(self::$_UPLOAD_PATH.$name);
        $this->hashed_name = $name;
        $this->name = $name;
      }
      else if (!isset($file_data['no_rename']) || (!$file_data['no_rename']))
      {
        // modify hashed name to be used for s3
        $hash = $this->hashed_name;
        $hash = preg_replace('/(\.\w+)$/', '', $hash);

        $this->hashed_name = $hash . '/' . $this->name;

        // modify temp_path, move file, and create the target directory if
        // it doesn't already exist
        $temp_dir = preg_replace('/(\/[^\/]+)$/', '', $this->temp_path) . '/' . $hash;
        mkdir_p($temp_dir);

        $temp_path = $temp_dir . '/' . $this->name;
        rename($this->temp_path, $temp_path);
        $this->temp_path = $temp_path;
      }
    }

    $this->date = dbtime();
    $this->save();

    $response = array(
      'success' => true,
      'file'    => array(
        'link'    => $this->link(),
        'id'      => $this->id,
        'name'    => $this->name
      )
    );

    return $response;
  }

  /**
   * releases the file maknig it available for the S3 sending process
   */
  public function release()
  {
    if( $this->is('locked') )
    {
      $this->status = self::$_STATUS['ready'];
      $this->save();
    }
  }

  /**
   * marks the file as confirmed and removes it's copy from the temporary folder
   */
  public function confirm()
  {
    $ci = &get_instance();

    if( $this->is('sent') )
    {
      $this->status = self::$_STATUS['confirmed'];
      $this->save();

      $link_parts = $this->link_parts();
      if ($link_parts === false)
      {
        return;
      }

      // Add a 301 redirect for the temporary path to the 'routes' table
      $ci->load->model('routes');
      $this->routes->init_s3_auth(self::$_TEMP_PATH.$this->hashed_name, $link_parts->container, $link_parts->resource);
      $this->routes->save();

      unlink($this->temp_path);
      // remove empty folder
      $pinfo = pathinfo($this->temp_path);
      if(!preg_match('/\/tmp\/?$/', $pinfo['dirname']) && count(scandir($pinfo['dirname'])) <= 2)
      {
        rmdir($pinfo['dirname']);
      }
    }
  }

  /**
   * reverts file's status to 'ready'. Used by S3 confirmation task when the confirmation fails
   */
  public function resend()
  {
    if( $this->is('sent') )
    {
      $this->status = self::$_STATUS['ready'];
      $this->save();
    }
  }

  /**
   * sends the file to S3
   *
   * @return  {bool} success status
   */
  public static function bulkUpload($field, $source, $purpose, $allowedTypes = '*')
  {
    $file_array = $_FILES[$field];
    $response_list = array(
      'success' => array(),
      'file'    => array(
        'link'    => array(),
        'id'      => array(),
        'name'    => array()
      )
    );

    for ($i = 0; $i < count($file_array['tmp_name']); $i++)
    {
      // Give it a name not likely to already exist!
      $pseudo_field_name = '_psuedo_'. $field .'_'. $i;
      // Mimick the file
      $_FILES[$pseudo_field_name] = array(
         'name' => $file_array['name'][$i],
         'size' => $file_array['size'][$i],
         'type' => $file_array['type'][$i],
         'tmp_name' => $file_array['tmp_name'][$i],
         'error' => $file_array['error'][$i]
      );
      $ci = &get_instance();
      $ci->load->model('file');

      $response = $ci->file->upload($pseudo_field_name, $source, $purpose, $allowedTypes);
      $response_list['success'][] = $response['success'];
      $response_list['file']['link'][] = $response['file']['link'];
      $response_list['file']['id'][] = $response['file']['id'];
      $response_list['file']['name'][] = $response['file']['name'];
    }

    return $response_list;
  }

  /**
   * saves the file to S3
   */
  public function saveToS3()
  {
    // We should not process locked files because we can't be sure that they are not currently being changed
    // Confirmed files also can't be sent to S3 because they are not supposed to have local copies
    if( $this->is('locked') or $this->is('confirmed') or $this->is('broken') ) return false;

    // Check if the local file exists and mark non-existing files as broken
    if( !file_exists($this->temp_path) )
    {
      // Although it should not happen, check S3: the file might be already there
      if( !$this->checkOnS3() )
      {
        $this->status = self::$_STATUS['broken'];
        $this->save();
        return false;
      }
    }

    $ret = false;
    $ci = &get_instance();
    $ci->load->library('s3');
    $ci->load->helper('file');

    // increase the memory limit by (n) times the file upload size
    // - n > 1: currently 3 because memory is not handled very
    //   efficiently
    $file_size = filesize($this->temp_path);
    $memory_limit = ini_get('memory_limit');
    if( preg_match('/(\d+)M/u', $memory_limit, $matches) )
    {
      $memory_limit = $matches[1] * 1024 * 1024;
    }

    $old_memory_limit = $memory_limit;
    $memory_limit += ($file_size * 3);
    ini_set('memory_limit', $memory_limit);

    // buffer file in memory to pass into the s3 library
    $contents = file_get_contents($this->temp_path);
    $file_type = $this->get_mime_by_info($this->temp_path);
    $ret = $ci->s3->putObject($this->hashed_name, $contents, $this->type()->bucket, $this->type()->s3_acl, $file_type, null, true);
    if( $ret )
    {
      $this->status = self::$_STATUS['sent'];
      $ret = $this->save();
    }

    // restore old memory limit to make sure we don't leak
    ini_set('memory_limit', $old_memory_limit);

    return $ret;
  }

  /**
   * checks if the file exists on S3
   *
   * If hashed_name is not available, return false.
   *
   * @return  {bool}
   */
  public function checkOnS3()
  {
    $ci = &get_instance();
    $ci->load->library('s3');

    if (empty($this->hashed_name))
    {
      return false;
    }

    return $this->checkObj($this->hashed_name);
  }

  /**
   * rename key on s3
   *
   * Move the existing key (hashed_name) to $target and update the
   * object to reflect the new name.  $target will be in the same bucket
   * as the original file.  This method will call save().
   *
   * Return true if the rename succeeded.
   *
   * @param string
   * @return bool
   */
  public function renameToS3($target, $delete = true)
  {
    $target = trim($target);
    if (empty($target) || ($this->hashed_name == $target))
    {
      return false;
    }

    if ($this->checkObj($this->hashed_name) && (!$this->checkObj($target)))
    {
      $original_name = $this->hashed_name;

      if ($this->putObjCopy($target, $original_name) === false)
      {
        return false;
      }

      $this->hashed_name = $target;
      $this->save();

      if( $delete )
        $this->deleteObj($original_name);

      return true;
    }

    return false;
  }

  /**
   * marks file's database record as deleted.
   * WARNING: this method can also delete the file itself from S3 repository (if $deleteFromS3 == true).
   * It is highly advised NOT to use this option at all
   *
   * @param  {boolean} $deleteFromS3 : allows the file to be hard-deleted from the repository (optional, default false)
   * @return {boolean}
   */
  public function delete($deleteFromS3 = false)
  {
    // We can not delete a non-existing record
    if( !$this->exists() ) return false;

    $this->deleted = 1;

    if ( $deleteFromS3 == true )
    {
      $this->deleteObj($this->hashed_name);
    }

    return $this->save();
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
    $ci = &get_instance();

    return $ci->db->where( 'project_id', $contest->id )->where( 'id', $this->id )->get('files')->num_rows() == 1;
  }

  /**
  * returns true if the mime_type of this file is image
  *
  */
  public function isImage()
  {
    return ( strstr( $this->mime_type, 'image' ) !== false  );
  }
  /**
   * returns a CSS icon class associated with this file's type
   *
   * @return  {string}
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

  /**
  * Builds an image based on the url
  * passed via the parameter
  */
  public function fromUrl( $url, $orig_file_name, $source, $purpose, $autorelease )
  {
    mt_srand();
    $file_name = md5(uniqid(mt_rand()));

    $file = file_get_contents($url);
    if( empty( $file) )
    {
      return array (
        'success' => false
      );
    }

    file_put_contents('./application/tmp/'.$file_name, $file);

    $full_path = realpath('./application/tmp/'.$file_name);
    $file_path = realpath('./application/tmp');

    $file_data['full_path'] = $full_path;
    $file_data['file_path'] = $file_path;
    $file_data['file_name'] = $file_name;
    $file_data['orig_name'] = $orig_file_name;
    $file_data['raw_name'] = $file_name;

    return $this->uploadFromServer($file_data, $source, $purpose, false);
  }

  /**
  * returns the icon image for the file's mime type
  *
  */
  public function iconImage()
  {
    if( strstr( $this->mime_type, 'postscript') !== false )
    if(strstr( $this->link(), '.ai' ) !== false)
    return 'ai.png';
    else
    return 'eps.png';
    elseif( strstr( $this->mime_type, 'photoshop' ) !== false )
      return 'psd.png';
    elseif( strstr( $this->mime_type, 'pdf' ) !== false )
      return 'pdf.png';
    elseif( strstr( $this->mime_type, 'dxf' ) !== false)
      return 'dxf.png';
    elseif( strstr( $this->mime_type, 'dwg' ) !== false)
      return 'dwg.png';
    elseif( strstr( $this->mime_type, 'tga' ) !== false )
      return 'tga.png';
    elseif( strstr( $this->mime_type, 'bmp' ) !== false )
      return 'bmp.png';
    elseif( strstr( $this->mime_type, 'tiff' ) !== false )
      return 'tiff.png';
    elseif( strstr( $this->mime_type, 'rtf' ) !== false )
      return 'rtf.png';
    elseif( strstr( $this->mime_type, 'css' ) !== false )
      return 'css.png';
    elseif( strstr( $this->mime_type, 'text' ) !== false )
      return 'txt.png';
    elseif( strstr( $this->mime_type, 'java' ) !== false )
      return 'java.png';
    elseif( strstr( $this->mime_type, 'zip' ) !== false )
      return 'zip.png';
    elseif( strstr( $this->mime_type, 'tgz' ) !== false )
      return 'tgz.png';
    elseif( strstr( $this->mime_type, 'apple-diskimage' ) !== false )
      return 'dmg.png';
    elseif( strstr( $this->mime_type, 'x-rar-compressed' ) !== false )
      return 'rar.png';
    elseif( strstr( $this->mime_type, 'mp3' ) !== false )
      return 'mp3.png';
    elseif( strstr( $this->mime_type, 'mp4' ) !== false )
      return 'mp4.png';
    elseif( strstr( $this->mime_type, 'mpeg' ) !== false )
      return 'mpg.png';
    elseif( strstr( $this->mime_type, 'avi' ) !== false )
      return 'avi.png';
    elseif( strstr( $this->mime_type, 'flv' ) !== false )
      return 'flv.png';
     elseif( strstr( $this->mime_type, 'wav' ) !== false )
      return 'wav.png';
    elseif( strstr( $this->mime_type, 'aac' ) !== false )
      return 'aac.png';
    elseif( strstr( $this->mime_type, 'aiff' ) !== false )
      return 'aiff.png';
    elseif( strstr( $this->mime_type, 'msword' ) !== false)
      return 'doc.png';
    elseif( strstr( $this->mime_type, 'wordprocessingml' ) !== false )
      return 'doc.png';
    elseif( strstr( $this->mime_type, 'excel' ) !== false)
      return 'xls.png';
    elseif( strstr( $this->mime_type, 'spreadsheetml' ) !== false )
      return 'xlsx.png';
    elseif( strstr( $this->mime_type, 'powerpoint' ) !== false)
      return 'ppt.png';
    elseif( strstr( $this->mime_type, 'presentationml' ) !== false )
      return 'ppt.png';
    elseif( strstr( $this->mime_type, 'xml' ) !== false )
      return 'xml.png';
    else
      return '_blank.png';
  }


  /**
   * utility function to download this file to a local path
   *
   * Return true if file downloaded.
   *
   * @param string
   * @return bool
   */
  public function download($path)
  {
    if (!$this->checkObj($this->hashed_name))
    {
      return false;
    }

    $ci = &get_instance();
    $ci->load->library('s3');

    $binary = $ci->s3->getObject($this->hashed_name, $this->type()->bucket);
    mkdir_p(dirname($path));
    file_put_contents($path, $binary);

    return true;
  }

  /**
   * do a put-copy from $source to $target
   *
   * Works on the current bucket.  Return true on success.  Fails if
   * $source does not exist or $target already exists.
   *
   * @param $source
   * @param $target
   * @return string|false
   */
  protected function putObjCopy($key, $source)
  {
    $key = trim($key);
    $source = trim($source);

    if ($key == $source)
    {
      return false;
    }

    $ci = &get_instance();
    $ci->load->library('s3');
    return $ci->s3->putObjectCopy($key, $source, $this->type()->bucket, $this->type()->s3_acl, null, null, true);
  }

  /**
   * delete $key
   *
   * This is a real delete from s3!
   *
   * Works on the current bucket.  Return true on success.  Fail if $key
   * does not already exist.
   *
   * @param string
   * @return bool
   */
  protected function deleteObj($key)
  {
    $ci = &get_instance();
    $ci->load->library('s3');
    return $ci->s3->deleteObject($key, $this->type()->bucket);
  }

  /**
   * check to see if the object is on s3
   *
   * Works on the current bucket.  Return true if the $key is in the
   * current bucket.
   *
   * @param string
   * @return bool
   */
  protected function checkObj($key)
  {
    $ci = &get_instance();
    $ci->load->library('s3');

    $ret = $ci->s3->getObjectInfo($key, $this->type()->bucket);

    if( !is_array($ret) ) return false;
    if( !isset($ret['content-type']) ) return false;
    if( $ret['content-type'] == 'application/xml' )
    {
      $ret = $ci->s3->getObject($key, $this->type()->bucket);
      $ret = (array) simplexml_load_string($ret);

      if( isset($ret['Code']) ) return false;
    }

    return true;
  }

  public function validateChild()
  {
    $valid = true;
    return $valid;
  }
}

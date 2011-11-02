<?
/**
 * the message model
 *
 * This class manages the table for messages.
 *
 * @package Application
 * @subpackage Models
 */
class Message extends BaseModel
{
  // db attributes;
  /** @var integer messages id */
  var $id;
  /** @var string */
  var $subject;
  /** @var string */
  var $body;
  /** @var string */
  var $file;
  /** @var integer */
  var $thread_id;
  /** @var integer */
  var $sender_id;
  /** @var integer */
  var $receiver_id;
  /** @var integer */
  var $sender_deleted;
  /** @var integer */
  var $receiver_deleted;
  /** @var integer */
  var $read;
  /** @var datetime */
  var $date_sent;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;
  /** @var static string */
  static $_FILE_BUCKET = 'messages-files';

  /** messages constructor */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'messages';
  }

  /**
   * Returns the messages in $receiver_id's inbox.
   *
   * @param integer $receiver_id
   *
   * @return array : stdClass (messages)
   */
  public function inbox($receiver_id)
  {
    $query = "
      SELECT m1.*, senders.user_name as sender, receivers.user_name as receiver
      FROM messages m1
      JOIN
      (
        SELECT thread_id, MAX(date_sent) as date_sent
        FROM messages m2
        WHERE m2.receiver_id = $receiver_id AND m2.receiver_deleted = 0
        GROUP BY thread_id
      ) threads
      ON m1.thread_id = threads.thread_id and m1.date_sent = threads.date_sent
      JOIN users senders ON senders.id = m1.sender_id
      JOIN users receivers ON receivers.id = m1.receiver_id
      ORDER BY m1.date_sent desc
      ";

    $messages = $this->db->query( $query );
    return $messages->result();
  }

  /**
   * Returns the messages sent by $sender_id.
   *
   * @param integer $sender_id
   *
   * @return array : stdClass (messages)
   */
  public function sent($sender_id)
  {
    $query = "
      SELECT m1.*, senders.user_name AS sender, receivers.user_name AS receiver
      FROM messages m1
      JOIN
      (
        SELECT thread_id, MAX(date_sent) as date_sent
        FROM messages m2
        WHERE m2.sender_id = $sender_id AND m2.sender_deleted = 0
        GROUP BY thread_id
      ) threads
      ON m1.thread_id = threads.thread_id and m1.date_sent = threads.date_sent
      JOIN users senders ON senders.id = m1.sender_id
      JOIN users receivers ON receivers.id = m1.receiver_id
      ORDER BY m1.date_sent DESC
      ";

    $messages = $this->db->query( $query );
    return $messages->result();
  }

  /**
   * Returns up to $number messages that are unread.
   *
   * @param integer $user_id : User to retrieve messages for
   * @param integer $number : Limits the number of results returned. Defaults to 3.
   *
   * @return array : stdClass (messages)
   */
  public function unread($user_id, $number = 3)
  {
    $query = "
      SELECT messages.*, senders.user_name AS sender
      FROM messages
      JOIN users senders ON senders.id = messages.sender_id
      WHERE messages.receiver_id = $user_id AND messages.receiver_deleted = 0 and messages.read = 0
      ORDER BY messages.date_sent DESC
      LIMIT 0, $number
      ";

    $messages = $this->db->query( $query );
    return $messages->result();
  }

  /**
   * Returns $user_id's deleted messages.
   *
   * @param integer $user_id
   *
   * @return array : stdClass (messages)
   */
  public function trash($user_id)
  {
    $query = "
      SELECT m1.*, senders.user_name AS sender, receivers.user_name AS receiver
      FROM messages m1
      JOIN
      (
        SELECT thread_id, MAX(date_sent) as date_sent
        FROM messages m2
        WHERE (m2.sender_id = $user_id AND m2.sender_deleted = 1)
         OR (m2.receiver_id = $user_id AND m2.receiver_deleted = 1)
        GROUP BY thread_id
      ) threads
      ON m1.thread_id = threads.thread_id and m1.date_sent = threads.date_sent
      JOIN users senders ON senders.id = m1.sender_id
      JOIN users receivers ON receivers.id = m1.receiver_id
      ORDER BY m1.date_sent DESC
      ";

    $messages = $this->db->query( $query );
    return $messages->result();
  }

  /**
   * Returns the next unset thread_id.
   *
   * @return integer
   */
  public function thread_id()
  {
    $this->db->select_max('thread_id');
    $result = $this->db->get('messages');
    return $result->row()->thread_id + 1;
  }

  /**
   * Returns the sender of this message.
   *
   * @return array : stdClass (users)
   */
  public function sender()
  {
    return $this->getRelatedModel('htw_user', 'sender_id');
  }

  /**
   * Returns the receiver of this message.
   *
   * @return array : stdClass (users)
   */
  public function receiver()
  {
    return $this->getRelatedModel('htw_user', 'receiver_id');
  }

  /**
   * Returns all messages with $thread_id.
   *
   * @param integer $thread_id
   *
   * @return array : stdClass (messages)
   */
  public function readByThread($thread_id)
  {
    $this->db->select('messages.*, LEFT(messages.body, 70) as excerpt, users.user_name as sender', false)->join('users', 'users.id=messages.sender_id');
    return $this->get( array('thread_id'=>$thread_id), array('thread_id, date_sent'=>'asc') );
  }

  /** Marks the message as read. */
  public function markRead()
  {
    $this->db->where( array('thread_id'=>$this->thread_id, 'receiver_id'=>$this->receiver_id) );
    $this->db->update('messages', array('read'=>1));
  }

  /**
   * Saves an image file for current portfolio item.
   *
   * @param {array} $file_data: file data to be saved
   *
   * @return boolean
   */
  public function saveFile($file_data)
  {
    $CI = & get_instance();
    $CI->load->library('s3');
    $CI->load->helper('file');
    $contents = file_get_contents($file_data['full_path']);

    if( $CI->s3->putObject($file_data['file_name'], $contents, self::$_FILE_BUCKET, 'authenticated-read', get_mime_by_extension($file_data['full_path']), null, true) )
    {
      // next two lines commented out in order not to delete the tmp file of the image upoload,
      // as the file model is used in the messages controller to perform an upload to s3 as well using the tmp image

      //$this->file = $file_data['file_name'];
      // unlink($file_data['full_path']);
      return true;
    }
    else
    {
      return false;
    }
  }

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
      $file->read( array('source_id' => $this->id, 'type' => $file->type('mf')->id) );
      $this->_custom_vars[$index] = $file;
    }
    return $this->_custom_vars[$index];
  }

  public function validateChild()
  {
    $valid = true;
    if( !$this->_ov->valid_id_not_required( $this->id ) )
    {
      $this->session->set_validationmsg('Invalid ID');
      $valid = false;
    }
    if( !$this->_ov->max_length( $this->subject, 50 ) )
    {
      $this->session->set_validationmsg('Subject cannot exceed max length of 50');
      $valid = false;
    }
    if( !$this->_ov->required( $this->body ) )
    {
      $this->session->set_validationmsg('Body is required');
      $valid = false;
    }
    if( !$this->_ov->max_length( $this->file, 50 ) )
    {
      $this->session->set_validationmsg('File cannot exceed max length of 50');
      $valid = false;
    }
    if( !$this->_ov->required( $this->thread_id ) )
    {
      $this->session->set_validationmsg('Thread is required');
      $valid = false;
    }
    elseif( !$this->_ov->is_natural_no_zero( $this->thread_id ) )
    {
      $this->session->set_validationmsg('Invalid thread');
      $valid = false;
    }
    if( !$this->_ov->required( $this->sender_id ) )
    {
      $this->session->set_validationmsg('Sender is required');
      $valid = false;
    }
    elseif( !$this->_ov->is_natural_no_zero( $this->sender_id ) )
    {
      $this->session->set_validationmsg('Invalid sender');
      $valid = false;
    }
    if( !$this->_ov->required( $this->receiver_id ) )
    {
      $this->session->set_validationmsg('Receiver is required');
      $valid = false;
    }
    elseif( !$this->_ov->is_natural_no_zero( $this->receiver_id ) )
    {
      $this->session->set_validationmsg('Invalid receiver');
      $valid = false;
    }
    if( !$this->_ov->is_natural_not_required( $this->sender_deleted ) )
    {
      $this->session->set_validationmsg('Invalid sender deletion status');
      $valid = false;
    }
    if( !$this->_ov->is_natural_not_required( $this->receiver_deleted ) )
    {
      $this->session->set_validationmsg('Invalid receiver deleteion status');
      $valid = false;
    }
    if( !$this->_ov->required( $this->read ) )
    {
      $this->session->set_validationmsg('Read status is required');
      $valid = false;
    }
    elseif( !$this->_ov->is_natural_not_required( $this->read ) )
    {
      $this->session->set_validationmsg('Invalid read status');
      $valid = false;
    }
    if( !$this->_ov->required( $this->date_sent ) )
    {
      $this->session->set_validationmsg('Date is required');
      $valid = false;
    }
    elseif( !$this->_ov->valid_datetime( $this->date_sent ) )
    {
      $this->session->set_validationmsg('Invalid date');
      $valid = false;
    }
    return $valid;
  }
}
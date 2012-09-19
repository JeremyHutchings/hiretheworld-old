<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class HTW_Session extends CI_Session
{
  /*
   * begin batch-write changes
   */
  // If $batch_write is true, all database and cookie calls in
  // sess_write will be delayed until a call to sess_write after
  // $batch_write is set to false.
  var $batch_write = true;
  /*
   * end batch-write changes
   */

  // --------------------------------------------------------------------

  /**
   * Session Constructor
   */
  function __construct()
  {
    // turn off the database if we get the no_ci_session=1 cookie
    // - the session library will still create cookies in this case, but
    //   the only time we set the no_ci_session cookie is in blog
    //   integration when no ci session is available
    if (isset($_COOKIE['no_ci_session']) && ($_COOKIE['no_ci_session']))
    {
      $ci = &get_instance();
      $ci->config->set_item('sess_use_database', false);
    }

    parent::__construct();
  }

  /*********************************************************************
   * begin overrides to codeigniter session library
   *
   * Handle race condition during session_id updates.
   * - Keep the old session id around in case we have to handle race
   *   conditions.
   * - Changes are marked with the string "old_session_id_changes".
   *
   * session table changes:
   * ALTER TABLE `sessions` ADD COLUMN `old_session_id` VARCHAR(40)  DEFAULT NULL COMMENT 'old session id' AFTER `user_data`,
   *  ADD INDEX `old_session_id`(`old_session_id`);
   * DELETE FROM `sessions`;
   *
   *
   * Suppress duplicate cookie output.
   * - Optimize cookie output by ONLY outputing a cookie if it is
   *   changed (keep a cache of the last cookie values).
   * - Changes are marked with the string "duplicate_cookies_changes".
   *********************************************************************/

  /**
   * Fetch the current session data if it exists
   *
   * @return  bool
   */
  public function sess_read()
  {
    // Fetch the cookie
    $session = $this->CI->input->cookie($this->sess_cookie_name);

    // No cookie?  Goodbye cruel world!...
    if ($session === NULL)
    {
      log_message('debug', 'A session cookie was not found.');
      return FALSE;
    }

    // Decrypt the cookie data
    if ($this->sess_encrypt_cookie === TRUE)
    {
      $session = $this->CI->encrypt->decode($session);
    }
    else
    {
      // encryption was not used, so we need to check the md5 hash
      $hash  = substr($session, strlen($session)-32); // get last 32 chars
      $session = substr($session, 0, strlen($session)-32);

      // Does the md5 hash match?  This is to prevent manipulation of session data in userspace
      if ($hash !==  md5($session.$this->encryption_key))
      {
        log_message('error', 'The session cookie data did not match what was expected. This could be a possible hacking attempt.');
        $this->sess_destroy();
        return FALSE;
      }
    }

    // Unserialize the session array
    $session = $this->_unserialize($session);

    // Is the session data we unserialized an array with the correct format?
    if ( ! is_array($session) OR ! isset($session['session_id'], $session['ip_address'], $session['user_agent'], $session['last_activity']))
    {
      $this->sess_destroy();
      return FALSE;
    }

    // Is the session current?
    if (($session['last_activity'] + $this->sess_expiration) < $this->now)
    {
      $this->sess_destroy();
      return FALSE;
    }

    // Does the IP match?
    if ($this->sess_match_ip === TRUE && $session['ip_address'] !== $this->CI->input->ip_address())
    {
      $this->sess_destroy();
      return FALSE;
    }

    // Does the User Agent Match?
    if ($this->sess_match_useragent === TRUE && trim($session['user_agent']) !== trim(substr($this->CI->input->user_agent(), 0, 120)))
    {
      $this->sess_destroy();
      return FALSE;
    }

    /*
     * begin duplicate_cookies_changes
     *
     * Store a copy of the received cookie so that we can compare
     * against it later.
     */
    $this->current_cookies = $session;
    /*
     * end duplicate_cookies_changes
     */

    // Is there a corresponding session in the DB?
    if ($this->sess_use_database === TRUE)
    {
      /*
       * begin old_session_id_changes
       *
       * Search both session_id and old_session_id fields for the
       * incoming session id.
       *
       * used to be:
       * $this->CI->db->where('session_id', $session['session_id']);
       *
       * Manually create the OR condition because it causes the least
       * disturbance to existing code.
       *
       * Store the session id from the cookie so that we can see if we
       * came in through the old session id later.
       */
      $this->CI->db->where( '(session_id = ' . $this->CI->db->escape($session['session_id']) . ' OR old_session_id = ' . $this->CI->db->escape($session['session_id']) . ')' );
      $this->cookie_session_id = $session['session_id'];
      /*
       * end old_session_id_changes
       */

      if ($this->sess_match_ip === TRUE)
      {
        $this->CI->db->where('ip_address', $session['ip_address']);
      }

      if ($this->sess_match_useragent === TRUE)
      {
        $this->CI->db->where('user_agent', $session['user_agent']);
      }

      $query = $this->CI->db->limit(1)->get($this->sess_table_name);

      // No result?  Kill it!
      if ($query->num_rows() === 0)
      {
        $this->sess_destroy();
        return FALSE;
      }

      // Is there custom data?  If so, add it to the main session array
      $row = $query->row();
      if ( ! empty($row->user_data))
      {
        $custom_data = $this->_unserialize($row->user_data);

        if (is_array($custom_data))
        {
          foreach ($custom_data as $key => $val)
          {
            $session[$key] = $val;
          }
        }
      }

      /*
       * begin old_session_id_changes
       *
       * Pull the session_id from the database to populate the curent
       * session id because the old one is stale.
       *
       * Pull the old_session_id from the database so that we can
       * compare the current (cookie) session id against it later.
       */
      $session['session_id'] = $row->session_id;
      $session['old_session_id'] = $row->old_session_id;
      /*
       * end old_session_id_changes
       */
    }

    // Session is valid!
    $this->userdata = $session;
    unset($session);

    return TRUE;
  }

  // --------------------------------------------------------------------

  /**
   * Write the session data
   *
   * @return  void
   */
  public function sess_write()
  {
    /*
     * begin batch-write changes
     */
    if ($this->batch_write)
    {
      return;
    }
    /*
     * end batch-write changes
     */

    // Are we saving custom data to the DB?  If not, all we do is update the cookie
    if ($this->sess_use_database === FALSE)
    {
      $this->_set_cookie();
      return;
    }

    // If the sess_destroy had previously been called in the same
    // connection, $this->userdata['session_id'] will not be available
    // so we won't be able to complete the rest of this function.
    if (!isset($this->userdata['session_id']))
    {
      return;
    }

    // set the custom userdata, the session data we will set in a second
    $custom_userdata = $this->userdata;
    $cookie_userdata = array();

    // Before continuing, we need to determine if there is any custom data to deal with.
    // Let's determine this by removing the default indexes to see if there's anything left in the array
    // and set the session data while we're at it
    foreach (array('session_id','ip_address','user_agent','last_activity') as $val)
    {
      unset($custom_userdata[$val]);
      $cookie_userdata[$val] = $this->userdata[$val];
    }

    /*
     * begin old_session_id_changes
     *
     * old_session_id has its own field, but it doesn't need to go into
     * a cookie because we'll always retrieve it from the database.
     */
    unset($custom_userdata['old_session_id']);
    /*
     * end old_session_id_changes
     */

    // Did we find any custom data?  If not, we turn the empty array into a string
    // since there's no reason to serialize and store an empty array in the DB
    if (count($custom_userdata) === 0)
    {
      $custom_userdata = '';
    }
    else
    {
      // Serialize the custom data array so we can store it
      $custom_userdata = $this->_serialize($custom_userdata);
    }

    // Run the update query
    $this->CI->db->where('session_id', $this->userdata['session_id']);
    $this->CI->db->update($this->sess_table_name, array('last_activity' => $this->userdata['last_activity'], 'user_data' => $custom_userdata));

    // Write the cookie.  Notice that we manually pass the cookie data array to the
    // _set_cookie() function. Normally that function will store $this->userdata, but
    // in this case that array contains custom data, which we do not want in the cookie.
    $this->_set_cookie($cookie_userdata);
  }

  // --------------------------------------------------------------------

  /**
   * Create a new session
   *
   * @return  void
   */
  public function sess_create()
  {
    $sessid = '';
    do
    {
      $sessid .= mt_rand(0, mt_getrandmax());
    }
    while (strlen($sessid) < 32);

    // To make the session ID even more secure we'll combine it with the user's IP
    $sessid .= $this->CI->input->ip_address();

    $this->userdata = array(
              'session_id'  => md5(uniqid($sessid, TRUE)),
              'ip_address'  => $this->CI->input->ip_address(),
              'user_agent'  => substr($this->CI->input->user_agent(), 0, 120),
              'last_activity' => $this->now
              );

    // Save the data to the DB if needed
    if ($this->sess_use_database === TRUE)
    {
      // retain original session id
      $this->userdata['user_data'] = $this->_serialize(array('original_session_id' => $this->userdata['session_id']));
      $this->CI->db->query($this->CI->db->insert_string($this->sess_table_name, $this->userdata));
      unset($this->userdata['user_data']);
    }

    // Write the cookie
    $this->_set_cookie();
  }

  // --------------------------------------------------------------------

  /**
   * Update an existing session
   *
   * @return  void
   */
  public function sess_update()
  {
    // retain original session id
    // - only needs to be here during the transition period (starting July 20, and ending August 4)
    if (!isset($this->userdata['original_session_id']))
    {
      $this->userdata['original_session_id'] = $this->userdata['session_id'];
      $this->sess_write();
    }

    // We only update the session every five minutes by default
    if (($this->userdata['last_activity'] + $this->sess_time_to_update) >= $this->now)
    {
      return;
    }

    // _set_cookie() will handle this for us if we aren't using database sessions
    // by pushing all userdata to the cookie.
    $cookie_data = NULL;

    /*
     * begin old_session_id_changes
     *
     * Don't need to regenerate the session if we came in by indexing to
     * the old_session_id), but send out the cookie anyway to make sure
     * that the client has a copy of the new cookie.
     *
     * Do an isset check first in case we're not using the database to
     * store extra data.  The old_session_id field only exists in the
     * database.
     */
    if ((isset($this->userdata['old_session_id'])) &&
        ($this->cookie_session_id === $this->userdata['old_session_id']))
    {
      // set cookie explicitly to only have our session data
      $cookie_data = array();
      foreach (array('session_id','ip_address','user_agent','last_activity') as $val)
      {
        $cookie_data[$val] = $this->userdata[$val];
      }

      $this->_set_cookie($cookie_data);
      return;
    }
    /*
     * end old_session_id_changes
     */

    // Save the old session id so we know which record to
    // update in the database if we need it
    $old_sessid = $this->userdata['session_id'];
    $new_sessid = '';
    do
    {
      $new_sessid .= mt_rand(0, mt_getrandmax());
    }
    while (strlen($new_sessid) < 32);

    // To make the session ID even more secure we'll combine it with the user's IP
    $new_sessid .= $this->CI->input->ip_address();

    // Turn it into a hash and update the session data array
    $this->userdata['session_id'] = $new_sessid = md5(uniqid($new_sessid, TRUE));
    $this->userdata['last_activity'] = $this->now;

    // Update the session ID and last_activity field in the DB if needed
    if ($this->sess_use_database === TRUE)
    {
      // set cookie explicitly to only have our session data
      $cookie_data = array();
      foreach (array('session_id','ip_address','user_agent','last_activity') as $val)
      {
        $cookie_data[$val] = $this->userdata[$val];
      }

      /*
       * begin old_session_id_changes
       *
       * Save the old session id into the old_session_id field so that
       * we can reference it later.
       *
       * Rewrite the cookie's session id if there are zero affected rows
       * because that means that another request changed the database
       * under the current request.  In this case, we want to return a
       * value consistent with the previous request.  Reread immediately
       * after the update call here to minimize timing problems.  This
       * should be in a transaction for databases that support them.
       *
       * Also rewrite the userdata so that future calls to sess_write
       * will output the correct cookie data.
       *
       * used to be:
       * $this->CI->db->query($this->CI->db->update_string($this->sess_table_name, array('last_activity' => $this->now, 'session_id' => $new_sessid), array('session_id' => $old_sessid)));
       */
      $this->CI->db->query($this->CI->db->update_string($this->sess_table_name, array('last_activity' => $this->now, 'session_id' => $new_sessid, 'old_session_id' => $old_sessid), array('session_id' => $old_sessid)));

      if ($this->CI->db->affected_rows() === 0)
      {
        $this->CI->db->where('old_session_id', $this->cookie_session_id);
        $query = $this->CI->db->get($this->sess_table_name);

        // We've lost track of the session if there are no results, so
        // don't set a cookie and just return.
        if ($query->num_rows() == 0)
        {
          return;
        }

        $row = $query->row();
        foreach (array('session_id','ip_address','user_agent','last_activity') as $val)
        {
          $this->userdata[$val] = $row->$val;
          $cookie_data[$val] = $this->userdata[$val];
        }

        // Set the request session id to the old session id so that we
        // won't try to regenerate the cookie again on this request --
        // just in case sess_update is ever called again (which it
        // shouldn't be).
        $this->cookie_session_id = $this->userdata['old_session_id'];
      }
      /*
       * end old_session_id_changes
       */
    }

    // Write the cookie
    $this->_set_cookie($cookie_data);
  }

  // --------------------------------------------------------------------

  /**
   * Write the session cookie
   * - ONLY if cookie data has been changed
   *
   * @return  void
   */
  public function _set_cookie($cookie_data = NULL)
  {
    if (is_null($cookie_data))
    {
      $cookie_data = $this->userdata;
    }

    /*
     * begin duplicate_cookies_changes
     *
     * Store a copy of the received cookie so that we can compare
     * against it later.  Don't send the same cookie to the browser if
     * the browser already has the same cookie data.
     *
     * Make sure that we let at least one _set_cookie through per
     * request because we want to try to match the intended semantics of
     * the original function.  We can skip this check if we want to
     * output fewer cookies to the browser (for better performance), but
     * that will not be consistent with the originally intended
     * semantics anymore.
     */
    if (( ! isset($this->first_cookie_sent) ) ||
        (count($cookie_data) != count($this->current_cookies)) ||
        (count($cookie_data) != count(array_intersect_assoc($cookie_data, $this->current_cookies))))
    {
      $this->first_cookie_sent = true;
      $this->current_cookies = $cookie_data;
    }
    else
    {
      return;
    }
    /*
     * end duplicate_cookies_changes
     */

    // Serialize the userdata for the cookie
    $cookie_data = $this->_serialize($cookie_data);

    if ($this->sess_encrypt_cookie == TRUE)
    {
      $cookie_data = $this->CI->encrypt->encode($cookie_data);
    }
    else
    {
      // if encryption is not used, we provide an md5 hash to prevent userside tampering
      $cookie_data = $cookie_data.md5($cookie_data.$this->encryption_key);
    }

    $expire = ($this->sess_expire_on_close === TRUE) ? 0 : $this->sess_expiration + time();

    // Set the cookie
    setcookie(
          $this->sess_cookie_name,
          $cookie_data,
          $expire,
          $this->cookie_path,
          $this->cookie_domain,
          $this->cookie_secure
        );
  }

  // --------------------------------------------------------------------

  /**
   * Garbage collection
   *
   * Override so that garbage collection is NOT performed here any more
   * because we want to do it manually.
   *
   * @return  void
   */
  protected function _sess_gc()
  {
    return;
  }

  /**
   * Garbage collection
   *
   * Manual garbage collection is meant to be run on an interval from a
   * cron job.  If $full_scan is true, nodata and bot conditions will be
   * scanned across the entire dataset instead of only a window.
   *
   * @param bool
   */
  public function sess_gc($full_scan = false)
  {
    $expire = $this->now - $this->sess_expiration;

    $expire_nodata = $this->now - (15 * 60);
    $expire_bot = $this->now - (2 * 60 * 60);

    if ($full_scan)
    {
      $expire_nodata_window = $expire;
      $expire_bot_window = $expire;
    }
    else
    {
      $expire_nodata_window = $expire_nodata - (60 * 60);
      $expire_bot_window = $expire_bot - (4 * 60 * 60);
    }

    $this->CI->db->query('
      DELETE FROM ' . $this->sess_table_name . ' WHERE
      -- normal expire
      last_activity < ' . $expire . ' OR
      -- no user data
      (
        last_activity < ' . $expire_nodata . ' AND
        last_activity >= ' . $expire_nodata_window . ' AND
        old_session_id IS NULL AND
        user_data = "a:1:{s:11:\"url_history\";a:0:{}}"
      ) OR
      -- bots
      (
        last_activity < ' . $expire_bot . ' AND
        last_activity >= ' . $expire_bot_window . ' AND
        old_session_id IS NULL AND
        (
          ip_address = "50.57.110.189" OR
          user_agent LIKE "Wget%" OR
          user_agent LIKE "curl%" OR
          user_agent LIKE "Java%" OR
          user_agent LIKE "Sogou web spider%" OR
          user_agent LIKE "facebookexternalhit%" OR
          user_agent LIKE "Feedfetcher%" OR
          user_agent LIKE "SimplePie%" OR
          user_agent LIKE "python-requests%" OR
          user_agent LIKE "EventMachine%" OR
          user_agent LIKE "Python-urllib%" OR
          user_agent LIKE "LongURL%" OR
          user_agent LIKE "%Googlebot%" OR
          user_agent LIKE "%bingbot%" OR
          user_agent LIKE "%YandexBot%" OR
          user_agent LIKE "%ezooms.bot%" OR
          user_agent LIKE "%msnbot%" OR
          user_agent LIKE "%LinkedInBot%" OR
          user_agent LIKE "%AhrefsBot%" OR
          user_agent LIKE "%MJ12bot%" OR
          user_agent LIKE "%PaperLiBot%" OR
          user_agent LIKE "%TweetmemeBot%" OR
          user_agent LIKE "%bitlybot%" OR
          user_agent LIKE "%TweetedTimes Bot%" OR
          user_agent LIKE "%ShowyouBot%" OR
          user_agent LIKE "%rogerBot%" OR
          user_agent LIKE "%Twitterbot%" OR
          user_agent LIKE "%Exabot%" OR
          user_agent LIKE "%SeznamBot%"
        )
      )
    ');

    log_message('debug', 'Session garbage collection performed.');
  }

  /*********************************************************************
   * end overrides to codeigniter session library
   *********************************************************************/

  /**
   * Delete a flashdata variable from the "userdata" array
   *
   * ** THIS IS NOT PART OF THE CODEIGNITER CLASS SPECIFICATION **
   *
   * @param    array
   * @return    void
   */
  public function unset_flashdata($newdata = array())
  {
    if (is_string($newdata))
    {
      $newdata = array($newdata => '');
    }

    if (count($newdata) > 0)
    {
      foreach ($newdata as $key => $val)
      {
        $flashdata_key = $this->flashdata_key.':new:'.$key;
        $this->unset_userdata($flashdata_key);
      }
    }
  }

  // --------------------------------------------------------------------

  /**
   * Add user notification message stored in userdata,
   * cleared by views/includes/main.php
   *
   * each subsequent call to this function adds to the stack of
   * messages to be displayed
   *
   * $type is an int that describes the severity of the message:
   * - 0: unassigned (currently handled as a general notification)
   * - 1: general notification (blue)
   * - 2: success (green)
   * - 3: warning (yellow)
   * - 4: error (red)
   * - 5: object validation error (red)
   * - 9: special class just for login redirection messages (currently handled as a warning)
   *
   * @param    int
   * @param    string
   * @return    void
   */
  public function set_usermsg($type, $msg)
  {
    switch ($type)
    {
      case 0  : $xtype = 1; break;
      case 2  :
      case 3  :
      case 4  :
      case 5  : $xtype = $type; break;
      case 9  : $xtype = 3; break;
      default : $xtype = 1;
    }

    $msgs = $this->get_usermsg();
    if (!$msgs)
    {
      $msgs = array();
    }

    // objects are not automatically serialized
    $msgs[] = array($xtype, $msg);

    $this->set_userdata('global_message', $msgs);
  }

  /**
   * get the entire stack of user messages
   *
   * @return    array of user messages
   */
  public function get_usermsg()
  {
    return $this->userdata('global_message');
  }

  /**
   * pop $num user mssages off the stack
   *
   * @param    int
   * @return    void
   */
  public function pop_usermsg($num = 1)
  {
    $msgs = $this->get_usermsg();

    $count = count($msgs);
    $count = ($count > $num) ? $num : $count;
    $count = ($count < $num) ? $count : $num;

    if ($count > 0)
    {
      while ($count > 0)
      {
        array_pop($msgs);
        $count--;
      }

      $this->set_userdata('global_message', $msgs);
    }
  }

  /**
   * clear all user messages
   *
   * @return    void
   */
  public function clear_usermsg()
  {
    $this->unset_userdata('global_message');
  }

  /**
   * Add a validation notification message stored in userdata.  This is
   * a special type of user message that can optionally take a name
   * field ($cor_name), and a value ($cor_val) to correct the contents
   * of that field to.
   *
   * Since this is a type of user message, validation notification
   * messages can be manipulated to by the user message functions.
   *
   * $msg is the optional message to display.  This will be displayed
   * even if $cor_name, etc. are provided.  This is intended to hold an
   * extended description of the possible values that the field can
   * take.
   *
   * If $cor_name is given without $cor_val, an error will be indicated
   * for that name, but not correction will be suggested.
   *
   * $cor_desc will be used to describe the $cor_name field (if it is
   * available), but if the $cor_name field is not given, $cor_desc will
   * not do anything.
   *
   * @param    string
   * @param    string
   * @return    void
   */
  public function set_validationmsg($msg = null, $cor_name = null, $cor_val = null, $cor_desc = null)
  {
    return $this->set_usermsg(5, $msg);
    // todo: should call set_usermsg
    // - implementation to be determined by interaction with includes/main.php
  }

  /**
   * Set a fallr to display to the user
   * Only one fallr is allowed at a time so any previously set fallrs will be removed
   *
   * @param     string icon type for fallr to display
   * @param     string the message to display in the fallr
   * @param     string a js object represeting the buttons for the fallr to display
   * @return    void
   */
  public function set_fallr($icon, $msg, $buttons = null)
  {
    if(empty($buttons))
      $this->set_userdata('fallr_message', array('icon' => $icon, 'message' => $msg));
    else
      $this->set_userdata('fallr_message', array('icon' => $icon, 'message' => $msg, 'buttons' => $buttons));
  }

  /**
   * Gets the fallr to display to the user and clears the value
   *
   * @return    array 'icon' => icon type for fallr to display, 'message' => the message for the fallr to display, 'buttons' => the buttons for the fallr to display
   */
  public function get_fallr()
  {
    $ret = $this->userdata('fallr_message');
    $this->unset_userdata('fallr_message');
    return $ret;
  }

  /**
   * Add event notifications to be pushed to the analytics services
   * Cleared by views/includes/main.php
   *
   * Each subsequent call to this function adds to the stack of events to be pushed
   *
   * @param     string
   * @param     associative array
   * @return    void
   */
  public function add_event($type, $param)
  {

    $events = $this->get_events();
    if (!$events)
    {
      $events = array();
    }

    // objects are not automatically serialized
    $events[] = array($type, $param);

    $this->set_userdata('user_events', $events);
  }

  /**
   * Get the entire stack of events
   *
   * @return    array of events
   */
  public function get_events()
  {
    return $this->userdata('user_events');
  }

  /**
   * Clear all events
   *
   * @return    void
   */
  public function clear_events()
  {
    $this->unset_userdata('user_events');
  }

  /**
  * Called on a redirect. Calls keep on POST data currently in flashdata and saves any new POST data to flashdata
  */
  public function preservePOSTFlashData()
  {
    // Preserve POST data which was sumbitted to this page and hasn't been put into flashdata yet
    $ci = &get_instance();
    $ci->session->set_flashdata('form_flash_data', $ci->input->post());
  }

}
// END Session Class

/* End of file Session.php */
/* Location: ./application/libraries/Session.php */

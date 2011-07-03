<?php
if(!defined('BASEPATH')) exit('No direct script access allowed');

/*
    Native / Database hybrid
    Code Igniter
    Citrusmedia - Matthew Lymer
*/


class HTW_Session extends CI_Session
{
    // --------------------------------------------------------------------

    /**
     * Delete a flashdata variable from the "userdata" array
     *
     * ** THIS IS NOT PART OF THE CODEIGNITER CLASS SPECIFICATION **
     *
     * @access    array
     * @return    void
     */
    function unset_flashdata($newdata = array())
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
     * - 9: special class just for login redirection messages (currently handled as a warning)
     *
     * @access    public
     * @param    int
     * @param    string
     * @return    void
     */
    function set_usermsg($type, $msg)
    {
      switch ($type)
      {
        case 0  : $xtype = 1; break;
        case 2  :
        case 3  :
        case 4  : $xtype = $type; break;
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
     * @access    public
     * @return    array of user messages
     */
    function get_usermsg()
    {
      return $this->userdata('global_message');
    }

    /**
     * pop $num user mssages off the stack
     *
     * @access    public
     * @param    int
     * @return    void
     */
    function pop_usermsg($num = 1)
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
     * @access    public
     * @return    void
     */
    function clear_usermsg()
    {
      $this->unset_userdata('global_message');
    }

}
// END Session Class

/* End of file Session.php */
/* Location: ./system/application/libraries/Session.php */
?>

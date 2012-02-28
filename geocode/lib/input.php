<?php
  /**
   * Basic services for getting http query variables.
   *
   * Query variables will be set as member variables in this class.
   */

  class InputLib
  {
    /**
     * Initialize with the http variables we want.  Return if we got all
     * the variables.  Any http variables that do not exist should have
     * the internal member variable of the same name set to null.
     *
     * $vars could be a comma separated string, or an array of names.
     * If $notEmpty is true, a variable is considered 'found' only if
     * it is not empty.  If $wantChars is true, a variable is considered
     * 'found' only if it contains at least one word character.
     *
     * @param mixed string|array
     * @param bool
     * @return bool
     */
    public function want($vars, $notEmpty = true, $wantChars = true)
    {
      $vars = (is_array($vars)) ? $vars : explode(',', $vars);

      $foundAll = true;
      foreach ($vars as $key)
      {
        $key = trim($key);
        if (array_key_exists($key, $_REQUEST))
        {
          $this->$key = $_REQUEST[$key];
          $foundAll &= ((!$notEmpty) || (!empty($this->$key)));

          if ($wantChars && (preg_match('/^\W+$/', $this->$key)))
          {
            $this->$key = null;
            $foundAll = false;
          }

        }
        else
        {
          $this->$key = null;
          $foundAll = false;
        }

      }

      return $foundAll;
    } // function

  } // class
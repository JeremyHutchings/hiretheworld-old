<?php
  /**
   * Distance Service
   *
   * Calculates the distance between two points (returns result in
   * meters).  Parameters are in decimal degrees.
   *
   * This is a test service for the MathLib class.
   *
   * parameters:
   * - latA, longA: point A
   * - latB, longB: point B
   */

  class DistanceService extends BaseService
  {
    /**
     * Process service request.
     */
    public function service()
    {
      // check input
      if (!$this->input->want('latA, longA, latB, longB'))
      {
        echo "invalid arguments";
        header("HTTP/1.1 404 Not Found");
        return false;
      }

      $vars = array('latA', 'longA', 'latB', 'longB');
      foreach ($vars as $var)
      {
        if (!is_numeric($this->input->$var))
        {
          echo "invalid arguments";
          header("HTTP/1.1 404 Not Found");
          return false;
        }

      }

      // pass coordinates straight through to MathLib; no errors
      // expected
      $this->obj->response = 1;
      $this->obj->distance = MathLib::earthDistanceBetween($this->input->latA, $this->input->longA, $this->input->latB, $this->input->longB);

      return true;
    } // function

  } // class
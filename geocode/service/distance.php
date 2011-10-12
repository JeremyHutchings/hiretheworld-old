<?php
  /**
   * Distance Service
   *
   * Calculates the distance between two points (returns result in
   * meters).  Parameters are in decimal degrees.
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
    public function process()
    {
      $vars = array('latA', 'longA', 'latB', 'longB');

      // check input
      if (!$this->input->want($vars, false))
      {
        $this->setError(404, 'invalid arguments');
        return false;
      }

      foreach ($vars as $var)
      {
        if (!is_numeric($this->input->$var))
        {
          $this->setError(404, 'invalid arguments');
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
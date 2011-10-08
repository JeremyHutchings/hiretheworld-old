<?php
  /**
   * City Service
   *
   * Requires a city.  If a country is supplied, then filter by country
   * as well.
   *
   * parameters:
   * - city: city name
   * - cc: country code (two character)
   */

  class CityService extends LocationService
  {
    /**
     * Process service request.
     */
    public function service()
    {
      // check input
      if (!$this->input->want('city'))
      {
        HeaderLib::invalid_args_404();
        return false;
      }

      // cc should not have non-alpha-numeric characters
      if ($this->input->want('cc'))
      {
        $this->input->cc = preg_replace('/\W/', '', $this->input->cc);
        $this->input->cc = strtolower($this->input->cc);
      }

      // service function
      switch ($this->input->cc)
      {
        default :
          self::maxmind_cities();
      }

      return $this->calculateDistances();
    } // function

    /**
     * generic query function for internal use only
     *
     * $query selects latitude and longitude given a city.  The calling
     * function is responsible for setting the $params array.
     *
     * Automatically apply a 'LIMIT 100' as a precaution in case the
     * resultset is too large.
     *
     * Return false on failure.
     *
     * @param string
     * @param array
     * @return bool
     */
    protected function genericQuery($query, $params)
    {
      $stmt = $this->dbh->prepare("$query LIMIT 100");
      foreach ($params as $key => $param)
      {
        $stmt->bindParam(":$key", $param);
      }

      if (!$stmt->execute())
      {
        return false;
      }

      $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
      if (empty($rows))
      {
        $this->obj->reason = "not found";
        $this->obj->response = -1;
        return false;
      }

      $stmt->closeCursor();

      // main results
      $fields = array('latitude', 'longitude', 'city', 'state', 'country');
      foreach ($rows as $row)
      {
        $this->newData();

        foreach ($fields as $field)
        {
          $value = $row[$field];
          $value = (is_numeric($value)) ? (double)$value : strtolower($value);

          $this->data($field, $value);
        }

      }

      // success
      $this->obj->response = 1;

      return true;
    } // function

    /**
     * maxmind cities
     * @return bool
     */
    protected function maxmind_cities()
    {
      $params = array();
      $params['city'] = $this->input->city;
      $params['accent_city'] = $this->input->city;
      $query = "SELECT c.latitude, c.longitude, c.city, IFNULL(r.short, r.region) AS state, c.country FROM maxmind_cities AS c INNER JOIN fips_maxmind AS r ON c.country=r.cc AND c.region=r.code WHERE (city = :city OR accent_city = :accent_city)";

      if (!is_null($this->input->cc))
      {
        $params['country'] = $this->input->city;
        $query .= " AND country = :country";
      }

      return $this->genericQuery($query, $params);
    } // function

  } // class
<?php
  /**
   * City Service
   *
   * Requires a city.
   * - optionally filter by state (short or long forms)
   * - optionally filter by country
   *
   * parameters:
   * - city: city name
   * - st: state code (short form)
   *   - state: state (long form)
   * - cc: country code (two character)
   */

  class CityService extends BaseLocationService
  {
    public function __construct()
    {
      parent::__construct();
      $this->type = 'C';
    } // function

    /**
     * Process service request (see superclass).
     */
    public function process()
    {
      // check input
      if (!$this->input->want('city'))
      {
        $this->setError(404, 'invalid arguments');
        return false;
      }

      // cc should not have non-alpha-numeric characters
      if ($this->input->want('cc'))
      {
        $this->input->cc = $this->countryToCC($this->input->cc);
        $this->input->cc = preg_replace('/\W/', '', $this->input->cc);
      }

      // want st and/or state
      $this->input->want(array('st', 'state'));

      // remove '--' from st and state
      if (!is_null($this->input->st))
      {
        $this->input->st = trim($this->input->st);
        $this->input->st = (preg_match('/^\W+$/', $this->input->st)) ? null : $this->input->st;
      }

      if (!is_null($this->input->state))
      {
        $this->input->state = trim($this->input->state);
        $this->input->state = (preg_match('/^\W+$/', $this->input->state)) ? null : $this->input->state;
      }

      // service function
      switch ($this->input->cc)
      {
        case 'ca' :
        case 'us' :
          self::maxmind();
          break;
        default :
          self::geonames();
      }

      return true;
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
        $stmt->bindValue(":$key", $param);
      }

      if (!$stmt->execute())
      {
        return false;
      }

      // main results
      $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
      $stmt->closeCursor();
      $fields = array('latitude', 'longitude', 'city', 'state', 'country');
      foreach ($rows as $row)
      {
        if ($row['fc'] != 'P')
        {
          continue;
        }

        $this->newData();
        foreach ($fields as $field)
        {
          $value = $row[$field];
          $value = (is_numeric($value)) ? (double)$value : strtolower($value);

          $this->data($field, $value);
        }

      }

      if (empty($this->obj->data))
      {
        $this->obj->reason = "not found";
        $this->obj->response = -1;
        return false;
      }

      // success
      $this->obj->response = 1;

      return true;
    } // function

    /**
     * geonames.org
     *
     * if $pMode is
     * - 0: query with m.admin1=a.code
     * - 1: query without m.admin1=a.code
     * - 2: return false
     *
     * $pMode is checked in a switch inside the main foreach.
     *
     * @return bool
     */
    protected function geonames($pMode = 0)
    {
      $params = array();

      // mysql query optimizer doesn't really optimize that well: need
      // to use a union of selects for mysql to use indexes on $field
      $query = '';
      foreach (array('g.alternateName', 'm.name', 'm.asciiname') as $key => $field)
      {
        $params["city$key"] = $this->input->city;

        $query .= ($query == '') ? '' : ' UNION ';

        // we should also use "m.admin1=a.code" as a join condition, but
        // length(m.country) is not always equal length(a.cc)
        switch ($pMode)
        {
          case 0 :
            $query .= "SELECT DISTINCT m.latitude, m.longitude, m.name AS city, IFNULL(a.short, a.region) AS state, m.country, m.fclass AS fc FROM (geonames_alt AS g INNER JOIN geonames_main AS m ON g.geonameid=m.id) INNER JOIN geonames_admin1codes2 AS a ON m.country=a.cc AND m.admin1=a.code WHERE m.fclass='P' AND $field = :city$key";
            break;
          case 1 :
            $query .= "SELECT DISTINCT m.latitude, m.longitude, m.name AS city, IFNULL(a.short, a.region) AS state, m.country, m.fclass AS fc FROM (geonames_alt AS g INNER JOIN geonames_main AS m ON g.geonameid=m.id) INNER JOIN geonames_admin1codes2 AS a ON m.country=a.cc WHERE m.fclass='P' AND $field = :city$key";
            break;
          default :
            return false;
        }

        if (!is_null($this->input->st))
        {
          $params["st_s$key"] = $this->input->st;
          $query .= " AND a.short = :st_s$key";
        }
        elseif (!is_null($this->input->state))
        {
          $params["st_l$key"] = $this->input->state;
          $query .= " AND a.region = :st_l$key";
        }

        if (!is_null($this->input->cc))
        {
          $params["country$key"] = $this->input->cc;
          $query .= " AND m.country = :country$key";
        }

      }

      // switch to the next mode if the current query fails
      $status = $this->genericQuery($query, $params);
      if (($status === false) && is_null($this->input->st) && is_null($this->input->state))
      {
        $status = $this->geonames($pMode + 1);
      }

      return $status;
    } // function

    /**
     * maxmind cities
     * @return bool
     */
    protected function maxmind()
    {
      $params = array();
      $params['city'] = $this->input->city;
      $params['accent_city'] = $this->input->city;
      $query = "SELECT c.latitude, c.longitude, c.city, IFNULL(r.short, r.region) AS state, c.country, 'P' AS fc FROM maxmind_cities AS c LEFT JOIN fips_maxmind AS r ON c.country=r.cc AND c.region=r.code WHERE (city = :city OR accent_city = :accent_city)";

      if (!is_null($this->input->cc))
      {
        $params['country'] = $this->input->cc;
        $query .= " AND country = :country";
      }

      return $this->genericQuery($query, $params);
    } // function

    /**
     * nga
     * @return bool
     */
    protected function nga()
    {
      $params = array();
      $params['city'] = $this->input->city;
      $params['accent_city'] = $this->input->city;
      $query = "SELECT c.lat as latitude, c.long as longitude, c.full_name_ro AS city, r.region AS state, c.cc1 AS country, c.fc FROM nga AS c INNER JOIN fips_10_4 AS r ON c.cc1=r.cc AND c.adm1=r.code WHERE (full_name_nd_ro = :city OR full_name_ro = :accent_city)";

      if (!is_null($this->input->cc))
      {
        $params['country'] = $this->input->cc;
        $query .= " AND cc1 = :country";
      }

      return $this->genericQuery($query, $params);
    } // function

  } // class
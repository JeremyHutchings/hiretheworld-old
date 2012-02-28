<?php
  /**
   * Postal Code Service
   *
   * Requires a postal code and country.  Currently, only Canadian and
   * US zip codes are supported.
   *
   * parameters:
   * - pc: postal code (may have spaces, but the spaces will be removed)
   * - cc: country code (two character)
   */

  class PostalcodeService extends BaseLocationService
  {
    public function __construct()
    {
      parent::__construct();
      $this->type = 'Z';
    } // function

    /**
     * Process service request (see superclass).
     */
    public function process()
    {
      // check input
      if (!$this->input->want('pc, cc'))
      {
        $this->setError(404, 'invalid arguments');
        return false;
      }

      // pc and cc should not have non-alpha-numeric characters
      $this->input->pc = preg_replace('/\W/', '', $this->input->pc);

      $this->input->cc = $this->countryToCC($this->input->cc);
      $this->input->cc = preg_replace('/\W/', '', $this->input->cc);

      // service function
      switch ($this->input->cc)
      {
        case 'ca' :
          $this->ca_populardata();
          break;
        case 'us' :
          $this->us_populardata();
          break;
        default :
          $this->geonames();
          break;
      }

      return true;
    } // function

    /**
     * generic query function for internal use only
     *
     * $query selects latitude and longitude given a postal code.  The
     * stored parameter key for the postal code field is ':pc'.
     *
     * Automatically apply a 'LIMIT 1'.
     *
     * Return false on failure.
     *
     * @param string
     * @return bool
     */
    protected function genericQuery($query)
    {
      $stmt = $this->dbh->prepare("$query LIMIT 1");
      $stmt->bindParam(':pc', $this->input->pc);

      // include country code if the query calls for it
      if (preg_match('/:cc\b/', $query))
      {
        $stmt->bindParam(':cc', $this->input->cc);
      }

      if (!$stmt->execute())
      {
        return false;
      }

      $row = $stmt->fetch(PDO::FETCH_ASSOC);
      if ($row === false)
      {
        $this->obj->reason = "not found";
        $this->obj->response = -1;
        return false;
      }

      $stmt->closeCursor();

      // main results
      $fields = array('latitude', 'longitude', 'city', 'state', 'country');
      foreach ($fields as $field)
      {
        $value = $row[$field];
        $value = (is_numeric($value)) ? (double)$value : strtolower($value);

        $this->data($field, $value);
      }

      // success
      $this->obj->response = 1;

      return true;
    } // function

    /**
     * civic space US zip codes
     * @return bool
     */
    protected function us_civicspace()
    {
      return $this->genericQuery("SELECT latitude, longitude, city, state, 'US' AS country FROM civicspace_pc_us WHERE zip = :pc");
    } // function

    /**
     * geonames world wide postal codes
     * - (not accurate for Canada)
     * @return bool
     */
    protected function geonames()
    {
      return $this->genericQuery("SELECT latitude, longitude, name AS city, admin1_code AS state, cc2 AS country FROM geonames_pc WHERE cc2 = :cc AND pc = :pc");
    } // function

    /**
     * populardata CA postal codes
     * @return bool
     */
    protected function ca_populardata()
    {
      return $this->genericQuery("SELECT latitude, longitude, city, province AS state, 'CA' AS country FROM populardata_pc_ca WHERE type = 'D' AND pc = :pc");
    } // function

    /**
     * populardata US zip codes
     * @return bool
     */
    protected function us_populardata()
    {
      return $this->genericQuery("SELECT latitude, longitude, city, state, 'US' AS country FROM populardata_pc_us WHERE zip = :pc");
    } // function

    /**
     * sourceforge US zip codes
     * @return bool
     */
    protected function us_sourceforge()
    {
      return $this->genericQuery("SELECT latitude, longitude, city, state, 'US' AS country FROM sourceforge_pc_us WHERE zip = :pc");
    } // function

  } // class
<?php
  /**
   * Base Location Service (abstract)
   *
   * Provides additional services for location-type services.
   *
   * parameters:
   * - lat: latitude to compare
   * - lon: longitude to compare
   */

  abstract class BaseLocationService extends BaseService
  {
    /**
     * Service function of a location service sorts raw data in
     * $this->obj by calculated distance (if possible).
     *
     * See superclass.
     */
    public function service()
    {
      if (!$this->process())
      {
        return false;
      }

      return $this->calculateDistances();
    } // function

    /**
     * map country name string to two letter country code
     *
     * Return $country if no match in database.  Only run query if
     * length($country) > 2.
     *
     * Returned country code is in lower case.
     *
     * @param string
     * @return string
     */
    public function countryToCC($country)
    {
      $country = strtolower($country);
      if (strlen($country) <= 2)
      {
        return $country;
      }

      $query = "SELECT DISTINCT c.iso_alpha2 AS cc FROM geonames_alt AS a INNER JOIN geonames_country AS c ON a.geonameid = c.geonameid WHERE a.alternateName = :country";
      $stmt = $this->dbh->prepare("$query LIMIT 1");
      $stmt->bindParam(':country', $country);
      if (!$stmt->execute())
      {
        return $country;
      }

      $row = $stmt->fetch(PDO::FETCH_ASSOC);
      if ($row === false)
      {
        return $country;
      }

      $stmt->closeCursor();

      // main results
      return strtolower($row['cc']);
    } // function

    /**
     * Calculate distances in the $obj->data array and re-order the
     * array by distance.
     *
     * If obj->response === 0 output the 503 header and return false.
     * Else if the data array exists and a user lat/lon pair is given,
     * calculate the distances and return true.
     *
     * return true if calculate was successful.
     *
     * @return bool
     */
    protected function calculateDistances()
    {
      if ($this->obj->response === 0)
      {
        $this->setError(503, 'db error');
        return false;
      }
      elseif (($this->obj->response > 0) && property_exists($this->obj, 'data') && $this->input->want('lat, lon'))
      {
        // also calculate the distance between the supplied lat/lon, and
        // the returning lat/lon
        foreach ($this->obj->data as $key => $obj)
        {
          if (property_exists($obj, 'latitude') && property_exists($obj, 'longitude'))
          {
            $obj->distance = round(MathLib::earthDistanceBetween($obj->latitude, $obj->longitude, $this->input->lat, $this->input->lon));
          }

        }

        // sort $this->obj->data by distance
        usort($this->obj->data, 'self::cmpDistance');
      }

      return true;
    } // function

    /**
     * Compare two distances where the distances are properties of
     * objects $a, and $b.  A distance of -1 is always greater than any
     * other distance, except that it is equal to another distance of
     * -1.  A valid distance is less than no distance.
     *
     * Same semantics of the 'cmp' function otherwise.
     *
     * @param object
     * @param object
     * return int
     */
    private static function cmpDistance($a, $b)
    {
      if (property_exists($a, 'distance') && property_exists($b, 'distance'))
      {
        if ($a->distance == $b->distance)
        {
          return 0;
        }
        elseif ($a->distance < 0)
        {
          return 1;
        }
        elseif ($b->distance < 0)
        {
          return -1;
        }

        return ($a->distance < $b->distance) ? -1 : 1;
      }
      elseif (property_exists($a, 'distance'))
      {
        return 1;
      }
      elseif (property_exists($b, 'distance'))
      {
        return -1;
      }

      return 0;
    } // function

  } // class

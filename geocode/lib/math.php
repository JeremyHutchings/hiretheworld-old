<?php
  /**
   * misc. math functions
   */

  class MathLib
  {
    // average and root-mean-square circumferance of the earth in meters
    protected static $earth_radius_avg = 6371010;
    protected static $earth_radius_rms = 6372800;

    /**
     * square a number
     *
     * @param float
     * @return float
     */
    public static function square($n)
    {
      return $n * $n;
    } // function

    /**
     * calculate the distance between two points on a sphere in radians
     * - using the spherical law of cosines
     *
     * Parameters are coordinates in radians (phi, lamda).
     *
     * See: http://en.wikipedia.org/wiki/Great-circle_distance
     *
     * @param float
     * @param float
     * @param float
     * @param float
     * @return float
     */
    public static function sphericalRads_cosine($phi_A, $lambda_A, $phi_B, $lambda_B)
    {
      $del_rad =
        (sin($phi_A) * sin($phi_B)) +
        (cos($phi_A) * cos($phi_B) * cos($lambda_A - $lambda_B));
      $del_rad = acos($del_rad);

      return $del_rad;
    } // function

    /**
     * calculate the distance between two points on a sphere in radians
     * - using the haversine formula
     *
     * Parameters are coordinates in radians (phi, lamda).
     *
     * See: http://en.wikipedia.org/wiki/Haversine_formula
     *
     * @param float
     * @param float
     * @param float
     * @param float
     * @return float
     */
    public static function sphericalRads_haversine($phi_A, $lambda_A, $phi_B, $lambda_B)
    {
      $del_phi = $phi_B - $phi_A;
      $del_lambda = $lambda_B - $lambda_A;

      $del_rad = self::square(sin($del_phi / 2)) + (cos($phi_A) * cos($phi_B) * self::square(sin($del_lambda / 2)));
      $del_rad = atan2(sqrt($del_rad), sqrt(1 - $del_rad)) * 2;

      return $del_rad;
    } // function

    /**
     * calculates the distance between two points on a circle with a
     * given $radius
     *
     * Parameters are coordinates in decimal degrees (phi, lamda).
     *
     * @param float
     * @param float
     * @param float
     * @param float
     * @param float
     * @return float
     */
    public static function sphericalDistance($lat_A, $long_A, $lat_B, $long_B, $radius = 1.0)
    {
      $phi_A = deg2rad($lat_A);
      $phi_B = deg2rad($lat_B);
      $lambda_A = deg2rad($long_A);
      $lambda_B = deg2rad($long_B);

      $del_rad = self::sphericalRads_haversine($phi_A, $lambda_A, $phi_B, $lambda_B);

      return $del_rad * $radius;
    } // function

    /**
     * calculates the distance between two points on earth (great circle
     * distance)
     *
     * Parameters are latitude and longitude in decimal degrees.  Return
     * -1 if parameters are invalid.
     *
     * @param float
     * @param float
     * @param float
     * @param float
     * @return float
     */
    public static function earthDistanceBetween($lat_A, $long_A, $lat_B, $long_B)
    {
      $vars = explode(',', 'lat_A,long_A,lat_B,long_B');
      foreach ($vars as $var)
      {
        if (!is_numeric(${$var}))
        {
          return -1;
        }

      }

      // use rms earth radius for distance approximation
      return self::sphericalDistance($lat_A, $long_A, $lat_B, $long_B, self::$earth_radius_rms);
    }

  } // class

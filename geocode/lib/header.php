<?php
  /**
   * outputs http headers
   */

  class HeaderLib
  {
    /**
     * generic 403
     */
    public static function generic_403($str)
    {
      echo $str;
      header('HTTP/1.1 403 Forbidden');
    } // function

    /**
     * generic 404
     */
    public static function generic_404($str)
    {
      echo $str;
      header('HTTP/1.1 404 Not Found');
    } // function

    /**
     * generic 503
     */
    public static function generic_503($str)
    {
      echo $str;
      header('HTTP/1.1 503 Service Unavailable');
    } // function

    /**
     * invalid arguments 404
     */
    public static function invalid_args_404()
    {
      self::generic_404('invalid arguments');
    } // function

    /**
     * invalid arguments 404
     */
    public static function db_error_503()
    {
      self::generic_503('db error');
    } // function

  } // class
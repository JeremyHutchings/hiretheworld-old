<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * MY_Validation Class
 *
 * Extends Validation library
 *
 * Adds one validation rule, "unique" and accepts a
 * parameter, the name of the table and column that
 * you are checking, specified in the forum table.column
 */
class htw_debug
{
  protected $_debugging;

  public function __construct()
  {
    $this->_debugging = (ENVIRONMENT == 'local');
  }

  public function dump($v, $t='')
  {
    if( $this->_debugging )
    {
      echo $t . '<pre>';
      if(is_bool($v))
      {
        if($v)
          echo 'true';
        else
          echo 'false';
      }
      else
      {
        print_r($v);
      }
      echo '</pre>';
    }
  }

  public function profile()
  {
    if( $this->_debugging )
    {
      $ci = &get_instance();
      $ci->output->enable_profiler(TRUE);
    }
  }

  public function last_query()
  {
    if( $this->_debugging )
    {
      $ci = &get_instance();
      $this->dump($ci->last_query());
    }
  }

  public function off()
  {
    $this->_debugging = false;
  }

  public function error($v, $t = '')
  {
    if( $this->_debugging )
    {
      ob_start();
      $this->dump($v,$t);
      $err = ob_get_contents();
      ob_end_clean();

      $err = str_replace('\n', "\r\n", $err);

      error_log($err);
    }
  }
}
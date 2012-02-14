<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Wrapper class for the functions' composite return values.
 */
class response
{
  protected $success = false;
  protected $content = array();

  public function __construct($values = array())
  {
    $this->populate($values);
  }

  public function populate($values)
  {
    if( !is_array($values) ) return;

    if( isset($values['success']) ) 
      $this->success = $values['success'];

    foreach( $valuse as $key => $value )
    {
      if( $key == 'success' ) continue;
      $this->content[$key] = $value;
    }
  }

  public function clear()
  {
    $this->content = array();
    $this->success = false;
  }

  public function __get($key)
  {
    if( isset($this->content[$key]) )
      return $this->content[$key];
    else
      return null;
  }

  public function __set($key, $value)
  {
    $this->content[$key] = $value;
  }

  public function __isset($key)
  {
    return isset($this->content[$key]);
  }

  public function __unset($key)
  {
    if( $key == 'success' )
      $this->success = false;
    elseif( isset($this->content[$key]) )
      unset($this->content[$key]);
  }
}

?>

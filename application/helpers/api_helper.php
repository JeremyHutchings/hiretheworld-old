<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Wrapper class for the functions' composite return values.
 */
class response
{
  protected $content = array();

  public function __construct($values = array())
  {
    $this->content['success'] = false;
    $this->populate($values);
  }

  public function populate($values)
  {
    if( !is_array($values) ) return;
    foreach( $values as $key => $value )
      $this->content[$key] = $value;
  }

  public function clear()
  {
    $this->content = array();
    $this->content['success'] = false;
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
      $this->content['success'] = false;
    elseif( isset($this->content[$key]) )
      unset($this->content[$key]);
  }

  public function toJSON()
  {
    return json_encode($this->content);
  }
}

?>

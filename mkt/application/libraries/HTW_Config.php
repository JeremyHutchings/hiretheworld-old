<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 *
 * Extends Config library
 *
 */
class HTW_Config extends CI_Config {

	function HTW_Config( )
	{
	    parent::CI_Config();
	}

  function site_url($uri = '',$has_anchor = false)
	{
		if (is_array($uri))
		{
			$uri = implode('/', $uri);
		}

		if ($uri == '')
		{
			return $this->slash_item('base_url').$this->item('index_page');
		}
		else
		{
      $return_url =$this->slash_item('base_url').$this->slash_item('index_page').trim($uri, '/');
      $suffix = '';
      if( !is_file(trim($uri,'/')) )
			  $suffix = ($this->item('url_suffix') == FALSE or $has_anchor == TRUE) ? '' : $this->item('url_suffix');
			return $return_url.$suffix; 
		}
	}
}
?>

<?php

class HTW_Upload extends CI_Upload {
  /**
	 * Set Allowed File Types
   * if *, allow all
	 *
	 * @access	public
	 * @param	string
	 * @return	void
	 */	
	function set_allowed_types($types)
	{
    if( $types != '*' )
		  $this->allowed_types = explode('|', $types);
    else
      $this->allowed_types = array('*');
	}
  /**
	 * Verify that the filetype is allowed
   * if * allow all filetypes
	 *
	 * @access	public
	 * @return	bool
	 */	
	function is_allowed_filetype()
	{
		if ( count($this->allowed_types) == 0 OR ! is_array($this->allowed_types) )
		{
			$this->set_error('upload_no_file_types');
			return FALSE;
		}
    elseif($this->allowed_types[0] == '*')
      return TRUE;

		$image_types = array('gif', 'jpg', 'jpeg', 'png', 'jpe');

		foreach ($this->allowed_types as $val)
		{
			$mime = $this->mimes_types(strtolower($val));

			// Images get some additional checks
			if (in_array($val, $image_types))
			{
				if (getimagesize($this->file_temp) === FALSE)
				{
					return FALSE;
				}
			}

			if (is_array($mime))
			{
				if (in_array($this->file_type, $mime, TRUE))
				{
					return TRUE;
				}
			}
			else
			{
				if ($mime == $this->file_type)
				{
					return TRUE;
				}	
			}		
		}
		
		return FALSE;
	} 
}

<?php

class linkedin
{

  function linkedin()
  {
    
  }

	public function shares($url)
	{
    $linkedin_req = 'http://www.linkedin.com/cws/share-count?url='.$url;
    $linkedin_jsonp = file_get_contents($linkedin_req);
    $linkedin_jsonp = preg_replace('/.+?({.+}).+/','$1',$linkedin_jsonp);
    $linkedin_jsonp = strstr($linkedin_jsonp, '{');
    $linkedin_shares = json_decode($linkedin_jsonp)->count;
		return $linkedin_shares;
	}	
}

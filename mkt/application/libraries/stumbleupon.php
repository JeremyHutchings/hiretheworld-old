<?php

class stumbleupon
{
	function stumbleupon()
	{
	
	}
	
	public function stumbles($url)
	{
    $stumbles = 0;
		$stumbles_req = 'http://www.stumbleupon.com/services/1.01/badge.getinfo?url='.$url;
		$stumbles_json = file_get_contents($stumbles_req);
		$result = json_decode($stumbles_json);
    if( isset( $result->result ) and isset( $result->result->views ) )
      $stumbles += json_decode($stumbles_json)->result->views;
		return $stumbles;
	}	
}

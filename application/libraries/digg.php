<?php

class digg
{
	function digg()
	{
	
	}
	public function diggs($url)
	{
    $diggs = 0;
		$diggs_req = 'http://services.digg.com/2.0/search.search?domain='.$url;
		$diggs_json = file_get_contents($diggs_req);
    $stories = json_decode($diggs_json);
    if( isset($stories->stories) )
    {
      foreach($stories->stories as $story):
        if( $story->link == urldecode( $url ) )
        {
          $diggs += $story->diggs;
        }
      endforeach;
    }
		return $diggs;
	}
}

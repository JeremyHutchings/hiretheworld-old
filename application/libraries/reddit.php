<?php

class reddit
{
	function reddit()
	{
	
	}
	
	public function reddits($url)
	{
    $reddits = 0;
		$reddit_req = 'http://www.reddit.com/api/info.json?url='.$url;
		$reddit_json = file_get_contents($reddit_req);
    $data = json_decode($reddit_json);
    if( isset($data->data) and isset($data->data->children) )
    {
      foreach(json_decode($reddit_json)->data->children as $child):
        $reddits += $child->data->score;
      endforeach;
    }
		return $reddits;
	}
}

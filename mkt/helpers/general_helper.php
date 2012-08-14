<?php /*
* General helper for marketing pages
*/

/**
* mkt site_url function, to avoid loading CodeIgniter in marketing
*
* $params input (string) : url to be made absolute
*/
function site_url($input){

  while(substr($input, 0, 1) == '/')
  {
    $input = substr($input, 1);
  }
  
  return HTW.$input;
}
?>

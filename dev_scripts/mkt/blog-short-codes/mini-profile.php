<?php
// [mini-profile user_name="duncanlock"]

extract(shortcode_atts(array('user_name' => 'default'), $atts));
extract(shortcode_atts(array('width' => '50%'), $atts));
extract(shortcode_atts(array('height' => '250px'), $atts));

echo '<iframe width="'.$width.'" height="'.$height.'" scrolling="no" src="https://www.hiretheworld.com/api/get_mini_profile/'.$user_name.'/true/true/false/"></iframe>';

?>
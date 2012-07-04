<div class="span-16" id = "overview">
<?
  echo form_hidden('numberOfSections', $numberOfSections);
  foreach($sections as $order)
  {
    if($section_name = array_search($order['profile_section_id'],htw_user::$_PROFILE_SECTIONS))
    $this->load->view_escaped('profile/'.$section_name.'-section', array("order" => $order, "section_name" => $section_name));
  }
?>
</div>
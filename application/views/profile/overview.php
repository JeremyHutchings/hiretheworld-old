<div class="span-15" id = "overview">
<?
  echo form_hidden('numberOfSections', $numberOfSections);
  foreach($sections as $order)
  {
    $this->load->view('profile/'.array_search($order['profile_section_id'],htw_user::$_PROFILE_SECTIONS).'-section', $order);
  }
?>  
</div>
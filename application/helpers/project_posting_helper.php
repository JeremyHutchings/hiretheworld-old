<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
   * Returns the html for a project posting for this job
   * Todo: load view instead of outputting html
   *
   * @return  html string
   */
  function getPosting($project, $showStatus = true)
  {
  	$subcategory = $this->subcategory();
    $category = $subcategory->category();
  }
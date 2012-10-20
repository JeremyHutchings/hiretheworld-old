<?
  if( !empty($project) && !empty($project->id) )
    $link_project_id = '/'.$project->id;
  else
    $link_project_id = '';
?>
<div class="row selection-boxes">
  <!-- Logo Design -->
  <a href="<?=site_url('start-a-design-contest/logo'.$link_project_id) ?>" id="select-logo-design-link" class="span2">
    <div class="selection-box logo-icon">
      <div class="row">
        <div class="span2 example-icon">
          <p>Logo Design Contest</p>
        </div>
      </div>
      <div class="row">
        <div class="span2 bottom">
          <p class="small">from</p>
          <p>$265</p>
        </div>
      </div>
    </div>
  </a>

  <!-- Website Design -->
  <a href="<?=site_url('start-a-design-contest/website'.$link_project_id) ?>" id="select-website-design-link" class="span2">
    <div class="selection-box website-icon">
      <div class="row">
        <div class="span2 example-icon">
          <p>Website Design Contest</p>
        </div>
      </div>
      <div class="row">
        <div class="span2 bottom">
          <p class="small">from</p>
          <p>$465</p>
        </div>
      </div>
    </div>
  </a>

  <!-- Brochure Design -->
  <a href="<?=site_url('start-a-design-contest/brochure'.$link_project_id) ?>" id="select-print-design-link" class="span2">
    <div class="selection-box print-icon">
      <div class="row">
        <div class="span2 example-icon">
          <p>Brochure Design Contest</p>
        </div>
      </div>
      <div class="row">
        <div class="span2 bottom">
          <p class="small">from</p>
          <p>$365</p>
        </div>
      </div>
    </div>
  </a>

  <!-- Business Card Design -->
  <a href="<?=site_url('start-a-design-contest/business-card'.$link_project_id) ?>" id="select-business-card-design-link" class="span2">
    <div class="selection-box business-card-icon">
      <div class="row">
        <div class="span2 example-icon">
          <p>Business Card Design Contest</p>
        </div>
      </div>
      <div class="row">
        <div class="span2 bottom">
          <p class="small">from</p>
          <p>$265</p>
        </div>
      </div>
    </div>
  </a>

  <!-- Packaging Design -->
  <a href="<?=site_url('start-a-design-contest/packaging'.$link_project_id) ?>" id="select-packaging-design-link" class="span2">
    <div class="selection-box packaging-icon">
      <div class="row">
        <div class="span2 example-icon">
          <p>Packaging Design Contest</p>
        </div>
      </div>
      <div class="row">
        <div class="span2 bottom">
          <p class="small">from</p>
          <p>$465</p>
        </div>
      </div>
    </div>
  </a>

</div>
<hr class="hr-or" />
<div class="row">
  <div class="hr-or">OR</div>
</div>
<div class="row selection-boxes">
  <a href="<?=site_url('start-a-design-contest/book-cover'.$link_project_id) ?>" id="select-book-cover-design-link" class="span">
    <div class="selection-box small book-cover-icon text-left">Book Cover<br /><small>from $265</small></div>
  </a>
  <hr class="visible-phone" />
  <a href="<?=site_url('start-a-design-contest/twitter'.$link_project_id) ?>" id="select-twitter-design-link" class="span">
    <div class="selection-box small twitter-icon text-left">Twitter<br /><small>from $265</small></div>
  </a>
  <hr class="visible-phone" />
  <a href="<?=site_url('start-a-design-contest/button-icon'.$link_project_id) ?>" id="select-button-design-link" class="span">
    <div class="selection-box small buttons-icon-icon text-left">Buttons &amp; Icons<br /><small>from $265</small></div>
  </a>
  <hr class="visible-phone" />
  <a href="<?=site_url('start-a-design-contest/banner'.$link_project_id) ?>" id="select-banner-design-link" class="span">
    <div class="selection-box small banners-icon text-left">Banners<br /><small>from $265</small></div>
  </a>
  <hr class="visible-phone" />
  <a href="<?=site_url('start-a-design-contest/clothing'.$link_project_id) ?>" id="select-clothing-design-link" class="span">
    <div class="selection-box small clothing-icon text-left">Clothing<br /><small>from $265</small></div>
  </a>
  <hr class="visible-phone" />
  <a href="<?=site_url('start-a-design-contest/custom'.$link_project_id) ?>" id="select-custom-design-link" class="span">
    <div class="selection-box small custom-icon text-left">Custom<br /><small>from $265</small></div>
  </a>
</div>
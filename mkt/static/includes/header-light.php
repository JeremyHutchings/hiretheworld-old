<?php
  include('mkt/blog/wp-content/plugins/htw_integration/htw_integration.php');
  if(isset($user_data) && $user_data->logged_in)
  {
    htw_get_header();
    return;
  }
?>

<input type="hidden" id="base_url" value="<?=HTW?>" />

<div class="navbar">
  <div class="container">
    <div class="nav">
      <? if(!empty($external_domain)): ?>
        <div class="external-domain">
          <p><?=$external_domain ?>
           <b> Powered By</b>
         </p>
        </div>
      <? endif ?>
      <div class="logo span-4">
        <a href="<?= site_url('') ?>" title="HiretheWorld Homepage" class="dashboard-link"><? if( empty( $og_img ) ): ?><img itemprop="image" class="logo" src="<?= site_url('application/images/logo-header.png') ?>" alt="Hire the World" /><? else : ?><img class="logo" src="<?= site_url('application/images/logo-header.png') ?>" alt="Hire the World" /><? endif ?></a>
        <? if( empty($og_title) ) : ?>
        <meta itemprop="name" content="HiretheWorld" />
        <? else : ?>
        <meta itemprop="name" content="<?= $og_title ?>" />
        <? endif ?>
        <meta itemprop="url" content="<?= HTW ?>" />
        <? if( empty( $og_description ) ):?>
        <meta itemprop="description" content="<?= $page_description ?>" />
        <? else: ?>
        <meta content="<?= $page_description ?>" />
        <? endif ?>
      </div>
    </div>
  </div>
</div>
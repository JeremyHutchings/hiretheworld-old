<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<? $site_url = 'http://'.$_SERVER['HTTP_HOST'].'/designtourney/'; ?>

<html xmlns="http://www.w3.org/1999/xhtml" <?php language_attributes(); ?>>



<head profile="http://gmpg.org/xfn/11">

<meta http-equiv="Content-Type" content="<?php bloginfo('html_type'); ?>; charset=<?php bloginfo('charset'); ?>" />



<title><?php bloginfo('name'); ?> <?php if ( is_single() ) { ?> &raquo; Blog Archive <?php } ?> <?php wp_title(); ?> | DesignTourney</title>



<meta name="generator" content="WordPress <?php bloginfo('version'); ?>" /> <!-- leave this for stats -->

<link rel="stylesheet" href="<?php bloginfo('stylesheet_url'); ?>" type="text/css" media="screen" />

<link rel="alternate" type="application/rss+xml" title="<?php bloginfo('name'); ?> RSS Feed" href="<?php bloginfo('rss2_url'); ?>" />

<link rel="pingback" href="<?php bloginfo('pingback_url'); ?>" />

<link rel="image_src" href="<?= $site_url.'system/application/images/share-thumb.jpg' ?>" />

<link rel="shortcut icon" href="<?= $site_url.'system/application/images/favicon.ico" type="image/x-icon' ?>" />

<!--[if IE ]>

<link rel="stylesheet" href="<?=bloginfo('template_url')?>/style-ie.css" type="text/css" media="screen" />

<![endif]-->

<!--[if IE 6]>

<link rel="stylesheet" href="<?=bloginfo('template_url')?>/style-ie6.css" type="text/css" media="screen" />

<style type="text/css">

#header_rss img, .post-top h4, #footer{

	behavior:expression((this.runtimeStyle.behavior="none")&&(this.pngSet?this.pngSet=true:(this.nodeName == "IMG" && this.src.toLowerCase().indexOf('.png')>-1?(this.runtimeStyle.backgroundImage = "none",

	this.runtimeStyle.filter = "progid:DXImageTransform.Microsoft.AlphaImageLoader(src='" + this.src + "', sizingMethod='image')",

	this.src = "<?=bloginfo('template_url')?>/images/transparent.gif"):(this.origBg = this.origBg? this.origBg :this.currentStyle.backgroundImage.toString().replace('url("','').replace('")',''),

	this.runtimeStyle.filter = "progid:DXImageTransform.Microsoft.AlphaImageLoader(src='" + this.origBg + "', sizingMethod='crop')",

	this.runtimeStyle.backgroundImage = "none")),this.pngSet=true)

	);

}

</style>

<![endif]-->



<?php if(is_single()) : ?>

<script type="application/javascript" src="<?=bloginfo('template_url')?>/js/comment-reply.js"></script>

<?php endif; ?>



<?php wp_head(); ?>

</head>



<body>

<div id="page">
  <div id="header" class="span-24 last">
    <ul class="logo"><li><img src="<?= $site_url.'system/application/images/logo2.png' ?>" alt="HiretheWorld Logo" /></li></ul>
	  <ul class="top_menu">
  	  <li><img src="<?= $site_url.'system/application/images/phone.png' ?>" alt="Phone Number" />1-888-66-CROWD</li> 
    </ul>
  </div>
	<div id="subheader2" class="span-24 last">
		<ul class="top_menu3">
			<li><a href="<?= $site_url ?>">Home</a></li>
			<li><a href="<?= $site_url.'projects/' ?>">Projects</a></li>
			<li class="current"><a href="<?= $site_url.'blog/' ?>">Blog</a></li>
			<li><a href="<?= $site_url.'forum/' ?>" >Forum</a></li>
			<li><a href="<?= $site_url.'help/' ?>">Help</a></li>
			<li><a href="<?= $site_url.'how-it-works/' ?>">How it Works</a></li>
			<li class="btn2"><a href="<?= $site_url.'users/register/' ?>" class="bttn2"><span class="user">&nbsp;</span></a></li>
			<li class="btn"><a href="<?= $site_url.'projects/new/' ?>" class="bttn1"><span class="user">&nbsp;</span></a></li>
      <li class="btn-rss"><a href="<?php bloginfo('rss2_url'); ?>" title="Subscribe to our blog" class="bttn-rss">&nbsp;</a>
		</ul>
  </div>
<div id="body">
<div id="body_top">
	<div id="body_left">
    	<div id="body_left_content">

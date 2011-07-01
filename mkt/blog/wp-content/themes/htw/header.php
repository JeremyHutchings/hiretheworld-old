<?php
/**
 * The Header for our theme.
 *
 * Displays all of the <head> section and everything up till <div id="main">
 *
 * @package WordPress
 * @subpackage Twenty_Ten
 * @since Twenty Ten 1.0
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>" />
<title><?php
  /*
   * Print the <title> tag based on what is being viewed.
   */
  global $page, $paged;

  wp_title( '|', true, 'right' );

  // Add the blog name.
  bloginfo( 'name' );

  // Add the blog description for the home/front page.
  $site_description = get_bloginfo( 'description', 'display' );
  if ( $site_description && ( is_home() || is_front_page() ) )
    echo " | $site_description";

  // Add a page number if necessary:
  if ( $paged >= 2 || $page >= 2 )
    echo ' | ' . sprintf( __( 'Page %s', 'twentyten' ), max( $paged, $page ) );

  ?></title>
<link rel="profile" href="//gmpg.org/xfn/11" />
<link rel="stylesheet" type="text/css" media="all" href="<?=bloginfo( 'stylesheet_url' ); ?>" />
<link rel="stylesheet" type="text/css" media="all" href="<?=bloginfo( 'stylesheet_directory' ) . '/newsletter.css' ?>" />

<? htw_get_css();?>
<link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>" />
<?php
  /* We add some JavaScript to pages with the comment form
   * to support sites with threaded comments (when in use).
   */
  if ( is_singular() && get_option( 'thread_comments' ) )
    wp_enqueue_script( 'comment-reply' );

	# wp_enqueue_script( 'jquery' );
  /* Always have wp_head() just before the closing </head>
   * tag of your theme, or you will break many plugins, which
   * generally use this hook to add elements to <head> such
   * as styles, scripts, and meta tags.
   */
  wp_head();
?>
</head>

<body <?php body_class(); ?>>
<? htw_get_header();?>
  <div id="blog_header">
    <div id="branding" role="banner">
        <?php $heading_tag = ( is_home() || is_front_page() ) ? 'h1' : 'div'; ?>
        <div class="hidden">
        <<?php echo $heading_tag; ?> id="site-title">
          <span>
            <a href="<?php echo home_url( '/' ); ?>" title="<?php echo esc_attr( get_bloginfo( 'name', 'display' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
          </span>
        </<?php echo $heading_tag; ?>>
        <div id="site-description"><?php bloginfo( 'description' ); ?></div>
        </div>
        <div class="banner">
        <?php
          // Check if this is a post or page, if it has a thumbnail, and if it's a big one
          if ( is_singular() && current_theme_supports( 'post-thumbnails' ) &&
              has_post_thumbnail( $post->ID ) &&
              ( /* $src, $width, $height */ $image = wp_get_attachment_image_src( get_post_thumbnail_id( $post->ID ), 'post-thumbnail' ) ) &&
              $image[1] >= HEADER_IMAGE_WIDTH )
          {
            // Houston, we have a new header image!
            echo get_the_post_thumbnail( $post->ID );
          }
          elseif ( get_header_image() )
          {
            $pageURI = $_SERVER["REQUEST_URI"];
            $press = "press-release";
            $news = "in-the-news";

            $current = "htw";
            if(!strpos($pageURI,$press))
            {
              if(!strpos($pageURI,$news))
              {
                switch($_SERVER["REQUEST_URI"])
                {
                  case "/blog/about-us/":
                    $header = '<h1 class="bheader">About Us</h1>';
                    $current = "about";
                  break;
                  case "/blog/media-center/":
                    $header = '<h1 class="bheader">Media Center</h1>';
                    $current = "media";
                  break;
                  case "/blog/careers/":
                    $header = '<h1 class="bheader">Careers</h1>';
                    $current = "careers";
                  break;
                  default:
                    $header = '<a href="/blog"><img src="//www.hiretheworld.com/blog/wp-content/uploads/2011/06/htw-blog-logo.png" width="318" height="36" alt="" /></a>';
                    $current = "htw";
                }
              }
              else
              {
                $header = '<h1 class="bheader">In the News</h1>';
                $current = "news";
              }
            }
            else
            {
              $header = '<h1 class="bheader">Press Release</h1>';
              $current = "press";
            }

            $list_items =
              '<li ' . (($current == 'htw') ? 'class="current"' : '') . '><a href= "/blog">Blog</a></li>' .
              //'<li ' . (($current == 'news') ? 'class="current"' : '') . '><a href= "/blog/category/in-the-news">In the News</a></li>' .
              '<li ' . (($current == 'press') ? 'class="current"' : '') . '><a href= "/blog/category/press-release">Press Release</a></li>' .
              //'<li ' . (($current == 'media') ? 'class="current"' : '') . '><a href= "/blog/media-center">Media Center</a></li>' .
              '<li ' . (($current == 'careers') ? 'class="current"' : '') . '><a href= "/blog/careers">Careers</a></li>' .
              '<li ' . (($current == 'about') ? 'class="current"' : '') . '><a href= "/blog/about-us">About Us</a></li>';

            #echo $header
          }
        ?>
        </div><!-- #banner -->
      </div><!-- #branding -->
  </div><!-- #blog_header -->
  <div id="access" role="navigation">
    <?php /*  Allow screen readers / text browsers to skip the navigation menu and get right to the good stuff */ ?>
    <div class="skip-link screen-reader-text"><a href="#content" title="<?php esc_attr_e( 'Skip to content', 'twentyten' ); ?>"><?php _e( 'Skip to content', 'twentyten' ); ?></a></div>
    <?php /* Our navigation menu.  If one isn't filled out, wp_nav_menu falls back to wp_page_menu.  The menu assiged to the primary position is the one used.  If none is assigned, the menu with the lowest ID is used.  */ ?>
    <div class="menu">
      <ul>
           <?=$list_items?>
      </ul>
    </div>
    <?php #wp_nav_menu( array( 'container_class' => 'menu-header', 'theme_location' => 'primary' ) ); ?>
  </div><!-- #access -->

<div id="wrapper" class="hfeed">
  <div id="main">

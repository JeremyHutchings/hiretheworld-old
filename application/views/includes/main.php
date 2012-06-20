<?
  // send cache control headers to invalidate caches on all dynamic pages
  header('Cache-Control: no-cache, must-revalidate, max-age=0', true);
  header('Pragma: no-cache', true);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<? if (isset($jsData)) $this->jsData = $jsData; else $this->jsData = array(); ?>
<html xmlns="http://www.w3.org/1999/xhtml"
      xmlns:og="http://ogp.me/ns#"
      xml:lang="en" lang="en">
  <head>
    <? include('analytics/head_top.php');?>

    <? include('css.php');?>
    <? if( $page_description == '') $page_description = $page_title.'.'; ?>

    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta http-equiv="Content-Language" content="en" />
    <title><?= $page_title ?> | HiretheWorld</title>
    <meta name="description" content="<?= $page_description ?>" />

    <meta name="author" content="Hire The World Enterprizes Inc." />
    <meta name="copyright" content="&copy; HiretheWorld 2009 - 2012" />

    <meta http-equiv="imagetoolbar" content="no" />
    <? if( !empty( $og_img ) and !is_array($og_img) ): ?>
    <meta property="og:image" content="<?= $og_img ?>" />
    <? elseif( !empty( $og_img) and is_array($og_img) ): ?>
    <? foreach( $og_img as $img ): ?>
    <meta property="og:image" content="<?= $img ?>" />
    <? endforeach ?>
    <? endif ?>
    <meta property="og:title" content="<?= !empty($og_title)? $og_title : $page_title ?>" />
    <? if( !empty( $og_type ) ): ?>
    <meta property="og:type" content="<?= $og_type ?>" />
    <? else: ?>
    <meta property="og:type" content="website" />
    <? endif ?>
    <meta property="og:url" content="<?= current_url() ?>" />
    <meta property="og:site_name" content="HiretheWorld" />
    <meta property="og:description" content="<?= !empty($og_description)? $og_description : $page_description ?>" />
    <? $fb_config = config_item('facebook'); ?>
    <meta property="fb:app_id" content="<?= $fb_config['appId'] ?>" />
    <meta property="fb:admins" content="<?= $fb_config['adminId'] ?>" />
    <? if ( !empty( $canonical ) ) : ?>
      <link rel="canonical" href="<?= canonicalize_url($canonical) ?>" />
    <? endif ?>
    <? if ( !empty( $rel_prev ) ) : ?>
      <link rel="prev" href="<?= $rel_prev ?>" />
    <? endif ?>
    <? if ( !empty( $rel_next ) ) : ?>
      <link rel="next" href="<?= $rel_next ?>" />
    <? endif ?>
    <? if ( !empty( $robots ) ) : ?>
      <meta name="robots" content="<?=$robots?>">
    <? endif ?>

    <!--[if IE 6]>
      <script type="text/javascript">
      /* <![CDATA[ */
      window.top.location = '/get-new-browser';
      /* ]]> */
      </script>
    <![endif]-->

    <link rel="shortcut icon" href="<?= site_url('application/images/favicon.ico') ?>?vers=1" type="image/x-icon" />
    <? include('analytics/head_bottom.php');?>
  </head>
  <body class="word-wrap" itemscope="itemscope" itemType="http://schema.org/Corporation">
    <? include('analytics/body_top.php');?>
    <? if( empty($blank) ): ?>
<!-- Header Starts -->
    <? $this->load->view('includes/top'); ?>
<!-- Header Ends -->

    <?
      if($_SERVER['REMOTE_ADDR'] != '24.84.201.210' && ENVIRONMENT == 'production' )
      {
        // stack of events
        $events = array();

        if (isset($user_events))
        {
          $events[] = array(0, $user_events);
        }
        if ($session_messages = $this->session->get_events())
        {
          $events = array_merge($events, $session_messages);
          $this->session->clear_events();
        }
        if (count($events) > 0)
        {
          echo "<div id=\"user-events\" class=\"hidden\">";

          // process message stack
          foreach ($events as $e)
          {
            echo '<div class="hidden">'.json_encode($e).'</div>';
          }

          echo "</div>";
        }
      }
      // stack of notification messages
      $notification_messages = array();

      if (isset($global_message))
      {
        $notification_messages[] = array(0, $global_message);
      }
      if ($session_messages = $this->session->get_usermsg())
      {
        $notification_messages = array_merge($notification_messages, $session_messages);
        $this->session->clear_usermsg();
      }
      if (count($notification_messages) > 0)
      {
        echo "<div id=\"global-message\" class=\"hidden\">";

        // process message stack
        foreach ($notification_messages as $msg)
        {
          $notification_message_type = $msg[0];
          $notification_message_msg = $msg[1];

          $notification_message_class = "general";
          switch ($notification_message_type)
          {
            case 1 : $notification_message_class = 'general'; break;
            case 2 : $notification_message_class = 'success'; break;
            case 3 : $notification_message_class = 'warn'; break;
            case 4 : $notification_message_class = 'error'; break;
          }

          echo "<div class=\"hidden\" type=\"notification-class-$notification_message_class\">$notification_message_msg</div>";
        }

        echo "</div>";
      }

      $fallr = $this->session->get_fallr();
      if (count($fallr) > 0)
      {
        echo "<div id=\"fallr-message\" class=\"hidden\">";
          echo json_encode($fallr, JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP);
        echo "</div>";
      }
    ?>

<!-- Middle Content Starts -->

    <div id="ajax-loader" class="noprint hidden">
      <img src="<?= site_url('application/images/ajax.gif?vers=1.0', true) ?>" alt="ajax-loader" />
    </div>
    <? $this->load->view($view); ?>

<!-- Middle Content Ends -->

<!-- Footer Starts -->
    <? $this->load->view('includes/bottom'); ?>
<!-- Footer Ends -->
  <? endif ?>
<!--- JavaScript -->
  <? include('basic_javascript.php'); ?>
    <? // HTW JavaScript variables scope ?>
    <script type="text/javascript">
      var HTW = <?= (isset($this->jsData))?json_encode($this->jsData):"{}" ?>;
    </script>
    <? include('analytics/body_bottom.php');?>
    <? include('social-widgets/init.php'); ?>
    <? if($this->auth_user->isClient() || (!empty($showOlark) && $showOlark)): ?>
      <!-- begin olark code --><script data-cfasync="false" type='text/javascript'>/*{literal}<![CDATA[*/
      window.olark||(function(c){var f=window,d=document,l=f.location.protocol=="https:"?"https:":"http:",z=c.name,r="load";var nt=function(){f[z]=function(){(a.s=a.s||[]).push(arguments)};var a=f[z]._={},q=c.methods.length;while(q--){(function(n){f[z][n]=function(){f[z]("call",n,arguments)}})(c.methods[q])}a.l=c.loader;a.i=nt;a.p={0:+new Date};a.P=function(u){a.p[u]=new Date-a.p[0]};function s(){a.P(r);f[z](r)}f.addEventListener?f.addEventListener(r,s,false):f.attachEvent("on"+r,s);var ld=function(){function p(hd){hd="head";return["<",hd,"></",hd,"><",i,' onl' + 'oad="var d=',g,";d.getElementsByTagName('head')[0].",j,"(d.",h,"('script')).",k,"='",l,"//",a.l,"'",'"',"></",i,">"].join("")}var i="body",m=d[i];if(!m){return setTimeout(ld,100)}a.P(1);var j="appendChild",h="createElement",k="src",n=d[h]("div"),v=n[j](d[h](z)),b=d[h]("iframe"),g="document",e="domain",o;n.style.display="none";m.insertBefore(n,m.firstChild).id=z;b.frameBorder="0";b.id=z+"-loader";if(/MSIE[ ]+6/.test(navigator.userAgent)){b.src="javascript:false"}b.allowTransparency="true";v[j](b);try{b.contentWindow[g].open()}catch(w){c[e]=d[e];o="javascript:var d="+g+".open();d.domain='"+d.domain+"';";b[k]=o+"void(0);"}try{var t=b.contentWindow[g];t.write(p());t.close()}catch(x){b[k]=o+'d.write("'+p().replace(/"/g,String.fromCharCode(92)+'"')+'");d.close();'}a.P(2)};ld()};nt()})({loader: "static.olark.com/jsclient/loader0.js",name:"olark",methods:["configure","extend","declare","identify"]});
      /* custom configuration goes here (www.olark.com/documentation) */
      olark.identify('3589-707-10-5410');/*]]>{/literal}*/</script><noscript><a href="https://www.olark.com/site/3589-707-10-5410/contact" title="Contact us" target="_blank">Questions? Feedback?</a> powered by <a href="http://www.olark.com?welcome" title="Olark live chat software">Olark live chat software</a></noscript><!-- end olark code -->
    <? endif ?>
  </body>
</html>

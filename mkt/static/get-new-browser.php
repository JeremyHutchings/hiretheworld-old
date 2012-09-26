<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"
      xmlns:og="http://ogp.me/ns#"
      xmlns:fb="http://www.facebook.com/2008/fbml"
      xml:lang="en" lang="en">

  <head>
  <?
    $page_title = 'Work smarter!';
    $page_description = "Get a new browser today!";

  ?>

    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta http-equiv="Content-Language" content="en" />
    <title><?= $page_title.' | HiretheWorld' ?></title>
    <meta name="description" content="<?= trim($page_description) ?>" />

    <meta name="author" content="Hire The World Enterprizes Inc." />
    <meta name="copyright" content="&copy; HiretheWorld 2009-2011" />

    <meta http-equiv="imagetoolbar" content="no" />

    <meta property="og:image" content="/application/images/facebook-share.jpg" />
    <meta property="og:title" content="<?= $page_title ?>" />
    <meta property="og:type" content="website"/>
    <meta property="og:url" content="<?= 'http://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']; ?>"/>
    <meta property="og:site_name" content="HiretheWorld"/>
    <meta property="og:description" content="<?= $page_description ?>" />

    <link rel="shortcut icon" href="/application/images/favicon.ico?vers=3" type="image/x-icon" />

    <link rel="stylesheet" type="text/css" href="/application/css/HTW/screen.css" media="all" />
  </head>

  <body>

    <p><strong>Want to work smarter?</strong></p>
    <p>Download any of these modern browsers to ensure the web works how it was designed to.</p>

    <div class="span-10 append-bottom">
      <a href="http://www.google.com/chrome"><div class="span-5"><img src="<?= site_url('application/images/chrome-icon.png') ?>" width="48" height="48" alt="chrome" /><span class="new-browser-link">Chrome</span></div></a>
      <a href="http://www.apple.com/safari/download/"><div class="span-5"><img src="<?= site_url('application/images/safari-icon.png') ?>" width="48" height="48" alt="safari" /><span class="new-browser-link">Safari</span></div></a>
    </div>
    <br />
    <div class="span-10">
      <a href="http://www.mozilla.org/en-US/firefox/new/"><div class="span-5"><img src="<?= site_url('application/images/firefox-icon.png') ?>" width="48" height="48" alt="firefox" /><span class="new-browser-link">Firefox</span></div></a>
      <a href="http://www.microsoft.com/download/en/details.aspx?id=43"><div class="span-5"><img src="<?= site_url('application/images/ie9-icon.png') ?>" width="48" height="48" alt="ie9" /><span class="new-browser-link">Internet Explorer 8+</span></div></a>
    </div>

  </body>
</html>
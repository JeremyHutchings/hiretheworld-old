#!/usr/bin/php
<?php
  // generate a vhost file for marketing domains from the variable
  // google_analytics_property_codes in view/includes/analytics/head_top

  $script_path = dirname(realpath($argv[0]));
  $app_path = realpath("$script_path/../application");
  $configfile = "$app_path/views/includes/analytics/head_top.php";

  // set dummy variables
  $_SERVER['REMOTE_ADDR'] = null;
  define('ENVIRONMENT', null);

  // read config file
  ob_start();
  require_once($configfile);
  ob_end_clean();

  // override mappings: if $google_analytics_property_codes value does
  // not start with 'UA-' then use the actual value for the target url
  $google_analytics_property_codes['bookcoverdesign.me'] = 'design/book-cover';
  $google_analytics_property_codes['logodesign.hiretheworld.com'] = 'design/logo-specific';

  // generate
  foreach ($google_analytics_property_codes as $key => $value)
  {
    // suppress hiretheworld.com
    if (preg_match('/[^\.]hiretheworld\.com$/', $key))
    {
      continue;
    }

    // generate target
    $target = $value;
    if (preg_match('/^UA-/', $target))
    {
      $domain = preg_replace('/\..+$/', '', $key);
      $target = "design/{$domain}";
    }

    $vhost_line =
"
<VirtualHost *:80>
        ServerAdmin webmaster@hiretheworld.com
        ServerName  {$key}

        SSLProxyEngine on

        ProxyPass /ajax/ https://www.hiretheworld.com/ajax/
        ProxyPassReverse /ajax/ https://www.hiretheworld.com/ajax/

        ProxyPass /mkt/ https://www.hiretheworld.com/mkt/
        ProxyPassReverse /mkt/ https://www.hiretheworld.com/mkt/

        ProxyPass / https://www.hiretheworld.com/{$target}/
        ProxyPassReverse / https://www.hiretheworld.com/{$target}/
</VirtualHost>
";

    echo $vhost_line;
  }
?>
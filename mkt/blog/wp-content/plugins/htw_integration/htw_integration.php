<?

    /*
    Plugin Name: Hire the World Integration
    Description: Integrates with Hire the World site.
    Version: 1.0
    Author: Hire the World
    Author URI: http://www.hiretheworld.com
    License: GPL2
    */

  /*  Copyright 2011  HiretheWorld

    This program is free software; you can redistribute it and/or modify
    it under the terms of the GNU General Public License, version 2, as
    published by the Free Software Foundation.

    This program is distributed in the hope that it will be useful,
    but WITHOUT ANY WARRANTY; without even the implied warranty of
    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
    GNU General Public License for more details.

    You should have received a copy of the GNU General Public License
    along with this program; if not, write to the Free Software
    Foundation, Inc., 51 Franklin St, Fifth Floor, Boston, MA  02110-1301  USA
  */

  // proxy a request to somewhere else on the same server
  // - $maxredirs is how many redirections we follow before bailing
  //   - 3 seems to be a reasonable number
  function htw_proxy_request($uri, $maxredirs = 3)
  {
    $https = isset($_SERVER['HTTPS']) ? $_SERVER['HTTPS'] : 'off';
    $protocol = ($https == 'off') ? 'http' : 'https';
    $url = $protocol . '://' . $_SERVER['HTTP_HOST'] . $uri;

    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
    curl_setopt($ch, CURLOPT_MAXREDIRS, $maxredirs);

    curl_setopt($ch, CURLOPT_COOKIE, "ci_session=" . rawurlencode($_COOKIE['ci_session']));
    curl_setopt($ch, CURLOPT_USERAGENT, $_SERVER['HTTP_USER_AGENT']);
    curl_setopt($ch, CURLOPT_HEADER, 0);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

    // handle password protected sites
    if (isset($_SERVER['PHP_AUTH_USER']) && isset($_SERVER['PHP_AUTH_PW']))
    {
      $auth_user = $_SERVER['PHP_AUTH_USER'];
      $auth_pw = $_SERVER['PHP_AUTH_PW'];

      curl_setopt($ch, CURLOPT_USERPWD, "$auth_user:$auth_pw");
    }

    return curl_exec($ch);
  }

  function htw_get_header()
  {
    echo htw_proxy_request("/blog_integration/getHeader");
  }

  function htw_get_footer()
  {
    echo htw_proxy_request("/blog_integration/getFooter");
  }

  function htw_get_css()
  {
    echo htw_proxy_request("/blog_integration/getCSS");
  }

  function htw_get_javascript()
  {
    echo htw_proxy_request("/blog_integration/getJavascript");
  }
?>

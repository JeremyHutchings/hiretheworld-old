<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 *
 * Extends Config library
 *
 */
class HTW_Config extends CI_Config {
  protected $currentSite;

  function __construct( )
  {
      parent::__construct();
  }

  public function getSite()
  {
    return $this->currentSite;
  }

  public function setSite($site, $enforce = false)
  {
    if ($enforce or !isset($this->currentSite))
    {
      $sites = $this->item('sites');
      if (isset($sites->$site)) $site = $sites->$site;
      $this->currentSite = $site;
    }
  }

  public function getSiteFolder()
  {
    if (!isset($this->currentSite)) return '';
    $folders = $this->item('siteFolders');
    return $folders[$this->currentSite];
  }

  function site_url($uri = '',$has_anchor = false)
  {
    if (is_array($uri))
    {
      $uri = implode('/', $uri);
    }

    if ($uri == '')
    {
      $return_val = $this->slash_item('base_url').$this->item('index_page');
    }
    else
    {
      $return_url = $this->slash_item('base_url').$this->slash_item('index_page').trim($uri, '/');
      $suffix = '';
      if( !is_file(trim($uri,'/')) )
        $suffix = ($this->item('url_suffix') == false or $has_anchor == true) ? '' : $this->item('url_suffix');
      $return_val = $return_url.$suffix;
    }

    return $this->strip_port( $return_val );
  }

  /**
   * Base URL
   * Returns base_url [. uri_string]
   *
   * @access public
   * @param string $uri
   * @return string
   */
  function base_url($uri = '')
  {
    $url = $this->slash_item('base_url').ltrim($this->_uri_string($uri),'/');
    return $this->strip_port( $url );
  }

  /**
  * Returns the url withouth the port
  * for default protocols
  */
  public function strip_port( $url )
  {
    // Strip the port number out of the URL if it is the default for the protocol
    if (preg_match('/^(https?):\/\/([^\/]+)(\/.*)$/', $url, $matches))
    {
      $protocol = $matches[1];
      $domain = $matches[2];
      $path = $matches[3];

      if (preg_match('/^(.+?):(\d+)$/', $domain, $matches))
      {
        $port = $matches[2];
        if
        (
          (($port == 80) && ($protocol == 'http')) ||
          (($port == 443) && ($protocol == 'https'))
        )
        {
          $domain = $matches[1];
        }
      }
      $url = $protocol.'://'.$domain.$path;
    }

    return $url;
  }
}

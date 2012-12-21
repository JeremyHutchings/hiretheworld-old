<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Overwrite the CodeIgniter pagination class to add styles and to start counting from page 1
 *
*/
class HTW_Pagination extends CI_Pagination {

  var $base_url         = ''; // The page we are linking to
  var $total_rows       = ''; // Total number of items (database results)
  var $per_page         =  10; // Max number of items you want shown per page
  var $num_links        =  4; // Number of "digit" links to show before/after the currently viewed page
  var $cur_page         =  0; // The current page being viewed
  var $first_link       = '&laquo;';
  var $next_link        = '&rsaquo;';
  var $prev_link        = '&lsaquo;';
  var $last_link        = '&raquo;';
  var $uri_segment      =  3;
  var $full_tag_open    = '';
  var $full_tag_close   = '';
  var $first_tag_open   = '<span class="first-link">';
  var $first_tag_close  = '</span>';
  var $last_tag_open    = '<span class="last-link">';
  var $last_tag_close   = '</span>';
  var $cur_tag_open     = '<span class="current-link current">';
  var $cur_tag_close    = '</span>';
  var $next_tag_open    = '<span class="next-link">';
  var $next_tag_close   = '</span>';
  var $prev_tag_open    = '<span class="previous-link">';
  var $prev_tag_close   = '</span>';
  var $num_tag_open     = '<span class="page-(:num)-link">';
  var $num_tag_close    = '</span>';
  var $page_query_string = FALSE;
  var $query_string_segment = 'per_page';
  var $last_page = '';

  /**
   * Constructor
   *
   * @access  public
   * @param array initialization parameters
   */
  function __construct($params = array())
  {
    if (count($params) > 0)
    {
      $this->initialize($params);
    }

    log_message('debug', "Pagination Class Initialized");
  }

  // --------------------------------------------------------------------

  /**
   * Initialize Preferences
   *
   * @access  public
   * @param array initialization parameters
   * @return  void
   */
  function initialize($params = array())
  {
    if (count($params) > 0)
    {
      foreach ($params as $key => $val)
      {
        if (isset($this->$key))
        {
          $this->$key = $val;
        }
      }
    }
  }

  /**
   * setup bootstrap mode
   */
  function use_bootstrap()
  {
    $this->bootstrap = true;

    // $this->first_link = '<img src="' . site_url('application/images/icon/paginator-first.png') . '">';
    // $this->prev_link = '<img src="' . site_url('application/images/icon/paginator-prev.png') . '">';
    // $this->next_link = '<img src="' . site_url('application/images/icon/paginator-next.png') . '">';
    // $this->last_link = '<img src="' . site_url('application/images/icon/paginator-last.png') . '">';

    $this->full_tag_open    = '<ul>';
    $this->full_tag_close   = '</ul>';
    $this->first_tag_open   = '<li class="first-link">';
    $this->first_tag_close  = '</li>';
    $this->last_tag_open    = '<li class="last-link">';
    $this->last_tag_close   = '</li>';
    $this->cur_tag_open     = '<li class="current-link current active"><span>';
    $this->cur_tag_close    = '</span></li>';
    $this->next_tag_open    = '<li class="next-link">';
    $this->next_tag_close   = '</li>';
    $this->prev_tag_open    = '<li class="previous-link">';
    $this->prev_tag_close   = '</li>';
    $this->num_tag_open     = '<li class="page-(:num)-link">';
    $this->num_tag_close    = '</li>';
  }

  // --------------------------------------------------------------------

  /**
   * Generate the pagination links
   *
   * @access  public
   * @return  string
   */
  function create_links()
  {
    // If our item count or per-page total is zero there is no need to continue.
    if ($this->total_rows == 0 OR $this->per_page == 0)
    {
      return '';
    }

    // Calculate the total number of pages
    $num_pages = ceil($this->total_rows / $this->per_page);

    // Is there only one page? Hm... nothing more to do here then.
    if ($num_pages == 1)
    {
      return '';
    }

    // save base url because we modify it
    $saved_base_url = $this->base_url;

    // Determine the current page number.
    $ci = &get_instance();

    if( empty($this->cur_page) )
    {
      if ($this->page_query_string === TRUE)
      {
        if ($ci->input->get($this->query_string_segment) != 0)
        {
          $this->cur_page = $ci->input->get($this->query_string_segment);

          // Prep the current page - no funny business!
          $this->cur_page = (int) $this->cur_page;
        }
      }
      else
      {
        if ($ci->uri->segment($this->uri_segment) != 0)
        {
          $this->cur_page = $ci->uri->segment($this->uri_segment);

          // Prep the current page - no funny business!
          $this->cur_page = (int) $this->cur_page;
        }
      }
    }

    $this->num_links = (int)$this->num_links;

    if ($this->num_links < 1)
    {
      show_error('Your number of links must be a positive number.');
    }

    if ( empty($this->cur_page) or $this->cur_page == 0)
    {
      $this->cur_page = 1;
    }

    // Is the page number beyond the result range?
    // If so we show the last page
    if ($this->cur_page > $this->total_rows)
    {
      $this->cur_page = ($num_pages - 1) * $this->per_page;
    }

    $uri_page_number = $this->cur_page;
    $this->cur_page = floor(($this->cur_page/$this->per_page));

    // Calculate the start and end numbers. These determine
    // which number to start and end the digit links with
    $start = (($this->cur_page - $this->num_links) > 0) ? $this->cur_page - ($this->num_links - 1) : 1;
    $end   = (($this->cur_page + $this->num_links) < $num_pages) ? $this->cur_page + $this->num_links : $num_pages;

    // Is pagination being used over GET or POST?  If get, add a
    // per_page query string.  If post, add a trailing slash to the base
    // URL if needed.  In either case, set the $suffix_char.  This
    // should be blank for query strings, and a forward slash otherwise.
    if ($this->page_query_string === TRUE)
    {
      $glue_char = strpos($this->base_url, '?') ? '&' : '?';
      $this->base_url = rtrim($this->base_url) . $glue_char . $this->query_string_segment.'=';
      $suffix_char = '';
    }
    else
    {
      $this->base_url = rtrim($this->base_url, '/') .'/';
      $suffix_char = '/';
    }

      // And here we go...
    $output = '';

    // Render the "First" link
    if  ($this->cur_page > ($this->num_links + 1))
    {
      $output .= $this->first_tag_open.'<a href="'.$this->base_url.'1'.$suffix_char.'">'.$this->first_link.'</a>'.$this->first_tag_close;
    }

    // Render the "previous" link
    if  ($this->cur_page != 1)
    {
      $i = $uri_page_number - $this->per_page;
      if ($i == 0) $i = '';
      $output .= $this->prev_tag_open.'<a href="'.$this->base_url.$i.$suffix_char.'">'.$this->prev_link.'</a>'.$this->prev_tag_close;
    }

    // Write the digit links
    for ($loop = $start -1; $loop <= $end; $loop++)
    {
      $i = ($loop * $this->per_page) - $this->per_page;

      if ($i >= 0)
      {
        if ($this->cur_page == $loop)
        {
          $output .= $this->cur_tag_open.$loop.$this->cur_tag_close; // Current page
        }
        else
        {
          $n = ($i == 0) ? '' : $i;
          $num_tag_open = str_replace('(:num)',$loop,$this->num_tag_open);
          $output .= $num_tag_open.'<a href="'.$this->base_url.($n+1).$suffix_char.'">'.$loop.'</a>'.$this->num_tag_close;
        }
      }
    }

    // Render the "next" link
    if ($this->cur_page < $num_pages)
    {
      $output .= $this->next_tag_open.'<a href="'.$this->base_url.($this->cur_page * $this->per_page + 1).$suffix_char.'">'.$this->next_link.'</a>'.$this->next_tag_close;
    }

    // Render the "Last" link
    if (($this->cur_page + $this->num_links) < $num_pages)
    {
      $i = (($num_pages * $this->per_page) - $this->per_page + 1);
      $output .= $this->last_tag_open.'<a href="'.$this->base_url.$i.$suffix_char.'">'.$this->last_link.'</a>'.$this->last_tag_close;
      $this->last_page = $i;
    }

    // Kill double slashes.  Note: Sometimes we can end up with a double slash
    // in the penultimate link so we'll kill all double slashes.
    $output = preg_replace("#([^:])//+#", "\\1/", $output);

    // Add the wrapper HTML if exists
    $output = $this->full_tag_open.$output.$this->full_tag_close;

    // undo modifications to base url
    $this->base_url = $saved_base_url;

    return $output;
  }

  function last_page_number()
  {
    if( !is_numeric( $this->last_page) )
    {
      $num_pages = ceil($this->total_rows / $this->per_page);
      $num_links = (int)$this->num_links;
      if (($this->cur_page + $this->num_links) < $num_pages)
        $this->last_page = (($num_pages * $this->per_page) - $this->per_page + 1);

    }
    return $this->last_page;
  }

  function current_page()
  {
    // Determine the current page number.
    $ci = &get_instance();

    if( empty($this->cur_page) )
    {
      if ($this->page_query_string === TRUE)
      {
        if ($ci->input->get($this->query_string_segment) != 0)
        {
          $this->cur_page = $ci->input->get($this->query_string_segment);

          // Prep the current page - no funny business!
          $this->cur_page = (int) $this->cur_page;
        }
      }
      else
      {
        if ($ci->uri->segment($this->uri_segment) != 0)
        {
          $this->cur_page = $ci->uri->segment($this->uri_segment);

          // Prep the current page - no funny business!
          $this->cur_page = (int) $this->cur_page;
        }
      }
    }

    return $this->cur_page;
  }

  public function prev_next_links()
  {
    // save base url because we modify it
    $saved_base_url = $this->base_url;

    $num_pages = ceil($this->total_rows / $this->per_page);
    $cur_page = $this->current_page();

    $ret = array(
      'prev'  => null,
      'next'  => null
    );

    if ($this->page_query_string === TRUE)
    {
      $glue_char = strpos($this->base_url, '?') ? '&' : '?';
      $this->base_url = rtrim($this->base_url) . $glue_char . $this->query_string_segment.'=';
      $suffix_char = '';
    }
    else
    {
      $this->base_url = rtrim($this->base_url, '/') .'/';
      $suffix_char = '/';
    }

    $prev_page = $cur_page - 1;
    $next_page = $cur_page + 1;

    if( $cur_page > 1 && $num_pages > 1 )
    {
      $ret['prev'] = $this->base_url.$prev_page.$suffix_char;
    }

    if( $cur_page < $num_pages && $num_pages > 1 )
    {
      $ret['next'] = $this->base_url.$next_page.$suffix_char;
    }

    // undo modifications to base url
    $this->base_url = $saved_base_url;

    return $ret;
  }

}
// END Pagination Class

/* End of file Pagination.php */
/* Location: ./application/libraries/DT_Pagination.php */

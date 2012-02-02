<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/**
 * CodeIgniter Image Manipulation Class extended with function
 * for converting images
 * Usage:
 *    $config['source_image'] = './uploads/my_pic.png';
 *    $this->image_lib->initialize($config);
 *    $this->image_lib->convert('jpg', TRUE);
 *
 *
 * @package CodeIgniter
 * @subpackage MY_Image_lib
 * @license GPLv3 <http://www.gnu.org/licenses/gpl-3.0.txt>
 * @link http://codeigniter.com/forums/viewthread/145527/
 * @version 1.2
 * @author Ripe <http://codeigniter.com/forums/member/119227/>
 * @modified waldmeister <http://codeigniter.com/forums/member/57608/>
 */
class HTW_Image_lib extends CI_Image_lib
{
    /**
     * ** PROBABLY ONLY RUNS ON LINUX! **
     *
     * image magick command line convert
     * - same semantics as the convert function except that it only
     *   writes converted images to disk
     * - return false if image magick is not installed
     *
     *
     * @param   string
     * @param   bool
     * @return  bool
     */
    function convert_im($type = 'png', $delete_orig = false)
    {
      $im_path = "/usr/bin/convert";
      if (!file_exists($im_path))
      {
        return false;
      }

      $this->full_dst_path = $this->dest_folder . end($this->explode_name($this->dest_image)) . '.' . $type;
      $cmd = "$im_path {$this->full_src_path} {$this->full_dst_path}";
      exec(escapeshellcmd($cmd));

      // check success if output file exists
      if (!file_exists($this->full_dst_path))
      {
        return false;
      }

      if ($delete_orig)
      {
        unlink($this->full_src_path);
      }

      @chmod($this->full_dst_path, DIR_WRITE_MODE);

      return true;
    }

    /**
     * converts images
     *
     * @access    public
     * @param    string
     * @param    bool
     * @return    bool
     */
    function convert($type = 'png', $delete_orig = FALSE)
    {
        if ($this->convert_im($type, $delete_orig))
        {
            return true;
        }

        $this->full_dst_path = $this->dest_folder . end($this->explode_name($this->dest_image)) . '.' . $type;

        if (!($src_img = $this->image_create_gd()))
        {
            return FALSE;
        }

        if ($this->image_library == 'gd2' AND function_exists('imagecreatetruecolor'))
        {
            $create = 'imagecreatetruecolor';
            $copy = 'imagecopyresampled';
        }
        else
        {
            $create = 'imagecreate';
            $copy = 'imagecopyresized';
        }

        $dst_img = $create($this->width, $this->height);
        $copy($dst_img, $src_img, 0, 0, 0, 0, $this->width, $this->height, $this->width, $this->height);

        $types = array('gif' => 1, 'jpg' => 2, 'jpeg' => 2, 'png' => 3);

        $this->image_type = $types[$type];

        if ($delete_orig)
        {
            unlink($this->full_src_path);
        }

        if ($this->dynamic_output == TRUE)
        {
            $this->image_display_gd($dst_img);
        }
        else
        {
            if (!$this->image_save_gd($dst_img))
            {
                return FALSE;
            }
        }

        imagedestroy($dst_img);
        imagedestroy($src_img);

        @chmod($this->full_dst_path, DIR_WRITE_MODE);

        return TRUE;
    }

    /**
      * takes the given wp_overlay_path image and positions it centrally on top of the source_image with no regard to alpha settings
      * this is a modified copy of overlay_watermark() from the CI Image_lib
      *
      *  @return bool
      *  @access public
      */

    function image_overlay()
      {
        if ( ! function_exists('imagecolortransparent'))
        {
          $this->set_error('imglib_gd_required');
          return FALSE;
        }

        //  Fetch source image properties
        $this->get_image_properties();

        //  Fetch watermark image properties
        $props      = $this->get_image_properties($this->wm_overlay_path, TRUE);
        $wm_img_type  = $props['image_type'];
        $wm_width   = $props['width'];
        $wm_height    = $props['height'];

        //  Create two image resources
        $wm_img  = $this->image_create_gd($this->wm_overlay_path, $wm_img_type);
        $src_img = $this->image_create_gd($this->full_src_path);

        // Reverse the offset if necessary
        // When the image is positioned at the bottom
        // we don't want the vertical offset to push it
        // further down.  We want the reverse, so we'll
        // invert the offset.  Same with the horizontal
        // offset when the image is at the right

        $this->wm_vrt_alignment = strtoupper(substr($this->wm_vrt_alignment, 0, 1));
        $this->wm_hor_alignment = strtoupper(substr($this->wm_hor_alignment, 0, 1));

        if ($this->wm_vrt_alignment == 'B')
          $this->wm_vrt_offset = $this->wm_vrt_offset * -1;

        if ($this->wm_hor_alignment == 'R')
          $this->wm_hor_offset = $this->wm_hor_offset * -1;

        //  Set the base x and y axis values
        $x_axis = $this->wm_hor_offset + $this->wm_padding;
        $y_axis = $this->wm_vrt_offset + $this->wm_padding;

        //  Set the vertical position
        switch ($this->wm_vrt_alignment)
        {
          case 'T':
            break;
          case 'M': $y_axis += ($this->orig_height / 2) - ($wm_height / 2);
            break;
          case 'B': $y_axis += $this->orig_height - $wm_height;
            break;
        }

        //  Set the horizontal position
        switch ($this->wm_hor_alignment)
        {
          case 'L':
            break;
          case 'C': $x_axis += ($this->orig_width / 2) - ($wm_width / 2);
            break;
          case 'R': $x_axis += $this->orig_width - $wm_width;
            break;
        }


        // copy the image directly, the image's alpha transparency being the sole determinant of blending
        imagecopy($src_img, $wm_img, $x_axis, $y_axis, 0, 0, $wm_width, $wm_height);

        //  Output the image
        if ($this->dynamic_output == TRUE)
        {
          $this->image_display_gd($src_img);
        }
        else
        {
          if ( ! $this->image_save_gd($src_img))
          {
            return FALSE;
          }
        }

        imagedestroy($src_img);
        imagedestroy($wm_img);

        return TRUE;
      }
}

/* End of file MY_Image_lib.php */
/* Location: ./application/libraries/MY_Image_lib.php */

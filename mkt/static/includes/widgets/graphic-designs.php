<div id="graphic-designs-widget" class="span-15 border first prepend-top">
  <div class="span-15">
    <div class="first span-11">
      <h3><a href="<?= site_url('graphic-design/examples/all') ?>"><strong class="number"><? include('mkt/static/includes/credibility_numbers/entries.txt') ?></strong> Graphic Designs completed</a></h3>
    </div>
    <div id="examples-link" class="right last span-4">
      <a href="<?= site_url('graphic-design/examples/all') ?>">See more examples</a>
    </div>
  </div>
  <div>
<?
  $dir = './mkt/images/featured-marketing-cropped/contest_entries/';
  $thumbs = array();
  if (is_dir($dir))
  {
    if ($dh = opendir($dir))
    {
      while (($file = readdir($dh)) !== false)
      {
        if(filetype($dir . $file) == 'file')
        {
          $ext = pathinfo($file);
          $ext = $ext['extension'];
          switch ($ext) {
            case 'png':
            case 'jpg':
            case 'jpeg':
              $thumbs[] = $file;
              break;

            default:
              // Not a supported image, skip it
              break;
          }
        }
      }
      closedir($dh);
    }
  }

  shuffle($thumbs);
  for ($count = 0; $count < 8; $count++)
  {
    $classes = 'featured-entry';
    if($count == 0 || $count == 4)
      $classes .= ' first';
    if($count/4 == 0)
      $classes .= ' top';

    echo '<a href="'.site_url('graphic-design/examples/all').'"><img class="'.$classes.'" src="'.$img_path.'/featured-marketing-cropped/contest_entries/'.$thumbs[$count].'" /></a>';
  }
?>
  </div>
</div>

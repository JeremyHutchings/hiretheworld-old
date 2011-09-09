#!/usr/bin/php
<?php
  // prepend a string to all css selectors in input stream
  // - original usage was to prepend the 'body' string to each selector
  //   to make them more specific (used to override jquery.ui default
  //   selectors)

  // first command line argument is what we prepend
  $prepend_string = (count($argv) <= 1) ? 'body' : $argv[1];

  // read all of stdin into $buf
  $buf = '';
  while ($in = fread(STDIN, 1024)) {
    $buf .= $in;
  }

  // prepend $prepend_string on each selector
  require_once('CSSParser/CSSParser.php');
  $parser = new CSSParser($buf);
  $css = $parser->parse();

  foreach($css->getAllDeclarationBlocks() as $block)
  {
    foreach($block->getSelectors() as $selector) {
      $selector->setSelector($prepend_string . ' ' . $selector->getSelector());
    }

  }

  // run everything through tidy to make it look semi-presentable
  require_once('CSSTidy/class.csstidy.php');
  $tidy = new csstidy();
  $tidy->parse($css);
  $css = $tidy->print->plain();

  // final formatting fixes
  echo preg_replace('/(\w),(\w)/', '$1, $2', $css);
?>
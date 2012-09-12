<?php

  $input_folder  = './input/';
  $output_folder = './output/';

  // Process all the .csv files in the ./input folder and place output into the ./output folder
  $dir = array_diff(scandir($input_folder), array('..', '.'));
  foreach($dir as $file)
  {
    // Process each .csv file in the input folder
    if(fnmatch('*.csv', $file)) {
      echo $input_folder.$file.' -> ';
      $lines = file(realpath($input_folder.$file));

      // Setup totals
      $total_search = 0;
      $total_direct = 0;
      $total_referral = 0;
      $total_paid = 0;
      $total_other = 0;

      // Setup output buffers
      $debug = '';
      $results = '';

      // Go through each line in this file
      foreach ($lines as $line_num => $line) {
        if ($line_num == 0) {
          // Skip the first line which has the header in
          continue;
        }

        // This is expecting a KISSMetrics People Search CSV export, with the following columns:
        //  "ID","Identity","# times Visited Site","First Time","Last Time","First Referrer","Last Referrer"
        list($id, $identity, $visit_count, $first_visit, $last_visit, $fr, $last_referrer) = explode('","', trim($line, '"'));

        // Decide how to classify this line, based on $fr - the First Referral URL for this person
        switch (true) {
          case $fr == '': // No referrer, direct
          case $fr == 'Direct': // No referrer, direct
            $debug .= 'direct'."\n";
            $total_direct++;
            break;

          case stripos($fr, 'mail'): // $fr contains 'mail' somewhere
            $debug .= 'email referral: '.$fr."\n";
            $total_referral++;
            break;

          case stripos($fr, 'google'): // A google hit - decide which type
            $debug .= 'google: ';
            switch (true) {
              case stripos($fr, 'imgres'): // Google image search
                $debug .= 'image search: '.$fr."\n";
                $total_search++;
                break;

              case stripos($fr, 'aclk'): // Google AdWords
                $debug .= 'adwords: '.$fr."\n";
                $total_paid++;
                break;

              default: // Google web search
                $debug .= 'organic search: '.$fr."\n";
                $total_search++;
                break;
            }
            break;

          default: // Not google - decide what else it might be
            switch (true) {

              case stripos($fr, 'hiretheworld.com'):
                $debug .= 'direct: '.$fr."\n";
                $total_direct++;
                break;

              // non-google search, almost all using google data
              case stripos($fr, 'search.incredibar.'):
              case stripos($fr, 'search-results.'):
              case stripos($fr, 'search.alot.'):
              case stripos($fr, 'search.sky.'):
              case stripos($fr, 'search.conduit.'):
              case stripos($fr, '.info.com'):
              case stripos($fr, '.windstream.'):
              case stripos($fr, '.mywebsearch.'):
              case stripos($fr, 'isearch.avg.'):
              case stripos($fr, 'search.rr.'):
              case stripos($fr, 'search.aol.'):
              case stripos($fr, '.webcrawler.'):
              case stripos($fr, '.inbox.com'):
              case stripos($fr, '.ask.com'):
              case stripos($fr, '.answers.com/search'):
              // Google's "competition"
              case stripos($fr, '.bing.'):
              case stripos($fr, 'search.yahoo.'):
                $debug .= 'search: '.$fr."\n";
                $total_search++;
                break;

              // http://bookcoverdesign.me/?c=ad*
              // Came from the book cover design landing page with an adwords or facebook capaign code of some kind
              case stripos($fr, '.bookcoverdesign.me/?c=ad'):
                $debug .= 'adwords: book cover: '.$fr."\n";
                $total_paid++;
                break;

              default:
                // Things that are in this bucket, that we might like to split out:
                // facebook
                // quora
                // pragmaticoutsourcing
                // getpaid.gr
                // t.co
                $debug .= 'referral: '.$fr."\n";
                $total_referral++;
                break;
            }
            break;
        } // switch
      } // foreach file

      $results .= '==================================================='."\n";
      $results .= '  Totals:                                          '."\n";
      $results .= '==================================================='."\n";
      $results .= '   Total Search:                            '.$total_search."\n";
      $results .= '   Total Direct:                            '.$total_direct."\n";
      $results .= '   Total Referral:                          '.$total_referral."\n";
      $results .= '   Total Paid:                              '.$total_paid."\n";
      $results .= '   Total Other:                             '.$total_other."\n";
      $results .= '   Sub Total:                               '.($total_search + $total_direct + $total_referral + $total_paid + $total_other)."\n";
      $results .= '---------------------------------------------------'."\n";
      $results .= '   Total Lines:                             '.$line_num."\n";
      $results .= '   Missing:                                 '.($line_num - ($total_search + $total_direct + $total_referral + $total_paid + $total_other))."\n";
      $results .= '==================================================='."\n";
      $results .= "\n";
    } // endif
    // Write output to output file.
    file_put_contents($output_folder.pathinfo($input_folder.$file, PATHINFO_FILENAME).'.txt', $debug."\n\n\n\n".$results);
    echo $output_folder.pathinfo($input_folder.$file, PATHINFO_FILENAME).'.txt'."\n";
  } // foreach

?>

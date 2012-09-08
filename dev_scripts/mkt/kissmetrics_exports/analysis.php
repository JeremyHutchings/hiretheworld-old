<?php

  // Make sure that the passed in file exists
  if (realpath($argv[1])) {
    $lines = file(realpath($argv[1]));
  } else {
    exit("File not found: $argv[1]\n");
  }

  // Setup totals
  $total_search = 0;
  $total_direct = 0;
  $total_referral = 0;
  $total_paid = 0;
  $total_other = 0;

  // Go through each line in the input file
  foreach ($lines as $line_num => $line) {
      if ($line_num == 0) {
        // Skip the first line which has the header in
        continue;
      }

      // This is expecting a KISSMetrics People Search CSV export, with the following columns:
      //  "ID","Identity","# times Visited Site","First Time","Last Time","First Referrer","Last Referrer"
      list($id, $identity, $visit_count, $first_visit, $last_visit, $fr, $last_referrer) = explode('","', trim($line, '"'));

      // debug stuff
      // echo $id."\n";
      // echo $identity."\n";
      // echo $visit_count."\n";
      // echo $first_visit."\n";
      // echo $last_visit."\n";
      // echo $fr."\n";
      // echo $last_referrer."\n";
      // echo '--------------------------------------'."\n";

      // Decide how to classify this line, based on $fr - the First Referral URL for this person
      switch (true) {
        case $fr == '': // No referrer, direct
        case $fr == 'Direct': // No referrer, direct
          echo 'direct'."\n";
          $total_direct++;
          break;

        case stripos($fr, 'mail'): // $fr contains 'mail' somewhere
          echo 'email referral: '.$fr."\n";
          $total_referral++;
          break;

        case stripos($fr, 'google'): // A google hit - decide which type
          echo 'google: ';
          switch (true) {
            case stripos($fr, 'imgres'): // Google image search
              echo 'image search: '.$fr."\n";
              $total_search++;
              break;

            case stripos($fr, 'aclk'): // Google AdWords
              echo 'adwords: '.$fr."\n";
              $total_paid++;
              break;

            default: // Google web search
              echo 'organic search: '.$fr."\n";
              $total_search++;
              break;
          }
          break;

        default: // Not google - decide what else it might be
          switch (true) {

            case stripos($fr, 'hiretheworld.com'):
              echo 'direct: '.$fr."\n";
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
              echo 'search: '.$fr."\n";
              $total_search++;
              break;

            default:
              // Things that are in this bucket, that we might like to split out:
              // http://bookcoverdesign.me/
              // facebook
              // quora
              // pragmaticoutsourcing
              // getpaid.gr
              // t.co
              echo 'referral: '.$fr."\n";
              $total_referral++;
              break;
          }
          break;
      }
  }

  echo "\n\n\n\n";
  echo '==================================================='."\n";
  echo '  Totals:                                          '."\n";
  echo '==================================================='."\n";
  echo '   Total Search:                            '.$total_search."\n";
  echo '   Total Direct:                            '.$total_direct."\n";
  echo '   Total Referral:                          '.$total_referral."\n";
  echo '   Total Paid:                              '.$total_paid."\n";
  echo '   Total Other:                             '.$total_other."\n";
  echo '   Sub Total:                               '.($total_search + $total_direct + $total_referral + $total_paid + $total_other)."\n";
  echo '---------------------------------------------------'."\n";
  echo '   Total Lines:                             '.$line_num."\n";
  echo '   Missing:                                 '.($line_num - ($total_search + $total_direct + $total_referral + $total_paid + $total_other))."\n";
  echo '==================================================='."\n";
  echo "\n";

?>

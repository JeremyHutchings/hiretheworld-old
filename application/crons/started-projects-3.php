<?
/*$start = $_GET['start'];
$end = $_GET['end'];*/
$fp = fsockopen("ssl://www.hiretheworld.com", 443, $errno, $errstr, 30);
if (!$fp) {
    echo "$errstr ($errno)<br />\n";
} else {
	$day = date('N');
    $out = "GET /designtourney/nightly/projectsStartedLastDay/".$day."/1800/900 HTTP/1.1\r\n"; //The codeigniter url you need to run as a cron job
    $out .= "Host: www.hiretheworld.com\r\n";
    $out .= "Connection: Close\r\n\r\n";

    fwrite($fp, $out);
    while (!feof($fp)) {
        echo fgets($fp, 128);
    }
    fclose($fp);
} 
?>

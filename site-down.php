<?php
  header("Location: /", true, 301);
  exit;

  header("HTTP/1.1 503 Service Temporarily Unavailable");
  header("Status: 503 Service Temporarily Unavailable");
?>
<html><body>
<img src="site-down.png">
</body></html>

<!DOCTYPE html>
<html lang="en">
<head>
  <title>Uh oh! Something went wrong...</title>
  <link rel="stylesheet" href="/application/css/HTW/screen.css" type="text/css" /> 
  <link rel="stylesheet" href="/application/css/HTW/custom.css" type="text/css" /> 
  <style type="text/css">
  
  ::selection{ background-color: #E13300; color: white; }
  ::moz-selection{ background-color: #E13300; color: white; }
  ::webkit-selection{ background-color: #E13300; color: white; }
  
  #container body {
    background-color: #fff;
    margin: 40px;
    font: 13px/20px normal Helvetica, Arial, sans-serif;
    color: #4F5155;
  }
  
  #container a {
    color: #003399;
    background-color: transparent;
    font-weight: normal;
  }
  
  #container h1 {
    color: #444;
    background-color: transparent;
    border-bottom: 1px solid #D0D0D0;
    font-size: 19px;
    font-weight: normal;
    margin: 0 0 14px 0;
    padding: 14px 15px 10px 15px;
  }
  
  #container code {
    font-family: Consolas, Monaco, Courier New, Courier, monospace;
    font-size: 12px;
    background-color: #f9f9f9;
    border: 1px solid #D0D0D0;
    color: #002166;
    display: block;
    margin: 14px 0 14px 0;
    padding: 12px 10px 12px 10px;
  }
  
  #container {
    margin: 10px;
    border: 1px solid #D0D0D0;
    -webkit-box-shadow: 0 0 8px #D0D0D0;
  }
  
  #container p {
    margin: 12px 15px 12px 15px;
  }
  </style>
</head>
<body>
  <?php $url = $_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'].$_SERVER['QUERY_STRING']; ?>
  <?php if (ENVIRONMENT == 'production'): ?>
  <div id="error-container" class="center">
    <h2 id="error-header">Uh oh! Something went wrong...</h2>
    <div>Our team has been notified and will fix the problem as soon as possible. <br>Thank you for your patience.</div>
    <div class="prepend-top append-bottom"><img src="/application/images/aliens/error-aliens.png" /></div>
    <h2>Click here to <a id="goBack" href="javascript:window.history.back()">go back</a> or go to the <a href="/">homepage</a>.</h2>
  </div>
    <?php
    $error = error_get_last();
    $to = "support@hiretheworld.com"; 
    $subject = "Auto-Generated Error Reporting";
    $body = "Error occured on page: $url \n\nError report:\n\n ".var_export($error, true);
    $headers = "From: noreply@hiretheworld.com"; 
    mail($to, $subject, $body, $headers);
    ?>
  <?php else: ?>
	<div id="container">
		<h1><?php echo $heading; ?></h1>
		<?php echo $message; ?>
	</div>
  <?php endif ?>
</body>
</html>
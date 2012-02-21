<?php
/**
 *  Amazon S3 REST API Implementation
 *
 *  This a generic PHP class that can hook-in to Amazon's S3 Simple Storage Service
 *
 *  Contributions and/or donations are welcome.
 *
 *  Author: Geoffrey P. Gaudreault
 *  http://www.neurofuzzy.net
 *
 *  This code is free, provided AS-IS with no warranty expressed or implied.  Use at your own risk.
 *  If you find errors or bugs in this code, please contact me at interested@zanpo.com
 *  If you enhance this code in any way, please send me an update.  Thank you!
 *
 *  Version: 0.31a
 *  Last Updated: 9/09/2006
 *
 *  NOTE: ENTER YOUR API ID AND SECRET KEY BELOW!!!
 *
 */



// ================================
//  CodeIgniter Library conversion by Elliot Haughin
//  http://www.haughin.com/
// ================================


class S3 {

  var $_container_bucket = '';

  // The API access point URL
  var $S3_URL = "https://s3.amazonaws.com/";

  // list of valid actions (validation not implemented yet)
  var $verbs = array("GET"=>1, "DELETE"=>1, "PUT"=>1);

  // set to true to echo debug info
  var $_debug = false;

  // -----------------------------------------
  // -----------------------------------------
  // your API key ID
  var $keyId = "AKIAJEQUNA5JPPDTAGTA";
  // your API Secret Key
  var $secretKey = "QJ2JI+uNguWK8dSrpXOf5/b3iwqq+z8ef2t4lG8Y";
  // -----------------------------------------
  // -----------------------------------------

  // default action
  var $_verb = "GET";

  // default ACL
  var $_acl = "private";

  // default content type
  var $_contentType = "";

  // default response content type
  var $_responseContentType = "text/xml";

  // bucket object name prefix
  var $prefix = "";

  // bucket list marker (useful for pagination)
  var $marker = "";

  // number of keys to retrieve in a list
  var $max_keys = "";

  // list delimiter
  var $delimiter = "";

  // your default bucket name
  var $bucketname = "";

  // your current object name
  var $objectname = "";


  /*
  * Constructor: Amazon S3 REST API implementation
  */
  function S3($options = NULL) {
    $this->obj =& get_instance();
    $this->_container_bucket = $this->obj->config->item('container_bucket');
    log_message('debug', "S3 ::: Library Loaded");

    define('DATE_RFC822_S3', 'D, d M Y H:i:s T');
    $this->httpDate = gmdate(DATE_RFC822_S3);

    $available_options = array("acl", "contentType");

    if (is_array($options)) {

      foreach ($options as $key => $value) {

        $this->debug_text("Option: $key");

        if (in_array($key, $available_options) ) {

          $this->debug_text("Valid Config options: $key");
          $property = '_'.$key;
          $this->$property = $value;
          $this->debug_text("Setting $property to $value");

        } else {

          $this->debug_text("ERROR: Config option: $key is not a valid option");

        }

      }

    }

    // REQUIRES PEAR PACKAGE
    // get with "pear install Crypt_]"
    require_once 'Crypt/HMAC.php';

    $this->hasher = new Crypt_HMAC($this->secretKey, "sha1");

    // REQUIRES PEAR PACKAGE
    // get with "pear install --onlyreqdeps HTTP_Request"

    // NOTE FROM AMAZON:
    //
    // Note that version HTTP_Request 1.3.0 has a BUG in it!  Change line
    // 765 from:
    //            (HTTP_REQUEST_METHOD_POST != $this->_method && empty($this->_postData) && empty($this->_postFiles))) {
    // to:
    //            (HTTP_REQUEST_METHOD_POST == $this->_method && empty($this->_postData) && empty($this->_postFiles))) {
    //
    // Without this change PUTs with non-empty content-type will fail!

    require_once 'HTTP/Request2.php';
  }


  /*
  * Method: setBucketName
  * Sets the name of the default bucket
  */
  function setBucketName ($bucket) {
    $this->bucketname = $bucket;
  }


  /*
  * Method: getBucketName
  * Gets the name of the default bucket
  */
  function getBucketName () {
    return $this->bucketname;
  }


  /*
  * Method: setBucketName
  * Sets the name of the default bucket
  */
  function setObjectName ($object) {
    $this->objectname = $object;
  }


  /*
  * Method: getObjectName
  * Gets the name of the current object
  */
  function getObjectName () {
    return $this->objectname;
  }


  /*
  * Method: setContentType
  * Sets the content type of the object
  */
  function setContentType ($ct) {
    $this->_contentType = $ct;
  }


  /*
  * Method: getContentType
  * Gets the content type of the object
  */
  function getContentType () {
    return $this->_contentType;
  }


  /*
  * Method: getResponseContentType
  * Gets the content type of the response
  */
  function getResponseContentType () {
    return $this->_responseContentType;
  }


  /*
  * Method: setAcl
  * sets the acces control policy for the current object
  */
  function setAcl ($acl) {
    $this->_acl = $acl;
  }


  /*
  * Method: getAcl
  * gets the acces control policy for the current object
  */
  function getAcl () {
    return $this->_acl;
  }

  function getPrivateURL($bucket, $object)
  {
    $S3_URL = "http://s3.amazonaws.com";
    $expires = time() + 60 * 60 * 24;

    $stringToSign = "GET\n\n\n$expires\n/$bucket/$object";
    $sig = urlencode($this->hex2b64($this->hasher->hash($stringToSign)));

    return "$S3_URL/$bucket/$object?AWSAccessKeyId=$this->keyId&Expires=$expires&Signature=$sig";
  }


  /*
  * Method: sendRequest
  * Sends the request to S3
  *
  * Parameters:
  * resource - the name of the resource to act upon
  * verb - the action to apply to the resource (GET, PUT, DELETE, HEAD)
  * objectdata - the source data (body) of the resource (only applies to objects)
  * acl - the access control policy for the resource
  * contentType - the contentType of the resource (only applies to objects)
  * metadata - any metadata you want to save in the header of the object
  */
  function sendRequest ($resource, $verb = NULL, $objectdata = NULL, $acl = NULL, $contentType = NULL, $metadata = NULL, $cache = NULL) {

    if ($verb == NULL) {
      $verb = $this->verb;
    }

    if ($acl == NULL) {
      $aclstring = "";
    } else {
      $aclstring = "x-amz-acl:$acl\n";
    }

    $contenttypestring = "";

    if ($contentType != NULL && ($verb == "PUT") && ($objectdata != NULL) && ($objectdata != "")) {
      $contenttypestring = "$contentType";
    }

    // update date / time on each request
    $this->httpDate = gmdate(DATE_RFC822_S3);

    $httpDate = $this->httpDate;

    $paramstring = "";
    $delim = "?";

    if (strlen($this->prefix)) {

      $paramstring .= $delim."prefix=".urlencode($this->prefix);
      $delim = "&";

    }

    if (strlen($this->marker)) {

      $paramstring .= $delim."marker=".urlencode($this->marker);
      $delim = "&";

    }

    if (strlen($this->max_keys)) {

      $paramstring .= $delim."max-keys=".$this->max_keys;
      $delim = "&";

    }

    if (strlen($this->delimiter)) {

      $paramstring .= $delim."delimiter=".urlencode($this->delimiter);
      $delim = "&";

    }

    $this->debug_text("HTTP Request sent to: " . $this->S3_URL . $resource . $paramstring);

    $req = new HTTP_Request2($this->S3_URL . $resource . $paramstring, $this->verbToMethod($verb));
    $req->setConfig(array(
      'ssl_verify_peer'        => false
    ));

    if($verb == 'PUT' && $cache)
    {
      // caching for 10 years
      $req->setHeader("Cache-Control", "max-age=315360000");
      $expiry = gmdate('D, d M Y H:i:s',time()+315360000).' GMT';
      $req->setHeader("Expires", $expiry);
    }

    if (($objectdata != NULL) && ($objectdata != "")) {

      $contentMd5 = $this->hex2b64(md5($objectdata));
      $req->setHeader("CONTENT-MD5", $contentMd5);
      $this->debug_text("MD5 HASH OF DATA: " . $contentMd5);

      $contentmd5string = $contentMd5;

    } else {

      $contentmd5string = "";

    }

    if (strlen($contenttypestring)) {
      $this->debug_text("Setting content type to $contentType");
      $req->setHeader("CONTENT-TYPE", $contentType);
    }

    $req->setHeader("DATE", $httpDate);

    if (strlen($aclstring)) {
      $this->debug_text("Setting acl string to $acl");
      $req->setHeader("x-amz-acl", $acl);
    }

    $metadatastring = "";

    if (is_array($metadata)) {

      ksort($metadata);

      $this->debug_text("Metadata found.");

      foreach ($metadata as $key => $value) {

        $metadatastring .= "x-amz-meta-".$key.":".trim($value)."\n";

        $req->setHeader("x-amz-meta-".$key, trim($value));

        $this->debug_text("Setting x-amz-meta-$key to '$value'");

      }

    }

    if (($objectdata != NULL) && ($objectdata != "")) {

      $req->setBody($objectdata);

    }

    $stringToSign = "$verb\n$contentmd5string\n$contenttypestring\n$httpDate\n$aclstring$metadatastring/$resource";
    $this->debug_text("Signing String: $stringToSign");
    $signature = $this->hex2b64($this->hasher->hash($stringToSign));
    $req->setHeader("Authorization", "AWS " . $this->keyId . ":" . $signature);

    $response = $req->send();

    $this->_responseContentType = $response->getHeader("content-type");

    if (strlen($response->getBody())) {

      $this->debug_text($response->getBody());
      return $response->getBody();

    } else {

      $this->debug_text($response->getHeader());
      return $response->getHeader();

    }

  }


  /*
  * Method: getBuckets
  * Returns a list of all buckets
  */
  function getBuckets () {
    return $this->sendRequest("","GET");
  }


  /*
  * Method: getBucket
  * Gets a list of all objects in the default bucket
  */
  function getBucket ($bucketname = NULL) {

    if ($bucketname == NULL) {

      return $this->sendRequest($this->bucketname,"GET");

    } else {

      return $this->sendRequest($this->_container_bucket."/".$bucketname,"GET");

    }

  }


  /*
  * Method: getObjects
  * Gets a list of all objects in the specified bucket
  *
  * Parameters:
  * prefix - (optional) Limits the response to keys which begin with the indicated prefix. You can use prefixes to separate a bucket into different sets of keys in a way similar to how a file system uses folders.
  * marker - (optional) Indicates where in the bucket to begin listing. The list will only include keys that occur lexicographically after marker. This is convenient for pagination: To get the next page of results use the last key of the current page as the marker.
  * max-keys - (optional) The maximum number of keys you'd like to see in the response body. The server may return fewer than this many keys, but will not return more.
  */
  function getObjects ($bucketname, $prefix = NULL, $marker = NULL, $max_keys = NULL, $delimiter = NULL) {

    if ($prefix != NULL) {

      $this->prefix = $prefix;

    } else {

      $this->prefix = "";

    }

    if ($marker != NULL) {

      $this->marker = $marker;

    } else {

      $this->marker = "";

    }

    if ($max_keys != NULL) {

      $this->max_keys = $max_keys;

    } else {

      $this->max_keys = "";

    }

    if ($delimiter != NULL) {

      $this->delimiter = $delimiter;

    } else {

      $this->delimiter = "";

    }

    if ($bucketname != NULL) {

      return $this->sendRequest($this->_container_bucket."/".$bucketname,"GET");

    } else {

      return false;

    }

  }


  /*
  * Method: getObjectInfo
  * Get header information about the object. The HEAD operation is used to retrieve information about a specific object,
  * without actually fetching the object itself
  *
  * Parameters:
  * objectname - The name of the object to get information about
  * bucketname - (optional) the name of the bucket containing the object.  If none is supplied, the default bucket is used
  */
  function getObjectInfo ($objectname, $bucketname = NULL) {
    if ($bucketname == NULL) {
      $bucketname = $this->bucketname;
    }
    return $this->sendRequest($this->_container_bucket."/".$bucketname."/".$objectname,"HEAD");
  }


  /*
  * Method: getObject
  * Gets an object from S3
  *
  * Parameters:
  * objectname - the name of the object to get
  * bucketname - (optional) the name of the bucket containing the object.  If none is supplied, the default bucket is used
  */
  function getObject ($objectname, $bucketname = NULL) {
    if ($bucketname == NULL) {
      $bucketname = $this->bucketname;
    }
    return $this->sendRequest($this->_container_bucket."/".$bucketname."/".$objectname,"GET");
  }


  /*
  * Method: putBucket
  * Creates a new bucket in S3
  *
  * Parameters:
  * bucketname - the name of the bucket.  It must be unique.  No other S3 users may have this bucket name
  */
  function putBucket ($bucketname) {
    $bucketname = $bucketname;
    return $this->sendRequest($this->_container_bucket."/".$bucketname,"PUT");
  }


  /*
  * Method: putObject
  * Puts an object into S3
  *
  * Parameters:
  * objectname - the name of the object to put
  * objectdata - the source data (body) of the resource (only applies to objects)
  * bucketname - (optional) the name of the bucket containing the object.  If none is supplied, the default bucket is used
  * acl - the access control policy for the resource
  * contentType - the contentType of the resource (only applies to objects)
  * metadata - any metadata you want to save in the header of the object
  */
  function putObject ($objectname, $objectdata, $bucketname = NULL, $acl = NULL, $contentType = NULL, $metadata = NULL, $cache = NULL) {
    if ($bucketname == NULL) {
      $bucketname = $this->bucketname;
    }

    if ($acl == NULL || $acl == "") {
      $acl = $this->_acl;
    }

    if ($contentType == NULL || $contentType == "") {
      $contentType = $this->_contentType;
    }

    if ($objectdata != NULL) {
      return $this->sendRequest($this->_container_bucket."/".$bucketname."/".$objectname, "PUT", $objectdata, $acl, $contentType, $metadata, $cache);
    } else {
      return false;
    }

  }


  /*
  * Method: deleteBucket
  * Deletes bucket in S3.  The bucket name will fall into the public domain.
  */
  function deleteBucket ($bucketname) {
    return $this->sendRequest($this->_container_bucket."/".$bucketname, "DELETE");
  }


  /*
  * Method: deleteObject
  * Deletes an object from S3
  *
  * Parameters:
  * objectname - the name of the object to delete
  * bucketname - (optional) the name of the bucket containing the object.  If none is supplied, the default bucket is used
  */
  function deleteObject ($objectname, $bucketname = NULL) {

    if ($bucketname == NULL) {

      $bucketname = $this->bucketname;

    }

    return $this->sendRequest($this->_container_bucket."/".$bucketname."/".$objectname, "DELETE");

  }


  /*
  * Method: hex2b64
  * Utility function for constructing signatures
  */
  function hex2b64($str) {

    $raw = '';
    for ($i=0; $i < strlen($str); $i+=2) {
      $raw .= chr(hexdec(substr($str, $i, 2)));
    }
    return base64_encode($raw);

  }


  /*
  * Method: debug_text
  * Echoes debug information to the browser.  Set this->debug to false for production use
  */
  function debug_text($text) {

    if ($this->_debug) {
      echo("<br>\n");
      print_r($text);
      echo("<br><br>\n\n");
    }

    return true;

  }

  /*
  * Method: verbToMethod
  * Takes a verb and returns the corresponding HTTP_Request2 method
  */
  function verbToMethod($verb) {
    switch($verb)
    {
      case "PUT":
        return HTTP_Request2::METHOD_PUT;
      case "GET":
        return HTTP_Request2::METHOD_GET;
      case "HEAD":
        return HTTP_Request2::METHOD_HEAD;
      case "DELETE":
        return HTTP_Request2::METHOD_DELETE;
      default:
        return HTTP_Request2::METHOD_GET;
    }
  }

  /**
   * implement put object - copy
   *
   * http://docs.amazonwebservices.com/AmazonS3/latest/API/RESTObjectCOPY.html?r=8026
   *
   * $objectname and $sourcename are in the same bucket ($bucketname).
   *
   * Return true if copy succeeded.
   *
   * @param string
   * @param string
   * @param string
   * @param string
   * @param string - not used
   * @param string
   * @param string
   * @return bool
   */
  function putObjectCopy($objectname, $sourcename, $bucketname = null, $acl = null, $contentType = null, $metadata = null, $cache = null)
  {
    if ($bucketname == NULL)
    {
      $bucketname = $this->bucketname;
    }

    if ($acl == NULL || $acl == "")
    {
      $acl = $this->_acl;
    }

    if ($contentType == NULL || $contentType == "")
    {
      $contentType = $this->_contentType;
    }

    if ($sourcename != NULL)
    {
      $verb = 'PUT';
      $aclstring = (is_null($acl)) ? '' : "x-amz-acl:$acl\n";

      $resource = $this->_container_bucket."/".$bucketname."/".$objectname;
      $source = $this->_container_bucket."/".$bucketname."/".$sourcename;

      // update date / time on each request
      $this->httpDate = gmdate(DATE_RFC822_S3);
      $httpDate = $this->httpDate;

      $paramstring = "";
      $delim = "?";

      if (strlen($this->prefix))
      {
        $paramstring .= $delim."prefix=".urlencode($this->prefix);
        $delim = "&";
      }

      if (strlen($this->marker))
      {
        $paramstring .= $delim."marker=".urlencode($this->marker);
        $delim = "&";
      }

      if (strlen($this->max_keys))
      {
        $paramstring .= $delim."max-keys=".$this->max_keys;
        $delim = "&";
      }

      if (strlen($this->delimiter)) {
        $paramstring .= $delim."delimiter=".urlencode($this->delimiter);
        $delim = "&";
      }

      $req = new HTTP_Request2($this->S3_URL . $resource . $paramstring, $this->verbToMethod($verb));
      $req->setConfig(array(
        'ssl_verify_peer'        => false
      ));

      if($verb == 'PUT' && $cache)
      {
        // caching for 10 years
        $req->setHeader("Cache-Control", "max-age=315360000");
        $expiry = gmdate('D, d M Y H:i:s',time()+315360000).' GMT';
        $req->setHeader("Expires", $expiry);
      }

      $req->setHeader("DATE", $httpDate);

      if (strlen($aclstring)) {
        $this->debug_text("Setting acl string to $acl");
        $req->setHeader("x-amz-acl", $acl);
      }

      $metadatastring = "";

      if (is_array($metadata)) {

        ksort($metadata);

        $this->debug_text("Metadata found.");

        foreach ($metadata as $key => $value) {

          $metadatastring .= "x-amz-meta-".$key.":".trim($value)."\n";

          $req->setHeader("x-amz-meta-".$key, trim($value));

          $this->debug_text("Setting x-amz-meta-$key to '$value'");

        }

      }

      $req->setHeader("x-amz-copy-source", '/' . $source);
      $copystring = "x-amz-copy-source:/$source\n";

      $stringToSign = "$verb\n\n\n$httpDate\n$aclstring$metadatastring$copystring/$resource";

      $this->debug_text("Signing String: $stringToSign");
      $signature = $this->hex2b64($this->hasher->hash($stringToSign));
      $req->setHeader("Authorization", "AWS " . $this->keyId . ":" . $signature);

      $response = $req->send();
      $this->_responseContentType = $response->getHeader("content-type");

      if (strlen($response->getBody()))
      {
        $this->debug_text($response->getBody());
        return $response->getBody();
      }
      else
      {
        $this->debug_text($response->getHeader());
        return $response->getHeader();
      }

    }
    else
    {
      return false;
    }

  }

  /**
   * implement put object - copy
   *
   * http://docs.amazonwebservices.com/AmazonS3/latest/API/RESTObjectCOPY.html?r=8026
   *
   * Specify source and target, names and buckets.  Parameter ordering
   * in this function is NOT the same as putObject and putObjectCopy.
   * In particular, the contentType parameter is not defined.  If
   * $sourcebucket is null, use the same bucket as $objectbucket.
   *
   * Return s3 response on success or false on failure.
   *
   * @param string
   * @param string
   * @param string
   * @param string
   * @param string
   * @param array
   * @param bool
   * @return string|false
   */
  function putObjectCopyRaw($objectname, $sourcename, $objectbucket = null, $sourcebucket = null, $acl = null, $metadata = null, $cache = null)
  {
    $objectbucket = (is_null($objectbucket)) ? $this->bucketname : $objectbucket;
    $sourcebucket = (is_null($sourcebucket)) ? $objectbucket : $sourcebucket;

    $acl = (empty($acl)) ? $this->_acl : $acl;

    if ((empty($objectname)) && (!empty($sourcename)))
    {
      $aclstring = (is_null($acl)) ? '' : "x-amz-acl:$acl\n";

      $target = $this->_container_bucket . "/" . $objectbucket . "/" . $objectname;
      $source = $this->_container_bucket . "/" . $sourcebucket . "/" . $sourcename;

      // update date / time on each request
      $this->httpDate = gmdate(DATE_RFC822_S3);
      $httpDate = $this->httpDate;

      $paramstring = "";

      if (strlen($this->prefix))
      {
        $paramstring .= ($paramstring == '') ? '?' : '&';
        $paramstring .= "prefix=" . urlencode($this->prefix);
      }

      if (strlen($this->marker))
      {
        $paramstring .= ($paramstring == '') ? '?' : '&';
        $paramstring .= "marker=" . urlencode($this->marker);
      }

      if (strlen($this->max_keys))
      {
        $paramstring .= ($paramstring == '') ? '?' : '&';
        $paramstring .= "max-keys=" . $this->max_keys;
      }

      if (strlen($this->delimiter)) {
        $paramstring .= ($paramstring == '') ? '?' : '&';
        $paramstring .= "delimiter=" . urlencode($this->delimiter);
      }

      $req = new HTTP_Request2($this->S3_URL . $target . $paramstring, $this->verbToMethod('PUT'));
      $req->setConfig(array('ssl_verify_peer' => false));

      if ($cache)
      {
        // caching for 10 years
        $req->setHeader("Cache-Control", "max-age=315360000");
        $expiry = gmdate('D, d M Y H:i:s',time()+315360000).' GMT';
        $req->setHeader("Expires", $expiry);
      }

      $req->setHeader("DATE", $httpDate);

      if (strlen($aclstring))
      {
        $this->debug_text("Setting acl string to $acl");
        $req->setHeader("x-amz-acl", $acl);
      }

      $metadatastring = "";

      if (is_array($metadata))
      {
        $this->debug_text("Metadata found.");

        ksort($metadata);
        foreach ($metadata as $key => $value)
        {
          $metadatastring .= "x-amz-meta-" . $key . ":" . trim($value) . "\n";
          $req->setHeader("x-amz-meta-" . $key, trim($value));

          $this->debug_text("Setting x-amz-meta-$key to '$value'");
        }

      }

      $req->setHeader("x-amz-copy-source", '/' . $source);
      $copystring = "x-amz-copy-source:/$source\n";

      $stringToSign = "PUT\n\n\n$httpDate\n$aclstring$metadatastring$copystring/$target";

      $this->debug_text("Signing String: $stringToSign");
      $signature = $this->hex2b64($this->hasher->hash($stringToSign));
      $req->setHeader("Authorization", "AWS " . $this->keyId . ":" . $signature);

      $response = $req->send();
      $this->_responseContentType = $response->getHeader("content-type");

      if (strlen($response->getBody()))
      {
        $this->debug_text($response->getBody());
        return $response->getBody();
      }
      else
      {
        $this->debug_text($response->getHeader());
        return $response->getHeader();
      }

    }
    else
    {
      return false;
    }

  }

}

?>

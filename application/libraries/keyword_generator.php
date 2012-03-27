<?php

  require_once 'google-adwords-api-client/Google/Api/Ads/AdWords/Lib/AdWordsUser.php';
  require_once 'google-adwords-api-client/Google/Api/Ads/Common/Util/MapUtils.php';

  define('PAGE_SIZE', 500);

  class keyword_generator extends AdWordsUser
  {
    var $username = "adwords_sandbox_admin@hiretheworld.com";
    var $password = "getshitdone";
    var $currencyCode = "CAD";
    var $developerToken;
    var $targetingIdeaService;

     /**
     * Constructor
     *
     * @access  public
     *
     */
    public function __construct()
    {
      $this->developerToken = $this->username.'++'.$this->currencyCode;
      parent::__construct(null, $this->username, $this->password, $this->developerToken);
      $this->SetDefaultServer("https://adwords-sandbox.google.com/");
      $this->LogAll();
      $this->SetClientId('3288154387');

      try {
        // Get the service, which loads the required classes.
        $this->targetingIdeaService = $this->GetService('TargetingIdeaService', 'v201109');
      } catch (Exception $e) {
        echo 'Caught exception: ',  $e->getMessage(), "\n";
        var_dump($e);
      }
    }

    function stopWordFilter($text = null)
    {
      if ($text == null)
        return;

      $stopWords = file('C:/Documents and Settings/Administrator/Desktop/search_engine_stopwords.txt');
      $text = preg_split('/[\s,-:\/&\\\\_]+/',$text);
      foreach ($text as $index => $word) {
        foreach ($stopWords as $stopWord) {
          if(strcasecmp(trim($word), trim($stopWord)) == 0)
          {
            $text[$index] = "";
            continue;
          }
        }
      }
      return implode(" ", $text);
    }

    function removeDuplicateWords($text = null)
    {
      if ($text == null)
        return;

      $text = preg_split('/[\s,-:\/&\\\\_]+/',$text);
      foreach ($text as $index1 => $word) {
        foreach ($text as $index2 => $secondWord) {
          if(strcasecmp(trim($word), trim($secondWord)) == 0 && $index1 != $index2)
          {
            $text[$index1] = "";
            continue;
          }
        }
      }
      return implode(" ", $text);
    }

    function splitKeywords($text = null, $length = 0)
    {
      if ($text == null)
        return;
      if($length == 0)
        return;

      $text = preg_split('/[\s,-:\/&\\\\_]+/',$text);
      $startIndex = 0;
      $totalLength = 0;
      $textCount = count($text);
      for($i = 0; $i<$textCount; $i++) {
        $totalLength+=strlen($text[$i]);
        if($totalLength+$i-$startIndex>=$length)
        {
          $word = implode(" ", array_slice($text, $startIndex, $i-$startIndex));
          $keywords[] = $word;
          $startIndex = $i;
          $totalLength = strlen($text[$i]);
        }
      }
      if($startIndex<$textCount)
      {
        $keywords[] = implode(" ", array_slice($text, $startIndex, $textCount));
      }

     return $keywords;
    }

    public function generateKeywords($text = null)
    {
      if($text == null)
        return array();
      // Create seed keyword.
      $words = explode("-",$text);

      $keyword = new Keyword();
      $keyword->text = $text;
      $keyword->matchType = 'BROAD';

      // Create selector.
      $selector = new TargetingIdeaSelector();
      $selector->requestType = 'IDEAS';
      $selector->ideaType = 'KEYWORD';
      $selector->requestedAttributeTypes =
          array('CRITERION','COMPETITION', 'AVERAGE_TARGETED_MONTHLY_SEARCHES');

      // Create related to keyword search parameter.
      $selector->searchParameters[] =
          new RelatedToKeywordSearchParameter(array($keyword));

      // Create keyword match type search parameter to ensure unique results.
      $selector->searchParameters[] =
          new KeywordMatchTypeSearchParameter(array('BROAD'));
      // exclude these results.
      $htwStopWords = file('C:/Documents and Settings/Administrator/Desktop/htw-stop-words.txt');
      foreach ($htwStopWords as $stopWord) {
        $stopKeyword = new Keyword();
        $stopKeyword->text = trim($stopWord);
        $stopKeyword->matchType = 'BROAD';
        $stopFilter[] = $stopKeyword;
      }
      $selector->searchParameters[] =
          new ExcludedKeywordSearchParameter($stopFilter);

      // Set selector paging (required by this service).
      $selector->paging = new Paging(0, PAGE_SIZE);

      $results = array();
      do {
        // Make the get request.
        $page = $this->targetingIdeaService->get($selector);

        // Display results.
        if (isset($page->entries)) {
          foreach ($page->entries as $targetingIdea) {
            $data = MapUtils::GetMap($targetingIdea->data);
            $keyword = $data['CRITERION']->value;
            $averageMonthlySearches = isset($data['AVERAGE_TARGETED_MONTHLY_SEARCHES']->value)? $data['AVERAGE_TARGETED_MONTHLY_SEARCHES']->value : 0;
            $competition = isset($data['COMPETITION']->value) ? $data['COMPETITION']->value : 0;
            $result['text'] = $keyword->text;
            $result['words'] = count(explode(" ",$keyword->text));
            //$result['matchType'] = $keyword->matchType;
            $result['competition'] = $competition;
            $result['monthlySearch'] = $averageMonthlySearches;
            $results[] = $result;
          }
        }
        // Advance the paging index.
        $selector->paging->startIndex += PAGE_SIZE;
      } while ($page->totalNumEntries > $selector->paging->startIndex);
        return $results;
    }
  }

?>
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

    function stopWordFilter($text = null, $filter = 'search-engine')
    {
      if ($text == null)
        return;
      if ($filter == null)
        return;

      include 'stopwords.php';

      if($filter == 'htw')
        $stopWords = $htwStopWords;
      else
        $stopWords = $searchEngineStopWords;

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
      include 'stopwords.php';
      foreach ($htwStopWords as $stopWord) {
        $stopKeyword = new Keyword();
        $stopKeyword->text = trim($stopWord);
        $stopKeyword->matchType = 'BROAD';
        $stopFilter[] = $stopKeyword;
      }
      $selector->searchParameters[] =
          new ExcludedKeywordSearchParameter($stopFilter);

      $selector->searchParameters[] =
          new CompetitionSearchParameter(array('LOW'));

      $english = new Language();
      $english->id = 1000;
      $selector->searchParameters[] =
          new LanguageSearchParameter($english);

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
            $result['monthly_search'] = $averageMonthlySearches;
            $results[] = $result;
          }
        }
        // Advance the paging index.
        $selector->paging->startIndex += PAGE_SIZE;
      } while ($page->totalNumEntries > $selector->paging->startIndex);
        return $results;
    }

  /**
   * Uses the Google Adwords Keyword Suggestion API to return lists of SEO Keywords, given some input text
   * @param  string  $title          Pagetitle that you're genereating keywords for
   * @param  array   $other_keywords Any other keywords, that aren't part of the page title
   * @param  int     $max_keywords   Maximum number of keywords to return
   * @param  array   $salt_words     Any salt words that you want to add to every keyword before it gets fed to the API
   * @return array
   */
  function generateKeywordsForPage($title = null, $other_keywords = null, $max_keywords = 10, $salt_words = null)
  {
    if ($title == null)
      return array();

    $salt_words = $this->stopWordFilter($salt_words);

    $title = $this->stopWordFilter($title);
    $title = $this->removeDuplicateWords($title);
    $titleWords = explode(" ", $title);
    $title.= ' '.$salt_words;

    $other_keywords = $this->stopWordFilter($other_keywords);
    $other_keywords = $this->removeDuplicateWords($other_keywords);
    $other_keywords = $this->splitKeywords($other_keywords, 80-strlen($salt_words));

    foreach ($other_keywords as $key => $value) {
      $other_keywords[$key].= ' '.$salt_words;
    }

    $keywords = array_merge(array($title), $other_keywords);
    $keyword_list = array();
    foreach ($keywords as $keyword) {
      $keyword_list = array_merge($keyword_list, $this->generateKeywords($keyword));
    }
    $CI =& get_instance();
    $CI->db->query('DROP TABLE IF EXISTS tmp_keywords');
    $CI->db->query('CREATE TEMPORARY TABLE tmp_keywords (text char(100), competition DECIMAL(3,2), monthly_search int(11), words int(2) ) ENGINE=MEMORY');
    $CI->db->insert_batch('tmp_keywords', $keyword_list);

    //do filtering here.
    $nameFilter = 'text LIKE "%'.$titleWords[0].'%" ';
    for($i = 1; $i<count($titleWords); $i++)
    {
      $nameFilter.= 'OR text LIKE "%'.$titleWords[$i].'%" ';
    }

    $CI->db->where(array('words >' => 2, 'competition >=' => 0, 'monthly_search >=' => 1))
             ->where('('.$nameFilter.')');

    $keyword_list = $CI->db->order_by('competition ASC, monthly_search DESC, words DESC')->group_by('text')->limit($max_keywords)->get('tmp_keywords')->result();
    $CI->db->query('DROP TABLE tmp_keywords');

    return $keyword_list;
  }
}

?>
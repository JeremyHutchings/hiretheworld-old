"""Outputs the html for the niche landing page.

Intended to be run locally, on an up to date database
to generate the HTML content, which is then included
in the actual page; not to be run on the live server.
This is for auto-generating static content, not dynamic.

"""

import pymysql, ConfigParser, sys, os 
config = ConfigParser.ConfigParser()
config.read(sys.argv[1])


# get calling paramters
if len(sys.argv) != 2: 
    print 'Usage: %s <config_file_name>' % sys.argv[0]
    sys.exit(1)

page_title = config.get('PAGE_INFO', 'page_title');
page_description = config.get('PAGE_INFO', 'page_description');
current = config.get('PAGE_INFO', 'current');
category = config.get('PAGE_INFO', 'category');


first_header = config.get('HEADER', 'first_header')
second_header = config.get('HEADER', 'second_header')
content_block_1 = config.get('CONTENT', 'content_block_1')
content_block_2 = config.get('CONTENT', 'content_block_2')
content_block_3 = config.get('CONTENT', 'content_block_3')
content_block_4 = config.get('CONTENT', 'content_block_4')
content_block_5 = config.get('CONTENT', 'content_block_5')
content_block_6 = config.get('CONTENT', 'content_block_6')
list_item_1 = config.get('LIST', 'list_item_1')
list_item_2 = config.get('LIST', 'list_item_2')
list_item_3 = config.get('LIST', 'list_item_3')
content_block_3 = config.get('CONTENT', 'content_block_3')
content_block_4 = config.get('CONTENT', 'content_block_4')
content_block_5 = config.get('CONTENT', 'content_block_5')
content_block_6 = config.get('CONTENT', 'content_block_6')
category = config.get('CATEGORY', 'category')
contest_ids = config.get('CONTESTS', 'ids')

conn = pymysql.connect (host = "localhost", user = "root", passwd = "", db = "htw")
cursor = conn.cursor ()

# Get contenst names for contest id list passed in
contest_names_sql = 'SELECT id, name FROM dt_projects WHERE id in (%s)' % (contest_ids)

cursor.execute (contest_names_sql)
r_names = cursor.fetchall()

print """<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
 <html xmlns="http://www.w3.org/1999/xhtml"
      xmlns:og="http://ogp.me/ns#"
      xmlns:fb="http://www.facebook.com/2008/fbml"
      xml:lang="en" lang="en">

  <head>
  <?
    $page_title = "%s";
    $page_description = "%s";
    $current = '%s';
    $category = '%s';

    include('mkt/static/includes/common-meta-tags.php');
  ?>
  </head>""" % (page_title, page_description, current, category)
  
print """<body <?= $corp_microdata ?>>
    <? include('mkt/static/includes/header.php'); ?>
    <div id="content" class="how-it-works contests">
      <div class="container">
        <div class="span-24 center">
          <h2 class="sub">%s</h2>
          <h1>%s</h1>
        </div>""" % (first_header, second_header)

print """        <div class="span-10 append-1">
          <p class="small prepend-top">%s</p>
          <p class="small">%s</p>""" % (content_block_1, content_block_2)

print """          <p class="small">Using the HiretheWorld process means:</p>
          <ul class="small">
            <li>%s</li>
            <li>%s</li>
            <li>%s</li>
          </ul>""" % (list_item_1, list_item_2, list_item_3)

print """        </div>
        <div class="span-13 last prepend-top center">
          <img src="<?=$img_path?>/how-it-works/design/book-cover-contests/book-cover-design-contest-entries.png" alt="Book Cover Design Contest in action, showing a few of the the designers entries, with the best book covers rated higher." width="480px" height="321px" />
          <div class="quiet prepend-top">
            <p class="small">As featured in:<br/>
            <img src="/mkt/images/generic/as-featured-in.png"/>
            </p>
          </div>
        </div>"""

print """        <div class="span-18 center prepend-3 prepend-top">
          <p>%s</p>
            <h2>Join our thousands of satisfied customers...</h2>
          <div class="button-container short"><a href="/users/register/?register_action=start-a-contest" class="action-right large long">Get Your Perfect %s Now!</a></div>
        </div>""" % (content_block_3, category.title())

print """        <div class="mini-how-it-works button-container silver span-24 append-bottom">
          <div class="top span-24">
            <h3 class="small">You can run a %s design contests in three simple steps:</h3>
            <img src="<?=$img_path?>/satisfaction-guarantee.png" class="guarantee" alt="100%% satisfaction guarantee by HiretheWorld" />
          </div>
          <div class="bottom span-24">
            <ol>
              <li>
                <div class="number">1</div>
                <div class="text">%s
                </div>
              </li>
              <li>
                <div class="number">2</div>
                <div class="text">%s
                </div>
              </li>
              <li>
                <div class="number">3</div>
                <div class="text">%s
                </div>
              </li>
            </ol>
          </div>
        </div>""" % (category.title(), content_block_4, content_block_5, content_block_6)

print """        <div class="span-24 center">
          <h2>Take a look at some of our successful %s contests!</h2>
        </div>
        <div class="span-24 center screenshots">
          <div class="two">"""
         
for r_name in r_names:
    c_id = r_name[0]
    c_name = r_name[1]
    print '<a href="/designtourney/project/%s/entries/%d/"><img src="<?=$img_path?>/mkt/images/how-it-works/contests/samples/view_contest_%d.png" alt="%s Design For %s" width="208px" height="227px" class="screenshot" /></a>' % (c_name, c_id, c_id, category.title(), c_name.title())


print"""
          </div>
        </div>"""

print """        <div class="span-24 questions append-bottom prepend-top">
          <h3>Frequently Asked Questions regarding our %s design process:</h3>
          <div class="span-12 append-bottom">
            <strong>Can I use the same process for more than just %s design?</strong><br />
            <span class="blue-exclamation">Yes!</span>
            Many happy customers use the same simple process to create great flyers, promotional posters and websites. Check out other types of graphic design contests below.
          </div>
          <div class="span-12 last append-bottom">
            <strong>How many design entries will I get to choose from?</strong><br />
            At the moment we average over 125 designs per contest. This number varies depending on the prize amount and goes up dramatically if you are actively providing quality feedback. More feedback = more designs!
          </div>
          <div class="span-12">
            <strong>If I just want to work with one designer, is that ok?</strong><br />
            <span class="blue-exclamation">Yes!</span>
            If you have a favorite graphic designer that you would like to have dedicate his full time to your %s project, you can do that by either hiring them directly via their profile or by posting a job and inviting them to apply.
          </div>
          <div class="span-12 last">
            <strong>I really like a specific concept, but need to get a few tweaks done... is that ok?</strong><br />
            <span class="blue-exclamation">Yes!</span>
            After you select the winner of your contest you can ask for finishing touches from the winning designer until you are 100%% satisfied.
          </div>
        </div>""" % (category.title(), category, category)

print """        <div class="center">
          <a href="/users/register/?register_action=start-a-contest" class="action large">Get Your Perfect %s Now!</a>
        </div>""" % (category.title())

print """        <? include('mkt/static/includes/did-you-know-design.php'); ?>

      </div> <!-- end container  -->

    </div>
    <? include('mkt/static/includes/footer.php'); ?>
  </body>
</html>"""         

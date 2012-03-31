"""Outputs the html for the niche landing page.

Intended to be run locally, on an up to date database
to generate the HTML content, which is then included
in the actual page; not to be run on the live server.
This is for auto-generating static content, not dynamic.

"""

import pymysql
import ConfigParser
import sys
# import os
import re


# get calling paramters
if len(sys.argv) < 2:
    print 'Usage: %s <config_file_name>' % sys.argv[0]
    sys.exit(1)

config = ConfigParser.ConfigParser()
config.read(sys.argv[1])

# Get directory for includes
if len(sys.argv) >= 3:
    directory = "/%s/"% (sys.argv[1])
else:
  directory = ""

# set page metadata from config file
page_title = config.get('PAGE_INFO', 'page_title').strip('"')
page_description = config.get('PAGE_INFO', 'page_description').strip('"')
current = config.get('PAGE_INFO', 'current').strip('"')
category = config.get('PAGE_INFO', 'category').strip('"')


# set page content from config file
first_header = config.get('HEADER', 'first_header').strip('"')
second_header = config.get('HEADER', 'second_header').strip('"')
header_style = int(config.get('HEADER', 'header_style').strip('"'))
content_block_1 = config.get('CONTENT', 'content_block_1').strip('"')
content_block_2 = config.get('CONTENT', 'content_block_2').strip('"')
content_block_3 = config.get('CONTENT', 'content_block_3').strip('"')
content_block_middle = config.get('CONTENT', 'content_block_middle').strip('"')
content_block_step_1 = config.get('CONTENT', 'content_block_step_1').strip('"')
content_block_step_2 = config.get('CONTENT', 'content_block_step_2').strip('"')
content_block_step_3 = config.get('CONTENT', 'content_block_step_3').strip('"')
image = config.get('MAIN_IMAGE', 'image').strip('"')
alt_text = config.get('MAIN_IMAGE', 'alt_text').strip('"')

# set flags for displaying certain sections from config file
start_contest_now = config.get('CONTENT_FLAGS', 'start_contest_now').strip('"')
get_now_button_1 = config.get('CONTENT_FLAGS', 'get_now_button_1').strip('"')
three_simple_steps = config.get('CONTENT_FLAGS', 'three_simple_steps').strip('"')
contest_samples = config.get('CONTENT_FLAGS', 'contest_samples').strip('"')
under_samples_tagline = config.get('CONTENT_FLAGS', 'under_samples_tagline').strip('"')
great_designs = config.get('CONTENT_FLAGS', 'great_designs').strip('"')
recent_contests = config.get('CONTENT_FLAGS', 'recent_contests').strip('"')
faq = config.get('CONTENT_FLAGS', 'faq').strip('"')
get_now_button_2 = config.get('CONTENT_FLAGS', 'get_now_button_2').strip('"')

# set number of list items and their content from config file
list_items_count = int(config.get('LIST', 'list_items_count').strip('"'))
list_items = []

for i in range(0, list_items_count):
    list_items.append(config.get('LIST', 'list_item[%d]' % i).strip('"'))

# set niche category name and contest ids from config file
category_text = config.get('CATEGORY', 'category_text').strip('"')
contest_ids = config.get('CONTESTS', 'ids').strip('"')

# connect to the database
conn = pymysql.connect(host="localhost", user="root", passwd="", db="htw")
cursor = conn.cursor()

# Get contest names for contest id list passed in
contest_names_sql = 'SELECT id, name FROM dt_projects WHERE id in (%s) ORDER BY id DESC' % (contest_ids)

cursor.execute(contest_names_sql)
r_names = cursor.fetchall()


# function takes string contest name and returns string usable in making contest URL
def url_title(str, separator='dash', lowercase=False):
    if separator == 'dash':
        search = '_'
        replace = '-'
    else:
        search = '-'
        replace = '_'

    trans = {'&\#\d+?;': '', '&\S+?;': '', '[^a-zA-Z0-9._\- ]': '', '\s+': replace, replace + '+': replace, replace + '$': replace, '^' + replace: replace, '\.+$': ''}

    for key in trans:
        str = re.sub(key, trans[key], str)

    if (lowercase == True):
        str = str.lower()

    return str.decode('string_escape').strip()

# begin printing of XHTML to display webpage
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

  <link rel="stylesheet" href="/mkt/css/did-you-know.css" type="text/css" />
  </head>""" % (page_title, page_description, current, category)

print """
  <body <?= $corp_microdata ?>>
    <? include('mkt/static/includes/header.php'); ?>
    <div id="content" class="how-it-works contests">
      <div class="container">
        <div class="span-24 center">"""

# display heading corresponding to value of header_style
if header_style == 1:
    print """          <h1>%s</h1>
          <p>%s</p>
        </div>""" % (first_header, second_header)
else:
    print """          <h2 class="sub">%s</h2>
          <h1>%s</h1>
        </div>""" % (first_header, second_header)

print """
    <div class="span-10 append-1">"""
# display content pargraphs if string value is not empty
if content_block_1 != '':
    print """          <p class="small prepend-top">%s</p>""" % (content_block_1)
if content_block_2 != '':
    print """          <p class="small">%s</p>""" % (content_block_2)
if content_block_3 != '':
    print """          <p class="small">%s</p>""" % (content_block_3)

print """
          <p class="small">Using the HiretheWorld process means:</p>
          <ul class="small">"""
# display checklist items
for i in range(0, list_items_count):
    print   """            <li>%s</li>""" % (list_items[i])

print """           </ul>

      </div>
        <div class="span-13 last prepend-top center">"""
if image != '':
    print """
            <img src="<?=$img_path?>%s" alt="%s" />""" % (image, alt_text)
else:
    print """
            <img src="<?=$img_path?>/does-not-exist.png" alt="%s" width="480px" height="321px" />""" % (alt_text)
# display "Start Your Contest Now" button if value set to 'true'
if start_contest_now == 'true':
    print """          <div class="button-container short"><a href="/users/register/?register_action=start-a-contest" class="action-right large">Start Your Contest Now</a></div>"""
print """          <div class="quiet prepend-top">
            <p class="small">As featured in:<br/>
            <img src="<?=$img_path?>/generic/as-featured-in.png"/>
            </p>
          </div>
        </div>"""

print """
         <div class="span-18 center prepend-3 prepend-top">"""
# display middle content paragraph if value set to 'true'
if content_block_middle != '':
    print """
          <p>%s</p>""" % (content_block_middle)
# display first "Get Your Perfect _____ Button if value set to 'true'
if get_now_button_1 == 'true':
    print """              <h2>Join our thousands of satisfied customers...</h2>
          <div class="button-container short"><a href="/users/register/?register_action=start-a-contest" class="action-right large long">Get Your Perfect %s Now!</a></div>""" % (category_text.title())
print """
         </div>"""

# display the three simple steps section if value set to 'true'
if three_simple_steps == 'true':
    print """
        <div class="mini-how-it-works button-container silver span-24 append-bottom">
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
        </div>""" % (category_text.title(), content_block_step_1, content_block_step_2, content_block_step_3)

if contest_samples == 'true':
    print """
          <div class="span-24 center">
            <h2>Take a look at some of our successful %s design contests!</h2>
          </div>
          <div class="span-24 center screenshots">""" % (category_text.title())

    count = len(r_names)
    if count > 8:
      count = 8

    # sets proper css class depending on number of contest samples
    if count % 4 == 0 or count > 6:
        print """           <div>"""
        mod = 4
    else:
        print """           <div class="three">"""
        mod = 3

    # display contest samples
    counter = 0

    for r_name in r_names:
      if counter >= count:
        break

      c_id = r_name[0]
      c_name = r_name[1]
      if len(r_name) < 2:
        continue

      classes = ""

      if counter % mod == mod-1:
        classes = "last"

      if counter % mod == 0:
        classes = "first"


      print '            <a href="/designtourney/project/%s/entries/%d/"><img src="<?=$img_path?>/how-it-works/contests/samples/view_contest_%d.png" alt="%s Design for %s" width="208px" height="227px" class="screenshot %s" /></a>' % (url_title(c_name), c_id, c_id, category_text.title(), c_name.title(), classes)
      counter = counter + 1

    print"""</div>
          </div>"""

# display tagline to go under contest samples if value set to 'true'
if under_samples_tagline == 'true':
    print """        <div class="span-24 center">
          <h4 class="large">This is the best way to have a custom %s designed.</h4>
          <h5 class="large">We eliminate the risk and make the process a lot of fun!</h5>
          <div class="button-container center">
            <a href="/users/register/?register_action=start-a-contest" class="action-right large long">Start Your Contest Now</a>
          </div>
        </div>""" % (category_text)

if great_designs == 'true':
    print """
          <div class="span-24 examples">
            <h3>Great Logo Designs Purchased Through the Logo Contest Process:</h3>
            <div class="span-12 example-logo">
              <a href="/designtourney/project/Goldy-Toys-Logo/entries/434">
                <img src="<?=$img_path?>/generic/case-studies-goldytoys.png"/>
              </a>
            </div>
            <div class="span-12 example-logo last">
              <a href="/designtourney/project/Logo-for-online-retail-aggregator-website/entries/573">
                <img src="<?=$img_path?>/generic/case-studies-lovethestore.png"/>
              </a>
              </a>
            </div>
            <div class="span-12 example-logo">
              <a href="/designtourney/project/Whistler-Capital-Conference/entries/372/">
                <img src="<?=$img_path?>/generic/case-studies-WhistlerConference.png"/>
              </a>
            </div>
            <div class="span-12 example-logo last">
              <a href="/designtourney/project/Music-of-the-Nineties-Logo/entries/386">
                <img src="<?=$img_path?>/generic/case-studies-musicofthe90s.png"/>
              </a>
            </div>
          </div>"""

# include a list of randomised design contests if value set to 'true'
if recent_contests == 'true':
    print"""        <div class="span-24 recent-contests append-bottom">
            <h3>Recent Graphic Design Contests</h3>
            <? include('mkt/static/%sincludes/contests/sample-contests-list-%s.php'); ?>
          </div>""" % (directory, category)

print"""    <? include('mkt/static/includes/did-you-know-design.php'); ?> """

# display FAQ section if value set to 'true'
if faq == 'true':
    print """
             <div class="span-24 questions append-bottom prepend-top">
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
            </div>""" % (category_text, category_text, category_text)

# display second "Get Your Perfect _____ Button if value set to 'true'
if get_now_button_2 == 'true':
    print """
        <div class="center">
          <a href="/users/register/?register_action=start-a-contest" class="action large">Get Your Perfect %s Now!</a>
        </div>""" % (category_text.title())

print """
      </div> <!-- end container  -->

    </div>
    <? include('mkt/static/includes/footer.php'); ?>
  </body>
</html>"""

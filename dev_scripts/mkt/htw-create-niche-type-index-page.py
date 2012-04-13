"""Outputs the html for the niche landing page.

Intended to be run locally, on an up to date database
to generate the HTML content, which is then included
in the actual page; not to be run on the live server.
This is for auto-generating static content, not dynamic.

"""

import pymysql
import ConfigParser
import sys
import re

# get calling paramters
if len(sys.argv) < 2:
    print 'Usage: %s <niche_type_id> <location_to_ini_files_(optional)>' % sys.argv[0]
    sys.exit(1)

# get niche type id
niche_type_id = int(sys.argv[1])

# connect to the database
conn = pymysql.connect(host="localhost", user="root", passwd="", db="htw")
cursor = conn.cursor()

# get niche type name
niche_type_name_sql = 'SELECT mkt_metadata_niche_type FROM mkt_metadata_niches_types WHERE id in (%s)' % (niche_type_id)

# get list of niches to include
niches_sql = 'SELECT DISTINCT n.id, n.niche_name FROM mkt_metadata_niches AS n INNER JOIN mkt_metadata_niche_landing_pages AS l ON l.niche = n.id WHERE n.niche_type in (%d);' % (niche_type_id)

cursor.execute(niche_type_name_sql)
types_results = cursor.fetchall()

cursor.execute(niches_sql)
niche_results = cursor.fetchall()

# set variables
for r in types_results:
  page_title = "Browse By %s" % (r[0])
  page_description = "Browse Page for %s" % (r[0])

if len(sys.argv) >= 3:
  ini_location = sys.argv[2]
else:
  ini_location = 'landing-pages/'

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

    include('mkt/static/includes/common-meta-tags.php');
  ?>

  <link rel="stylesheet" href="/mkt/css/did-you-know.css" type="text/css" />
  </head>""" % (page_title, page_description)

print """
  <body <?= $corp_microdata ?>>
    <? include('mkt/static/includes/header.php'); ?>
    <div id="content" class="how-it-works contests">
      <div class="container">
        <div class="span-24">
          <h1>Browse By %s</h1>""" % (r[0])
for r in niche_results:
  # get list of landing pages to include
  landing_pages_sql = 'SELECT display_name, url_file_name, ini_file_name FROM mkt_metadata_niche_landing_pages WHERE niche in (%d);' % (r[0])
  cursor.execute(landing_pages_sql)
  landing_pages_results = cursor.fetchall()

  print """
          <br />
          <div class="prepend-top">
            <h2 class="span-24 center">%s</h2>
            <img src="http://dummyimage.com/150x150/000/fff" class="left sapn-5"/>
            <div class="right span-19">
    """ % (r[1])
  for r2 in landing_pages_results:
    config = ConfigParser.ConfigParser()
    config.read("%s%s" % (ini_location, r2[2]))
    print """
              <div class="append-bottom align-left">
                <a href="<?= site_url('%s') ?>">
                  <h3>%s</h3>
                  <p class="small">%s</p>
                </a>
              </div>
    """ % (r2[1], r2[0], config.get('PAGE_INFO', 'page_description').strip('"'))

  print """
            </div>
          </div>
          """

print """
        </div>
      </div> <!-- end container  -->

    </div>
    <? include('mkt/static/includes/footer.php'); ?>
  </body>
</html>"""

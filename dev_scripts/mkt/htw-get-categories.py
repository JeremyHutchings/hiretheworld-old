"""Outputs the HTML required for the content of the mkt wrapper pricing page.

Intended to be run locally, on an up to date database
to generate the HTML content, which is then inculded
in the actual page; not to be run on the live server.
This is for auto-generating static content, not dynamic.

"""

import sys
import pymysql

# get calling paramters
# if len(sys.argv) != 2:
#     print 'Usage: ' % sys.argv[0]
#     sys.exit(1)

# types: design = 3, idea = 8
# current_type = int(sys.argv[1])

conn = pymysql.connect(host="localhost", user="root", passwd="", db="htw")
cursor = conn.cursor()

# Get categories for current_type contests
categories_sql = """select
    id,
    name
    from categories
    where fr_ready = 1
    order by id asc;"""

cursor.execute(categories_sql)
cats = cursor.fetchall()
subcats = []
print '<select id="category_id" class="description_field" name="category_id">'
print '  <option value="" selected="selected">Select a Category</option>'
# loop through each category and fetch project types; output each
for cat in cats:

    cat_id = cat[0]
    name = cat[1]

    print '  <option value="%d">%s</option>' % (cat_id, name)

    subcats_sql = """select
    id,
    question,
    category_id
    from suggested_jobs
    where category_id = %d
    order by id asc;""" % (cat_id)

    cursor.execute(subcats_sql)
    subcats.append(cursor.fetchall())

print '</select>'

for subcatlist in subcats:
    print '<select id="suggested_job_id_%s" class="description_field sub_job hidden">' % subcatlist[0][2]
    print '  <option value="" selected="selected">Select a Job</option>'

    for subcat in subcatlist:

        subcat_id = subcat[0]
        subcat_name = subcat[1]

        print '  <option value="%d">%s</option>' % (subcat_id, subcat_name)

    print '</select>'


cursor.close()
conn.close()

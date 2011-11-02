"""Outputs the HTML required for the content of the mkt wrapper pricing page.

Intended to be run locally, on an up to date database
to generate the HTML content, which is then inculded
in the actual page; not to be run on the live server.
This is for auto-generating static content, not dynamic.

"""

import sys
import pymysql
from cgi import escape

# get calling paramters
if len(sys.argv) != 2:
    print 'Usage: %s <project_type_id>' % sys.argv[0]
    sys.exit(1)

# types: design = 3, idea = 8
current_type = int(sys.argv[1])

conn = pymysql.connect(host="localhost", user="root", passwd="", db="htw")
cursor = conn.cursor()

# Get categories for current_type contests
types_sql = """select
    c.id,
    c.name as category,
    count(*) as total_contests
    from dt_project_types as dt_pt
    inner join categories as c on dt_pt.category_id = c.id
    inner join dt_projects as dt_p on dt_pt.id = dt_p.project_type_id
    where c.type = %d
    group by c.id
    order by total_contests desc, minimum_price desc;""" % current_type

cursor.execute(types_sql)
r_types = cursor.fetchall()

# loop through each category and fetch project types; output each
for r_type in r_types:

    cat_id = r_type[0]
    category = r_type[1]

    print '<div class="span-24 pricing-box last">'
    print '  <div class="span-3 tab"><h3>%s</h3></div>' % category
    print '  <div class="span-21 last">'

    project_types_sql = """SELECT DISTINCT
        dt_pt.id as id,
        dt_pt.name AS project_type,
        dt_pt.description,
        CAST(dt_pt.minimum_price + budget.fee AS UNSIGNED INTEGER) AS minimum_price,
        (SELECT COUNT(*) FROM dt_projects WHERE dt_projects.project_type_id = dt_pt.id) AS total_contests
        FROM dt_project_types AS dt_pt
        INNER JOIN categories AS c ON dt_pt.category_id = c.id
        INNER JOIN contest_budget_types_features_project_types AS budget_feat ON dt_pt.id = budget_feat.project_type_id
        INNER JOIN contest_budget_types AS budget ON budget.id = budget_feat.contest_budget_type_id
        WHERE c.type = %d
        AND c.id = %d
        AND budget.end_date IS NULL
        AND budget.name = 'budget'
        ORDER BY total_contests DESC, minimum_price DESC;""" % (current_type, cat_id)

    cursor.execute(project_types_sql)
    r_project_types = cursor.fetchall()

    for r_pt in r_project_types:
        pt_id = int(str(r_pt[0]))
        name = escape(r_pt[1])
        name_l = name.lower()
        description = escape(r_pt[2])
        min_price = int(str(r_pt[3]))

        if name_l[0] in "aeiou":
            a_an = 'an'
        else:
            a_an = 'a'

        print '  <div class="price-item">'
        print '    <h4>%s</h4>' % name
        print '    <p>%s, starting at $%d.</p>' % (description, min_price)
        if current_type == 8:
            # idea contests
            print '    <a href="/idea-contests/projects/new/" class="action small go-right">start %s %s contest</a>' % (a_an, name_l)
        else:
            # design contests
            print '    <a href="/designtourney/projects/new/?pti=%d&amp;step=2" class="action small go-right">start %s %s contest</a>' % (pt_id, a_an, name_l)
        print '  </div>'

    print '  </div>'
    print '</div><!-- end pricing box -->'
    print

cursor.close()
conn.close()

"""Outputs the HTML required for the content of the mkt wrapper pricing page.

Intended to be run locally, on an up to date database
to generate the HTML content, which is then inculded
in the actual page; not to be run on the live server.
This is for auto-generating static content, not dynamic.

"""

import sys, pymysql

# get calling paramters
if len(sys.argv) != 2: 
    print 'Usage: %s <project_type_id>' % sys.argv[0]
    sys.exit(1)

# types: design = 3, idea = 8
current_type = int(sys.argv[1])

conn = pymysql.connect (host = "localhost", user = "root", passwd = "", db = "htw")
cursor = conn.cursor ()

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

cursor.execute (types_sql)
r_types = cursor.fetchall ()

# loop through each category and fetch project types; output each
for r_type in r_types:

    pt_cat_id = r_type[0]
    pt_category = r_type[1]

    print '<div class="span-24 pricing-box last">'
    print '  <div class="span-3 tab"><h3>%s</h3></div>' % pt_category
    print '  <div class="span-21 last">'

    project_types_sql = """SELECT DISTINCT
        dt_pt.name AS project_type, 
        dt_pt.description, 
        dt_pt.minimum_price + budget.fee AS minimum_price,
        (SELECT COUNT(*) FROM dt_projects WHERE dt_projects.project_type_id = dt_pt.id) AS total_contests
        FROM dt_project_types AS dt_pt 
        INNER JOIN categories AS c ON dt_pt.category_id = c.id 
        INNER JOIN contest_budget_types_features_project_types AS budget_feat ON dt_pt.id = budget_feat.project_type_id
        INNER JOIN contest_budget_types AS budget ON budget.id = budget_feat.contest_budget_type_id
        WHERE c.type = %d
        AND c.id = %d
        AND budget.end_date IS NULL 
        AND budget.name = 'budget'
        ORDER BY total_contests DESC, minimum_price DESC;""" % (current_type, pt_cat_id)

    cursor.execute (project_types_sql)
    r_project_types = cursor.fetchall ()

    for r_pt in r_project_types:
        pt_name = r_pt[0]
        pt_description = r_pt[1]
        pt_min_price = r_pt[2]

        if pt_name[0].lower() in "aeiou":
            a_an = 'an'
        else:
            a_an = 'a'

        print '  <div class="price-item">'
        print '    <h4>%s</h4>' % pt_name
        print '    <p>%s, starting at $%d.</p>' % (pt_description, pt_min_price)
        print '    <a href="/users/register/?register_action=start-a-contest" class="action small go-right">start %s %s contest</a>' % (a_an, pt_name.lower())
        print '  </div>'

    print '  </div>'
    print '</div><!-- end pricing box -->'
    print

cursor.close ()
conn.close ()

import random, MySQLdb

conn = MySQLdb.connect (host = "localhost", user = "root", passwd = "", db = "htw_p2p")
cursor = conn.cursor ()

contest_list_sql = """select
    c.id
    from dt_projects as c
    where c.mkt_material = 1"""

cursor.execute (contest_list_sql)
results = cursor.fetchall ()

contest_ids = []

for id in results:
  contest_ids.append (str(id[0]))

selected_ids = random.sample (contest_ids, 10)
selected_ids = ','.join (selected_ids)

print selected_ids

cursor.close ()
conn.close ()

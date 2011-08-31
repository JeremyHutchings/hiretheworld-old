import sys, MySQLdb

conn = MySQLdb.connect (host = "localhost", user = "root", passwd = "", db = "htw_p2p")
cursor = conn.cursor ()

contest_list_sql = """select
    c.id
    from dt_projects as c
    where c.mkt_material = 1"""

cursor.execute (contest_list_sql)
contest_ids = cursor.fetchall ()

for id in contest_ids:
  print id

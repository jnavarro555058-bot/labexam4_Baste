import sqlite3
import json

conn = sqlite3.connect('database/database.sqlite')
cur = conn.cursor()
cur.execute('SELECT id, username, email, password FROM users LIMIT 5')
rows = cur.fetchall()
print(json.dumps(rows, indent=2))
conn.close()

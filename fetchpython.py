import mysql.connector

# Connect to the database
conn = mysql.connector.connect(
    host="localhost",
    user="root",
    password="",
    database="project"
)

cursor = conn.cursor()

# Execute query
cursor.execute("SELECT * FROM `courses`")

# Fetch all rows
rows = cursor.fetchall()

# Print the data
for row in rows:
    print(row)

# Close connection
cursor.close()
conn.close()

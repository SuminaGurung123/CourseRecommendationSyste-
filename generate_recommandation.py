import mysql.connector
import pandas as pd

# Connect to MySQL Database
conn = mysql.connector.connect(
    host="localhost",
    user="root",
    password="",
    database="project"
)

# Fetch the most recent row
query = "SELECT * FROM courses ORDER BY id DESC LIMIT 1;"
df = pd.read_sql(query, conn)
conn.close()

# Get the full course title (exact match to HTML)
recommended_course = df.loc[0, 'category'].strip()

# Write to JS file
with open("static/recommend.js", "w") as f:
    f.write(f'localStorage.setItem("recommendedCourse", "{recommended_course}");')

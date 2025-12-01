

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
query = "SELECT * FROM courses ORDER BY id DESC LIMIT 2;"
df = pd.read_sql(query, conn)

# Close the connection
conn.close()

# Display result
# print(df'category'))

category_value = df.loc[0, 'category']

# Split the value into words and fetch the first word
first_word = category_value.split()[0]

# Display the result
print( first_word)

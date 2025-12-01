
<?php
 $hostname = "localhost";
 $username = "root";
$password = "";
$dbname = "project";

$con=mysqli_connect($hostname,$username,$password,$dbname);

if($con){
    echo "Connection Successfull";
}
else{
    die(mysqli_error($con));
}

?>

# import mysql.connector

# # Establish a connection
# conn = mysql.connector.connect(
#     host="localhost",         # Change to your MySQL server host
#     user="root",     # Your MySQL username
#     password="", # Your MySQL password
#     database="project"  # Your database name
# )

# # Create a cursor object to interact with the database
# cursor = conn.cursor()

# # Example: Create a table
# # cursor.execute('''CREATE TABLE IF NOT EXISTS users (
# #                     id INT AUTO_INCREMENT PRIMARY KEY,
# #                     name VARCHAR(100),
# #                     age INT)''')

# # # Insert a record
# # cursor.execute("INSERT INTO users (name, age) VALUES (%s, %s)", ("Alice", 25))

# # # Commit changes to the database
# # conn.commit()

# # # Retrieve and print data
# # cursor.execute("SELECT * FROM users")
# # for row in cursor.fetchall():
# #     print(row)

# # Close connection
# conn.close()

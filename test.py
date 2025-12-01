import mysql.connector

def recommend_course(selected_category):
    # Connect to MySQL database
    conn = mysql.connector.connect(
        host="localhost",
        user="root",
        password="",
        database="project"
    )
    cursor = conn.cursor()

    # Query course for selected category
    query = "SELECT title, instructor, price, duration, description, filename FROM courses WHERE category = %s LIMIT 1"
    cursor.execute(query, (selected_category,))
    course = cursor.fetchone()

    cursor.close()
    conn.close()

    if course:
        title, instructor, price, duration, description, filename = course
        # Return the course info or filename for redirection
        return {
            "title": title,
            "instructor": instructor,
            "price": price,
            "duration": duration,
            "description": description,
            "filename": filename
        }
    else:
        return None

# Example usage:
if __name__ == "__main__":
    category_input = input("Enter your course category (e.g., 'Web Development'): ")
    course_info = recommend_course(category_input)

    if course_info:
        print(f"Recommended Course: {course_info['title']}")
        print(f"Instructor: {course_info['instructor']}")
        print(f"Price: Rs{course_info['price']}")
        print(f"Duration: {course_info['duration']}")
        print(f"Description: {course_info['description']}")
        print(f"Redirect to: {course_info['filename']} (your course info page)")
    else:
        print("Sorry, no course found for this category.")

import pymysql
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.metrics.pairwise import cosine_similarity

# Connect to MySQL
connection = pymysql.connect(host='localhost', user='root', password='', database='your_db')
cursor = connection.cursor(pymysql.cursors.DictCursor)

# Fetch all courses
cursor.execute("SELECT * FROM courses")
courses = cursor.fetchall()

# Sample user input (you'll get this from the database/form submission)
user_input = {
    "category": "Data Science",
    "level": "Beginner",
    "duration": "Medium",
    "language": "Python",
    "learning_style": "hands-on",
    "expectation": "Gain pratical skills",
    "open_text": """I'm excited about AI, I love solving healthcare-related problems,
                    I'd like to build a disease predictor using machine learning and Python.
                    My career goal is to become a data scientist."""
}

# Combine course features into a string
def combine_features(course):
    return f"{course['category']} {course['level']} {course['duration']} {course['language']} {course['learning_style']} {course['expectation']} {course['description']}"

course_texts = [combine_features(course) for course in courses]

# Add user input as a new document
user_doc = f"{user_input['category']} {user_input['level']} {user_input['duration']} {user_input['language']} {user_input['learning_style']} {user_input['expectation']} {user_input['open_text']}"
all_texts = course_texts + [user_doc]

# Use TF-IDF to compare similarity
vectorizer = TfidfVectorizer()
tfidf_matrix = vectorizer.fit_transform(all_texts)
cosine_sim = cosine_similarity(tfidf_matrix[-1:], tfidf_matrix[:-1])

# Find top match
most_similar_idx = cosine_sim[0].argmax()
best_course = courses[most_similar_idx]

print("Recommended Course:", best_course['title'])


def suggest_course(answers):
    """
    Suggests a course based on a single answer from the user.

    Args:
        answers (dict): A dictionary containing the user's answer.

    Returns:
        str: A suggested course based on the single answer.
    """

    answer = answers.get("answer", "")  # Assuming the single answer is stored with key "answer"

    if "Beginning_level" in answer:
        return "Introduction to Computer Science"
    elif "some_expreince" in answer:
        return "Intermediate Python Programming"
    elif "web_development" in answer:
        return "Web Development Fundamentals"
    elif "game_development" in answer:
        return "Game Development with Unity"
    elif "Data_science" in answer:
        return "Introduction to Data Science"
    elif "Cyber_security" in answer:
        return "Cybersecurity Essentials"
    elif "HTML" in answer or "CSS" in answer or "JavaScript" in answer:
        return "Front-End Web Development"
    elif "Build a strong foundation in IT concepts" in answer:
        return "IT Foundations"
    elif "Gain practical skills" in answer:
        return "Practical IT Skills Workshop"
    elif "Advance in my current career" in answer:
        return "Advanced IT Career Development"
    elif "data analysis" in answer:
        return "Data Analysis with Python"
    elif "AI AND ML" in answer:
        return "Introduction to AI and Machine Learning"
    elif "cloud computing" in answer:
        return "Cloud Computing Fundamentals"
    else:
        return "General IT Course"  # Default if no match is found


# Example Usage (replace with your form data retrieval):
answers = {"answer": "Cyber_security"}  # Simulating a single answer

suggested_course = suggest_course(answers)
print(f"Suggested Course: {suggested_course}")
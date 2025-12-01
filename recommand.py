#!/usr/bin/env python3

import cgi
import cgitb
cgitb.enable()

print("Content-Type: text/html\n")

form = cgi.FieldStorage()

# Example form fields expected: skill, interest, goal
skill = form.getvalue('skill')  # beginner, intermediate, advanced
interest = form.getvalue('interest')  # programming, security, ai, etc.
goal = form.getvalue('goal')  # job, research, build_project, etc.

# Rule-based decision system
def recommend_course(skill, interest, goal):
    if skill == "beginner":
        if interest == "programming":
            return "Intro to Programming"
        elif interest == "web":
            return "Web Development"
        elif interest == "security":
            return "Cybersecurity Fundamentals"
        elif interest == "data":
            return "Data Science with Python"
    elif skill == "intermediate":
        if interest == "ai":
            return "Machine Learning"
        elif interest == "cloud":
            return "Cloud Computing"
        elif interest == "devops":
            return "DevOps Essentials"
        elif interest == "uiux":
            return "UI/UX Design"
    elif skill == "advanced":
        if interest == "ai" and goal == "research":
            return "Artificial Intelligence"
        elif interest == "security":
            return "Network Security"
        elif interest == "bigdata":
            return "Big Data Analytics"
        elif interest == "blockchain":
            return "Blockchain Basics"
    
    return "Intro to Programming"  # default fallback

recommended_course = recommend_course(skill, interest, goal)

# Pass recommendation to HTML using localStorage
print(f"""
<script>
    localStorage.setItem("recommendedCourse", "{recommended_course}");
    window.location.href = "/suggest.html";
</script>
""")

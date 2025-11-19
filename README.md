 Smart-study-planner
The Smart Study Planner is a web-based application designed to help students manage their study schedules effectively. It allows users to organize tasks, track progress, and set reminders for exams or assignments, making learning more structured and efficient.  

Features
- User registration and login
- Dashboard to view tasks and schedules
- Add, edit, delete study tasks
- Priority and category-based task organization
- Progress tracking and reports
- Responsive design for all devices

Technologies Used
- **Frontend:** HTML, CSS, JavaScript
- **Backend:** PHP
- **Database:** MySQL

 Installation
1. Install XAMPP/WAMP and start Apache & MySQL.
2. Copy the project folder to `htdocs` (XAMPP) or `www` (WAMP).
3. Create a MySQL database (e.g., `study_planner_db`) and import tables if any.
4. Update database connection in `config.php` (or wherever applicable):
   ```php
   $conn = new mysqli("localhost", "root", "", "study_planner_db");

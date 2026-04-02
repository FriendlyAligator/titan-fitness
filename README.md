# 🏋️ Titan Fitness – Full Stack Gym Management & Fitness Platform

🚀 **Live Demo:**
👉 https://titan-fitness-demo.netlify.app/

---

## 📌 Overview

**Titan Fitness** is a full-stack fitness platform designed to provide users with an interactive gym experience. It includes authentication, membership plans, workout resources, and an AI-powered chatbot for guidance.

This project combines **frontend (HTML, CSS)** with **backend technologies (PHP & Flask)** to deliver a complete fitness web application.

---

## ✨ Features

### 🔐 User Authentication

* Secure login system using PHP
* Forgot password functionality
* Session-based authentication

### 🧾 Membership Plans

* Basic Membership
* Premium Membership
* Family Membership

### 🏋️ Fitness Content

* Workout exercises (images & guides)
* Gym-related resources
* Interactive UI for better user experience

### 🤖 AI Chatbot

* Built using Python (Flask)
* Helps users with fitness-related queries
* Multiple chatbot implementations included

### 🎨 UI/UX

* Responsive design
* Clean and modern layout
* Fitness-themed visuals

---

## 🛠️ Tech Stack

### 🌐 Frontend

* HTML5
* CSS3

### ⚙️ Backend

* PHP (Authentication & DB handling)
* Python Flask (Chatbot)

### 🗄️ Database

* MySQL (via PHP connection)

---

## 📁 Project Structure

```
titan-fitness-main/
│
├── Index.html                                   # Landing page
├── login.html / login.php                       # Authentication system
├── forgot.html / forgot_password.php            # Authentication system
├── db_connect.php                               # Database connection
│
├── *.html                                       # Membership & feature pages
├── Style1.css                                   # Styling
│
├── chatbot.py                                   # Python chatbot
├── CHATBOTFLASK.py                              # Flask chatbot backend
├── flaskfront.html                              # Chatbot UI
│
├── images/                                      # Workout & UI images
└── assets/                                      # Media files
```

---

## 🔑 Demo Credentials

Use the following credentials to test the application at login:

* **User ID:** Ruben Saha
* **Password:** `$2y$10$yh0h0R7dnruxoUuFwpBuOef6lxBrfv5VYXbYtcnQs/2...`

---

## ⚙️ Installation & Setup

### 1️⃣ Clone the Repository

```bash
git clone https://github.com/your-username/titan-fitness.git
cd titan-fitness
```

### 2️⃣ Setup PHP Backend

* Install XAMPP / WAMP
* Place project in `htdocs`
* Start Apache & MySQL
* Import database (if provided)
* Update `db_connect.php` credentials

### 3️⃣ Run Flask Chatbot

```bash
pip install flask
python CHATBOTFLASK.py
```

### 4️⃣ Open in Browser

```
http://localhost/titan-fitness-main/Index.html
```

---

## 📊 Key Highlights

* Full-stack integration (Frontend + PHP + Python)
* Real-world fitness application use case
* Authentication + chatbot combination
* Clean UI with multiple features

---

## 🚀 Future Improvements

* Add JWT-based authentication
* Improve chatbot with AI/ML models
* Add user dashboard & progress tracking
* Deploy backend (currently frontend hosted on Netlify)

---

## 🙌 Author

**Sanskar Shaw**

---

## ⭐ If you like this project

Give it a ⭐ on GitHub and share it!

---

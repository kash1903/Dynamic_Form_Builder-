# 🚀 Dynamic Form Builder – PHP & MySQL

A **fully dynamic form builder application** built using **Core PHP, MySQL, and XAMPP**.  
Admins can create unlimited forms with dynamic fields, users can fill forms, and admins can view detailed responses — **no hardcoding at all** ❌✋

This project is designed to demonstrate **real-world backend thinking**, **database normalization**, and **dynamic rendering**.

---

## ✨ Key Features

### 👨‍💼 Admin Module
- 📝 Create forms dynamically
- 🧩 Add unlimited fields (text, textarea, dropdown, radio, checkbox)
- ⚙️ Configure field options dynamically
- 📊 View all form submissions
- 🔍 View field-wise responses
- 👤 See **which user submitted which response**
- 🔐 Admin-only access (role-based)

### 👤 User Module
- 📋 View available forms
- 🧠 Forms generated dynamically from DB
- ✍️ Fill and submit forms
- 🔐 Secure login system

### 🔐 Authentication
- 🧾 User registration
- 🔑 Login / Logout
- 🛡️ Role-based access (`admin` / `user`)
- 🔒 Password hashing using `password_hash()`
- 📌 Session-based authentication

---

## 🛠️ Tech Stack

| Technology | Usage |
|----------|------|
| 🐘 PHP (Core) | Backend logic |
| 🗄️ MySQL | Database |
| 🧰 XAMPP | Apache + MySQL |
| 🧑‍💻 VS Code | Code editor |
| 🌐 HTML/CSS | UI |
| 🔐 PHP Sessions | Authentication |

✅ **No frameworks used**  
✅ **Interview-friendly tech stack**

---

## 🗂️ Project Structure


dynamic-form-builder/
│
├── auth/
│ ├── login.php
│ ├── register.php
│ └── logout.php
│
├── admin/
│ ├── create_form.php
│ ├── add_fields.php
│ ├── save_form.php
│ ├── view_forms.php
│ ├── view_responses.php
│ └── view_form_response_values.php
│
├── user/
│ ├── index.php
│ ├── form.php
│ └── submit_form.php
│
├── config/
│ ├── db.php
│ └── auth_check.php
│
└── database.sql




---

## 🗄️ Database Design (Normalized)

### 📄 Tables Used
- `users` – stores admin & user accounts
- `forms` – stores form metadata
- `form_fields` – dynamic fields per form
- `field_options` – options for dropdown/radio/checkbox
- `form_responses` – each form submission
- `form_response_values` – field-wise values

✨ Designed to support **any number of forms and any field structure**.

---




## 🧠 Interview Highlights (Why This Project Matters)

✔ Dynamic HTML rendering using DB  
✔ No hardcoded forms or fields  
✔ Proper database normalization  
✔ Clean separation of Admin & User roles  
✔ Real-world CRUD operations  
✔ Secure authentication flow  
✔ Scalable architecture  

🎯 **Perfect project for PHP Backend / Full Stack Interviews**

---

## 🧪 Sample Interview Explanation

> “This project allows admins to dynamically create forms and fields which are stored in normalized database tables. Forms are rendered dynamically for users, and submissions are stored field-wise. Role-based authentication ensures admins can manage forms while users can only submit them.”

💯 Interview-ready answer.

---

## 🚀 Future Enhancements
- ✏️ Edit/Delete forms & fields
- 📤 Export responses (CSV/Excel)
- 🔐 PDO + Prepared Statements
- 🎨 UI improvements
- 📧 Email notifications

---

## 🙌 Author
**Built with ❤️ using PHP & MySQL**  
Perfect for learning, interviews, and real-world understanding.

⭐ If you like this project, don’t forget to star the repo!
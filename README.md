# Laravel eCommerce Prototype 🛍️

This is a basic eCommerce web application built with **Laravel** during my internship. It features a modern homepage UI and was my **first Laravel project**, created as a learning experience. The app was developed and tested using **XAMPP** with a **MySQL** database.

---

## 🖥️ Features

- 🏠 Home Page with modern UI design  
- 🛒 Basic product showcase (static layout)  
- 🧠 MVC structure following Laravel conventions  
- 📂 Organized project folders (resources, routes, etc.)  
- 🧪 XAMPP used for local development and database handling  

---

## ⚙️ Tech Stack

- **Laravel (PHP Framework)**
- **Blade Templating Engine**
- **MySQL** (via XAMPP)
- **HTML/CSS**
- **Bootstrap** (or other frontend library, if used)

---

## 🏗️ How to Run Locally

> 💡 Make sure [XAMPP](https://www.apachefriends.org/) is installed and Apache + MySQL are running.

1. **Clone the repository**
   ```bash
   git clone https://github.com/yourusername/laravel-ecommerce.git
   cd laravel-ecommerce
2. **Install dependencies**
   ```bash
   composer install
   npm install && npm run dev
3. **Set up .env**
   - Copy the example file and configure your database
     ```bash
     cp .env.example .env
     php artisan key:generate
   - Edit .env and update these lines:
    ```makefile
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=laravelecommercedb
   DB_USERNAME=root
   DB_PASSWORD=
4. **Run migrations**
   ```bash
   php artisan migrate
5. **Serve the app**
   ```bash
   php artisan serve
6. **Visit: http://127.0.0.1:8000 in your browser**
   Note: Only the home page is currently functional.
   
## 📝 Notes

- This project was my first Laravel experience.

- It served as an introduction to routing, controllers, views, and connecting Laravel to a MySQL database.

- I worked with terminal commands, artisan CLI, and basic Blade templating.

## 📚 What I Learned

- Setting up and configuring Laravel apps

- Working with XAMPP for local development

- Using Blade for frontend templating

- Managing database configuration in .env

- Understanding the Laravel request lifecycle


 

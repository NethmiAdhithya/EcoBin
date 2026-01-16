# IoT-Based Smart Waste Management System

## 🚀 Overview
This project is an intelligent web-based platform designed to modernize urban waste management by transitioning from traditional fixed collection schedules to data-driven, real-time operations. By monitoring bin fill levels in real-time, the system optimizes collection routes, reduces operational costs, and prevents bin overflows.

## 🛠 Tech Stack
* **Backend:** PHP (Laravel MVC Framework)
* **Frontend:** HTML5, CSS3, Bootstrap, JavaScript
* **Database:** MySQL (XAMPP environment)
* **Maps & Geospatial:** Leaflet.js / Google Maps API
* **Testing:** PHPUnit

## ✨ Key Features
* **Real-Time Monitoring:** Utilizes simulated ultrasonic sensor data to track bin fill levels dynamically.
* **Smart Alerts:** Automated status updates and capacity alerts sent to administrators and field workers when bins reach a specific threshold.
* **Route Optimization:** A prototype engine based on distance-prioritization logic to calculate the most efficient collection paths, minimizing fuel consumption.
* **Interactive Mapping:** Visual representation of bin locations and fill statuses using geospatial APIs.
* **Multi-Role Architecture:**
    * **Admin:** Oversees the entire fleet, manages schedules, and monitors system-wide analytics.
    * **Worker:** Receives optimized tasks and navigation routes for collection.
    * **Customer:** Can report issues, request collections, and view bin locations.

## 📐 System Architecture
The project follows the **MVC (Model-View-Controller)** design pattern to ensure scalability and separation of concerns.



[Image of Web application MVC architecture diagram]


## 🎯 Project Impact
The solution aims to enhance urban cleanliness and resource efficiency by ensuring that waste is collected only when necessary, effectively reducing carbon footprints and preventing environmental hazards caused by overflowing bins.

---

## 📂 How to Run
Clone the repository.

Install dependencies via composer install.

Set up your .env file and database credentials.

Run migrations: php artisan migrate.

Launch the server: php artisan serve.

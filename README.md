# 🏥 HCU Accident Management System 🚑
(Academic Project for Database Systems Course)

The HCU Accident Management System is a streamlined web application developed to modernize accident reporting and data management within Huachiew Chalermprakiet University (HCU). It bridges the gap between university personnel and administrative assistants, ensuring that every incident is documented and managed through a secure, structured workflow. ✨

## 🌟 Key Highlights

- 👤 **Secure Personnel Authentication**: A fast and reliable login system for university staff using their unique Personnel IDs.
- 📝 **Simplified Incident Reporting**: A user-centric form designed for quick and accurate submission of accident details.
- 👨‍💻 **Administrative Dashboard**: A dedicated control panel for assistants to review, track, and manage all incoming reports efficiently.
- 🗄️ **Robust Data Persistence**: Integrated with a MySQL database to ensure all records are stored securely and remain easily retrievable.
- 📱 **Fully Responsive Interface**: A modern, clean UI built to provide a seamless experience across desktops, tablets, and smartphones.

## 🛠️ Technical Stack

- 🎨 **Frontend**: Crafted with HTML5, CSS3, and JavaScript for a dynamic user experience.
- 🐘 **Backend**: Powered by PHP for reliable server-side logic and processing.
- 🐬 **Database**: MySQL for structured and scalable data management.

![HCU Accident Management System Demo](./Demo/image_example.png)

## 🚀 Installation & Setup

- 💻 **Prerequisites**: Ensure you have a local web server environment installed, such as XAMPP or WAMP.
- 📁 **Download the Project**: Place the Project folder inside your web server's root directory (e.g., `C:\xampp\htdocs\Project`).
- ⚙️ **Database Configuration**:
  - Open phpMyAdmin (usually `http://localhost/phpmyadmin`).
  - Create a new database named `hcu_report`.
  - Import the provided SQL file (`hcu_report (2).sql`) into the newly created database.
- ▶️ **Usage**:
  - Start up your Apache and MySQL modules through your web server environment.
  - Open your web browser and go to `http://localhost/Project/index.php`.
  - Use the main portal to log in with a Personnel ID, or click **"เข้าสู่ระบบสำหรับผู้ช่วย"** (Login for Assistant) to access the assistant dashboard.

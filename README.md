# 🎓 Centenary Reunion 2026 - Dakshin Sripur Kushulia Higher Secondary School

A comprehensive, high-performance web application built to manage the hundred-year celebration of Dakshin Sripur Kushulia Higher Secondary School. This platform handles everything from alumni registration to digital memory sharing.

## 🚀 Key Features

### 📝 Strategic Registration System
- **Alumni Onboarding**: Seamless registration form for students and their families.
- **Payment Verification**: Manual verification system for bKash, Nagad, and Rocket payments with Sender Number tracking.
- **ID Card Generation**: Automatic generation of premium "Centenary Reunion" ID cards after registration.
- **Status Tracking**: Real-time status checking for pending, verified, or rejected registrations.

### 🏢 Robust Admin Panel (FilamentPHP)
- **Dashboard**: Overview of total verified participants and registration counts.
- **Participant Management**: Inline status updates, detailed views, and active/inactive toggles.
- **Site Settings**: Dynamic control over event dates, registration status, payment numbers, and bank details.
- **Memories & Helpline**: Centralized management for alumni stories and support contacts.

### 🖼️ Interactive Experiences
- **Photo Frame Generator**: Pure HTML/CSS-based circular frame tool for social media. Users can upload, drag, zoom, and download branded profile pictures.
- **Digital Memories**: A dedicated space for alumni to share their school stories and photos.
- **Live Countdown**: Dynamic countdown to the reunion event based on admin-defined dates.

### 📱 Premium UX/UI
- **Responsive Design**: Fully optimized for mobile, tablet, and desktop.
- **Notice Bar**: Global marquee for urgent announcements.
- **Modern Aesthetics**: Curated color palettes (Centenary Green & Gold), smooth transitions, and premium typography (Hind Siliguri).

## 🛠️ Technology Stack
- **Framework**: Laravel 11.x
- **Admin Engine**: FilamentPHP v3
- **Styling**: Vanilla CSS (Modern CSS3 variables & Flexbox/Grid)
- **Database**: MySQL/MariaDB
- **Rendering**: html2canvas (for ID cards and Photo Frames)
- **Icons**: FontAwesome 6.4

## 📦 Installation & Setup

1. **Clone the repository**:
   ```bash
   git clone <repository-url>
   cd reunion
   ```

2. **Install dependencies**:
   ```bash
   composer install
   npm install
   ```

3. **Configure Environment**:
   ```bash
   cp .env.example .env
   # Update DB_DATABASE, DB_USERNAME, DB_PASSWORD
   ```

4. **Initialize Database**:
   ```bash
   php artisan key:generate
   php artisan migrate --seed
   ```

5. **Start the Application**:
   ```bash
   php artisan serve
   # In another terminal
   npm run dev
   ```

## 👨‍💻 Development
This project follows standard Laravel 11 conventions. Custom styles are centralized in `resources/views/layouts/app.blade.php` and page-specific `@section('styles')` blocks for maximum performance without heavy CSS frameworks.

---
*Developed with ❤️ for the Centenary Celebration of Dakshin Sripur Kushulia Higher Secondary School.*

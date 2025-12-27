# 📖 QuranClip

<p align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="300" alt="QuranClip Logo">
</p>

**QuranClip** is a high-performance web application designed to empower users to create stunning, cinematic Quranic video clips in seconds. By combining a seamless user experience with powerful client-side video processing, it transforms sacred text into inspiring visual content ready for social sharing.

---

## ✨ Features

- **⚡ Fast Generation**: Create professional videos in as little as 8 seconds.
- **📚 Full Quran Integration**: Access the entire Quranic database for precise Surah and Ayah selection.
- **🎬 Cinematic Library**: Choose from over 200+ high-quality video backgrounds (Nature, Space, Spiritual).
- **💎 4K Quality**: Export videos in crystal clear high definition.
- **🚫 No Watermarks**: Total creative freedom for dawah and sharing.
- **📊 User Dashboard**: Manage your creations and track your production history.
- **🎨 Modern UI**: Beautifully designed interface with Dark Mode support and premium aesthetics.

---

## 🚀 Technology Stack

QuranClip is built using the latest modern web technologies:

- **Backend**: [Laravel 12](https://laravel.com) (PHP 8.2+)
- **Reactive Frontend**: [Livewire 3](https://livewire.laravel.com) & [Alpine.js](https://alpinejs.dev)
- **Styling**: [Tailwind CSS 4](https://tailwindcss.com) (Vanilla CSS focus)
- **Video Engine**: [FFmpeg.wasm](https://ffmpegwasm.netlify.app/) (Client-side video processing)
- **Authentication**: [Laravel Breeze](https://laravel.com/docs/11.x/starter-kits#laravel-breeze) (Volt/Livewire implementation)
- **Video Player**: [Plyr.js](https://plyr.io) for professional playback.
- **Persistence**: MySQL/SQLite & [Redis](https://redis.io) for high-speed caching.

---

## 🛠️ Installation & Setup

To get started with development:

1. **Clone the repository**:
   ```bash
   git clone https://github.com/your-username/quran-clip.git
   cd quran-clip
   ```

2. **Install PHP dependencies**:
   ```bash
   composer install
   ```

3. **Install JS dependencies**:
   ```bash
   npm install
   ```

4. **Environment setup**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Run migrations & seeders**:
   ```bash
   php artisan migrate --seed
   ```

6. **Start development servers**:
   ```bash
   npm run dev
   # In another terminal
   php artisan serve
   ```

---

## 🤖 Built with AI

This project was developed in a high-speed collaborative environment using **Advanced Agentic AI (Antigravity/Gemini)**. This allowed for rapid prototyping, complex video logic implementations, and a highly polished UI design within a record timeframe.

---

## 📜 Usage & License

This project is **Open Source** and intended for the benefit of the Muslim community and researchers.

> [!IMPORTANT]
> **Terms of Use:**
> - **Non-Commercial**: This software is provided for free and is **NOT FOR SALE**.
> - **Development Only**: Open for contribution, improvement, and learning purposes.
> - **Ethical Use**: It must ONLY be used for its intended purpose: creating and sharing Quranic content. Using this tool for anything that contradicts Islamic values or the project's objective is strictly prohibited.

Created with ❤️ to serve the Book of Allah.

---

<p align="center">
  <i>"The best among you are those who learn the Quran and teach it."</i>
</p>

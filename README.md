# 🚀 ProLib - Student Project Library

ProLib is a modern, visually striking library built with Laravel to showcase final-year projects from previous students. It serves as an inspiration hub for the next generation of students, allowing them to explore existing work, learn from established codebases, and innovate further.

![ProLib Preview](https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&w=1200&q=80)

## ✨ Features

-   **3D Hero Section:** Physics-based 3D environment using **Three.js** and **Cannon.js**.
-   **Interactive UI:** Dynamic particle backgrounds via **particles.js**.
-   **Smooth Animations:** Staggered entrance animations for project cards using **Anime.js**.
-   **Real-time Likes:** Decentralized, real-time "Like" counts powered by **Gun.js**.
-   **Data Insights:** Visual project metrics (Complexity, Innovation, etc.) rendered with **Chart.js**.
-   **Modern Styling:** A sleek "glassmorphism" aesthetic built with **Tailwind CSS**.
-   **Developer Hub:** Detailed project info including tech stacks and direct developer contact via **SweetAlert2**.

## 🛠️ Tech Stack

-   **Backend:** Laravel 11, PHP 8.x
-   **Database:** SQLite
-   **Frontend Libraries:**
    -   Tailwind CSS (Styling)
    -   jQuery + AJAX (Interactions)
    -   Three.js & Cannon.js (3D Physics)
    -   Anime.js (Animations)
    -   Particles.js (Backgrounds)
    -   Chart.js (Analytics)
    -   Gun.js (Decentralized State)
    -   SweetAlert2 (Modals/Popups)

## 🚀 Getting Started

### Prerequisites

-   PHP >= 8.2
-   Composer
-   SQLite

### Installation

1.  **Clone the repository:**
    ```bash
    git clone https://github.com/your-username/prolib.git
    cd prolib
    ```

2.  **Install dependencies:**
    ```bash
    composer install
    ```

3.  **Setup environment:**
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4.  **Initialize Database:**
    ```bash
    touch database/database.sqlite
    php artisan migrate --seed
    ```

5.  **Run the application:**
    ```bash
    php artisan serve
    ```
    Visit `http://127.0.0.1:8000` in your browser.

## 📸 Screenshots

| Homepage (3D Hero) | Project Details |
| :--- | :--- |
| ![Home](https://via.placeholder.com/400x225?text=Homepage+3D) | ![Details](https://via.placeholder.com/400x225?text=Project+Analytics) |

## 🤝 Contributing

Contributions are welcome! If you're a student looking to add your project to the library, please follow the guidelines in `CONTRIBUTING.md`.

## 📄 License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT). ProLib is also released under the MIT License.

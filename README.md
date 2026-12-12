# 🛡️ UptimeGuard - Full-Stack Monitoring SaaS

<img width="1917" height="1016" alt="image" src="https://github.com/user-attachments/assets/ec58a978-78ae-4291-ae29-c6986ca56793" />

<img width="1907" height="1016" alt="image" src="https://github.com/user-attachments/assets/7b40306d-eb99-49ba-840f-876153863c96" />

<img width="1917" height="1026" alt="image" src="https://github.com/user-attachments/assets/5f6d55fc-c784-4446-890a-06af727cb537" />

<img width="1916" height="1017" alt="image" src="https://github.com/user-attachments/assets/b8ee9ff6-ffdf-4f64-a7e9-3d5341381f3a" />

<img width="1917" height="1010" alt="image" src="https://github.com/user-attachments/assets/3baf9021-db04-4aa0-96f4-5e00e6dff102" />

<img width="1917" height="1015" alt="image" src="https://github.com/user-attachments/assets/d7c0f43c-2bbd-466a-8aed-878d2166d709" />



UptimeGuard is a modern, full-stack server and API monitoring application built with Laravel 13, Vue 3, and TypeScript. It allows users to track the uptime, response time, and incidents of their websites and APIs autonomously.

## 🚀 Key Technical Features
*   **Background Queue Processing:** Utilizes Laravel Jobs (`CheckMonitorJob`) and Queues to ping external URLs asynchronously, preventing HTTP timeouts for the user.
*   **Automated Scheduler:** A custom Artisan command (`app:check-monitors`) runs via the Laravel Task Scheduler to automatically check all active monitors every minute.
*   **Live Polling:** Integrated Inertia.js `usePoll` hook to silently refresh the monitor details every 10 seconds for real-time data updates without page reloads.
*   **Incident Management:** Automatically creates incidents when a site goes down (returns 500 or times out) and resolves them when it comes back online.
*   **Performance Optimized:** Added a composite database index on `monitor_id` and `created_at` to ensure the ping history query remains lightning-fast even with millions of rows.
*   **Security:** Uses Laravel Policies to ensure users can only view and manage their own monitors.
*   **Test-Driven:** 28 passing PHPUnit tests, utilizing `Http::fake()` to simulate server crashes and `Queue::fake()` to test job dispatching without hitting real external APIs.

## 🛠️ Tech Stack
*   **Backend:** Laravel 13, PHP 8.5
*   **Frontend:** Vue 3 (Composition API), TypeScript, Tailwind CSS, Inertia.js
*   **Database:** MySQL / SQLite
*   **Testing:** PHPUnit

## 💻 Local Setup
1. Clone the repo: `git clone https://github.com/rushikeshkarad12-dev/uptimeguard.git`
2. Install dependencies: `composer install` & `npm install`
3. Setup environment: `cp .env.example .env` & `php artisan key:generate`
4. Run migrations: `php artisan migrate`
5. Start the application (runs Server, Vite, and Queue simultaneously):
   ```bash
   composer run dev




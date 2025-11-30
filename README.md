# Energy Budget Manager

Small domain project for managing people, tasks and daily energy budgets.

Requirements
- PHP 8.1+
- Composer

Quick setup
1. Install dependencies:
   composer install
2. Generate autoloader (if needed):
   composer dump-autoload
3. Run Symfony local server (if you have the symfony CLI):
   symfony server:start
   or use PHP built-in server in project root:
   php -S 127.0.0.1:8000 -t public

Dev/Testing routes
- GET /test
  - Runs a demo flow: creates a person, creates two tasks, schedules them and returns JSON (useful for quick manual verification).
- GET /create-task?name=...&energy_cost=...
  - Create a task using CreateTaskService (dev helper).
- GET /create-person?name=...&profile=morning_person|night_owl|balanced
  - Create a person via CreatePersonService (dev helper).
- GET or POST /schedule-task
  - Demo flow (when hit without params it runs a demo that creates a person and schedules two demo tasks).
- public/dev.php
  - Simple script to create a person via query parameters and append to var/dev_data.json. Useful if you don't run the Symfony server.

Domain notes
- The domain uses Value Objects for primitives (EnergyPoints, TimeSlot, DateKey, TaskId, PersonId, PowerUpId).
- EnergyProfileType is a backed string enum (canonical type for energy profiles).
- PowerUps are domain entities (id, baseRestore, decay factor, max uses per day). Daily usage is tracked inside the Person aggregate in DailyEnergyBudget.
- Repositories in config/services.yaml are mapped to in-memory implementations for easy testing and development.

Running tests
- Run unit tests with PHPUnit:
  ./vendor/bin/phpunit

Further work
- Replace in-memory repositories with real persistence (Doctrine or other) and update service wiring.
- Add additional tests and controller functional tests.
- Seed PowerUp definitions (coffee, nap) with desired parameters.

If you want, I can add example seed code or CI/test configuration next.

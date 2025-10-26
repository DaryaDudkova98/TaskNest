# TaskNest 🌿

Уютный менеджер задач на Laravel с REST API, фильтрацией, визуальным интерфейсом и модальными окнами.

## Возможности
- Добавление, редактирование, завершение и восстановление задач
- Фильтрация по статусу и сроку
- REST API: POST /tasks, PUT /tasks/{id}, DELETE /tasks/{id}
- Интерфейс на Materialize с модальными окнами

## Структура проекта

- `routes/web.php` — маршруты приложения
- `app/Http/Controllers/TaskController.php` — логика API и обработка действий с задачами
- `resources/views/tasks/index.blade.php` — основной интерфейс со списком задач
- `resources/views/components/task-actions.blade.php` — кнопки действий: завершить, восстановить
- `resources/views/components/active-tasks.blade.php` — отображение активных задач
- `resources/views/components/completed-tasks.blade.php` — отображение завершённых задач
- `resources/views/components/filter-modal.blade.php` — модальное окно фильтрации задач
- `resources/views/components/task-panel.blade.php` — карточка задачи с описанием, статусом и сроком
- `resources/views/welcome.blade.php` — экран приветствия с кнопкой перехода к задачам
- `database/migrations/` — миграции для создания таблицы задач и других сущностей

## Установка
1. `git clone ...`
2. `composer install`
3. `php artisan migrate`
4. `php artisan serve`

## Используемые технологии

- Laravel Framework 12.35.1
- PHP 8.4.13
- SQLite 3.46.1
- Materialize CSS

## Автор  
Дарья Дудкова — Junior PHP Developer.  
В рамках тестового задания реализовала TaskNest — менеджер задач с CRUD-операциями, фильтрацией, визуальным интерфейсом и модальным редактированием.

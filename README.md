# Книжный магазин

## Стек

- PHP 8.4
- Laravel 13
- Vue 3 как отдельные компоненты внутри Blade-страниц
- Tailwind CSS 4
- Vite
- SQLite

## Требования

- PHP 8.4 с расширениями, необходимыми Laravel
- Composer
- Node.js и npm
- SQLite

## Локальный запуск

1. Установка зависимостей

    ```bash
    composer install
    npm install
    ```

2. Быстрое развертывание приложения

   ```bash
   composer run setup
   ```

3. Сгенерировать тестовые данные

    ```bash
    php artisan migrate --seed
    ```

4. Запустить локальный сервер, будет доступно по адресу: http://127.0.0.1:8000/

    ```bash
    composer run dev
    ```


## Администратор

* Login: admin@example.com
* Password: password

## Тестовый пользователь

* Login: user@example.com
* Password: password

## Scheduler

Для автоматической отметки просроченных аренд запустите Laravel Scheduler:

```bash
php artisan schedule:work
```

Scheduler ежедневно выполняет команду:

```bash
php artisan rentals:mark-overdue
```
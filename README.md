# Гроссмейстеры — лабораторная работа №3 (Laravel QuickStart)

Каталог шахматных гроссмейстеров на Laravel 12 и SQLite.

## Что реализовано

- Миграция таблицы `grandmasters` (поля в snake_case), Eloquent-модель с мутатором даты рождения и Soft Deletes.
- Ресурсный контроллер `GrandmasterController`: index, create, store, show, edit, update, destroy.
- Blade-шаблоны на Bootstrap: список карточек, страница «Подробнее» (разметка Modal), одна форма для добавления и редактирования.
- Валидация: HTML5 + Bootstrap в браузере и Validation Rules в контроллере.
- Загрузка изображений с уменьшением до 900×650 (расширение GD), файлы в `storage/app/public/grandmasters`.
- Сборка Bootstrap, jQuery и SCSS/JS через Laravel Mix.

## Запуск

```
composer install
npm install
npm run dev
php artisan storage:link
php artisan migrate
php artisan serve
```

Сайт: http://127.0.0.1:8000
Проверка 

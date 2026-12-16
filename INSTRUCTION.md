# Лабораторна робота 2 — повна інструкція (варіант 2, property-editorial)

Файли варіанта лежать у папці `lab2/` архіву. Це **накладка** на чистий Laravel 13: спершу ви
створюєте проєкт командою composer, потім копіюєте поверх нього вміст `lab2/`.

## 1. Середовище
```bash
php -v && composer --version && git --version && curl --version
composer create-project "laravel/laravel:^13.0" lab2
cd lab2
composer remove fakerphp/faker --dev
composer require fakerphp/faker:^1.24
```

## 2. Накладення моїх файлів
Скопіюйте з архіву в `lab2/` (з підтвердженням заміни `routes/web.php`):
`app/Services`, `app/Http/Controllers/{Home,Catalog}Controller.php`, `config/catalog.php`,
`routes/web.php`, `resources/views/*`, `public/{css,js,images}`, `deploy/nginx.conf`, `README.md`.

Додайте до `.env` і `.env.example` вміст файлу `env.append`:
```
CATALOG_VARIANT=2
CATALOG_THEME=property-editorial
```
Перевірте, що `.env` у `.gitignore` (у Laravel він там за замовчуванням).

Контролери можна створити й самим (`php artisan make:controller HomeController` тощо) — тоді
просто вставте в них код із архіву.

## 3. Локальна перевірка
```bash
php artisan route:list
php artisan serve
```
```bash
curl -i http://127.0.0.1:8000/
curl -i http://127.0.0.1:8000/catalog
curl -i http://127.0.0.1:8000/catalog/<known-slug>
curl -i http://127.0.0.1:8000/catalog/missing-item
curl -i http://127.0.0.1:8000/missing/page
curl -i http://127.0.0.1:8000/css/styles.css
```
Очікування: 200, 200, 200, 404, 404, 200 (`text/css`). Slug візьміть із URL будь-якої картки в
каталозі. Запишіть slug і ціну, перезапустіть `php artisan serve` і перевірте, що дані ті самі
(seed 20240202 фіксований).

У браузері перевірте: навігацію, слайдер партнерів (стрілки), кнопку заявки, меню сповіщень,
вузьке вікно (DevTools → Toggle device toolbar), вкладку Network (CSS, SVG — 200).

## 4. Git
```bash
git init   # якщо репозиторію ще немає
git add . && git commit -m "Lab 2: Laravel catalog, variant 2"
git remote add origin <url> && git push -u origin main
```
У репозиторії: `lab2/` із `composer.lock`, `.env.example`, `deploy/nginx.conf`, `README.md`.
Замініть `<repository>` у `deploy/nginx.conf` на назву каталогу репозиторію.

## 5. AWS EC2
1. AWS Academy Learner Lab → Start Lab → AWS.
2. EC2 → Launch instance: Ubuntu Server 24.04 LTS, t3.micro, key pair, Security group: SSH 22 лише
   My IP, HTTP 80 з 0.0.0.0/0.
3. `ssh -i key.pem ubuntu@PUBLIC_IPV4`, далі команди з розділу «Розгортання» у README.
4. У `.env` на сервері: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=http://PUBLIC_IPV4`,
   `CATALOG_VARIANT=2`, `CATALOG_THEME=property-editorial`.
5. Повторіть curl-перевірки з пункту 3, замінивши адресу на `http://PUBLIC_IPV4`.
6. Зробіть скріншоти, потім Terminate instance, дочекайтеся Terminated, видаліть security group.

## 6. Скріншоти (в одному кадрі з адресним рядком і вашими даними)
Головна зі слайдером; каталог; оголошення з кнопкою; відкрите меню сповіщень; 404; широке й
вузьке вікно; `route:list`; `nginx -t`; EC2, security group, сторінка за публічною адресою;
стан Terminated.

## 7. Структура PDF-звіту
1. Титульний аркуш (ЗНУ, Вебпрограмування, ЛР 2, ПІБ, група ЗПІ-232, варіант 2).
2. Посилання на репозиторій.
3. Мета, вибір теми (текст з README).
4. Команди й скріншоти по розділах 1–5.
5. Таблиця перевірок: URL | статус | Content-Type | результат — окремо локально й на AWS.
6. Пояснення (готовий текст нижче).
7. Відповіді на контрольні питання.

### Готовий текст пояснень
**Ланцюжок маршрут → контролер → сервіс → Blade.** Запит `/catalog/{slug}` спершу зіставляється
маршрутизатором у `routes/web.php` з іменованим маршрутом `catalog.show`. Він викликає метод
`show()` контролера `CatalogController`. Контролер отримав `CatalogService` через конструктор
від контейнера служб, звертається до `findBySlug()` і, якщо результату немає, викликає
`abort(404)`. Інакше він передає масив оголошення у представлення `catalog.show`, яке Blade
компілює в HTML на основі спільного layout.

**Стабільність даних.** `CatalogService` створює Faker із локаллю uk_UA і викликає
`seed(20240202)`, тому послідовність випадкових значень завжди однакова. Slug будується через
`Str::slug()` із назви та вулиці, а при збігу додається номер. Час і UUID не
використовуються, тож після перезапуску сервера й на EC2 каталог ідентичний.

**BEM.** Блоки: `header`, `nav`, `notifications`, `hero`, `card`, `listing`, `specs`, `partners`,
`button`, `footer`, `error-page`. Елементи: `card__title`, `listing__price`,
`notifications__item`. Модифікатори: `nav__link--active`, `card__badge--sale`,
`notifications__item--new` / `--read`, `button--primary`.

**Спільний інтерфейс заявок і сповіщень.** Кнопка заявки має `data-action="request"`,
`data-endpoint="/api/requests"`, `data-item`. Меню сповіщень має
`data-component="notificationcenter"`, `data-endpoint="/api/notifications"`,
`data-notification-list` і дії `mark-read`, `mark-all-read`. Ці атрибути однакові в усіх темах,
тож пізніше JavaScript можна підключити до backend без зміни розмітки.

### Контрольні питання
1. Маршрутизатор (Router), правила в `routes/web.php`.
2. У сервісі `CatalogService` (`app/Services`), а не в контролері чи шаблоні.
3. Щоб контролер не створював залежність сам: слабка зв’язаність, легка заміна сервісу і
   тестування, контейнер служб автоматично підставляє екземпляр за типом параметра конструктора.

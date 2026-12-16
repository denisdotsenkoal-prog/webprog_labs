# Лабораторна робота 2 — Laravel, Blade, BEM, EC2

**Студент:** Доценко Денис Олексійович, група ЗПІ-232
**Варіант:** 2 — Нерухомість (оголошення про продаж і оренду)
**Тема оформлення:** property-editorial

## Обґрунтування теми
Нерухомість обирають очима: головне — фото об’єкта. Тема property-editorial з великими
зображеннями та простором навколо тексту подає кожне оголошення як невеликий журнальний
матеріал. На детальній сторінці зображення займає всю ширину, а характеристики та контакти
винесені в окрему колонку, тому користувач спершу оцінює об’єкт візуально, а потім переходить
до цифр. Каталог із 12 карток у два стовпці дає крупні прев’ю замість щільної сітки.

## Локальний запуск
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```
У `.env` мають бути `CATALOG_VARIANT=2` і `CATALOG_THEME=property-editorial`.

## Розгортання на EC2 (Ubuntu 24.04, t3.micro)
```bash
sudo apt update
sudo apt install -y nginx git unzip composer php8.3-fpm php8.3-cli php8.3-curl php8.3-mbstring php8.3-xml php8.3-zip
cd /var/www && sudo git clone <repository-url> <repository>
sudo chown -R ubuntu:www-data <repository>
cd <repository>/lab2
composer install --no-dev --optimize-autoloader
cp .env.example .env && php artisan key:generate
# у .env: APP_ENV=production, APP_DEBUG=false, APP_URL=http://PUBLIC_IPV4
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R ug+rwX storage bootstrap/cache
sudo cp deploy/nginx.conf /etc/nginx/sites-available/lab2
sudo ln -s /etc/nginx/sites-available/lab2 /etc/nginx/sites-enabled/lab2
sudo rm /etc/nginx/sites-enabled/default
sudo nginx -t && sudo systemctl reload nginx
php artisan optimize
```

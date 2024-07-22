# Invoicebox Mini App

## Требования
1. PHP 8.1+
2. <a href="https://getcomposer.org/">Composer</a>
3. <a href="https://nodejs.org/en">Node.js</a>

Так же есть готовая среда для проектов на базе Laravel которую можно развернуть https://laravel.com/docs/10.x/homestead

## Установка
1. Скачайте проект с гита в папку с вашим будущим сайтом на сервере
2. В папке с проектом выполните команду `composer install`
3. Скопируйте файл `.env.example` в файл `.env` и заполните Url (APP_URL) и параметры которые находятся в самом низу файла начинающиеся на AIRPORTS_API и INVOICEBOX
4. Выполните команду `php artisan key:generate`
5. Залинкуйте ваш домен в папку Public проекта

Больше подробностей по установке можете найти <a href="https://laravel.com/docs/10.x/installation">тут</a>


Далее вы можете перейти по адресу {ваш домен}/api и увидите пустую страницу (так как данные из Invoicebox SDK не пришли) - это будет означать что установка прошла успешно
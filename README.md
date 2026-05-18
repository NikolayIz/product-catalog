## Тестовое задание **Product Catalog API**
**Задача: «API для каталога товаров с кэшированием»**

Суть: реализовать REST API для управления товарами с фильтрацией, пагинацией и кэшированием.

Стек: Laravel, Redis, MySQL, PHP 8.x.


### Инструкция по запуску
1. Клонировать репозиторий
```
gh repo clone NikolayIz/product-catalog
```
2. Создать .env в корне с DB_PASSWORD=password (для локальной разработки можно оставить дефолтный, для прода заменить на пароль от БД)
```
echo "DB_PASSWORD=password" > .env
```
3. Скопировать src/.env.example в src/.env
```
cp src/.env.example src/.env
```
4. Поднять контейнеры 
```
docker-compose up -d --build
```
5. Сгенерировать ключ
```
docker exec -it product-catalog-php-1 php artisan key:generate
```
6. Запустить миграции
```
docker exec -it product-catalog-php-1 php artisan migrate
```
7. Запустить тесты
```
docker exec -it product-catalog-php-1 php artisan test
```
8. Открыть http://localhost:8080
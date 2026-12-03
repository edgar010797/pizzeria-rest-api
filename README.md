# Пиццерия бэк

### Порядок запуска проекта

```
git clone https://github.com/edgar010797/pizzeria-rest-api.git
cd pizzeria-rest-api
cp .env.dist .env
docker compose up --build -d
```

### Запустите эти команды в контейнере для наполнения базы

```
php artisan migrate --seed && php artisan storage:link
```

### Доступы для авторизации пользователя с правами администратора

```
admin@email.ru
12345
```

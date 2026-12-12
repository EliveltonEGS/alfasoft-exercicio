Clone project
```
git clone git@github.com:EliveltonEGS/alfasoft-exercicio.git
```

Access projeto 
```
cd alfasoft-exercicio
```

Open Vscode
```
code .
```

Copy .env.example
```
cp .env.example .env
```

Run docker
```
docker compose up -d --build
```

List all Containers
```
docker ps -a
```

Permissions
```
sudo chown -R $(id -u):$(id -g) .
```
```
docker compose exec app chown -R www-data:www-data storage bootstrap/cache
```

Access in container projeto_app
```
docker exec -it alfasoft-exercicio_app bash
```

Run composer install
```
composer install
```
Run migrations
```
php artisan migrate
```

Database connection in sgbd or phpmyamdin localhost
```
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=alfasoft-exercicio
DB_USERNAME=laravel
DB_PASSWORD=laravel
```

Access in navigator
```
http://localhost:8000/
```










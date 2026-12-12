Clone do projeto
```
git clone git@github.com:EliveltonEGS/alfasoft-exercicio.git
```

Acessar projeto pelo terminal
```
cd alfasoft-exercicio
```

Abrir projeto no editor vscode
```
code .
```

Criar cópioa do .env.example
```
cp .env.example .env
```

Subir os containers docker
```
docker compose up -d --build
```

Lista todos os cantainers UP
```
docker ps -a
```

Permissões
```
sudo chown -R $(id -u):$(id -g) .
```
```
docker compose exec app chown -R www-data:www-data storage bootstrap/cache
```

Acessar o container php
```
docker exec -it alfasoft-exercicio_app bash
```

Executar composer install
```
composer install
```
Executar migrations
```
php artisan migrate
```

Configuração de conexão de mysql no ambiente local
```
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=alfasoft-exercicio
DB_USERNAME=laravel
DB_PASSWORD=laravel
```

Necessário ter o node instalado devido ao laravel breeze
```
npm install
```
Para ambiente de desenvolvimento
```
npm run dev
```

Para ambiente de produção
```
npm run build
```

Acessar no navegador
```
http://localhost:8000/
```








## Requisitos
```
PHP 8.5+
MySQL 8.0+ 
Composer
Node.js 22+
```
## Como rodar o projeto na sua máquina
Gerar a chave do projeto
```
php artisan key:generate
```

```
Duplicar o arquivo .env.example e renomear para .env

Editar o arquivo .env com as credencias do banco de dados

inserir a chave gerada no arquivo .env
APP_KEY=sua chave gerada
```


Rodar os seguintes comandos:
```
composer install
npm install
php artisan migrate
php artisan db:seed
php artisan serve
npm run dev
```
## Acessar no navegador 
```
http://localhost:8000

Username: mateus@claudio.com.br
Password: 123456a
```
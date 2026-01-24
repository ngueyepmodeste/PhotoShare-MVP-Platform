app: le code source de notre application developpé par les Devs
docker-php-nginx-mariadb-template
Template for running PHP and MariaDB behind NGINX using Docker, Docker Compose & GNU/Make for orchestration.

Requirements
GNU/Bash
GNU/Make
Git
Docker
Docker Compose
Clone
git clone https://github.com/aminnairi/docker-php-nginx-mariadb-template my-project
cd my-project
Setup
cp .env.example .env
Note: edit the .env file to setup your environment.

Startup
make start
Note: you can change the port listened by the server with the SERVER_PORT environment variable by editing it in the .env file.

Database
make database
Note: this will login to your database using a command line interface using your environment setup.

Shutdown
make stop
Restart
make restart
Note: this is equivalent to running make stop start.

PHP
docker compose exec php php --version
Note: replace --version with the PHP argument of your choice.

MariaDB
docker compose exec mariadb mariadb --version
Note: replace --version with the MariaDB argument of your choice.

Framework scss
Se déplacer dans le dossier framework-css :

cd framework-css
Initiliser le projet
Lancer la commande ;

npm install
Run le projet
Lancer la commande :

npm run watch
Framework MVC
Migrations
Il faut se connecter au container pour gérer les migration :

docker exec -it php bash
Lancer les migrations
Exécuter la commande :

php migrate.php migrate
Rollback les migrations
Exécuter la commande :

php migrate.php rollback
Afficher la liste des migrations exécutés
Exécuter la commande :

php migrate.php status
Créer une nouvelle migration
La création de migrations se fait manuellement.

Il faut créer un fichier dans Project/Database/Migrations réspectant ce nommage :
xxxx_type-de-migration_nom-de-la-table.php
Le fichier dois ressembler a ca :
<?php
namespace Database\Migrations;

class NomDeLaMigration {
  public function up() {

  }
  public function down() {
    
  }
}
Seeder
Il faut se connecter au container pour gérer les migration :

docker exec -it php bash
Lancer le seeder
Exécuter la commande :

php migrate.php seed [--force]

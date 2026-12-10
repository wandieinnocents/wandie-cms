.PHONY: welcome

welcome:
	@echo "Welcome to Wandie Bi"

#first time installation
#setup the project use only when its the first time setting up the project
setup_new_instance:
	composer install
	cp .env.example .env || true
	php artisan key:generate
	php artisan migrate --seed
	npm install
	npm run dev

#fresh migrate the database and seed the data 
#works for existing instances which needs to be reset
reset_database_and_seed:
	php artisan migrate:fresh --seed


# make it executable: chmod +x scripts/update_instance.sh
# run it: make update_instance
update_instance:
	sh scripts/update_instance.sh

#clear system cache
clear_cache:
	php artisan config:clear
	php artisan route:clear
	php artisan view:clear
	php artisan cache:clear

#run tests
test:
	php artisan test

#seed all the data
seed_all:
	php artisan db:seed

#optimize the system
optimize:
	php artisan config:cache
	php artisan route:cache
	php artisan view:cache

#install the project
update_dependencies:
	composer install
	npm install
	npm run build

#fix the permissions
fix_permissions:
	sudo chown -R $USER:www-data .
	sudo chmod -R 775 storage bootstrap/cache

#Seed the default users to the database and roles

import_default_users_and_roles:
	php artisan db:seed --class=RolesTableSeeder
	php artisan db:seed --class=CreateAdminUserSeeder
	

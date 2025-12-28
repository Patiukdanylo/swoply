# Laravel 12 - starter project

- Clone this repository to the folder **C:\Sites_laravel**
- Rename the folder in **project**
- Start and open Laravel Herd
  - Secure the site with `https` (the site will be available on `https://project.test`)
- Open the folder **C:\Sites_laravel\project** in PHPStorm
    - Rename the file **.env.example** to **.env**
    - Run the command `composer install` in the terminal
    - Run the command `npm install` in the terminal
    - Run the command `php artisan storage:link`
    - Run the command `php artisan key:generate`
    - Run the command `php artisan migrate` (just enter or type `yes` when asked for creating the SQLite database)
    - Run the command `npm run dev` to open the project in the browser
- Configure your project (https://itf-laravel-12.netlify.app/config/laravel#initial-project-configuration)



SWIPE MARKETPLACE - SEEDED CREDENTIALS

ADMIN:
    Email:    admin@swipe.test
    Password: password
 
REGULAR USERS:
  Email:    user1@swipe.test  |  Password: password
  Email:    user2@swipe.test  |  Password: password
  Email:    user3@swipe.test  |  Password: password
  Email:    user4@swipe.test  |  Password: password
  Email:    user5@swipe.test  |  Password: password

Card	Number
Success	4242 4242 4242 4242
Decline	4000 0000 0000 0002
Requires Auth	4000 0025 0000 3155

date: 1234 cvv any numbers
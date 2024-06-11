<div>
    <h3 align="center">User Administration</h3>
    <p align="center">
    Web App for Users Management, started from raw html-skeleton template.
    Tech Stack: PHP, jQuery, JavaScript, Html/Css, MySql
    - create users, CRUD operations for user,adding profile img, etc... into own user panel
    - reset password with email confirmation sent
    - registered users simple vote system
    - top user of all registered users
    - bootbox.js, jquery, bootstrap used for responsivness, database operations with no reload and modal popup messages
    <br />
  </p>
</div>

### Installation
1. **Clone the repository**: into your local machine server directory /user-administration
- [git clone [https://gitlab.com/dobodev/user-administration.git]](git clone [https://gitlab.com/dobodev/user-administration.git])
2. **Navigate to the project directory**:
- cd user-administration
3. Rename the file [.env.example] => [.env]
4. Set the correct environment variables into the [.env] file

### localhost || VM
## Requirements
To run this project, you need to have the following installed on your system:

- PHP 8.0^
- MySQL 8^
- Apache Web Server 2.3^

**Database Setup**:
- Use the .sql file into [/_mysql/*.sql] and hydrate your database

**Install Prerequisites**
- open CLI and run => user@host:$ composer update

**Serve the app**
-- Run your local server in the app root directory

### Dockerize (assuming the host machine has installed Docker Engine && || Docker Desktop)
- **docker compose up --build**
- *(default run setup): go to  http://localhost:8008/*

<p align="right">(<a href="#readme-top">back to top</a>)</p>


### Built With

* [![PHP][PHP.net]][PHP-url]
* [![MySQL][MySQL.com]][MySQL-url]
* [![Bootstrap][Bootstrap.com]][Bootstrap-url]
* [![JQuery][JQuery.com]][JQuery-url]

![home](https://user-images.githubusercontent.com/20903369/103422406-f3657180-4ba9-11eb-945b-5e3304642499.png)

![forgot2](https://user-images.githubusercontent.com/20903369/103422578-db422200-4baa-11eb-90b1-2ce4b24904f9.png)

![like1](https://user-images.githubusercontent.com/20903369/103422603-f4e36980-4baa-11eb-81b6-6dd440bc847d.png)

![like5](https://user-images.githubusercontent.com/20903369/103422621-13496500-4bab-11eb-9874-7ae2ffdded8f.png)

![login5](https://user-images.githubusercontent.com/20903369/103422647-33792400-4bab-11eb-9be8-c4913d036627.png)

![register2](https://user-images.githubusercontent.com/20903369/103422670-4d1a6b80-4bab-11eb-8578-ed077c0d0f3c.png)

CREATE TABLE users(
    Id int PRIMARY KEY AUTO_INCREMENT,
    Username varchar(200),
    Email varchar(200) NOT NULL UNIQUE,
    Age int,
    Password varchar(255) NOT NULL
);
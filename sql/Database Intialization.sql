CREATE DATABASE netbank;
use DATABASE netbank;

CREATE TABLE users (
    email VARCHAR(300) PRIMARY KEY NOT NULL,
    name VARCHAR(50) NOT NULL,
    cnic VARCHAR(15) NOT NULL,
    gender CHAR(1) NOT NULL,
    country VARCHAR(50) NOT NULL,
    city VARCHAR(50) NOT NULL,
    address VARCHAR(300) NOT NULL,
    phoneNumber VARCHAR(12) NOT NULL,
    password VARCHAR(300) NOT NULL
);


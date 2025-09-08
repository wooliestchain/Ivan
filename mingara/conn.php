<?php

if(!is_file('data.sqlite')){

    file_put_contents('data.sqlite', null);
}

$conn = new PDO('sqlite:data.sqlite');
$conn -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


$query = "CREATE TABLE IF NOT EXISTS role ( role_id INTEGER PRIMARY KEY AUTOINCREMENT, role_name TEXT NOT NULL);
CREATE TABLE IF NOT EXISTS user (user_id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, prenom TEXT NOT NULL, email TEXT NOT NULL, has_access INTERGER NOT NULL DEFAULT 0, role_id INTEGER NOT NULL, FOREIGN KEY (role_id) REFERENCES role(role_id)) ";
$conn -> exec($query);

?>
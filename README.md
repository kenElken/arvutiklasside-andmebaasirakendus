# Arvutiklasside kasutuse andmebaasirakendus

PHP ja MariaDB põhine rakendus arvutiklasside broneeringute haldamiseks.

Rakenduses saab:
- vaadata kõiki broneeringuid;
- lisada uue broneeringu;
- muuta olemasolevat broneeringut;
- kustutada broneeringut;
- vaadata arvutiklasside kasutuse statistikat.

## Kasutatud tehnoloogiad

- PHP
- MariaDB / MySQL
- phpMyAdmin
- XAMPP
- HTML
- CSS

## Käivitamise juhend

1. Käivita XAMPP Control Panelis Apache ja MySQL.

2. Kopeeri projektikaust XAMPP-i `htdocs` kausta:

C:\xampp\htdocs\arvutiklassid

3. Ava phpMyAdmin:
http://localhost/phpmyadmin

4. Käivita schema.sql fail, et luua andmebaas ja tabelid.

5. Kontrolli, et andmebaas arvutiklassid on loodud ja seal on tabelid:
classroom
user_or_group
lesson_type
booking
booking_participant
6. Ava rakendus brauseris:
http://localhost/arvutiklassid/app/

## Andmebaasiühendus

Andmebaasiühendus on failis db.php.

$host = "localhost";
$dbname = "arvutiklassid";
$username = "root";
$password = "";

## Ekraanipildid
### Broneeringute nimekiri

![Broneeringute nimekiri](app/screenshots/broneeringud.png)

### Uue broneeringu lisamine

![Uue broneeringu lisamine](app/screenshots/LisaUus.png)
![Uue broneeringu lisamine](app/screenshots/UusLisatud.png)
![Uue broneeringu lisamine](screenshots/TuliTabelisse.png)

### Broneeringu muutmine

![Broneeringu muutmine](app/screenshots/Muuda.png)
![Broneeringu muutmine](app/screenshots/Muudetud.png)

### Statistikavaade

![Statistika](app/screenshots/Statistika.png)

# Varundamine ja taastamine

Andmebaasi varundamiseks kasutasin `mysqldump` käsku. Varukoopia salvestati projekti `backup` kausta.

## Varundamise käsk


### cd C:\xampp\mysql\bin
### mysqldump -u root arvutiklassid > C:\xampp\htdocs\arvutiklassid\backup\backup_2026-05-29.sql

Selle tulemusena tekkis fail:

### backup/backup_2026-05-29.sql

## Taastamise test

Taastamise testimiseks kontrollisin kõigepealt broneeringute arvu:

### SELECT COUNT(*) AS bookings_before_delete FROM booking;
![Enne kustutamist](../app/screenshots/Enne.png)

Seejärel kustutasin kontrollitud testina ühe broneeringu:

### DELETE FROM booking WHERE id = 1;
![Kustutamine](../app/screenshots/Kustutamine.png)

Pärast kustutamist kontrollisin uuesti broneeringute arvu:

### SELECT COUNT(*) AS bookings_after_delete FROM booking;
![Pärast kustutamist](../app/screenshots/Parast.png)

## Taastamise käsk

Andmebaasi taastamiseks kasutasin käsku:

### cd C:\xampp\mysql\bin
### mysql -u root arvutiklassid < C:\xampp\htdocs\arvutiklassid\backup\backup_2026-05-29.sql

Pärast taastamist kontrollisin uuesti broneeringute arvu:

### SELECT COUNT(*) AS bookings_after_restore FROM booking;
![Taastatud](../app/screenshots/Taastatud.png)

Pärast taastamist olid kustutatud andmed jälle olemas.
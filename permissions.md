# Andmebaasi õigused

Andmebaasis loodi kaks kasutajat: `class_admin` ja `class_viewer`.

`class_admin` kasutajale anti kõik õigused `arvutiklassid` andmebaasis. Seda kasutajat saab kasutada andmebaasi täielikuks haldamiseks.

`class_viewer` kasutajale anti ainult `SELECT` õigused tabelitele `classroom`, `user_or_group`, `lesson_type`, `booking` ja `booking_participant`. See tähendab, et viewer saab andmeid vaadata, kuid ei saa neid lisada, muuta ega kustutada.

Õiguste jagamiseks kasutati `GRANT` käske. Näiteks:

```sql
GRANT SELECT ON arvutiklassid.booking TO 'class_viewer'@'localhost';

REVOKE näitena kasutati käsku:

REVOKE DELETE ON arvutiklassid.booking FROM 'class_viewer'@'localhost';

Testimiseks kontrollisin phpMyAdmini kasutajakontode alt, et kasutajad class_admin ja class_viewer on loodud.
Viewer kasutajale anti ainult lugemisõigus, admin kasutajale kõik õigused.

Viewer kasutajaga peaks SELECT päring töötama, kuid INSERT, UPDATE ja DELETE päringud ei ole lubatud.
Admin kasutajaga on andmebaasi täielik haldamine lubatud.
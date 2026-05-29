# Andmebaasi loogiline disain

Valisin andmebaasi põhitabeliteks `classroom`, `user_or_group`, `lesson_type` ja `booking`, kuna need kirjeldavad arvutiklasside kasutuse põhiandmeid.

`classroom` tabelis hoitakse arvutiklasside andmeid, `user_or_group` tabelis õpetajaid või õppegruppe ning `lesson_type` tabelis kasutuse tüüpe.

`booking` tabel seob omavahel arvutiklassi, kasutaja või grupi, tunni tüübi ja konkreetse aja. Nii saab süsteemis vaadata, millal mingi arvutiklass on kasutuses.

N..M seos on lahendatud tabeliga `booking_participant`. Seda on vaja, sest üks broneering võib olla seotud mitme osalejaga ja üks õpetaja või grupp võib osaleda mitmes broneeringus.

Ärireeglid:
1. Broneeringu lõppaeg peab olema hilisem kui algusaeg. Selle rakendan andmebaasis `CHECK (end_time > start_time)` piiranguga.
2. Osalejate arv ei tohi olla negatiivne. Selle rakendan andmebaasis `CHECK (participant_count >= 0)` piiranguga.
3. Sama klassi ei tohi samale ajale topelt broneerida. Selle kontrollin rakenduse tasemel enne broneeringu lisamist või muutmist.
4. Broneering peab viitama olemasolevale klassile, kasutajale/grupile ja tunni tüübile. Selle tagavad `FOREIGN KEY` piirangud.
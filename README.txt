SENGEVASKAPP - INSTALLASJON

1. Kopier hele innholdet i denne mappen til:
   C:\wamp64\www\sengevaskapp\

2. Start WAMP og kontroller at Apache og MySQL kjører.

3. Åpne phpMyAdmin:
   http://localhost/phpmyadmin/

4. Kjør innholdet i database.sql i phpMyAdmin.
   Standardoppsettet i save_user.php bruker:
   Host: localhost
   Database: my_website
   User: root
   Password: (tomt)

5. Åpne:
   http://localhost/sengevaskapp/

VIKTIG OM TYPESCRIPT OG JAVASCRIPT
- script.ts er kildekoden du redigerer.
- Nettleseren skal IKKE laste script.ts.
- Nettleseren skal laste script.js.
- Hvis du endrer script.ts, må du kompilere den til script.js.
  Med TypeScript installert kan du kjøre:
  tsc script.ts --target ES2020 --lib DOM,ES2020 --strict

- PHP-filene i denne pakken bruker script.js?v=3 for å unngå gammel nettleser-cache.
  Øk tallet (for eksempel v=4) hvis nettleseren fremdeles bruker en gammel fil.

QR-SKANNER
- washer.php laster html5-qrcode fra unpkg før script.js.
- Kamera krever normalt HTTPS eller localhost.
- QR-koden vises foreløpig bare som tekst på skjermen. Den blir ikke kontrollert mot en seng-tabell i databasen.

MERK OM NAVN
- Navnet lagres i MySQL når brukeren trykker «Lagre navn».
- localStorage husker navnet i samme nettleser.
- Dette er ikke innlogging eller sikker autentisering. På en delt PC kan neste person se forrige brukers huskede navn.
- Hver gang man lagrer, opprettes en ny rad i users-tabellen.

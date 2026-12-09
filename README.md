# Hoger of lager

Een klein spel om deployment mee te oefenen. De server denkt aan een getal van 1 tot en met 100, en jij raadt het. Na elke gok hoor je **Hoger!** of **Lager!** en zie je waar het getal nog kan liggen. Heb je het geraden, dan kom je met het aantal pogingen in een top 10. Die staat in een MySQL-database.

Onderaan de pagina staat een statusbalk met de versie, de server en of de database bereikbaar is. Zo zie je direct of je deploy gelukt is. Op `/beamer` staat de top 10 groot, en die pagina ververst zichzelf.

Gebouwd met Laravel 13 en MySQL (werkt ook met MariaDB). Er is geen JavaScript en geen npm nodig.

## Deployen op Plesk

Je hebt nodig: een domein in Plesk met PHP **8.3 of hoger**.

### 1. Database aanmaken

1. Ga in Plesk naar **Websites & Domains → Databases → Add Database**.
2. Kies een databasenaam, een gebruikersnaam en een wachtwoord. Schrijf ze op **precies zoals Plesk ze toont**: Plesk zet er soms een voorvoegsel voor, zoals `klas1_`.

De tabellen maak je hier nog niet aan. Dat doet Laravel straks zelf, in stap 6.

### 2. Code op de server zetten

Kies één van deze twee manieren:

- **Met Git (aanbevolen):** ga naar **Git**, kies **Remote Git hosting** en vul de URL van deze repo in. Laat Plesk deployen naar `httpdocs`.
- **Met de File Manager:** download deze repo als zip (**Code → Download ZIP**), upload die naar `httpdocs` en pak hem daar uit. De zip maakt een extra map `workshop-deployment-laravel-main` aan: verplaats de inhoud daarvan naar `httpdocs`, zodat `artisan` direct in `httpdocs` staat.

Upload nooit de map `vendor` of een `.env`-bestand van je eigen computer.

### 3. Document Root instellen

Ga naar **Hosting & DNS → Hosting** en zet de **Document Root** op `httpdocs/public`.

Laravel zet alles wat bezoekers mogen zien in de map `public`. Staat de Document Root op `httpdocs`, dan kan iedereen je code en je `.env` met wachtwoorden downloaden.

### 4. Het `.env`-bestand maken

1. Open de **File Manager**, ga naar `httpdocs` en kopieer `.env.example` naar `.env`.
2. Open `.env` en vul in:

| Instelling | Waarde |
| --- | --- |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_URL` | het adres van je site, bijvoorbeeld `https://hogerlager.jouwschool.nl` |
| `DB_HOST` | `localhost` |
| `DB_PORT` | `3306` |
| `DB_DATABASE` | jouw databasenaam |
| `DB_USERNAME` | jouw databasegebruiker |
| `DB_PASSWORD` | jouw wachtwoord |

Het `.env`-bestand staat alleen op de server en nooit in Git, omdat er wachtwoorden in staan.

### 5. Installeren met Composer

Composer haalt alle onderdelen op die de app nodig heeft (de map `vendor`). Gebruik de **Laravel**- of **PHP Composer**-tegel bij je domein, of SSH, en voer uit:

```
composer install --no-dev --optimize-autoloader
```

### 6. Artisan-commando's

Voer via de **Laravel**-tegel (Artisan) of via SSH deze commando's uit:

1. `php artisan key:generate`: maakt de geheime `APP_KEY` in `.env`. Dit doe je maar één keer.
2. `php artisan migrate --force`: maakt de tabellen in de database aan.

### 7. Controleren

Open je domein. Onderaan moet een groen bolletje staan met **database verbonden**.

Zet op de beamer `/beamer` open, bijvoorbeeld `https://hogerlager.jouwschool.nl/beamer`.

## Een nieuwe versie deployen

Zo laat je zien dat een update echt live gaat:

1. Verhoog `version` in `config/app.php`, bijvoorbeeld van `1.0.0` naar `1.1.0`.
2. Zet de nieuwe code op de server (bij Git: **Pull updates**).
3. Is `composer.lock` veranderd? Voer dan opnieuw `composer install --no-dev --optimize-autoloader` uit.
4. Zijn er nieuwe migrations? Voer dan `php artisan migrate --force` uit.
5. Voer `php artisan config:clear` uit.
6. Ververs de pagina: de statusbalk toont de nieuwe versie.

Anders dan bij Node.js hoef je PHP niet te herstarten: nieuwe code is direct actief.

## Problemen oplossen

| Wat je ziet | Oorzaak |
| --- | --- |
| `database niet bereikbaar: tabel ontbreekt` | `php artisan migrate --force` is niet gedraaid (stap 6). |
| `database niet bereikbaar: gebruiker of wachtwoord klopt niet` | `DB_USERNAME` of `DB_PASSWORD` in `.env` klopt niet. |
| `database niet bereikbaar: database bestaat niet` | `DB_DATABASE` klopt niet. Let op het voorvoegsel dat Plesk toevoegt. |
| `database niet bereikbaar: server niet bereikbaar` | `DB_HOST` of `DB_PORT` klopt niet, of de database draait niet. |
| Witte pagina met **500 Server Error** | Kijk in `storage/logs/laravel.log`. Vaak is `php artisan key:generate` vergeten, of ontbreekt de map `vendor` (stap 5). |
| Je ziet een mappenlijst, een 403 of de code | De Document Root staat niet op `httpdocs/public` (stap 3). |
| Wijzigingen in `.env` doen niets | Voer `php artisan config:clear` uit. |

## Top 10 leegmaken

Begin je met een nieuwe klas? Voer dan in phpMyAdmin dit uit:

```sql
TRUNCATE scores;
```

Staat er een ongepaste bijnaam in de lijst? Verwijder alleen die:

```sql
DELETE FROM scores WHERE naam = 'bijnaam';
```

## Lokaal draaien

1. Draai `composer install`.
2. Kopieer `.env.example` naar `.env` en vul je lokale databasegegevens in.
3. Draai `php artisan key:generate` en `php artisan migrate`.
4. Draai `php artisan serve` en open http://localhost:8000.

De tests draai je met `php artisan test`. Die gebruiken een aparte database `hogerlager_test` op dezelfde MySQL-server.

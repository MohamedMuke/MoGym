# MoGym – Sportschoolbeheersysteem

MoGym is een webapplicatie voor het beheren van een sportschool. Het project is ontwikkeld als onderdeel van mijn opleiding MBO 4 Software Developer aan het Summa College.

Het doel van MoGym is om het beheer van leden en trainingen eenvoudiger en overzichtelijker te maken.

## Functionaliteiten

- Leden toevoegen.
- Leden bekijken.
- Ledengegevens wijzigen.
- Leden verwijderen.
- Trainingen beheren.
- Gegevens opslaan in een MySQL-database.

## Gebruikte technologieën

- PHP
- MySQL
- HTML5
- CSS3
- JavaScript
- PDO

## Ontwikkelingsproces

### Mijn bijdrage
Ik heb zelf gewerkt aan:
- De PHP-backend.
- De databaseverbinding met PDO.
- De CRUD-functionaliteiten voor leden.
- De HTML- en CSS-interface.

### Gemaakte keuzes
Ik heb gekozen voor PHP en MySQL omdat deze
geschikt zijn voor het bouwen van een
databasegestuurde webapplicatie.

Ik heb PDO gebruikt om verbinding te maken
met de database en SQL-query's uit te voeren.

### Gebruik van AI en hulp
Tijdens de ontwikkeling heb ik ChatGPT gebruikt
om programmeerconcepten te begrijpen,
foutmeldingen op te lossen en code te verbeteren.

Ik heb de code zelf getest en aangepast.

## Projectstructuur

```text
MoGym/
├── classes/
│   ├── Database.php
│   └── database.php
├── config/
│   └── Database.php
├── public/
│   ├── assets/
│   │   └── css/
│   │       └── style.css
│   ├── leden/
│   │   ├── create.php
│   │   ├── read.php
│   │   ├── update.php
│   │   └── delete.php
│   └── index.php
└── .gitignore
```

## Installatie

1. Clone deze repository:

```bash
git clone https://github.com/MohamedMuke/MoGym.git
```

2. Plaats het project in de webservermap van XAMPP.

3. Maak een MySQL-database aan met de naam:

```text
mogym_db
```

4. Configureer de databaseverbinding met je eigen databasegegevens.

5. Start Apache en MySQL via XAMPP.

6. Open de applicatie in je browser.

## Screenshots

### Dashboard

![MoGym Dashboard](public/assets/images/mogym-dashboard.png)

## Database

MoGym maakt gebruik van MySQL voor het opslaan van gegevens.

De database bevat tabellen voor onder andere leden, abonnementen en trainingen.

## Ontwikkelaar

**Mohamed Muke**

MBO 4 Software Developer – Summa College

GitHub: [MohamedMuke](https://github.com/MohamedMuke)
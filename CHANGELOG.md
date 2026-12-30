# Changelog

## 6 december 2026
- Nieuw Laravel-project aangemaakt
- Breeze toegevoegd voor inloggen en registreren

## 7 december 2026
- Migrations voor categories en recipes toegevoegd
- Models Category en Recipe toegevoegd met relaties (User en Category hebben recepten, Recipe hoort bij User en Category)
- Seeder voor de vier categorieen, een testgebruiker en vier testrecepten

## 10 december 2026
- RecipeController toegevoegd met index en show
- Overzichtspagina met alle recepten en detailpagina per recept
- Link naar Recepten in de navigatie, die nu ook werkt voor bezoekers die niet zijn ingelogd

## 14 december 2026
- RecipeController uitgebreid met create en store
- Formulier voor een nieuw recept met validatie op de server en foutmeldingen per veld
- Routes voor create en store alleen voor ingelogde gebruikers (auth-middleware)
- Knop Nieuw recept op de overzichtspagina en melding na opslaan op de detailpagina

## 15 december 2026
- Startpagina verwijst nu door naar het receptenoverzicht
- RecipeController uitgebreid met edit, update en destroy
- RecipePolicy toegevoegd zodat alleen de maker een recept kan bewerken of verwijderen
- Bewerkformulier toegevoegd en knoppen Bewerken en Verwijderen op de detailpagina

## 22 december 2026
- Zoekveld toegevoegd op de overzichtspagina
- Zoeken werkt in de titel en de ingrediënten van een recept
- Zoekterm wordt gevalideerd en er is een knop om de zoekopdracht te wissen
- Dropdown toegevoegd om te filteren op categorie
- Filteren werkt samen met zoeken, de categorie wordt gevalideerd

## 24 december 2026
- Migration toegevoegd voor de kolom role in de users-tabel (standaard 'user')
- Eigen middleware EnsureUserIsAdmin die alleen gebruikers met de rol admin doorlaat, geregistreerd als 'admin'
- Admin-gebruiker toegevoegd aan de seeder (admin@example.com)

## 25 december 2026
- Admin-pagina toegevoegd met een lijst van alle recepten (alleen voor admins via de admin-middleware)
- Aan/uit-knop per recept die via een POST naar een aparte actie (toggle) de status is_active omzet
- Niet-actieve recepten worden niet meer getoond op de openbare overzichtspagina
- RecipePolicy uitgebreid: een niet-actief recept is alleen te zien voor de maker en de admin
- Link Beheer in de navigatie, alleen zichtbaar voor admins

## 30 december 2026
- Migration voor de likes-tabel met user_id en recipe_id (unieke combinatie)
- Model Like toegevoegd met relaties, User en Recipe hebben nu likes
- LikeController met een aparte actie (toggle) die via POST een like toevoegt of weghaalt
- RecipePolicy uitgebreid: je kunt alleen actieve recepten van anderen liken
- Aantal likes en like-knop op de detailpagina

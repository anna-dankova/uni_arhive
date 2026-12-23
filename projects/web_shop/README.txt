
USER:
Ivan
ivan.novak@g.com
123456

ADMIN:
admin@pcshop.local
password

PC Parts Shop
=============
Spletna trgovina za racunalniske komponente, izdelana s PHP, MySQL in Bootstrap.

Funkcije
--------
- Katalog izdelkov z iskanjem po imenu in filtrom po kategoriji
- Stran s podrobnostmi izdelka, koda 404 za neobstojecega izdelka
- Kosarica v seji, sprememba kolicine in brisanje izdelkov
- Potrditev narocila le za prijavljene uporabnike, narocilo se ustvari v transakciji in zaloga se znizi
- Registracija in prijava z vlogama user in admin
- Admin lahko doda, uredi in izbrise izdelke
- REST API za izdelke
- Ena stran nalozi izdelke iz API-ja s fetch
- Stevec kosarice se posodablja z JavaScript brez osvezitve strani

Tehnologije in razlicice
-------------------------
PHP: 8.2 (slika php:8.2-apache, PHP 8.2.37)
Apache: 2.4.72
MySQL: 8.0 (slika mysql:8.0, streznik 8.0.46)
phpMyAdmin: 5.2.3
Bootstrap: 5.3.3 (CDN)
Docker / Docker Compose: Docker Desktop (v4.103.0)

Bootstrap se nalaga prek CDN:
https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css

Brez interneta se Bootstrap ne nalagaja in strani niso oblikovane. Lokalni style.css in PHP delujeta.

Struktura projekta
------------------
web-shop/
  docker-compose.yml
  Dockerfile
  sql/
    shema.sql
  src/
    db.php
    index.php
    product.php
    api_products.php
    cart.php
    cart_add.php
    checkout.php
    thank_you.php
    register.php
    login.php
    logout.php
    admin.php
    product_add.php
    product_edit.php
    product_delete.php
    style.css
    api/
      products.php

Baza podatkov
-------------
Ime baze: shop

Tabele:
- categories - id, name
- products - id, name, description, price, stock, category_id
- users - id, name, email, password_hash, role, created_at
- orders - id, user_id, total_price, created_at
- order_items - id, order_id, product_id, quantity, price_at_order

Tuji kljuci: products.category_id -> categories.id, orders.user_id -> users.id, order_items.order_id -> orders.id, order_items.product_id -> products.id.

Shema je v sql/shema.sql in se ob prvem zagonu posode samodejno uvozi.

Docker - kako zagnati
---------------------
Namesti Docker Desktop in ga zagni. Nato odpri terminal v mapi projekta, kjer se nahaja docker-compose.yml.

Zagon vseh posod:
    docker compose up -d

Nato odpri v brskalniku:
    Trgovina: http://localhost:8080
    phpMyAdmin: http://localhost:8081

Zaustavitev:
    docker compose down

Ponastavitev baze podatkov (container se izbriše, baza se ponovno ustvari iz sql/shema.sql):
    docker compose down -v
    docker compose up -d

Druge uporabne ukaze:
    docker compose ps
    docker compose logs -f
    docker compose restart web

Containers: web na portu 8080, db (MySQL, znotraj Dockerja dostopna kot host db), phpmyadmin na portu 8081.

Uporabniski racuni
------------------
Vloga | E-posta | Geslo
admin | admin@pcshop.local | password
user | ivan.novak@g.com | 123456

Nov uporabniski racun je mogoc ustvariti na strani Register.

REST API
--------
Koncnica: api/products.php

GET api/products.php - seznam izdelkov, koda 200
GET api/products.php?id=1 - en izdelek, koda 200 ali 404
POST api/products.php - ustvari izdelek, koda 201 ali 422
PUT api/products.php?id=1 - posodobi izdelek, koda 200 ali 404
DELETE api/products.php?id=1 - izbrisi izdelek, koda 204 ali 404

Odgovori so v formatu JSON. POST, PUT in DELETE zahtevajo token v glavi:

Token je definiran kot konstanta v src/api/products.php.

Opombe
------
Placilo in dostava nista implementirani. Po narocilu stran prikaze "Placilo bo dodano pozneje".
Vse poizvedbe v bazo uporabljajo prepare / execute.
Uporabniski vnos se izpise z htmlspecialchars.
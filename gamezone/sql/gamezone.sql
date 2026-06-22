-- =====================================================
-- GameZone - export baze podataka
-- Projektni zadatak - Web programiranje
-- Uvoz: phpMyAdmin -> Import -> odaberi ovu datoteku
-- =====================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS gamezone CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gamezone;

-- ---------------------------------------------------
-- Tablica: kategorije
-- ---------------------------------------------------
DROP TABLE IF EXISTS kategorije;
CREATE TABLE kategorije (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    naziv VARCHAR(60) NOT NULL,
    slug VARCHAR(60) NOT NULL,
    opis VARCHAR(255) DEFAULT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_kategorije_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO kategorije (id, naziv, slug, opis) VALUES
(1, 'Akcija', 'akcija', 'Brzi refleksi, eksplozije i adrenalin.'),
(2, 'Avantura', 'avantura', 'Priče koje vas vode u nepoznate svjetove.'),
(3, 'Sport', 'sport', 'Natjecanje, taktika i timski duh.'),
(4, 'Strategija', 'strategija', 'Planiranje, taktika i izgradnja carstava.'),
(5, 'RPG', 'rpg', 'Razvijajte lik, donosite odluke, pišite legendu.');

-- ---------------------------------------------------
-- Tablica: korisnici
-- ---------------------------------------------------
DROP TABLE IF EXISTS korisnici;
CREATE TABLE korisnici (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    ime VARCHAR(60) NOT NULL,
    prezime VARCHAR(60) NOT NULL,
    email VARCHAR(120) NOT NULL,
    lozinka VARCHAR(255) NOT NULL,
    uloga ENUM('kupac','admin') NOT NULL DEFAULT 'kupac',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_korisnici_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Zaporka za oba korisnika ispod (samo za testiranje!): Admin123!
-- Hash je generiran pomoću password_hash() (bcrypt) - NIKAD ne spremati plain-text zaporke.
INSERT INTO korisnici (id, ime, prezime, email, lozinka, uloga) VALUES
(1, 'Ana', 'Admin', 'admin@gamezone.hr', '$2y$10$ME7XU3SkrwGWsiLWvYZwb.tri3t0V.xqy4Aa3T7ZTcwPXjr097Yta', 'admin');

-- ---------------------------------------------------
-- Tablica: proizvodi
-- ---------------------------------------------------
DROP TABLE IF EXISTS proizvodi;
CREATE TABLE proizvodi (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    kategorija_id INT UNSIGNED NOT NULL,
    naziv VARCHAR(120) NOT NULL,
    slug VARCHAR(140) NOT NULL,
    opis_kratki VARCHAR(255) NOT NULL,
    opis_dugi TEXT NOT NULL,
    cijena DECIMAL(8,2) NOT NULL,
    slika VARCHAR(180) NOT NULL,
    izdavac VARCHAR(80) NOT NULL,
    datum_izlaska DATE NOT NULL,
    kolicina INT NOT NULL DEFAULT 50,
    istaknuto TINYINT(1) NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_proizvodi_slug (slug),
    KEY fk_proizvodi_kategorija (kategorija_id),
    CONSTRAINT fk_proizvodi_kategorija FOREIGN KEY (kategorija_id) REFERENCES kategorije(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO proizvodi (id, kategorija_id, naziv, slug, opis_kratki, opis_dugi, cijena, slika, izdavac, datum_izlaska, kolicina, istaknuto) VALUES
(1, 1, 'Crimson Protocol', 'crimson-protocol', 'Brutalna pucačina iz prvog lica u sukobljenom megagradu.', 'Crimson Protocol je akcijska pucačina smještena u distopijski megagrad razderan sukobom korporacija. Vodite tim plaćenika kroz vertikalne razine, koristite razoran arsenal oružja i taktički štit kako biste preživjeli najopasnije misije u podzemlju. Kampanja nudi 14 misija, a online način rada uključuje natjecateljske i kooperativne modove.', 39.99, 'crimson-protocol.svg', 'Obsidian Forge Studios', '2025-03-14', 80, 1),
(2, 1, 'Iron Vendetta', 'iron-vendetta', 'Osveta u oklopu - razorna akcija s mehaničkim oklopima.', 'U Iron Vendetti upravljate teško naoružanim borbenim oklopom u potrazi za osvetom protiv korporacije koja je uništila vaš dom. Igra kombinira brzu borbu izbliza s razornim oružjem na daljinu, a svaka nadogradnja oklopa mijenja stil igranja. Sadrži dinamičnu kampanju s više završetaka.', 49.99, 'iron-vendetta.svg', 'Ferrum Interactive', '2024-11-02', 45, 0),
(3, 1, 'Neon Strike: Reload', 'neon-strike-reload', 'Arkadna pucačina nabijena neonskom estetikom 80-ih.', 'Neon Strike: Reload vraća duh arkadnih pucačina 80-ih uz moderne mehanike. Jurite kroz neonom obasjane ulice, sakupljajte power-up-ove i obarajte rekorde na ljestvici najboljih. Idealna igra za brze partije i natjecanje s prijateljima.', 24.99, 'neon-strike-reload.svg', 'Pixel Pulse Games', '2023-07-21', 120, 0),
(4, 2, 'Whispering Hollow', 'whispering-hollow', 'Atmosferična avantura o selu prepunom tajni.', 'Whispering Hollow vodi vas u maglovito selo u kojem su svi stanovnici nestali preko noći. Istražujte napuštene kuće, sastavljajte tragove i otkrijte istinu skrivenu ispod površine mirnog krajolika. Igra naglašava istraživanje, slagalice i pripovijedanje bez borbe.', 34.99, 'whispering-hollow.svg', 'Lantern & Ink', '2025-01-10', 60, 1),
(5, 2, 'Ashes of Veldoria', 'ashes-of-veldoria', 'Epska avantura kroz spaljeno kraljevstvo u obnovi.', 'Ashes of Veldoria prati putnika koji pokušava obnoviti kraljevstvo razoreno ratom. Istražite ogroman otvoreni svijet, sklapajte saveze s preživjelim frakcijama i donosite odluke koje oblikuju sudbinu cijele regije. Sadrži dinamičan sustav vremena i izmjenu dana i noći.', 44.99, 'ashes-of-veldoria.svg', 'Veldoria Works', '2024-09-05', 55, 0),
(6, 2, 'The Last Cartographer', 'the-last-cartographer', 'Crtajte karte nepoznatih zemalja dok otkrivate svijet.', 'U The Last Cartographer igrate posljednjeg kartografa starog reda, zaduženog za mapiranje zemalja koje nestaju iz sjećanja svijeta. Jedinstvena mehanika ručnog crtanja karte tijekom istraživanja čini svaki prolaz drugačijim. Smirena, kontemplativna igra s dubokom pričom.', 29.99, 'the-last-cartographer.svg', 'Quiet Horizon', '2025-05-18', 40, 0),
(7, 3, 'Street Hoops Legacy', 'street-hoops-legacy', 'Ulična košarka s ekipom, stilom i pravim ritmom grada.', 'Street Hoops Legacy donosi adrenalin uličnih košarkaških igrišta. Stvorite svog igrača, gradite reputaciju kroz turnire diljem grada i otključajte stotine poteza i kombinacija. Kooperativni i natjecateljski online modovi podržavaju do 4 igrača.', 34.99, 'street-hoops-legacy.svg', 'Concrete Court Games', '2024-06-12', 70, 0),
(8, 3, 'Velocity Grand Prix', 'velocity-grand-prix', 'Arkadne utrke s preko 40 staza i potpunom prilagodbom bolida.', 'Velocity Grand Prix je arkadna utrkivačka igra koja stavlja naglasak na brzinu i spektakl. Prilagodite svoj bolid do najsitnijih detalja, natječite se na više od 40 staza diljem svijeta i sudjelujte u sezonskim online prvenstvima.', 39.99, 'velocity-grand-prix.svg', 'Turbo Lab', '2023-12-01', 90, 1),
(9, 3, 'Power Slam Arena', 'power-slam-arena', 'Ekipni sportski spektakl u futurističkoj areni.', 'Power Slam Arena kombinira elemente rukometa i futurističkog sporta u brzim, akrobatskim mečevima. Sastavite ekipu, iskoristite posebne sposobnosti igrača i probijte se do svjetskog prvenstva. Lokalni multiplayer za zabavu uživo s prijateljima.', 29.99, 'power-slam-arena.svg', 'Arena Nine', '2024-02-22', 65, 0),
(10, 4, 'Dominion: Age of Embers', 'dominion-age-of-embers', 'Izgradite carstvo iz pepela u potezno-realnoj strategiji.', 'Dominion: Age of Embers stavlja vas na čelo mlade nacije koja se mora izboriti za svoje mjesto na opustošenom kontinentu. Upravljajte ekonomijom, diplomacijom i vojskom u kombinaciji poteznih i odluka u stvarnom vremenu. Sadrži kampanju s 20 scenarija.', 44.99, 'dominion-age-of-embers.svg', 'Ember Citadel', '2024-10-09', 50, 1),
(11, 4, 'Starforge Command', 'starforge-command', 'Svemirska 4X strategija o kolonizaciji i diplomaciji.', 'Starforge Command je 4X strategija u kojoj istražujete galaksiju, kolonizirate planete i pregovarate ili ratujete s desetcima izvanzemaljskih frakcija. Duboko stablo istraživanja i prilagodljiv sustav brodova daju gotovo beskonačnu reigrivost.', 49.99, 'starforge-command.svg', 'Nebula Forge', '2025-02-27', 35, 0),
(12, 4, 'Siegecraft Chronicles', 'siegecraft-chronicles', 'Srednjovjekovna strategija opsada i izgradnje utvrda.', 'Siegecraft Chronicles vraća igrače u doba viteza i opsadnih strojeva. Dizajnirajte vlastite utvrde, planirajte opsade u stvarnom vremenu i vodite svoju kuću kroz generacije sukoba. Uključuje uređivač karata za vlastite bitke.', 27.99, 'siegecraft-chronicles.svg', 'Stonewall Studio', '2023-09-15', 55, 0),
(13, 5, 'Soulbound Realms', 'soulbound-realms', 'Tamni RPG o vezivanju duša i otkupljenju.', 'Soulbound Realms prati lutalicu obilježenu prokletstvom koje veže njezinu dušu uz pale heroje prošlosti. Istražite raspadajuće kraljevstvo, prikupite sposobnosti vezanih duša i donesite teške moralne odluke koje oblikuju kraj priče.', 54.99, 'soulbound-realms.svg', 'Pale Hollow Studios', '2025-04-03', 40, 1),
(14, 5, 'Twilight Pact', 'twilight-pact', 'RPG o dogovorima s drevnim silama sumraka.', 'Twilight Pact je RPG s naglaskom na pregovaranje i posljedice. Svaki savez koji sklopite s drevnim silama mijenja svijet oko vas - od izgleda krajolika do ponašanja stanovnika. Sustav borbe temeljen na potezima nagrađuje promišljenu strategiju.', 39.99, 'twilight-pact.svg', 'Dusk Anvil', '2024-08-19', 48, 0),
(15, 5, 'Wraithmoor Saga', 'wraithmoor-saga', 'Opsežan RPG s otvorenim svijetom i dubokim craftingom.', 'Wraithmoor Saga nudi prostran otvoreni svijet prepun frakcija, tajni i opasnosti. Razvijajte lik kroz fleksibilan sustav vještina, izrađujte opremu od materijala koje sakupite i gradite vlastitu utvrdu kao bazu za daljnja istraživanja.', 59.99, 'wraithmoor-saga.svg', 'Wraithmoor Collective', '2024-12-06', 30, 0);

-- ---------------------------------------------------
-- Tablica: narudzbe
-- ---------------------------------------------------
DROP TABLE IF EXISTS narudzbe;
CREATE TABLE narudzbe (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    korisnik_id INT UNSIGNED DEFAULT NULL,
    ime VARCHAR(60) NOT NULL,
    prezime VARCHAR(60) NOT NULL,
    email VARCHAR(120) NOT NULL,
    adresa VARCHAR(160) NOT NULL,
    grad VARCHAR(80) NOT NULL,
    postanski_broj VARCHAR(12) NOT NULL,
    telefon VARCHAR(30) NOT NULL,
    ukupno DECIMAL(8,2) NOT NULL,
    status ENUM('zaprimljeno','u obradi','poslano','dostavljeno') NOT NULL DEFAULT 'zaprimljeno',
    datum DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY fk_narudzbe_korisnik (korisnik_id),
    CONSTRAINT fk_narudzbe_korisnik FOREIGN KEY (korisnik_id) REFERENCES korisnici(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------
-- Tablica: narudzba_stavke
-- ---------------------------------------------------
DROP TABLE IF EXISTS narudzba_stavke;
CREATE TABLE narudzba_stavke (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    narudzba_id INT UNSIGNED NOT NULL,
    proizvod_id INT UNSIGNED DEFAULT NULL,
    naziv_proizvoda VARCHAR(120) NOT NULL,
    cijena DECIMAL(8,2) NOT NULL,
    kolicina INT NOT NULL,
    PRIMARY KEY (id),
    KEY fk_stavke_narudzba (narudzba_id),
    KEY fk_stavke_proizvod (proizvod_id),
    CONSTRAINT fk_stavke_narudzba FOREIGN KEY (narudzba_id) REFERENCES narudzbe(id) ON DELETE CASCADE,
    CONSTRAINT fk_stavke_proizvod FOREIGN KEY (proizvod_id) REFERENCES proizvodi(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------
-- Tablica: poruke (kontakt forma)
-- ---------------------------------------------------
DROP TABLE IF EXISTS poruke;
CREATE TABLE poruke (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    ime VARCHAR(80) NOT NULL,
    email VARCHAR(120) NOT NULL,
    naslov VARCHAR(160) NOT NULL,
    poruka TEXT NOT NULL,
    procitano TINYINT(1) NOT NULL DEFAULT 0,
    datum DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

SET FOREIGN_KEY_CHECKS = 1;

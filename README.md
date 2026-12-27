# KompSklep — instrukcja uruchomienia

*Dla osób uruchamiających projekt na innym komputerze · 27 grudnia 2026*

Projekt można uruchomić przez **XAMPP albo przez Docker** (wystarczy jeden wariant). W obu baza i 100 produktów powstają z pliku `database/schema.sql`, więc nie trzeba uruchamiać migracji.

---

## Wariant A: XAMPP

**Wymagany jest XAMPP z PHP 8.**

1. Skopiuj projekt do folderu `htdocs/computer_shop` (Windows: `C:\xampp\htdocs\computer_shop`, Linux: `/opt/lampp/htdocs/computer_shop`). Folder musi nazywać się dokładnie `computer_shop`.

2. Uruchom Apache i MySQL.

3. Skopiuj `config/config.example.php` jako `config/config.php`. Jeśli MySQL ma hasło, wpisz je w linii `'pass'`.

4. Wejdź na `http://localhost/phpmyadmin`, otwórz zakładkę **Import** i zaimportuj `database/schema.sql`.

   **Uwaga:** import usuwa istniejącą bazę `computer_shop` razem ze wszystkimi danymi.

5. Utwórz konto administratora (hasło: co najmniej 8 znaków). W terminalu, w folderze projektu, wpisz:

   ```bash
   php database/create_admin.php admin@example.com admin TwojeHaslo
   ```

   Jeśli system nie znajduje polecenia `php`, zamiast niego wpisz:

   **Windows:**
   ```bash
   C:\xampp\php\php.exe
   ```

   **Linux:**
   ```bash
   /opt/lampp/bin/php
   ```

6. Otwórz sklep:

   `http://localhost/computer_shop`

   **Panel administratora:**

   `http://localhost/computer_shop/admin/login`

---

## Wariant B: Docker

**Wymagany jest Docker Desktop (Windows, macOS) lub Docker Engine z wtyczką Compose (Linux). XAMPP nie jest potrzebny.**

1. Otwórz terminal w folderze projektu.

2. Skopiuj `config/config.example.php` jako `config/config.php`. Niczego w nim nie zmieniaj.

3. Uruchom kontenery. Za pierwszym razem potrwa to kilka minut, a baza utworzy się automatycznie.

   ```bash
   docker compose up -d --build
   ```

4. Utwórz konto administratora (hasło: co najmniej 8 znaków):

   ```bash
   docker compose exec app php database/create_admin.php admin@example.com admin TwojeHaslo
   ```

5. Otwórz sklep:

   `http://localhost:8080`

   **Panel administratora:**

   `http://localhost:8080/admin/login`

**Zatrzymywanie projektu:**

Polecenie `docker compose down` zatrzymuje projekt i zachowuje dane.

Polecenie `docker compose down -v` usuwa także bazę.

---

## Dostęp z telefonu lub innego komputera w tej samej sieci

1. Sprawdź adres IP komputera, na którym działa projekt:

   **Windows:**
   ```bash
   ipconfig
   ```

   **Linux:**
   ```bash
   hostname -I
   ```

   **macOS:**
   ```bash
   ipconfig getifaddr en0
   ```

2. Otwórz projekt zgodnie z używanym wariantem:

   **XAMPP:**

   `http://ADRES_IP/computer_shop`

   **Docker:**

   W `docker-compose.yml` zmień `"127.0.0.1:8080:80"` na `"8080:80"`, wykonaj `docker compose up -d` i otwórz:

   `http://ADRES_IP:8080`

Jeśli strona się nie otwiera, sprawdź, czy zapora systemowa nie blokuje połączenia.

---

## Najczęstsze problemy

| Problem | Rozwiązanie |
|---|---|
| Connection refused w XAMPP | Uruchom MySQL w panelu XAMPP. |
| Connection refused w Dockerze | Polecenie `docker compose exec app printenv DB_HOST` powinno wyświetlić `db`. Jeśli nic nie wyświetla, w projekcie brakuje pliku `docker-compose.override.yml` (lub linii `DB_HOST: db` w `docker-compose.yml`). |
| Strona bez stylów w XAMPP | Folder w `htdocs` ma inną nazwę niż `computer_shop`. |
| Port 8080 jest zajęty | W `docker-compose.yml` zmień 8080 na inny numer, np. 8081. |

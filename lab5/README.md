
# Laboratorul 5: Securitatea WordPress

**Scopul lucrării**: Consolidarea celor mai importante practici de securitate în WordPress: gestionarea rolurilor și parolelor, actualizări, hardening de bază (wp-config.php, permisiuni, dezactivarea editorului), backup, monitorizarea activității și configurarea pas cu pas a All In One WP Security & Firewall (AIOS) pentru protecție împotriva atacurilor de tip brute-force, WAF de bază și controlul permisiunilor.

## Efectuarea lucrării

1. Am activat modul de depanare în WordPress

    ```bash
    cd /opt/lampp/htdocs/wordpress/wp-content
    cat "define('WP_DEBUG', true);" >> wp-config.php
    ```

2. În dashboard, am creat un utilizator nou `helper` cu rol de `Contributor`. Acesta are o parolă puternică, la fel ca utilizatorul `admin`,

    ![](img/user_creation.png)

3. Am verificat ce actualizări există pentru Wordpress, teme și plugin-uri. La moment, totul este up-to-date

    ![](img/update_check.png)

4. Am activat actualizările automate pentru plugin-uri.

    ![](img/plugin_auto_updates.png)

5. Am dezactivat editarea fișierelor din panoul de administrare prin comanda:

    ```bash
    sudo sed -i "s/<?php/<?php\ndefine('DISALLOW_FILE_EDIT', true);/" /opt/lampp/htdocs/wordpress/wp-config.php
    ```

6. Am setat permisiunile corecte pentru foldere și fișiere:

    ```bash
    sudo find /opt/lampp/htdocs/wordpress -type d -exec chmod 755 {} \;
    sudo find /opt/lampp/htdocs/wordpress -type f -exec chmod 644 {} \;
    ```

7. Am adăugat o regulă de securitate în `.htaccess`:

    ```bash
    sudo tee -a /opt/lampp/htdocs/wordpress/.htaccess << 'EOF'

    <files wp-config.php>
    order allow,deny
    deny from all
    </files>
    EOF
    ```

8. Am instalat plugin-ul `All In One WP Security & Firewall` și am acceptat configurările inițiale

    ![](img/aios.png)

9. Am aplicat următoarele configurări de securitate:

    1. `AIOS/User Security/Login lockout/Enable login lockout feature` - true
    2. `AIOS/User Security/Login lockout/Max login attempts` - 5
    3. `AIOS/User Security/Login lockout/Login retry time period (min)` - 15
    4. `AIOS/User Security/Login lockout/Minimum lockout time length` - 30
    5. `AIOS/User Security/Login lockout/Maximum lockout time length` - 60
    6. `AIOS/User Security/Login lockout/Notify by email` - true
    7. `AIOS/User Security/Force logout/Enable force user logout` - true
    8. `AIOS/User Security/Force logout/Logout the user after X minutes` - 1440
    9. `AIOS/User Security/User accounts/Change admin username` -> WP-manager
    10. `AIOS/User Security/Manual approval/Enable manual approval of new registrations` - true
    11. `AIOS/File security/Set recomended permissions`
    12. `AIOS/Firewall/.htaccess rules/Enable basic firewall protection` - true
    13. `AIOS/Firewall/PHP rules/URL security/Deny bad query strings` - true
    14. `AIOS/Firewall/PHP rules/nG firewall rules/Enable 6G firewall protections` - true
    15. `AIOS/Brute force/Rename login page/Enable rename login page feature` - true
    16. `AIOS/Brute force/Rename login page/Login page URL` - login-managing
    17. `AIOS/Scanner/File change detection settings/Enable automated file change detection scan` - true
    18. `AIOS/Scanner/File change detection settings/Send email when change detected` - true

10. La sugestia AIOS, am instalat plugin-ul `UpdraftPlus`. În plugin, am creat un backup al bazei de date.

11. Într-o fereastră privată, încerc să mă loghez cu o parolă greșită de 5 ori. După aceea am fost blocat.

    ![](img/blocked.png)

12. În admin, confirm că IP-ul a fost blocat și am deblocat IP-ul:

    ![](img/admin_blocked.png)

13. Am șters o postare și o imagine. Apoi am navigat în `UpdraftPlus` pentru a face restore.

    ![](img/restore.png)

14. Am verificat și confirmat că elementele șterse au fost restaurate

## Întrebări de control

1. De ce DISALLOW_FILE_EDIT și permisiunile corecte pe wp-config.php reduc semnificativ riscul post-exploit?

    DISALLOW_FILE_EDIT elimină editorul de cod din admin — chiar dacă un atacator obține acces admin, nu poate injecta cod PHP direct prin interfață. Permisiuni chmod 600 pe wp-config.php — nimeni altcineva pe server nu poate citi credențialele DB sau cheile de autentificare. Ambele sunt măsuri post-exploit: nu previn intrarea, dar limitează daunele.

2. Ce setări ai ales pentru Login Lockdown/Firewall și de ce (explică echilibrul între securitate și experiența utilizatorului)?

    Am ales 5 încercări greșite, blocare peste 30 min pentru a bloca actorii malițioși, dar de a permite utilizatorilor obișnuiți care au uitat parola mai multe șanse.
    Am ales un lsug personalizat `/login-managing` pentru a preveni boții să acceseze dashboard-ul prin căi convenționale.
    Am activat protecții de firewall 6G pentru a scana a preveni o mulțime de atacuri.

3. Cu ce se deosebesc măsurile de protecție la nivel WordPress (plugin/WAF) față de cele la nivelul serverului web și al sistemului de operare?

    Masurile la nivel de Wordpress acționeză după încărcarea PHP și pot fi ocolite  dacă PHP e compromis.
    Măsurile la nivel de server web acționează înainte de încărcarea PHP, dar nu înțelege logica Wordpress.
    Măsurile la nivel de sistem acționează la nivelul nucleului, dar nu inspectează cererile HTTP.

4. Ce trebuie inclus neapărat într-un backup „complet” WordPress și cum verifici dacă restaurarea funcționează cu adevărat?

    Trebuie de inclus baza de date, folderul `/wp-content/`, `wp-config.php` și `.htaccess`. Verificăm prin restaurarea pe un mediu izolat și confirmând manual că frontend-ul, admin-ul și plugin-urile funcționează înainte de aplica restaurarea global sau prin alte metode de deployment.

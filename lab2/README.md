
# Laboratorul 2: Introducere în WordPress

**Scopul lucrării**: Să înveți cum să instalezi WordPress într-un mediu local, să te familiarizezi cu panoul de administrare, să modifici aspectul site-ului prin teme și să extinzi funcționalitatea acestuia cu ajutorul plugin-urilor.

## Efectuarea lucrării

1. Am vizitat apachefriends.org pentru a descărca xampp

2. Am instalat xampp

    ```bash
    cd ~/Downloads
    chmod +x xampp-linux-x64-8.2.12-0-installer.run
    sudo ./xampp-linux-x64-8.2.12-0-installer.run

    sudo /opt/lampp/manager-linux-x64.run
    ```

3. Am startat serverele Apache, MySQL și ProFTPD

    ![](img/xampp_servers.png)

4. Pentru a testa că xampp servește site-ul, am navigat la `localhost` în browser

    ![](img/xampp_localhost.png)

5. Pentru a preveni unele probleme pe linux, setez următoarele permisiuni

    ```bash
    sudo chown -R trulyno:daemon /opt/lampp/htdocs
    sudo chmod -R 755 /opt/lampp/htdocs
    ```

6. Navigez la `localhost/phpmyadmin` pentru a crea o bază de date pentru WordPress

    ![](img/database_creation.png)

7. Am descărcat wordpress de pe wordpress.org și îl plasez în xampp

    ```bash
    unzip wordpress-6.9.4.zip
    sudo mv ~/Downloads/wordpress /opt/lampp/htdocs/wordpress
    sudo chown -R daemon:daemon /opt/lampp/htdocs/wordpress
    ```

8. Deschid `localhost/wordpress` pentru a instala și accesa WordPress. Am configurat setările pentru WordPress.

    ![](img/wordpress_creation.png)

9. După instalare, creez un site și setez utilizatorul în WordPress. După aceea pot accesa dashboard-ul

    ![](img/wordpress_site.png)
    ![](img/wordpress_dashboard.png)

10. În WordPress, navighez la Settings/General și ajustez fusul orar

11. Apoi, navigez la Settings/Permalinks și selectez opțiunea Post

12. Selectez o temă default pentru WordPress și o aplic

    ![](img/wordpress_theme.png)

13. În editor, adaug un logo, editez culorile și textul de pe pagină.

    ![](img/wordpress_customization.png)

14. În Plugins, instalez `Classic Editor` și `Contact Form 7`. Le activez.

    ![](img/wordpress_plugins.png)

15. Creez un formular nou pe baza plugin-ului `Contact Form 7` și obțin un cod pe care îl atașez pe o pagină nouă

    ![](img/wordpress_contact.png)

16. Pentru a testa că plugin-urile funcționează, dezactivez `Contact Form 7` și navighez pe pagina de contact. Formularul nu mai este vizibil.

    ![](img/wordpress_deactivated.png)

17. Creez două postări noi pe WordPress și navighez pentru a le vedea

    ![](img/wordpress_post.png)

## Întrebări de control

1. Ce face o temă în WordPress și ce face un plugin?

    O temă setează aspectul vizual al site-ului, însă un plugin adaugă funcționalități pe site.

2. De ce nu se pierde conținutul site-ului atunci când se schimbă tema?

    Deoarece conținutul este stocat aparte de temă, în baza de date. Tema doar utilizează conținutul și îl afișează.

3. Cum se poate modifica aspectul site-ului fără a edita codul?

    Poți modifica aspectul prin editorul WordPress, plugin-uri de page building și opțiuni avansate ale temelor.

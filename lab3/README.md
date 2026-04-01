
# Laboratorul 3: Dezvoltarea unei teme WordPress simple

**Scopul lucrării**: Să înveți cum să creezi o temă WordPress personalizată, să înțelegi structura sa minimă și principiile de funcționare ale șabloanelor.

## Efectuarea lucrării

1. Am activat modul de depanare în WordPress

    ```bash
    cd /opt/lampp/htdocs/wordpress/wp-content
    cat "define('WP_DEBUG', true);" >> wp-config.php
    ```

2. Am accesat `/wp-content/themes` și am creat folderul pentru o temă nouă

    ```bash
    cd themes
    sudo mkdir my-theme
    ```

3. Am creat fișierele necesare pentru temă. Am adăugat un screenshot 1200x900px ca imaginea de previzualizare a temei

    Structura temei:

    | Fișier | Rol |
    |---|---|
    | `style.css` | Foaia de stiluri principală; conține și metadatele temei (Name, Author etc.) |
    | `functions.php` | Înregistrează funcționalități: scripturi, widget-uri, suport pentru miniaturi etc. |
    | `index.php` | Șablon de rezervă (fallback) pentru orice tip de conținut |
    | `header.php` | Antetul paginii – `<head>`, navigare; inclus cu `get_header()` |
    | `footer.php` | Subsolul paginii; inclus cu `get_footer()` |
    | `sidebar.php` | Bara laterală cu widget-uri; inclusă cu `get_sidebar()` |
    | `page.php` | Șablon pentru paginile statice WordPress |
    | `single.php` | Șablon pentru o postare individuală de tip blog |
    | `archive.php` | Șablon pentru arhive (categorie, etichetă, dată) |
    | `comments.php` | Secțiunea de comentarii; inclusă cu `comments_template()` |

4. În WordPress verific dacă tema a fost adăugată și activez tema.

    ![](img/theme_activated.png)

5. Verific cum tema a fost aplicată pe site.

    ![](img/theme_applied.png)

## întrebări de control

1. Care sunt cele două fișiere obligatorii pentru orice temă WordPress?
Orice temă WordPress necesită `style.css` cu metadatele temei și `index.php` care conține șablonul de rezervă.

2. Cum se includ părțile comune ale șabloanelor (header, footer, sidebar)?
WordPress oferă funcții native pentru a include aceste componente, precum `get_header()`, `get_footer()` și `get_sidebar()`.

3. Care este diferența dintre index.php, single.php și page.php?
`index.php` este pagina de fallback, `single.php` afișează un articol, iar `page.php` afișează o pagină statică individuală.

4. Care este rolul fișierului functions.php într-o temă?
`functions.php` conține funcționalitățile site-ului, precum încărcarea temei, asemenea unui plugin.

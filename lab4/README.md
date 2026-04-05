
# Laboratorul 4: Dezvoltarea unui plugin pentru WordPress

**Scopul lucrării**: Să înveți modelul extensibil de date al WordPress: crearea unui CPT (Custom Post Type), a unei taxonomii personalizate, a metadatelor cu metabox în panoul de administrare, precum și implementarea unui widget pentru afișarea datelor pe site.

## Efectuarea lucrării

1. Am activat modul de depanare în WordPress

    ```bash
    cd /opt/lampp/htdocs/wordpress/wp-content
    cat "define('WP_DEBUG', true);" >> wp-config.php
    ```

2. Am accesat `/wp-content/plugins` și am creat folderul pentru un plugin nou

    ```bash
    cd plugins
    sudo mkdir usm-notes
    ```

3. Am creat plugin-ul în fișierul `usm-notes.php`

    Fișierul conține următoarele componente principale:

    - **Header** — metadatele plugin-ului (nume, descriere, versiune, autor).
    - **CPT `usm_note`** — tip de postare personalizat *Notes*, cu suport pentru titlu și editor, arhivă și slug `/notes`.
    - **Taxonomie `usm_priority`** — taxonomie ierarhică *Priority* asociată CPT-ului.
    - **Metabox *Reminder Date*** — câmp de dată afișat în panoul lateral al editorului, cu validare (câmp obligatoriu, format `YYYY-MM-DD`, dată viitoare).
    - **Coloană admin sortabilă** — afișează data reminder în lista de note din `/wp-admin`.
    - **Shortcode `[usm_notes]`** — redă lista notelor publicate, cu filtre opționale `priority` și `before_date`.
    - **Stiluri inline** — CSS pentru lista de note afișată pe site.

4. În WordPress verific dacă plugin-ul a fost adăugat și îl activez.

    ![](img/plugin_activated.png)

5. Creez câteva notițe pentru a testa funcționalitatea

    ![](img/plugin_creation.png)
    ![](img/all_notes.png)

6. Creez o pagină nouă pentru a vizualiza notele

    ![](img/notes_page.png)
    ![](img/notes_view.png)

## Întrebări de control

1. Care este diferența esențială dintre o taxonomie personalizată și un metacâmp? Oferă un exemplu când este mai potrivit să folosești taxonomie și când metadate.

    Taxonomia este sistemul de clasificare și grupare a elementelor, pe când metacâmpul este o dată specifică unui element. Taxonomia obține URL-ul propriu `/categorie/element`.
    De exemplu, ai putea folosi taxonomia pentru a separa paginile unui blog de programare pe limbajul de programare, iar metacâmp pentru tehnica discutată în pagina blogului.

2. De ce este necesar `nonce` la salvarea metacâmpurilor și ce se întâmplă dacă nu este verificat?

    Fără nonce, oricine ar putea trimite cereri POST la wp-admin/post.php și să modifice metacâmpurile postărilor cum ar dori. Dacă nu verificăm nonce, site-ul ar fi vulnerabil la atacuri CSRF.

3. Care sunt cei mai importanți parametri ai register_post_type() și register_taxonomy() pentru frontend și UX (numește cel puțin trei și explică de ce)?

    Cei mai importanți parametrii sunt `labels` - definește textele vizibile în interfața admin, `public` - controlează dacă conținutul este vizibil pe frontend, `rewrite` - definește structura URL-urilor permanente, și `supports` - activează funcționalitățile editorului de acest tip.

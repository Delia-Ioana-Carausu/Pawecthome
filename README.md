# PawectHome 🐾

PawectHome este o platformă web dedicată sprijinirii animalelor fără adăpost în găsirea unei familii iubitoare. Utilizatorii pot vizualiza animalele disponibile pentru adopție și pot trimite mesaje prin intermediul unui formular de contact.

## Funcționalități
*   **Acasă:** Prezentarea platformei și a misiunii sale.
*   **Adopții:** O listă dinamică cu animalele disponibile (nume, rasă, vârstă, descriere și poză).
*   **Contact:** Formular de contact care trimite automat un email folosind PHPMailer către administratorii platformei.
*   **Panou de Administrare:**
    *   Autentificare securizată.
    *   Adăugarea, editarea și ștergerea animalelor din baza de date.
    *   Vizualizarea și gestionarea mesajelor primite de la vizitatori.
    *   Posibilitatea de a adăuga noi administratori.

## Tehnologii Folosite
*   **Frontend:** HTML5, Bootstrap 5 (pentru un design modern și complet responsiv).
*   **Backend:** PHP.
*   **Baza de date:** MySQL.
*   **Altele:** PHPMailer (pentru trimiterea de emailuri securizate via SMTP).

## Instalare (Local)
1. Clonează acest repository: `git clone https://github.com/Delia-Ioana-Carausu/Pawecthome.git`
2. Mută fișierele în folderul serverului tău web local (ex: `htdocs` pentru XAMPP).
3. Creează o bază de date MySQL cu numele `animale_db`.
4. Importă structura bazei de date (sau creează tabelele necesare: `animale`, `contacte`, `admins`).
5. (Opțional) Configurează credențialele de email reale în fișierul `contact.php` pentru a putea testa trimiterea mesajelor.

## Notă de securitate
Aplicația este configurată pentru a rula în mediul local. Pentru deploy pe un server live, asigură-te că folosești variabile de mediu (`.env`) pentru configurarea bazei de date și a serverului SMTP. Parola de aplicație a fost eliminată din codul sursă pentru siguranță.

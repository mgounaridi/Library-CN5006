# Δημοτική Βιβλιοθήκη — CN5006 (Μέρος Α’)

Διαδικτυακή εφαρμογή διαχείρισης δημοτικής βιβλιοθήκης που αναπτύχθηκε στο πλαίσιο του μαθήματος **Web & Mobile Applications Development (CN5006)** του University of East London.

- **Φοιτήτρια:** Μαρία Ιουλία Γουναρίδη
- **Αριθμός Μητρώου:** 3238617
- **Ακαδημαϊκό Έτος:** 2026 - 2027

---

## Τεχνολογίες που χρησιμοποιήθηκαν

- **Back-End:** Αντικειμενοστραφής PHP (PDO, Sessions, RBAC)
- **Βάση Δεδομένων:** MariaDB / MySQL (`utf8mb4`, InnoDB, View `book_availability`)
- **Front-End:** HTML5, CSS3 (mobile-first responsive), Bootstrap 5, JavaScript
- **Χάρτης:** Leaflet.js με δεδομένα OpenStreetMap

---

## Δομή Φακέλων

```text
library_cn5006/
├── prototype/           # Κύριος κώδικας εφαρμογής (PHP, classes, includes, css, js, pictures, database)
├── notes/               # Export βάσης με δοκιμαστικά δεδομένα & απόδειξη κρυπτογράφησης κωδικών
├── .gitignore           # Αποκλεισμός κρυφών αρχείων macOS (.DS_Store)
└── README.md            # Τεκμηρίωση και οδηγίες εγκατάστασης
```

## Οδηγίες Εγκατάστασης & Εκτέλεσης (XAMPP)

1. Αντιγράψτε τον φάκελο `library_cn5006` μέσα στον κατάλογο `htdocs` του XAMPP.
2. Εκκινήστε τις υπηρεσίες **Apache** και **MySQL** από το XAMPP.
3. Ανοίξτε το **phpMyAdmin** (`http://localhost/phpmyadmin`), επιλέξτε **Import** και εισάγετε το αρχείο `notes/library_database.sql` (δημιουργεί τη βάση `library_database`, τους 5 πίνακες, την όψη `book_availability` και τα δοκιμαστικά δεδομένα).
4. Οι ρυθμίσεις σύνδεσης βρίσκονται στο `prototype/includes/config.php` (`DB_HOST = '127.0.0.1'`, `DB_NAME = 'library_database'`, `DB_USER = 'root'`, `DB_PASS = ''`).
5. Ανοίξτε στον browser τη διεύθυνση:
   `http://localhost/library_cn5006/prototype/index.php`

## Κωδικοί Εγγραφής & Δοκιμαστικοί Λογαριασμοί

**Ειδικοί κωδικοί εγγραφής νέων χρηστών:**
- Μέλος Βιβλιοθήκης: `MEMB2026`
- Βιβλιοθηκονόμος: `LIBR2026`

**Έτοιμοι λογαριασμοί στη βάση (`notes/library_database.sql`):**

| Ρόλος | Username | Email | Κωδικός |
| :--- | :--- | :--- | :--- |
| Μέλος | Maria | `maria@maria.gr` | 1234567890 |
| Βιβλιοθηκονόμος | Ioulia | `ioulia@ioulia.gr` | 1234567890 |
| Μέλος | Giannis | `giannis@giannis.gr` | 1234567890 |
| Βιβλιοθηκονόμος | Xristina | `xristina@xristina.gr` | 1234567890 |

## Μηχανισμοί Ασφάλειας

- Κρυπτογράφηση κωδικών πρόσβασης με `password_hash()` / `password_verify()` (bcrypt).
- Χρήση PDO Prepared Statements για προστασία από SQL Injection.
- Προστασία φορμών POST με CSRF tokens και κωδικοποίηση εξόδου (`htmlspecialchars`) έναντι XSS.
- Ασφαλή PHP Sessions (`httponly`, `SameSite=Lax`, `session_regenerate_id`).
- Έλεγχος πρόσβασης βάσει ρόλων (RBAC) με σελίδα HTTP 403 (`Forbidden Action`) για μη εξουσιοδοτημένες ενέργειες.
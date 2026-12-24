# BTL-DTBS
## Description
Library management web app (PHP + MariaDB): manage documents (books, journals) and members, with search, sorting and ratings.

## Run locally
Requires PHP 8.0+ with `mysqli`, and MariaDB 10.4+ (XAMPP works).

1. Create a database named `library`, then import `library_management (2).sql` and `admin.sql`.
2. Create an admin account:

   ```bash
   php create_admin.php <username> <email>
   ```

3. Start the app and open <http://localhost:8000>:

   ```bash
   php -S localhost:8000
   ```

The app connects as `root` without a password on `localhost`. Set `DB_HOST`, `DB_USER`, `DB_PASS` and `DB_NAME` to change that.

### Upgrading an existing database
Passwords are now stored as hashes, which need a wider column. Run this once, then run `create_admin.php` with the existing username to reset its password:

```sql
ALTER TABLE admin MODIFY pass VARCHAR(255) NOT NULL;
```

## ERD 
<div style="display: flex; justify-content: space-around;">
  <img src="ERD.png" alt="ERD" width="80%">
</div>

## Demo Website


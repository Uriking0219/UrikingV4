# UriKing Pizza - Web Project

This project was built for the "Web Systems" assignment (HTML/CSS/JavaScript/PHP/MySQL).

## Pages
- `index.html` - Home (background image + audio + JS output examples)
- `menu.html` - Menu (includes an HTML table)
- `order.html` - Order form (JavaScript builds pizzas dynamically)
- `SubmitOrder.php` - Inserts order into MySQL and shows the updated orders table
- `tracking.html` + `track_order.php` - Track an order by order number
- `contact.html` + `ContactSubmit.php` - Contact form that sends an email
- `calculator.html` + `calculator.php` - PHP calculator (no DB)

## Configuration
Edit `config.php`:
- Set `DB_PASS` to your database password
- Set `CONTACT_TO_EMAIL` to your email

Create the table by running `schema.sql` in phpMyAdmin.

## Git (required for submission workflow)
```bash
git init
git add .
git commit -m "Initial submission"
```
Then create a repository on GitHub and push:
```bash
git remote add origin <REPO_URL>
git branch -M main
git push -u origin main
```

## Hosting
Upload the folder contents to your hosting provider (e.g., 000webhost / ByetHost / InfinityFree) and make sure PHP and MySQL are enabled.

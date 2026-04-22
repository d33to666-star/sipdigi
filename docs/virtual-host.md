Virtual Host setup for SIPDigi (XAMPP on Windows)
===============================================

This document shows how to configure Apache virtual host so you can access the app at http://sipdigi.local instead of the long /sipdigi/sipdigi/public path.

1) Edit Apache vhosts file (example path for XAMPP):

 - Open: `C:\xampp\apache\conf\extra\httpd-vhosts.conf`
 - Add the following block:

```
<VirtualHost *:80>
    ServerName sipdigi.local
    ServerAlias www.sipdigi.local
    DocumentRoot "C:/xampp/htdocs/sipdigi/sipdigi/public"
    <Directory "C:/xampp/htdocs/sipdigi/sipdigi/public">
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
    ErrorLog "logs/sipdigi-error.log"
    CustomLog "logs/sipdigi-access.log" common
</VirtualHost>
```

2) Edit Windows hosts file (run Notepad as Administrator):

 - File: `C:\Windows\System32\drivers\etc\hosts`
 - Add:

```
127.0.0.1    sipdigi.local
```

3) Restart Apache via XAMPP Control Panel.

4) Open in browser: `http://sipdigi.local`

Notes:
- If you prefer to serve from `C:/xampp/htdocs/sipdigi` (no nested `sipdigi/sipdigi`), move the project contents accordingly and update `DocumentRoot`.
- Ensure `mod_rewrite` is enabled and `AllowOverride All` is set so Laravel's `.htaccess` works.

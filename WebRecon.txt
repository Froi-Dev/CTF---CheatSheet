# Web Exploit CTF — Recon & Flag Hunting Guide

Use this before attempting XSS, SQLi, SSTI, command injection, or other exploitation. The goal is to understand **where the flag could be hiding and what attack surface exists**.

---

## 1. Initial Page Recon

* [ ] Open the target normally.
* [ ] Read every visible text element.
* [ ] Check buttons, forms, links, login pages, search boxes, and upload fields.
* [ ] Look for developer comments or unusual messages.
* [ ] Record every parameter you see.

### What to look for

```text
Search fields
Login forms
Registration forms
Username parameters
Password parameters
ID parameters
Language parameters
File parameters
Page parameters
Redirect parameters
Debug messages
Error messages
Hidden links
Admin references
API references
```

Example:

```text
/search?q=test
/profile?id=4
/page?lang=en
/download?file=report.pdf
/login?redirect=/dashboard
```

---

# 2. View Page Source

Always check:

```text
Ctrl + U
```

or:

```bash
curl http://target/
```

Look for:

```html
<!-- TODO remove /admin -->
<!-- flag moved to backup -->
<!-- debug password: test123 -->

<input type="hidden" name="role" value="user">

<script src="/static/app.js"></script>
```

### Interesting keywords

Search for:

```text
flag
ctf
admin
password
passwd
secret
token
api
key
debug
hidden
backup
TODO
FIXME
internal
localhost
127.0.0.1
```

Example:

```bash
curl -s http://target/ | grep -Ei "flag|admin|secret|token|password|debug"
```

---

# 3. Check robots.txt

Visit:

```text
/robots.txt
```

Example:

```text
http://target/robots.txt
```

Look for:

```text
Disallow: /admin/
Disallow: /backup/
Disallow: /secret/
Disallow: /development/
```

A `Disallow` entry does **not** mean you cannot visit it.

It can reveal exactly where the challenge author wants you to investigate.

---

# 4. Check sitemap.xml

Visit:

```text
/sitemap.xml
```

Possible discoveries:

```text
/admin
/login
/api
/api/v1/users
/old
/dev
/internal
/backup
```

---

# 5. Directory and File Discovery

Look for hidden endpoints.

Common targets:

```text
/admin
/administrator
/login
/dashboard
/debug
/dev
/test
/backup
/backups
/old
/api
/api/v1
/internal
/private
/secret
/uploads
/files
/config
```

Useful tools:

```bash
ffuf -u http://target/FUZZ -w wordlist.txt
```

```bash
gobuster dir -u http://target/ -w wordlist.txt
```

Try extensions:

```text
.txt
.php
.html
.js
.json
.xml
.bak
.old
.zip
.tar
.gz
.sql
.db
.sqlite
.log
```

Example:

```bash
ffuf -u http://target/FUZZ -w wordlist.txt -e .php,.txt,.bak,.zip,.json
```

---

# 6. Check Common Sensitive Files

Try:

```text
/.git/
/.git/config
/.env
/.DS_Store
/config.php
/config.json
/settings.json
/database.db
/database.sqlite
/backup.zip
/source.zip
/app.py
/index.php.bak
/web.config
```

Look for:

```text
Database credentials
API keys
Secrets
Source code
Admin credentials
Hidden routes
Flag locations
```

Example `.env`:

```text
DB_USER=ctf
DB_PASSWORD=secret123
FLAG=picoCTF{example_flag}
```

---

# 7. JavaScript Recon

JavaScript is one of the most important places to inspect.

Find `.js` files:

```html
<script src="/static/app.js"></script>
```

Open them directly:

```text
http://target/static/app.js
```

Search for:

```text
flag
admin
secret
token
password
/api/
fetch(
axios
localhost
debug
hidden
```

Command:

```bash
curl -s http://target/static/app.js | grep -Ei "flag|admin|secret|token|api|password"
```

You may discover:

```javascript
fetch("/api/admin/getFlag")
```

or:

```javascript
const SECRET_ENDPOINT = "/internal/debug";
```

---

# 8. Inspect Network Requests

Open:

```text
F12 → Network
```

Refresh the page.

Watch:

```text
XHR
Fetch
Documents
JavaScript
JSON
API requests
```

Look for requests like:

```text
/api/user
/api/login
/api/admin
/api/flag
/api/debug
/graphql
```

Inspect:

```text
Request URL
Request method
GET parameters
POST body
Cookies
Authorization headers
Response body
Status codes
```

A page might hide information visually while the API response still contains it.

Example:

```json
{
    "username": "guest",
    "admin": false,
    "secret": "/api/admin"
}
```

---

# 9. Parameter Recon

Identify every controllable parameter.

Example:

```text
?id=1
?page=home
?file=test.txt
?lang=en
?search=hello
?redirect=/home
?user=guest
```

Then ask:

```text
What happens if I modify this?
```

Test harmless changes first:

```text
?id=1
?id=2

?page=home
?page=test

?lang=en
?lang=abc
```

Watch for:

```text
Different users
Different files
Errors
Stack traces
SQL errors
Template errors
Permission changes
Unexpected redirects
```

---

# 10. Error Hunting

Errors are extremely valuable in CTFs.

Try malformed or unexpected input.

Look for:

```text
SQL syntax errors
Python tracebacks
PHP warnings
Java exceptions
Node.js stack traces
Template errors
Filesystem paths
Database names
Framework names
```

Example:

```text
Warning: include(/var/www/html/pages/test.php)
```

Now you know:

```text
/var/www/html/
```

Example:

```text
jinja2.exceptions.TemplateSyntaxError
```

Possible lead:

```text
SSTI
```

Example:

```text
SQLSTATE[42000]
```

Possible lead:

```text
SQL Injection
```

---

# 11. Cookies

Check:

```text
F12 → Application → Cookies
```

Look for:

```text
role=user
admin=false
username=guest
session=...
auth=...
token=...
```

Questions:

```text
Is the cookie encoded?
Is it Base64?
Is it JSON?
Is the role stored client-side?
Is there a JWT?
```

Example:

```text
role=dXNlcg==
```

Decode:

```bash
echo "dXNlcg==" | base64 -d
```

Result:

```text
user
```

---

# 12. JWT Recon

JWT usually looks like:

```text
xxxxx.yyyyy.zzzzz
```

Decode the first two sections.

Look for:

```json
{
  "username": "guest",
  "role": "user",
  "admin": false
}
```

Inspect:

```text
alg
role
admin
username
permissions
expiration
```

Do not assume the signature is vulnerable—first determine how the application actually validates it.

---

# 13. HTML Forms

For every form, check:

```text
Input names
Hidden inputs
Action URL
HTTP method
Client-side validation
Disabled fields
```

Example:

```html
<form action="/login" method="POST">

<input name="username">
<input name="password">

<input type="hidden" name="role" value="user">
```

Hidden inputs can often be modified before submission.

---

# 14. Inspect HTML Comments

Search:

```html
<!-- -->
```

Example:

```html
<!-- remove test account before production -->
<!-- admin:testpassword -->
<!-- /secret-stage-2 -->
```

CTF creators commonly hide clues here.

---

# 15. Headers Recon

Check headers:

```bash
curl -I http://target/
```

or:

```bash
curl -v http://target/
```

Look for:

```text
Server
X-Powered-By
Location
Set-Cookie
Content-Type
Authorization
Custom X-* headers
```

Example:

```text
Server: Werkzeug/3.x Python/3.x
```

Possible framework:

```text
Flask
```

Another:

```text
X-Powered-By: Express
```

Possible framework:

```text
Node.js / Express
```

Framework identification helps determine what vulnerabilities are worth checking.

---

# 16. HTTP Methods

Determine whether unusual methods work.

Common:

```text
GET
POST
PUT
PATCH
DELETE
OPTIONS
HEAD
```

Check:

```bash
curl -X OPTIONS http://target/
```

Possible response:

```text
Allow: GET, POST, PUT, DELETE
```

If the application exposes unexpected methods, investigate what endpoints accept them.

---

# 17. API Recon

If you find:

```text
/api
```

check likely routes:

```text
/api/users
/api/user
/api/login
/api/admin
/api/config
/api/debug
/api/flag
/api/v1/
/api/v2/
```

Also inspect JavaScript because frontend applications frequently reveal API endpoints.

---

# 18. IDOR / Object Reference Recon

Look for predictable identifiers:

```text
/profile?id=1
/profile?id=2

/document/100
/document/101

/api/user/4
/api/user/5
```

Change only the identifier.

Look for unauthorized access to:

```text
Other users
Admin accounts
Private notes
Files
Orders
Messages
Challenge secrets
```

---

# 19. File Parameters

Pay special attention to parameters like:

```text
file=
page=
template=
document=
download=
path=
include=
```

Examples:

```text
/download?file=report.pdf
?page=home
?template=main
```

These may indicate:

```text
Path traversal
LFI
File disclosure
Template inclusion
```

---

# 20. Search / Input Parameters

Interesting parameters:

```text
q=
query=
search=
name=
username=
message=
comment=
title=
```

These are good places to investigate:

```text
XSS
SQL Injection
SSTI
Command Injection
```

Start by understanding how your input is returned or processed.

---

# 21. Template Indicators

Look for applications that display user input in dynamically generated pages.

Possible template engines:

```text
Jinja2
Twig
Smarty
Freemarker
Velocity
Handlebars
Pug
EJS
```

Clues:

```text
Template syntax errors
Framework error pages
Python Flask
Django
PHP Twig
Node Express
```

Potential vulnerability:

```text
SSTI
```

---

# 22. SQL Injection Indicators

Look for:

```text
Login forms
Search fields
Product IDs
User IDs
Category parameters
Order parameters
Sort parameters
```

Interesting behavior:

```text
Database error
Different response
Blank page
HTTP 500
Unexpected login
Query-related error
```

Possible database error strings:

```text
SQL syntax
SQLite
MySQL
MariaDB
PostgreSQL
ORA-
ODBC
SQLSTATE
```

---

# 23. XSS Indicators

Look for places where your input is reflected.

Common targets:

```text
Search
Username
Comments
Feedback
Contact forms
Profile fields
Error messages
URL parameters
```

Test whether ordinary input appears:

```text
CTFTEST123
```

Then inspect the HTML.

Determine the reflection context:

```html
<p>CTFTEST123</p>
```

or:

```html
<input value="CTFTEST123">
```

or:

```javascript
var name = "CTFTEST123";
```

The context determines whether XSS is plausible.

---

# 24. Authentication Recon

Inspect:

```text
/login
/register
/logout
/forgot-password
/reset-password
/admin/login
```

Look for:

```text
Default accounts
Guest accounts
Username enumeration
Different error messages
Role values
Predictable session behavior
Hidden admin endpoints
```

Example:

```text
Invalid password
```

versus:

```text
User does not exist
```

This reveals whether usernames can be enumerated.

---

# 25. Admin Hunting

Try to determine whether admin functionality exists.

Search:

```text
admin
administrator
manage
management
dashboard
panel
staff
moderator
```

Possible routes:

```text
/admin
/admin/
/administrator
/dashboard
/admin/login
/manage
/panel
```

Also search JavaScript and HTML source for admin references.

---

# 26. Backup Hunting

Common CTF goldmine.

Look for:

```text
backup.zip
website.zip
source.zip
www.zip
app.zip
backup.tar.gz
database.sql
dump.sql
index.php.bak
app.py.bak
config.old
```

Backups may contain:

```text
Source code
Passwords
Database dumps
API keys
Deleted endpoints
Flags
```

---

# 27. Git Repository Exposure

Check:

```text
/.git/
```

Especially:

```text
/.git/HEAD
/.git/config
```

Example:

```bash
curl http://target/.git/HEAD
```

If accessible, the repository may expose:

```text
Source code
Commit history
Deleted flags
Passwords
Old credentials
Development endpoints
```

---

# 28. Source Maps

Look for:

```text
.js.map
```

Example:

```text
app.js
app.js.map
```

Source maps may reconstruct original frontend source code and reveal:

```text
API endpoints
Developer comments
Secrets
Internal routes
Function names
```

---

# 29. Technology Fingerprinting

Identify:

```text
Web server
Programming language
Framework
Database
Frontend framework
CMS
```

Useful tools:

```bash
whatweb http://target/
```

```bash
curl -I http://target/
```

Browser extensions such as Wappalyzer can also help during CTF reconnaissance.

Example result:

```text
Python
Flask
Werkzeug
nginx
```

Now prioritize Flask/Python-related behavior rather than randomly testing unrelated technologies.

---

# 30. Response Code Recon

Pay attention to:

```text
200 OK
301 Redirect
302 Redirect
401 Unauthorized
403 Forbidden
404 Not Found
405 Method Not Allowed
500 Internal Server Error
```

Especially:

```text
403
```

A `403` often means:

```text
The endpoint exists.
```

Example:

```text
/admin → 403
```

This is much more interesting than:

```text
/admin → 404
```

---

# 31. Redirect Recon

Watch parameters such as:

```text
next=
url=
redirect=
return=
returnUrl=
continue=
```

Example:

```text
/login?next=/admin
```

Even when not vulnerable, these parameters may reveal hidden endpoints.

---

# 32. Check Page Differences

Compare responses.

Example:

```bash
curl http://target/?id=1
curl http://target/?id=2
```

Check:

```text
Response size
Status code
Headers
Content
Redirects
Error messages
```

Tiny differences can reveal useful behavior.

---

# 33. Flag Format Search

If you know the flag format, search for it directly.

Examples:

```text
picoCTF{
flag{
CTF{
HACK4GOV{
```

Search downloaded files:

```bash
grep -Rni "picoCTF{" .
```

Generic:

```bash
grep -RniE "flag\{|CTF\{" .
```

---

# 34. Downloaded File Recon

Whenever the website gives you a file:

```text
Download it.
Do not assume it is just decoration.
```

Run:

```bash
file filename
```

```bash
strings filename
```

```bash
exiftool filename
```

```bash
binwalk filename
```

Search:

```bash
strings filename | grep -Ei "flag|ctf|secret|password"
```

The challenge may transition from:

```text
Web
```

into:

```text
Forensics
Crypto
Steganography
Reverse Engineering
```

---

# 35. Look for Encoded Data

Suspicious strings may be:

```text
Base64
Hex
URL encoding
JWT
Binary
ROT
Compressed data
```

Examples:

```text
ZmxhZ3tleGFtcGxlfQ==
```

Base64:

```bash
echo "ZmxhZ3tleGFtcGxlfQ==" | base64 -d
```

Hex example:

```text
666c61677b746573747d
```

Decode:

```bash
echo "666c61677b746573747d" | xxd -r -p
```

---

# 36. CTF Flag Hunting Priority

Recommended order:

```text
TARGET
  │
  ├── 1. Visible page
  │
  ├── 2. Page source
  │
  ├── 3. HTML comments
  │
  ├── 4. robots.txt
  │
  ├── 5. sitemap.xml
  │
  ├── 6. JavaScript
  │
  ├── 7. Network/API requests
  │
  ├── 8. Cookies / storage
  │
  ├── 9. Parameters
  │
  ├── 10. Hidden directories
  │
  ├── 11. Sensitive files
  │
  ├── 12. Backups / Git
  │
  ├── 13. Error behavior
  │
  ├── 14. Authentication / authorization
  │
  └── 15. Vulnerability-specific testing
```

---

# Recon Decision Tree

```text
START
  │
  ├── Is there user input?
  │      │
  │      ├── Reflected?
  │      │      └── Check XSS
  │      │
  │      ├── Database-like behavior?
  │      │      └── Check SQLi
  │      │
  │      ├── Template behavior?
  │      │      └── Check SSTI
  │      │
  │      └── System-command behavior?
  │             └── Check Command Injection
  │
  ├── Is there an ID?
  │      └── Check IDOR / access control
  │
  ├── Is there file/page/path input?
  │      └── Check traversal / LFI
  │
  ├── Is there an upload?
  │      └── Investigate upload validation
  │
  ├── Is there an API?
  │      └── Enumerate endpoints and authorization
  │
  ├── Is there authentication?
  │      └── Inspect sessions, cookies, roles, JWT
  │
  └── Nothing obvious?
         │
         ├── Source
         ├── JavaScript
         ├── robots.txt
         ├── directories
         ├── backups
         ├── Git
         └── downloadable files
```

---

# Fast CTF Recon Checklist

When time is limited:

* [ ] Read the challenge description carefully.
* [ ] Identify the expected flag format.
* [ ] Inspect the visible page.
* [ ] View source.
* [ ] Search HTML for comments.
* [ ] Open `/robots.txt`.
* [ ] Open `/sitemap.xml`.
* [ ] Inspect `.js` files.
* [ ] Open DevTools Network.
* [ ] Record every GET/POST parameter.
* [ ] Inspect cookies and local storage.
* [ ] Look for JWTs or encoded values.
* [ ] Check `/admin`, `/api`, `/debug`, `/backup`.
* [ ] Enumerate directories.
* [ ] Search for `.env`, `.git`, `.bak`, `.zip`, `.sql`.
* [ ] Trigger harmless errors.
* [ ] Identify the framework/server.
* [ ] Investigate IDs for IDOR.
* [ ] Investigate file parameters.
* [ ] Investigate reflected input.
* [ ] Investigate database-backed inputs.
* [ ] Download and inspect provided files.
* [ ] Search everything collected for the flag format.

---

# Golden Rule

Do not immediately start throwing payloads at the application.

First determine:

```text
WHAT INPUT DO I CONTROL?

WHERE DOES IT GO?

HOW DOES THE SERVER PROCESS IT?

WHAT CHANGES WHEN I MODIFY IT?

WHAT INFORMATION IS THE APPLICATION LEAKING?

WHAT ENDPOINTS OR FILES ARE NOT LINKED?

WHERE WOULD THE CHALLENGE AUTHOR LOGICALLY HIDE THE FLAG?
```

Good CTF web exploitation is often:

```text
Recon
   ↓
Observation
   ↓
Hypothesis
   ↓
Small test
   ↓
Understand behavior
   ↓
Exploit the correct weakness
   ↓
FLAG
```

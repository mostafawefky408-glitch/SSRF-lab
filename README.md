# SSRF Lab

Small lab to practice SSRF exploitation with 3 levels of increasing filter difficulty.

## Run it

docker compose up -d --build

Open http://localhost:8081

## Levels

- Level 1: incomplete blacklist, bypass with decimal/octal IP
- Level 2: blind SSRF, confirm with Burp Collaborator
- Level 3: blocks http (https allowed), blocks localhost variants, blocks "admin" (bypass with double URL encoding)

Internal target has no exposed ports, only reachable through SSRF.

Endpoints:
- /internal/users.php
- /internal/config.php
- /admin/flag.php

For learning only
#!/usr/bin/env bash
# Starts the site on http://127.0.0.1:8000  (admin: http://127.0.0.1:8000/admin/login.php)
cd "$(dirname "$0")" && php -S 127.0.0.1:8000 router.php

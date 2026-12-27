
BASE="${1:-http://localhost/computer_shop}"
FAILS=0

check() {
    local name="$1" expected="$2"; shift 2
    local actual
    actual=$(curl -s -o /dev/null -w "%{http_code}" "$@")

    if [ "$actual" = "$expected" ]; then
        echo "OK    $name"
    else
        echo "FAIL  $name (expected $expected, got $actual)"
        FAILS=$((FAILS + 1))
    fi
}

body_has() {
    local name="$1" needle="$2"; shift 2
    if curl -s "$@" | grep -qF -- "$needle"; then echo "OK    $name"; else echo "FAIL  $name"; FAILS=$((FAILS + 1)); fi
}

body_lacks() {
    local name="$1" needle="$2"; shift 2
    if curl -s "$@" | grep -qF -- "$needle"; then echo "FAIL  $name"; FAILS=$((FAILS + 1)); else echo "OK    $name"; fi
}

echo "== Pages =="
check "home"          200 "$BASE/"
check "catalog"       200 "$BASE/catalog"
check "unknown page"  404 "$BASE/abc"

echo "== SQL injection =="
check     "injection in name"        200 "$BASE/catalog?name=%27%20OR%201%3D1%20--%20"
body_has  "injection finds nothing"  "<p>0 products found." "$BASE/catalog?name=%27%20OR%201%3D1%20--%20"
check     "injection in sort"        200 "$BASE/catalog?sort=price%3BDROP%20TABLE%20users"
check     "injection in category"    200 "$BASE/catalog?category=1%20OR%201%3D1"
check     "injection in product id"  404 "$BASE/product?id=1%20OR%201%3D1"

echo "== XSS =="
body_lacks "script is not rendered as code" "<script>alert(1)</script>" "$BASE/catalog?name=%3Cscript%3Ealert(1)%3C%2Fscript%3E"
body_has   "script is escaped"              "&lt;script&gt;alert(1)&lt;/script&gt;" "$BASE/catalog?name=%3Cscript%3Ealert(1)%3C%2Fscript%3E"

echo "== CSRF: POST without a token =="
check "contact"     403 -X POST -d "name=Test&email=a@b.pl&message=Hello+world+1234" "$BASE/contact"
check "login"       403 -X POST -d "email=a@b.pl&password=x" "$BASE/login"
check "register"    403 -X POST -d "username=abc&email=a@b.pl&password=12345678&password_confirm=12345678" "$BASE/register"
check "admin login" 403 -X POST -d "email=a@b.pl&password=x" "$BASE/admin/login"

echo "== Admin without login =="
check "admin panel"         302 "$BASE/admin"
check "users list"          302 "$BASE/admin/users"
check "POST change role"    302 -X POST "$BASE/admin/users/role"
check "POST hide product"   302 -X POST "$BASE/admin/products/toggle"

echo "== Protected files =="
check "config"       404 "$BASE/config/config.php"
check "schema.sql"   404 "$BASE/database/schema.sql"
check "source code"  404 "$BASE/app/Core/Auth.php"
check "git"          404 "$BASE/.git/config"

echo "== Information leaks =="
body_lacks "404 page shows no server paths" "/opt/lampp" "$BASE/abc"
if curl -sI "$BASE/" | grep -qi "^x-powered-by"; then
    echo "WARN  server exposes the PHP version (X-Powered-By): set expose_php = Off in php.ini"
fi

echo
if [ "$FAILS" -eq 0 ]; then echo "All checks passed"; else echo "Failed checks: $FAILS"; exit 1; fi
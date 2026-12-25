BASE="${1:-http://localhost/computer_shop}"
FAILS=0

check() {
    local name="$1" expected="$2"; shift 2
    local actual
    actual=$(curl -s -o /dev/null -w "%{http_code}" "$@")

    if [ "$actual" = "$expected" ]; then
        echo "OK    $name"
    else
        echo "FAIL  $name (ждали $expected, получили $actual)"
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

echo "== Страницы =="
check "home"                200 "$BASE/"
check "catalog"             200 "$BASE/catalog"
check "несуществующая"      404 "$BASE/abc"

echo "== SQL-инъекции =="
check     "инъекция в name"       200 "$BASE/catalog?name=%27%20OR%201%3D1%20--%20"
body_has  "инъекция ничего не нашла" "<p>0 products found." "$BASE/catalog?name=%27%20OR%201%3D1%20--%20"
check     "инъекция в sort"       200 "$BASE/catalog?sort=price%3BDROP%20TABLE%20users"
check     "инъекция в category"   200 "$BASE/catalog?category=1%20OR%201%3D1"
check     "инъекция в product id" 404 "$BASE/product?id=1%20OR%201%3D1"

echo "== XSS =="
body_lacks "скрипт не попал в HTML как код" "<script>alert(1)</script>" "$BASE/catalog?name=%3Cscript%3Ealert(1)%3C%2Fscript%3E"
body_has   "скрипт экранирован"            "&lt;script&gt;alert(1)&lt;/script&gt;" "$BASE/catalog?name=%3Cscript%3Ealert(1)%3C%2Fscript%3E"

echo "== CSRF: POST без токена =="
check "contact"     403 -X POST -d "name=Test&email=a@b.pl&message=Hello+world+1234" "$BASE/contact"
check "login"       403 -X POST -d "email=a@b.pl&password=x" "$BASE/login"
check "register"    403 -X POST -d "username=abc&email=a@b.pl&password=12345678&password_confirm=12345678" "$BASE/register"
check "admin login" 403 -X POST -d "email=a@b.pl&password=x" "$BASE/admin/login"

echo "== Админка без входа =="
check "панель"           302 "$BASE/admin"
check "список польз."    302 "$BASE/admin/users"
check "POST смена роли"  302 -X POST "$BASE/admin/users/role"
check "POST скрытие"     302 -X POST "$BASE/admin/products/toggle"

echo "== Закрытые файлы =="
check "config"      404 "$BASE/config/config.php"
check "schema.sql"  404 "$BASE/database/schema.sql"
check "исходники"   404 "$BASE/app/Core/Auth.php"
check "git"         404 "$BASE/.git/config"

echo "== Утечки информации =="
body_lacks "в 404 нет путей сервера" "/opt/lampp" "$BASE/abc"
if curl -sI "$BASE/" | grep -qi "^x-powered-by"; then
    echo "WARN  сервер сообщает версию PHP (X-Powered-By), см. шаг 12"
fi

echo
if [ "$FAILS" -eq 0 ]; then echo "Все проверки пройдены"; else echo "Провалено проверок: $FAILS"; exit 1; fi
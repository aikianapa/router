---
name: router-telemetry
description: Телеметрия запросов в роутере. Используй при работе с информацией о запросах, IP адресами, доменами, протоколами или модификации сбора телеметрии.
---

# Router Telemetry

Система сбора телеметрии запросов в WbRouter.

## Основной метод

- `getRequestTelemetry(): array` - получить телеметрию запроса
- `collectRequestTelemetry(): array` - приватный метод сбора телеметрии

## Доступные поля телеметрии

| Поле | Описание | Пример |
|------|----------|--------|
| `method` | HTTP метод | `GET`, `POST`, `PUT`, `DELETE` |
| `scheme` | Протокол | `http`, `https` |
| `hostname` | Имя хоста | `example.com`, `subdomain.example.com` |
| `port` | Порт сервера | `80`, `443`, `8080` |
| `domain` | Домен | `example.com` |
| `zone` | Зона домена | `com`, `ru`, `org` |
| `subdomain` | Поддомен | `subdomain` (если есть) |
| `host` | Полный host со схемой | `https://example.com:8080` |
| `uri` | URI без query string | `/user/123` |
| `url` | Полный URL без query string | `https://example.com/user/123` |
| `full_url` | Полный URL с query string | `https://example.com/user/123?page=1` |
| `query_string` | Query string | `page=1&sort=name` |
| `real_ip` | Реальный IP клиента | `192.168.1.1` |
| `localreq` | Локальный запрос | `true` или `false` |
| `file` | Путь к файлу (если существует) | `/var/www/site/index.php` |
| `fileinfo` | Информация о файле | `['extension' => 'php', ...]` |
| `path_app` | Путь к приложению | `/var/www/app` |
| `path_engine` | Путь к движку | `/var/www/engine` |
| `agent` | User-Agent | `Mozilla/5.0...` |
| `referer` | Referer заголовок | `https://google.com` |
| `server_protocol` | Протокол сервера | `HTTP/1.1` |

## Определение протокола (HTTPS)

Проверяется несколько источников:

```php
$isHttps = (
    (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
    (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') ||
    (!empty($_SERVER['HTTP_X_FORWARDED_SSL']) && $_SERVER['HTTP_X_FORWARDED_SSL'] === 'on') ||
    (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443)
);
```

## Определение реального IP

Учитываются прокси-заголовки:

```php
$realIp = $_SERVER['HTTP_X_REAL_IP'] ?? 
          $_SERVER['HTTP_X_FORWARDED_FOR'] ?? 
          $_SERVER['REMOTE_ADDR'] ?? 
          'unknown';
```

Если в `X-Forwarded-For` несколько IP, берется первый.

## Парсинг домена

Домен разбивается на составляющие:

```php
// example.com → domain: "example.com", zone: "com", subdomain: ""
// sub.example.com → domain: "example.com", zone: "com", subdomain: "sub"
// api.sub.example.com → domain: "example.com", zone: "com", subdomain: "api.sub"
```

## Определение локального запроса

Запрос считается локальным, если:
- IP начинается с `127.`, `10.`, `192.168.`, `172.16-31.`
- Или hostname содержит `localhost`

## Определение файла

Если URI соответствует существующему файлу, добавляется информация:

```php
if (file_exists($file)) {
    $route['file'] = $file;
    $route['fileinfo'] = pathinfo($file);
}
```

## Использование

### В результате parse()

Телеметрия автоматически добавляется в результат `parse()`:

```php
$route = $router->parse();
$ip = $route['real_ip'];
$domain = $route['domain'];
$scheme = $route['scheme'];
```

### Через отдельный метод

```php
$telemetry = $router->getRequestTelemetry();
$ip = $telemetry['real_ip'];
$host = $telemetry['host'];
```

## Примеры использования

### Логирование

```php
$route = $router->parse();
$log = [
    'ip' => $route['real_ip'],
    'method' => $route['method'],
    'uri' => $route['uri'],
    'domain' => $route['domain']
];
error_log(json_encode($log));
```

### Определение окружения

```php
$route = $router->parse();
if ($route['subdomain'] === 'admin') {
    // Админка
} elseif ($route['subdomain'] === 'api') {
    // API
}
```

### Проверка локального запроса

```php
$route = $router->parse();
if ($route['localreq']) {
    // Разрешить отладку
    ini_set('display_errors', 1);
}
```

## Когда использовать этот Skill

- Работа с информацией о запросах
- Логирование и аналитика
- Определение окружения по домену
- Работа с IP адресами
- Модификация сбора телеметрии
- Отладка проблем с запросами

## Референсы

- `router.php` (метод `collectRequestTelemetry()`) - сбор телеметрии
- `router.php` (метод `getRequestTelemetry()`) - публичный метод
- `README.md` - документация по телеметрии

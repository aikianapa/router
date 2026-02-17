---
name: router-core
description: Работа с основным классом WbRouter. Используй при модификации router.php, добавлении новых методов, оптимизации роутинга или работе с маршрутизацией запросов.
---

# Router Core

Основной класс WbRouter для маршрутизации HTTP запросов в PHP приложениях.

## Основной файл

- `router.php` - класс wbRouter (393 строки)

## Инициализация

```php
require_once __DIR__ . '/router/router.php';

// Автоматический поиск router.ini
$router = new WbRouter();

// Или явно указать путь
$router = new WbRouter('/path/to/router.ini');
```

## Автоматический поиск конфигурации

Если путь не указан, роутер ищет файлы в порядке:
1. `DOCUMENT_ROOT/router.ini`
2. `DOCUMENT_ROOT/engine/router.ini`

## Основные методы

### parse($url = null)

Парсит текущий запрос и возвращает массив с информацией о маршруте.

```php
$route = $router->parse();
```

Возвращает массив с:
- Параметрами маршрута (из назначения в router.ini)
- `token` - Bearer токен (если есть)
- `query` - query string
- `query_params` - распарсенные GET параметры
- `_get` - массив GET параметров
- `_post` - массив POST параметров
- `_method` - HTTP метод
- `_uri` - URI запроса
- `_req` - объединенные GET и POST
- Телеметрия (host, domain, ip и т.д.)

### dispatch($requestUri = null)

Находит маршрут для указанного URI. Использует прекомпилированные регулярные выражения.

```php
$route = $router->dispatch('/user/123');
```

### getBearerToken()

Возвращает Bearer токен из заголовка Authorization.

```php
$token = $router->getBearerToken();
```

### getRawGetParams()

Возвращает массив GET параметров.

```php
$getParams = $router->getRawGetParams();
```

### getParsedBodyParams()

Возвращает массив POST параметров (распарсенных из JSON или URL-encoded).

```php
$postParams = $router->getParsedBodyParams();
```

### getRequestTelemetry()

Возвращает массив с телеметрией запроса.

```php
$telemetry = $router->getRequestTelemetry();
```

## Внутренняя структура

### Свойства

- `$routes` - массив маршрутов из router.ini
- `$compiledRoutes` - прекомпилированные регулярные выражения
- `$bearerToken` - извлеченный Bearer токен
- `$_get` - GET параметры
- `$_post` - POST параметры
- `$bodyCache` - кэш тела запроса (статический)

### Приватные методы

- `loadRoutes($iniFile)` - загрузить маршруты из файла
- `compileRoutes()` - прекомпилировать регулярные выражения
- `patternToRegex($pattern)` - преобразовать паттерн в регулярное выражение
- `buildDestination($destination, $matches)` - построить назначение маршрута
- `extractBearerToken()` - извлечь Bearer токен
- `collectRequestTelemetry()` - собрать телеметрию
- `getProcessedBodyParams()` - обработать тело запроса

## Оптимизации

### Прекомпиляция регулярных выражений

Регулярные выражения компилируются один раз при инициализации:

```php
private function compileRoutes() {
    foreach ($this->routes as $pattern => $destination) {
        $this->compiledRoutes[$pattern] = [
            'regex' => $this->patternToRegex($pattern),
            'destination' => $destination
        ];
    }
}
```

### Кэширование тела запроса

Тело запроса читается только один раз и кэшируется:

```php
private static $bodyCache = null;
```

### Использование ссылок

Вместо копирования массивов используются ссылки:

```php
$this->_get = &$_GET;
$route['_get'] = &$this->_get;
```

## Обработка ошибок

Если маршрут не найден, возвращается:

```php
['error' => 'Route not found']
```

Для API запросов автоматически добавляется `mode: 'api'`:

```php
if (isset($route['error']) && strpos($path, '/api/') === 0) {
    $route['mode'] = 'api';
}
```

## Когда использовать этот Skill

- Модификация основного класса WbRouter
- Добавление новых методов
- Оптимизация роутинга
- Работа с маршрутизацией
- Отладка проблем с роутингом
- Интеграция роутера в проект

## Референсы

- `router.php` - полная реализация
- `README.md` - документация с примерами
- `router_help.php` - веб-версия документации

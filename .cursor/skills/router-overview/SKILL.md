---
name: router-overview
description: Общий обзор системы роутинга. Используй для понимания архитектуры, структуры проекта, связей между компонентами и навигации по Skills.
---

# Router Overview

Общий обзор системы маршрутизации WbRouter для PHP приложений.

## Структура проекта

```
router/
├── router.php          # Главный класс wbRouter (393 строки)
├── router_help.php     # Веб-версия документации
├── README.md           # Документация (375 строк)
└── .cursor/
    └── skills/         # Skills для Cursor
```

## Архитектура

```
HTTP Request
    ↓
WbRouter
├── loadRoutes()        # Загрузка из router.ini
├── compileRoutes()     # Прекомпиляция регулярных выражений
├── parse()             # Парсинг запроса
│   ├── dispatch()     # Поиск маршрута
│   ├── extractBearerToken()  # Извлечение токена
│   ├── getProcessedBodyParams()  # Парсинг POST
│   └── collectRequestTelemetry()  # Сбор телеметрии
└── Результат (массив с параметрами маршрута)
```

## Основные компоненты

### 1. WbRouter (router.php)
Главный класс для маршрутизации.
- Загрузка конфигурации
- Прекомпиляция маршрутов
- Парсинг запросов
- Извлечение параметров

**См. Skill: `router-core`**

### 2. Patterns & Placeholders
Паттерны маршрутов и плейсхолдеры.
- `:any`, `:str`, `:num`, `:end`
- Преобразование в регулярные выражения
- Использование параметров `$0`, `$1`, `$2`

**См. Skill: `router-patterns`**

### 3. Configuration (router.ini)
Конфигурация маршрутов.
- Формат INI с секцией `[router]`
- Структура назначений
- Порядок маршрутов

**См. Skill: `router-configuration`**

### 4. Telemetry
Сбор информации о запросах.
- IP адреса
- Домены и поддомены
- Протоколы
- Методы и заголовки

**См. Skill: `router-telemetry`**

## Поток работы

1. **Инициализация**
   ```php
   $router = new WbRouter();
   // Загружает router.ini
   // Компилирует регулярные выражения
   ```

2. **Парсинг запроса**
   ```php
   $route = $router->parse();
   // Извлекает URI
   // Ищет совпадение маршрута
   // Парсит GET/POST параметры
   // Извлекает Bearer токен
   // Собирает телеметрию
   ```

3. **Результат**
   ```php
   [
       'controller' => 'user',
       'action' => 'view',
       'id' => '123',
       'token' => '...',
       'real_ip' => '192.168.1.1',
       // ... телеметрия
   ]
   ```

## Оптимизации

### Прекомпиляция регулярных выражений

Все паттерны компилируются один раз при инициализации:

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

Тело запроса читается только один раз:

```php
private static $bodyCache = null;
```

### Использование ссылок

Вместо копирования массивов используются ссылки для экономии памяти.

## Интеграция

### С API

Роутер используется в `engine/api/api.php`:

```php
if (class_exists('WbRouter')) {
    $this->router = new WbRouter($this->iniFile);
}
```

### С приложением

```php
require_once __DIR__ . '/router/router.php';
$router = new WbRouter();
$route = $router->parse();

// Использование параметров маршрута
$controller = $route['controller'] ?? 'home';
$action = $route['action'] ?? 'index';
```

## Основные возможности

- Гибкая маршрутизация с паттернами
- Автоматическое извлечение параметров
- Bearer Token из заголовков
- Парсинг GET и POST (JSON, URL-encoded)
- Сбор телеметрии запросов
- Высокая производительность (прекомпиляция)

## Когда использовать этот Skill

- Понимание общей архитектуры роутера
- Поиск нужного компонента для задачи
- Планирование изменений
- Отладка проблем
- Интеграция роутера в проект

## Связанные Skills

- `router-core` - основной класс WbRouter
- `router-patterns` - паттерны и плейсхолдеры
- `router-configuration` - конфигурация router.ini
- `router-telemetry` - телеметрия запросов

## Референсы

- `router.php` - полная реализация (393 строки)
- `README.md` - документация (375 строк)
- `router_help.php` - веб-версия документации

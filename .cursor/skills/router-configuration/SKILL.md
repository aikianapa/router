---
name: router-configuration
description: Конфигурация маршрутов в router.ini. Используй при создании или модификации маршрутов, настройке router.ini или работе с назначениями маршрутов.
---

# Router Configuration

Конфигурация маршрутов в файле `router.ini`.

## Формат конфигурации

Файл должен содержать секцию `[router]`:

```ini
[router]
# Паттерн = Назначение
/ = /controller:home/action:index
/user/:num = /controller:user/action:view/id:$0
```

## Структура назначения

Назначение маршрута состоит из частей, разделенных слэшем. Каждая часть содержит пару `ключ:значение`:

```
/controller:user/action:view/id:$0
```

### Разбор назначения

```php
$parts = explode('/', trim($destination, '/'));
// ['controller:user', 'action:view', 'id:$0']

foreach ($parts as $part) {
    list($key, $value) = explode(':', $part, 2);
    // key = 'controller', value = 'user'
    // key = 'action', value = 'view'
    // key = 'id', value = '$0'
}
```

## Использование параметров

Параметры из паттерна подставляются в назначение через переменные `$0`, `$1`, `$2`:

```ini
/api/:any/:num = /mode:api/table:$0/id:$1
```

Для `/api/users/123`:
- `$0` = "users" → `table: "users"`
- `$1` = "123" → `id: "123"`

## Расположение файлов

Роутер ищет конфигурацию в порядке:

1. `DOCUMENT_ROOT/router.ini`
2. `DOCUMENT_ROOT/engine/router.ini`

Или можно указать путь явно:

```php
$router = new WbRouter('/custom/path/router.ini');
```

## Примеры конфигураций

### Простая маршрутизация

```ini
[router]
/ = /controller:home/action:index
/about = /controller:page/action:about
/contact = /controller:page/action:contact
```

### CRUD маршруты

```ini
[router]
# Список
/users = /controller:users/action:list

# Просмотр
/users/:num = /controller:users/action:view/id:$0

# Редактирование
/users/:num/edit = /controller:users/action:edit/id:$0

# Создание
/users/new = /controller:users/action:create
```

### API маршруты

```ini
[router]
# Базовый API
/api/:any = /mode:api/table:$0

# API с ID
/api/:any/:num = /mode:api/table:$0/id:$1

# API с действием
/api/:any/:num/:any = /mode:api/table:$0/id:$1/action:$2
```

### Файлы и статика

```ini
[router]
# Статические файлы
/assets/\.:any = /mode:static/path:assets/$0
/images/\.:any = /mode:static/path:images/$0

# Файлы с путями
/files/:end = /mode:file/path:$0
```

### Многоуровневая маршрутизация

```ini
[router]
# Админка
/admin = /controller:admin/action:dashboard
/admin/users = /controller:admin/action:users
/admin/users/:num = /controller:admin/action:user_view/id:$0

# API версионирование
/api/v1/:any = /mode:api/version:v1/table:$0
/api/v2/:any = /mode:api/version:v2/table:$0
```

## Важные правила

### 1. Секция [router] обязательна

```ini
[router]
# маршруты здесь
```

### 2. Порядок имеет значение

Первый совпавший маршрут используется. Более специфичные маршруты должны быть выше:

```ini
[router]
# Правильно: специфичный выше
/user/:num/profile = /controller:user/action:profile/id:$0
/user/:num = /controller:user/action:view/id:$0

# Неправильно: общий выше
/user/:num = /controller:user/action:view/id:$0
/user/:num/profile = /controller:user/action:profile/id:$0
```

### 3. Регистр важен

```ini
[router]
/User/:num = /controller:User/action:view/id:$0  # Совпадет с /User/123
/user/:num = /controller:user/action:view/id:$0  # Совпадет с /user/123
```

### 4. Экранирование точек

Для расширений файлов используйте `\.`:

```ini
[router]
/files/\.:any = /mode:file/extension:$0
```

## Загрузка маршрутов

Маршруты загружаются методом `loadRoutes()`:

```php
private function loadRoutes($iniFile) {
    $config = parse_ini_file($iniFile, true);
    if (!isset($config['router'])) {
        throw new Exception("No router section in configuration file");
    }
    $this->routes = $config['router'];
}
```

## Когда использовать этот Skill

- Создание новых маршрутов
- Модификация существующих маршрутов
- Оптимизация конфигурации
- Отладка проблем с маршрутизацией
- Понимание структуры назначений
- Работа с router.ini

## Референсы

- `router.php` (метод `loadRoutes()`) - загрузка конфигурации
- `router.php` (метод `buildDestination()`) - построение назначения
- `README.md` - примеры конфигураций

---
name: router-patterns
description: Работа с паттернами маршрутов и плейсхолдерами. Используй при создании новых маршрутов, модификации паттернов или добавлении поддержки новых плейсхолдеров.
---

# Router Patterns

Паттерны маршрутов и плейсхолдеры для гибкой маршрутизации.

## Основной файл

- `router.php` (метод `patternToRegex()`) - преобразование паттернов в регулярные выражения

## Базовые паттерны

### Точное совпадение

```ini
/user/profile = /controller:user/action:profile
```

### Плейсхолдеры

| Плейсхолдер | Регулярное выражение | Описание | Пример |
|-------------|---------------------|----------|--------|
| `:any` | `([^\/]+)` | Любые символы кроме слэша | `/user/:any` → `/user/john-doe` |
| `:str` | `([a-zA-Z]+)` | Только буквы (латиница) | `/user/:str` → `/user/john` |
| `:num` | `([0-9]+)` | Только цифры | `/user/:num` → `/user/123` |
| `:end` | `(.+)` | Любые символы до конца (включая слэши) | `/files/:end` → `/files/path/to/file.jpg` |

### Экранирование специальных символов

Для использования точки (например, для расширений файлов) используйте обратный слэш:

```ini
/files/\.:any = /mode:file/extension:$0
```

Пример: `/files/image.jpg` → `extension: "jpg"`

## Использование параметров

Захваченные значения доступны через переменные `$0`, `$1`, `$2` и т.д.

### Нумерация параметров

- `$0` - первый захваченный параметр
- `$1` - второй захваченный параметр
- `$2` - третий захваченный параметр

### Примеры

```ini
# Один параметр
/user/:num = /controller:user/action:view/id:$0
# /user/123 → id: "123"

# Два параметра
/api/:any/:num = /mode:api/table:$0/id:$1
# /api/users/123 → table: "users", id: "123"

# Три параметра
/api/:any/:num/:any = /mode:api/table:$0/id:$1/action:$2
# /api/users/123/edit → table: "users", id: "123", action: "edit"
```

## Комбинированные паттерны

### Смешанные плейсхолдеры

```ini
/user/:str/posts/:num = /controller:user/action:posts/username:$0/post_id:$1
```

### Статические части + параметры

```ini
/api/v1/:any = /mode:api/version:v1/table:$0
/api/v2/:any = /mode:api/version:v2/table:$0
```

### Файлы с расширениями

```ini
/assets/\.:any = /mode:static/path:assets/$0
/images/\.:any = /mode:static/path:images/$0
```

## Порядок маршрутов

**Важно:** Порядок маршрутов в `router.ini` имеет значение. Первый совпавший маршрут используется.

```ini
[router]
# Более специфичный маршрут должен быть выше
/user/:num/profile = /controller:user/action:profile/id:$0
/user/:num = /controller:user/action:view/id:$0
```

## Регистр

Паттерны чувствительны к регистру:

```ini
/User/:num = /controller:User/action:view/id:$0  # Совпадет с /User/123
/user/:num = /controller:user/action:view/id:$0  # Совпадет с /user/123
```

## Преобразование паттернов

Паттерны преобразуются в регулярные выражения методом `patternToRegex()`:

1. Экранируются специальные символы через `preg_quote()`
2. Плейсхолдеры заменяются на регулярные выражения
3. Добавляются якоря начала и конца строки

### Пример преобразования

```
Паттерн: /user/:num
→ Регулярка: /^user\/([0-9]+)$/

Паттерн: /api/:any/:num
→ Регулярка: /^api\/([^\/]+)\/([0-9]+)$/
```

## Прекомпиляция

Все паттерны компилируются один раз при инициализации роутера:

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

Это обеспечивает высокую производительность при большом количестве маршрутов.

## Примеры использования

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
/users = /controller:users/action:list
/users/:num = /controller:users/action:view/id:$0
/users/:num/edit = /controller:users/action:edit/id:$0
/users/new = /controller:users/action:create
```

### API маршруты

```ini
[router]
/api/:any = /mode:api/table:$0
/api/:any/:num = /mode:api/table:$0/id:$1
/api/:any/:num/:any = /mode:api/table:$0/id:$1/action:$2
```

### Файлы и статика

```ini
[router]
/assets/\.:any = /mode:static/path:assets/$0
/images/\.:any = /mode:static/path:images/$0
/files/:end = /mode:file/path:$0
```

## Когда использовать этот Skill

- Создание новых маршрутов
- Модификация паттернов
- Добавление поддержки новых плейсхолдеров
- Оптимизация маршрутов
- Отладка проблем с маршрутизацией
- Понимание работы паттернов

## Референсы

- `router.php` (метод `patternToRegex()`) - преобразование паттернов
- `router.php` (метод `buildDestination()`) - построение назначения
- `README.md` - примеры паттернов

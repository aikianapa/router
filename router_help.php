<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Документация wbRouter</title>
    <style>
        body { font-family: sans-serif; }
    </style>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">

    <div class="flex flex-col md:flex-row min-h-screen">
        <aside class="w-full md:w-64 bg-white border-r border-slate-200 p-6 flex-shrink-0">
            <h1 class="text-xl font-bold text-slate-900 mb-6">wbRouter</h1>
            <nav id="main-nav">
                <ul class="space-y-2">
                    <li><a href="#introduction" class="nav-link text-slate-600 hover:text-slate-900 font-medium block flex items-center"><?php include __DIR__ . '/assets/svg/introduction.svg'; ?>Введение</a></li>
                    <li><a href="#installation" class="nav-link text-slate-600 hover:text-slate-900 font-medium block flex items-center"><?php include __DIR__ . '/assets/svg/installation.svg'; ?>Установка</a></li>
                    <li><a href="#configuration" class="nav-link text-slate-600 hover:text-slate-900 font-medium block flex items-center"><?php include __DIR__ . '/assets/svg/configuration.svg'; ?>Конфигурация</a></li>
                    <li><a href="#patterns" class="nav-link text-slate-600 hover:text-slate-900 font-medium block flex items-center"><?php include __DIR__ . '/assets/svg/patterns.svg'; ?>Паттерны маршрутов</a></li>
                    <li><a href="#placeholders" class="nav-link text-slate-600 hover:text-slate-900 font-medium block flex items-center"><?php include __DIR__ . '/assets/svg/placeholders.svg'; ?>Плейсхолдеры</a></li>
                    <li><a href="#parameters" class="nav-link text-slate-600 hover:text-slate-900 font-medium block flex items-center"><?php include __DIR__ . '/assets/svg/parameters.svg'; ?>Параметры</a></li>
                    <li><a href="#usage" class="nav-link text-slate-600 hover:text-slate-900 font-medium block flex items-center"><?php include __DIR__ . '/assets/svg/usage.svg'; ?>Использование</a></li>
                    <li><a href="#telemetry" class="nav-link text-slate-600 hover:text-slate-900 font-medium block flex items-center"><?php include __DIR__ . '/assets/svg/telemetry.svg'; ?>Телеметрия</a></li>
                    <li><a href="#examples" class="nav-link text-slate-600 hover:text-slate-900 font-medium block flex items-center"><?php include __DIR__ . '/assets/svg/examples.svg'; ?>Примеры</a></li>
                </ul>
            </nav>
        </aside>

        <main class="flex-1 p-6 md:p-10 overflow-y-auto">
            <div id="introduction" class="block">
                <h2 class="text-3xl font-bold mb-4 text-slate-900">Введение</h2>
                <p class="mb-4 text-lg text-slate-600">
                    <strong>wbRouter</strong> — это мощный и оптимизированный роутер для PHP приложений, 
                    который обеспечивает гибкую маршрутизацию запросов с поддержкой паттернов, 
                    автоматическим извлечением параметров и телеметрией запросов.
                </p>
                
                <div class="bg-blue-100 border-l-4 border-blue-500 text-blue-700 p-4 rounded-md mb-4" role="alert">
                    <p class="font-bold mb-2">Основные возможности:</p>
                    <ul class="list-disc ml-6 space-y-1">
                        <li>Гибкая маршрутизация с паттернами и плейсхолдерами</li>
                        <li>Автоматическое извлечение Bearer токенов из заголовков</li>
                        <li>Парсинг GET и POST параметров</li>
                        <li>Поддержка различных форматов тела запроса (JSON, URL-encoded)</li>
                        <li>Сбор телеметрии запросов (IP, домен, протокол и т.д.)</li>
                        <li>Прекомпиляция регулярных выражений для производительности</li>
                        <li>Автоматический поиск конфигурационных файлов</li>
                    </ul>
                </div>

                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-md" role="alert">
                    <p class="font-bold mb-2">Производительность:</p>
                    <p>Роутер использует прекомпиляцию регулярных выражений при инициализации, 
                    что обеспечивает высокую скорость обработки маршрутов даже при большом их количестве.</p>
                </div>
            </div>

            <div id="installation" class="hidden">
                <h2 class="text-3xl font-bold mb-4 text-slate-900">Установка</h2>
                
                <div class="space-y-6">
                    <div class="bg-gradient-to-r from-indigo-50 to-blue-50 p-6 rounded-lg shadow-md border-l-4 border-indigo-500">
                        <h3 class="text-2xl font-bold mb-4 text-indigo-900">Шаг 1: Клонирование репозитория</h3>
                        <p class="mb-3 text-slate-700">Клонируйте репозиторий wbRouter на ваш сервер:</p>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-3"><code>git clone https://gitflic.ru/project/digiport/router.git</code></div>
                        
                        <p class="mb-3 text-slate-700 mt-4">Или добавьте как подмодуль в существующий проект:</p>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-3"><code>git submodule add https://gitflic.ru/project/digiport/router.git router</code></div>
                    </div>

                    <div class="bg-gradient-to-r from-green-50 to-emerald-50 p-6 rounded-lg shadow-md border-l-4 border-green-500">
                        <h3 class="text-2xl font-bold mb-4 text-green-900">Шаг 2: Подключение файла</h3>
                        <p class="mb-3 text-slate-700">Подключите файл роутера в начале вашего приложения:</p>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-3"><code>require_once __DIR__ . '/router/router.php';</code></div>
                        
                        <div class="bg-green-100 p-3 rounded mt-3">
                            <p class="text-sm font-semibold text-green-800">💡 Путь к файлу:</p>
                            <p class="text-sm text-green-700 mt-1">
                                Убедитесь, что путь к файлу соответствует структуре вашего проекта. 
                                Если вы клонировали репозиторий в корневую директорию проекта, используйте путь выше.
                            </p>
                        </div>
                    </div>

                    <div class="bg-gradient-to-r from-purple-50 to-pink-50 p-6 rounded-lg shadow-md border-l-4 border-purple-500">
                        <h3 class="text-2xl font-bold mb-4 text-purple-900">Шаг 3: Создание экземпляра</h3>
                        <p class="mb-3 text-slate-700">Создайте экземпляр роутера. Роутер автоматически ищет конфигурационные файлы:</p>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-3"><code>// Автоматический поиск router.ini или engine/router.ini
$router = new WbRouter();

// Или укажите путь к конфигурации явно
$router = new WbRouter('/path/to/router.ini');</code></div>

                        <div class="bg-green-100 p-3 rounded mt-3">
                            <p class="text-sm font-semibold text-green-800">💡 Автоматический поиск:</p>
                            <p class="text-sm text-green-700 mt-1">
                                Если путь к конфигурации не указан, роутер ищет файлы в следующем порядке:
                            </p>
                            <ol class="text-sm text-green-700 ml-4 mt-2 list-decimal">
                                <li><code>DOCUMENT_ROOT/engine/router.ini</code></li>
                                <li><code>DOCUMENT_ROOT/router.ini</code></li>
                            </ol>
                        </div>
                    </div>

                    <div class="bg-gradient-to-r from-blue-50 to-cyan-50 p-6 rounded-lg shadow-md border-l-4 border-blue-500">
                        <h3 class="text-2xl font-bold mb-4 text-blue-900">Шаг 4: Обработка запроса</h3>
                        <p class="mb-3 text-slate-700">Используйте метод <code>parse()</code> для обработки текущего запроса:</p>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-3"><code>$route = $router->parse();
// $route содержит информацию о маршруте, параметры, токен и телеметрию</code></div>
                    </div>

                    <div class="bg-gradient-to-r from-amber-50 to-orange-50 p-6 rounded-lg shadow-md border-l-4 border-amber-500">
                        <h3 class="text-2xl font-bold mb-4 text-amber-900">Шаг 5: Обновление кода</h3>
                        <p class="mb-3 text-slate-700">Для обновления роутера до последней версии выполните:</p>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-3"><code>cd router
git pull origin master</code></div>
                        
                        <p class="mb-3 text-slate-700 mt-4">Если используете подмодуль:</p>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-3"><code>git submodule update --remote router</code></div>
                    </div>
                </div>
            </div>

            <div id="configuration" class="hidden">
                <h2 class="text-3xl font-bold mb-4 text-slate-900">Конфигурация</h2>
                
                <p class="mb-4 text-lg text-slate-600">
                    Маршруты настраиваются в файле <code class="bg-slate-200 px-2 py-1 rounded">router.ini</code> 
                    в формате INI с секцией <code>[router]</code>.
                </p>

                <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200 mb-6">
                    <h3 class="text-xl font-bold mb-4 text-slate-900">Формат конфигурации</h3>
                    
                    <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>[router]
# Паттерн = Назначение
/user/:num = /controller:user/action:profile/id:$0
/api/:any = /mode:api/table:$0
/files/\.:any = /mode:file/path:$0</code></div>

                    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
                        <p class="font-semibold text-blue-800 mb-2">Структура назначения:</p>
                        <p class="text-sm text-blue-700">
                            Назначение маршрута состоит из частей, разделенных слэшем. 
                            Каждая часть может содержать пару <code>ключ:значение</code>.
                        </p>
                    </div>
                </div>

                <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 rounded-md">
                    <p class="font-bold mb-2">⚠️ Важно:</p>
                    <ul class="list-disc ml-6 space-y-1">
                        <li>Файл должен содержать секцию <code>[router]</code></li>
                        <li>Паттерны чувствительны к регистру</li>
                        <li>Порядок маршрутов важен — первый совпавший маршрут используется</li>
                    </ul>
                </div>
            </div>

            <div id="patterns" class="hidden">
                <h2 class="text-3xl font-bold mb-4 text-slate-900">Паттерны маршрутов</h2>
                
                <p class="mb-4 text-lg text-slate-600">
                    Паттерны маршрутов позволяют создавать гибкие правила маршрутизации с использованием 
                    специальных символов и плейсхолдеров.
                </p>

                <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200 mb-6">
                    <h3 class="text-xl font-bold mb-4 text-slate-900">Базовые паттерны</h3>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">Паттерн</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">Описание</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">Пример</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-slate-200">
                                <tr>
                                    <td class="px-4 py-3 text-sm font-mono">/user/profile</td>
                                    <td class="px-4 py-3 text-sm">Точное совпадение</td>
                                    <td class="px-4 py-3 text-sm font-mono text-slate-600">/user/profile</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-3 text-sm font-mono">/user/:num</td>
                                    <td class="px-4 py-3 text-sm">Числовой параметр</td>
                                    <td class="px-4 py-3 text-sm font-mono text-slate-600">/user/123</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-3 text-sm font-mono">/user/:str</td>
                                    <td class="px-4 py-3 text-sm">Строковый параметр (только буквы)</td>
                                    <td class="px-4 py-3 text-sm font-mono text-slate-600">/user/john</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-3 text-sm font-mono">/user/:any</td>
                                    <td class="px-4 py-3 text-sm">Любой параметр (кроме слэша)</td>
                                    <td class="px-4 py-3 text-sm font-mono text-slate-600">/user/john-doe</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-3 text-sm font-mono">/files/\.:any</td>
                                    <td class="px-4 py-3 text-sm">Расширение файла</td>
                                    <td class="px-4 py-3 text-sm font-mono text-slate-600">/files/image.jpg</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded mb-4">
                    <p class="font-semibold text-blue-800 mb-2">Экранирование специальных символов:</p>
                    <p class="text-sm text-blue-700">
                        Для использования точки в паттерне (например, для расширений файлов) 
                        используйте обратный слэш: <code>\.</code>
                    </p>
                </div>
            </div>

            <div id="placeholders" class="hidden">
                <h2 class="text-3xl font-bold mb-4 text-slate-900">Плейсхолдеры</h2>
                
                <p class="mb-4 text-lg text-slate-600">
                    Плейсхолдеры позволяют захватывать части URL и использовать их в назначении маршрута.
                </p>

                <div class="space-y-6">
                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">Доступные плейсхолдеры</h3>
                        
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-200">
                                <thead class="bg-slate-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">Плейсхолдер</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">Регулярное выражение</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">Описание</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-slate-200">
                                    <tr>
                                        <td class="px-4 py-3 text-sm font-mono font-bold">:any</td>
                                        <td class="px-4 py-3 text-sm font-mono">([^\/]+)</td>
                                        <td class="px-4 py-3 text-sm">Любые символы кроме слэша</td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-3 text-sm font-mono font-bold">:str</td>
                                        <td class="px-4 py-3 text-sm font-mono">([a-zA-Z]+)</td>
                                        <td class="px-4 py-3 text-sm">Только буквы (латиница)</td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-3 text-sm font-mono font-bold">:num</td>
                                        <td class="px-4 py-3 text-sm font-mono">([0-9]+)</td>
                                        <td class="px-4 py-3 text-sm">Только цифры</td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-3 text-sm font-mono font-bold">:end</td>
                                        <td class="px-4 py-3 text-sm font-mono">(.+)</td>
                                        <td class="px-4 py-3 text-sm">Любые символы до конца строки (включая слэши)</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded">
                        <p class="font-semibold text-green-800 mb-2">Примеры использования:</p>
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group text-sm mt-2"><code>[router]
# Захват ID пользователя
/user/:num = /controller:user/action:view/id:$0

# Захват имени пользователя
/user/:str = /controller:user/action:profile/username:$0

# Захват пути к файлу
/files/:end = /controller:files/action:download/path:$0</code></div>
                    </div>
                </div>
            </div>

            <div id="parameters" class="hidden">
                <h2 class="text-3xl font-bold mb-4 text-slate-900">Параметры</h2>
                
                <p class="mb-4 text-lg text-slate-600">
                    Захваченные значения из паттерна можно использовать в назначении маршрута 
                    с помощью переменных <code>$0</code>, <code>$1</code>, <code>$2</code> и т.д.
                </p>

                <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200 mb-6">
                    <h3 class="text-xl font-bold mb-4 text-slate-900">Нумерация параметров</h3>
                    
                    <div class="bg-slate-50 p-4 rounded mb-4">
                        <p class="text-sm text-slate-700 mb-2">
                            Параметры нумеруются начиная с <code>$0</code>:
                        </p>
                        <ul class="list-disc ml-6 text-sm text-slate-700 space-y-1">
                            <li><code>$0</code> — первый захваченный параметр</li>
                            <li><code>$1</code> — второй захваченный параметр</li>
                            <li><code>$2</code> — третий захваченный параметр</li>
                            <li>И так далее...</li>
                        </ul>
                    </div>

                    <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>[router]
# Пример: /api/users/123/posts/456
/api/:any/:num/posts/:num = /mode:api/table:$0/user_id:$1/post_id:$2

# Результат:
# table = "users"
# user_id = "123"
# post_id = "456"</code></div>
                </div>

                <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
                    <p class="font-semibold text-blue-800 mb-2">💡 Подсказка:</p>
                    <p class="text-sm text-blue-700">
                        Параметры автоматически подставляются в значения назначения маршрута. 
                        Если параметр не найден, переменная остается как есть.
                    </p>
                </div>
            </div>

            <div id="usage" class="hidden">
                <h2 class="text-3xl font-bold mb-4 text-slate-900">Использование</h2>
                
                <div class="space-y-6">
                    <div class="bg-gradient-to-r from-indigo-50 to-blue-50 p-6 rounded-lg shadow-md border-l-4 border-indigo-500">
                        <h3 class="text-2xl font-bold mb-4 text-indigo-900">Базовое использование</h3>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>&lt;?php
require_once __DIR__ . '/router/router.php';

// Создание роутера
$router = new WbRouter();

// Парсинг текущего запроса
$route = $router->parse();

// Использование результата
if (isset($route['controller'])) {
    $controller = $route['controller'];
    $action = $route['action'] ?? 'index';
    // ... ваша логика
}</code></div>
                    </div>

                    <div class="bg-gradient-to-r from-green-50 to-emerald-50 p-6 rounded-lg shadow-md border-l-4 border-green-500">
                        <h3 class="text-2xl font-bold mb-4 text-green-900">Доступные методы</h3>
                        
                        <div class="space-y-4">
                            <div class="bg-white p-4 rounded border border-green-200">
                                <h4 class="font-bold text-green-900 mb-2">parse($url = null)</h4>
                                <p class="text-sm text-slate-700 mb-2">
                                    Парсит запрос и возвращает массив с информацией о маршруте.
                                </p>
                                <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group text-xs mt-2"><code>$route = $router->parse();
// Возвращает массив с ключами:
// - параметры маршрута (controller, action и т.д.)
// - token (Bearer токен, если есть)
// - query (query string)
// - query_params (распарсенные GET параметры)
// - _get, _post (массивы параметров)
// - _method (HTTP метод)
// - _uri (URI запроса)
// - _req (объединенные GET и POST)
// - телеметрия (host, domain, ip и т.д.)</code></div>
                            </div>

                            <div class="bg-white p-4 rounded border border-green-200">
                                <h4 class="font-bold text-green-900 mb-2">getBearerToken()</h4>
                                <p class="text-sm text-slate-700 mb-2">
                                    Возвращает Bearer токен из заголовка Authorization.
                                </p>
                                <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group text-xs mt-2"><code>$token = $router->getBearerToken();
// Возвращает токен или null</code></div>
                            </div>

                            <div class="bg-white p-4 rounded border border-green-200">
                                <h4 class="font-bold text-green-900 mb-2">getRawGetParams()</h4>
                                <p class="text-sm text-slate-700 mb-2">
                                    Возвращает массив GET параметров.
                                </p>
                            </div>

                            <div class="bg-white p-4 rounded border border-green-200">
                                <h4 class="font-bold text-green-900 mb-2">getParsedBodyParams()</h4>
                                <p class="text-sm text-slate-700 mb-2">
                                    Возвращает массив POST параметров (распарсенных из JSON или URL-encoded).
                                </p>
                            </div>

                            <div class="bg-white p-4 rounded border border-green-200">
                                <h4 class="font-bold text-green-900 mb-2">getRequestTelemetry()</h4>
                                <p class="text-sm text-slate-700 mb-2">
                                    Возвращает массив с телеметрией запроса (IP, домен, протокол и т.д.).
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-r from-purple-50 to-pink-50 p-6 rounded-lg shadow-md border-l-4 border-purple-500">
                        <h3 class="text-2xl font-bold mb-4 text-purple-900">Обработка ошибок</h3>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$route = $router->parse();

if (isset($route['error'])) {
    // Маршрут не найден
    http_response_code(404);
    echo json_encode(['error' => $route['error']]);
    exit;
}</code></div>
                    </div>
                </div>
            </div>

            <div id="telemetry" class="hidden">
                <h2 class="text-3xl font-bold mb-4 text-slate-900">Телеметрия запросов</h2>
                
                <p class="mb-4 text-lg text-slate-600">
                    Роутер автоматически собирает информацию о запросе, которая доступна через метод 
                    <code>getRequestTelemetry()</code> или в результате <code>parse()</code>.
                </p>

                <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200 mb-6">
                    <h3 class="text-xl font-bold mb-4 text-slate-900">Доступные поля телеметрии</h3>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">Поле</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">Описание</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-slate-200">
                                <tr>
                                    <td class="px-4 py-3 text-sm font-mono">method</td>
                                    <td class="px-4 py-3 text-sm">HTTP метод (GET, POST и т.д.)</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-3 text-sm font-mono">scheme</td>
                                    <td class="px-4 py-3 text-sm">Протокол (http или https)</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-3 text-sm font-mono">hostname</td>
                                    <td class="px-4 py-3 text-sm">Имя хоста</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-3 text-sm font-mono">port</td>
                                    <td class="px-4 py-3 text-sm">Порт сервера</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-3 text-sm font-mono">domain</td>
                                    <td class="px-4 py-3 text-sm">Домен (например, example.com)</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-3 text-sm font-mono">zone</td>
                                    <td class="px-4 py-3 text-sm">Зона домена (com, ru и т.д.)</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-3 text-sm font-mono">subdomain</td>
                                    <td class="px-4 py-3 text-sm">Поддомен (если есть)</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-3 text-sm font-mono">host</td>
                                    <td class="px-4 py-3 text-sm">Полный host со схемой</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-3 text-sm font-mono">uri</td>
                                    <td class="px-4 py-3 text-sm">URI без query string</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-3 text-sm font-mono">url</td>
                                    <td class="px-4 py-3 text-sm">Полный URL без query string</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-3 text-sm font-mono">full_url</td>
                                    <td class="px-4 py-3 text-sm">Полный URL с query string</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-3 text-sm font-mono">localreq</td>
                                    <td class="px-4 py-3 text-sm">Является ли запрос локальным</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-3 text-sm font-mono">file</td>
                                    <td class="px-4 py-3 text-sm">Путь к файлу (если существует по URI)</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-3 text-sm font-mono">fileinfo</td>
                                    <td class="px-4 py-3 text-sm">Информация о файле (pathinfo)</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
                    <p class="font-semibold text-blue-800 mb-2">Пример использования:</p>
                    <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group text-sm mt-2"><code>$telemetry = $router->getRequestTelemetry();
echo "IP: " . $telemetry['real_ip'];
echo "Domain: " . $telemetry['domain'];
echo "Protocol: " . $telemetry['scheme'];</code></div>
                </div>
            </div>

            <div id="examples" class="hidden">
                <h2 class="text-3xl font-bold mb-4 text-slate-900">Примеры</h2>
                
                <div class="space-y-6">
                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">Пример 1: Простая маршрутизация</h3>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>[router]
# Главная страница
/ = /controller:home/action:index

# Страница пользователя
/user/:num = /controller:user/action:view/id:$0

# Профиль пользователя
/user/:num/profile = /controller:user/action:profile/id:$0</code></div>

                        <div class="bg-slate-50 p-4 rounded">
                            <p class="text-sm font-semibold mb-2">Результат для <code>/user/123</code>:</p>
                            <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group text-xs"><code>[
    'controller' => 'user',
    'action' => 'view',
    'id' => '123'
]</code></div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">Пример 2: API маршрутизация</h3>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>[router]
# API endpoints
/api/:any = /mode:api/table:$0
/api/:any/:num = /mode:api/table:$0/id:$1
/api/:any/:num/:any = /mode:api/table:$0/id:$1/action:$2</code></div>

                        <div class="bg-slate-50 p-4 rounded">
                            <p class="text-sm font-semibold mb-2">Результат для <code>/api/users/123</code>:</p>
                            <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group text-xs"><code>[
    'mode' => 'api',
    'table' => 'users',
    'id' => '123'
]</code></div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">Пример 3: Работа с файлами</h3>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>[router]
# Статические файлы
/assets/\.:any = /mode:static/path:assets/$0
/images/\.:any = /mode:static/path:images/$0</code></div>

                        <div class="bg-slate-50 p-4 rounded">
                            <p class="text-sm font-semibold mb-2">Результат для <code>/images/logo.png</code>:</p>
                            <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group text-xs"><code>[
    'mode' => 'static',
    'path' => 'images/logo.png'
]</code></div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">Пример 4: Полный пример использования</h3>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>&lt;?php
require_once __DIR__ . '/router/router.php';

try {
    $router = new WbRouter();
    $route = $router->parse();
    
    // Проверка ошибки маршрутизации
    if (isset($route['error'])) {
        http_response_code(404);
        echo json_encode(['error' => 'Route not found']);
        exit;
    }
    
    // Получение Bearer токена
    $token = $router->getBearerToken();
    if ($token) {
        // Проверка токена
        // ...
    }
    
    // Использование параметров маршрута
    $controller = $route['controller'] ?? 'home';
    $action = $route['action'] ?? 'index';
    
    // Получение GET параметров
    $getParams = $router->getRawGetParams();
    
    // Получение POST параметров
    $postParams = $router->getParsedBodyParams();
    
    // Использование телеметрии
    $telemetry = $router->getRequestTelemetry();
    $userIp = $telemetry['real_ip'] ?? 'unknown';
    
    // Ваша логика обработки запроса
    // ...
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}</code></div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Навигация между разделами
        document.addEventListener('DOMContentLoaded', function() {
            const navLinks = document.querySelectorAll('.nav-link');
            const sections = document.querySelectorAll('[id^="introduction"], [id^="installation"], [id^="configuration"], [id^="patterns"], [id^="placeholders"], [id^="parameters"], [id^="usage"], [id^="telemetry"], [id^="examples"]');
            
            function showSection(sectionId) {
                // Скрываем все разделы
                sections.forEach(section => {
                    section.classList.add('hidden');
                    section.classList.remove('block');
                });
                
                // Убираем активный стиль у всех ссылок
                navLinks.forEach(nl => nl.classList.remove('text-indigo-600', 'font-bold'));
                
                // Показываем целевой раздел
                const targetSection = document.getElementById(sectionId);
                if (targetSection) {
                    targetSection.classList.remove('hidden');
                    targetSection.classList.add('block');
                    
                    // Устанавливаем активный стиль для ссылки
                    const targetLink = document.querySelector(`a[href="#${sectionId}"]`);
                    if (targetLink) {
                        targetLink.classList.add('text-indigo-600', 'font-bold');
                    }
                    
                    // Прокручиваем к секции
                    setTimeout(() => {
                        targetSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }, 100);
                }
            }
            
            // Показываем первый раздел по умолчанию, если нет хэша
            if (!window.location.hash) {
                if (sections.length > 0) {
                    showSection(sections[0].id);
                }
            }
            
            navLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const targetId = this.getAttribute('href').substring(1);
                    window.location.hash = targetId;
                    showSection(targetId);
                });
            });
            
            // Обработка хэша в URL при загрузке страницы
            function handleHash() {
                const hash = window.location.hash.substring(1);
                if (hash) {
                    showSection(hash);
                } else if (sections.length > 0) {
                    showSection(sections[0].id);
                }
            }
            
            // Обработка изменения хэша (при перезагрузке или изменении вручную)
            window.addEventListener('hashchange', handleHash);
            
            // Обработка хэша при загрузке страницы
            handleHash();
        });
    </script>
</body>
</html>


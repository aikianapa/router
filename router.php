<?php

class wbRouter {
    private $routes = [];
    private $compiledRoutes = []; // Кеш скомпилированных регулярок
    private $bearerToken = null;
    private $_get = [];
    private $_post = [];
    private static $bodyCache = null; // Кеш для php://input

    public function __construct($iniFile = null) {
        if (!$iniFile) {
            // Определяем корневую директорию проекта
            $rootDir = $_SERVER['DOCUMENT_ROOT'] ?: dirname(__DIR__, 2);
            
            // Сначала маршруты engine, затем app (app перекрывает engine при совпадении путей)
            $engineIni = $rootDir.'/engine/router.ini';
            if (file_exists($engineIni)) {
                $this->loadRoutes($engineIni);
            }
            $appIni = $rootDir.'/router.ini';
            if (file_exists($appIni)) {
                $this->loadRoutes($appIni, true);
            }
        } else {
            $this->loadRoutes($iniFile);
        }
        $this->compileRoutes(); // Прекомпиляция при инициализации
    }

    /**
     * @param string $iniFile путь к router.ini
     * @param bool $merge true — объединить с существующими маршрутами (новые перекрывают при совпадении ключа)
     */
    private function loadRoutes($iniFile, $merge = false) {
        if (!file_exists($iniFile)) {
            throw new Exception("Router configuration file not found");
        }
        $config = parse_ini_file($iniFile, true);
        if (!isset($config['router'])) {
            throw new Exception("No router section in configuration file");
        }
        $newRoutes = $config['router'];
        if ($merge) {
            // Маршруты app первыми, чтобы при dispatch они проверялись до общих маршрутов engine (например /:any/:any)
            $this->routes = array_merge($newRoutes, array_diff_key($this->routes, $newRoutes));
        } else {
            $this->routes = $newRoutes;
        }
    }

    /**
     * Прекомпиляция регулярных выражений для маршрутов
     * Вызывается один раз при инициализации
     */
    private function compileRoutes() {
        foreach ($this->routes as $pattern => $destination) {
            $this->compiledRoutes[$pattern] = [
                'regex' => $this->patternToRegex($pattern),
                'destination' => $destination
            ];
        }
    }

    /**
     * Оптимизированная извлечение Bearer токена
     * Проверяет только нужный заголовок без сбора всех заголовков
     */
    private function extractBearerToken() {
        // Проверяем напрямую в $_SERVER - самый быстрый способ
        if (isset($_SERVER['HTTP_AUTHORIZATION'])) {
            $authHeader = $_SERVER['HTTP_AUTHORIZATION'];
            if (strncasecmp($authHeader, 'Bearer ', 7) === 0) {
                return $this->bearerToken = substr($authHeader, 7);
            }
        }
        
        // Fallback для нестандартных серверов
        if (function_exists('apache_request_headers')) {
            $headers = apache_request_headers();
            if (isset($headers['Authorization'])) {
                if (strncasecmp($headers['Authorization'], 'Bearer ', 7) === 0) {
                    return $this->bearerToken = substr($headers['Authorization'], 7);
                }
            }
        }
        
        return null;
    }

    public function getBearerToken() {
        return $this->bearerToken;
    }

    public function getRawGetParams() {
        return $this->_get;
    }

    public function getParsedBodyParams() {
        return $this->_post;
    }

    /**
     * Публичный метод для получения телеметрии запроса
     */
    public function getRequestTelemetry(): array {
        return $this->collectRequestTelemetry();
    }

    /**
     * Сбор телеметрии запроса
     */
    private function collectRequestTelemetry(): array {
        // Определение протокола (http/https)
        $isHttps = (
            (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
            (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') ||
            (!empty($_SERVER['HTTP_X_FORWARDED_SSL']) && $_SERVER['HTTP_X_FORWARDED_SSL'] === 'on') ||
            (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443)
        );
        $scheme = $isHttps ? 'https' : 'http';

        // Определение хоста
        $hostname = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? 'localhost';
        
        // Определение порта
        $port = $_SERVER['SERVER_PORT'] ?? ($isHttps ? 443 : 80);

        // Определение реального IP (с учетом прокси)
        $realIp = $_SERVER['HTTP_X_REAL_IP'] ?? 
                  $_SERVER['HTTP_X_FORWARDED_FOR'] ?? 
                  $_SERVER['REMOTE_ADDR'] ?? 
                  'unknown';
        
        // Если есть несколько IP в X-Forwarded-For, берем первый
        if (strpos($realIp, ',') !== false) {
            $realIp = trim(explode(',', $realIp)[0]);
        }

        // Парсинг домена на составляющие (domain, zone, subdomain)
        $tmp = explode('.', $hostname);
        $count = count($tmp);
        if ($count == 1) {
            $domain = $tmp[0];
            $zone = '';
            $subdomain = '';
        } else {
            $domain = $tmp[$count - 2] . '.' . $tmp[$count - 1];
            $zone = $tmp[$count - 1];
            if ($count > 2) {
                $subdomainParts = array_slice($tmp, 0, $count - 2);
                $subdomain = implode('.', $subdomainParts);
            } else {
                $subdomain = '';
            }
        }

        // Формирование host со схемой и портом
        $host = $scheme . '://' . $hostname;
        if ($port != 80 && $port != 443) {
            $host .= ':' . $port;
        }

        // Парсинг URI и query string
        $requestUri = $_SERVER['REQUEST_URI'] ?? '/';
        $uriParts = explode('?', urldecode($requestUri));
        $uri = $uriParts[0];
        $queryString = isset($uriParts[1]) ? $uriParts[1] : '';

        // Полный URL
        $url = $host . $uri;
        $fullUrl = $host . $requestUri;

        // Проверка на локальный запрос
        $remoteAddr = $_SERVER['REMOTE_ADDR'] ?? '';
        $localreq = ($remoteAddr === gethostbyname($hostname));

        // Пути приложения и движка
        // НЕ полагаемся только на DOCUMENT_ROOT (часто указывает на /var/www, а проект лежит в /var/www/wbnew)
        $pathApp = $_ENV['path_app'] ?? ($_SERVER['DOCUMENT_ROOT'] ?? '');
        $pathApp = rtrim((string)$pathApp, '/');

        // Fallback: определить app root относительно расположения самого движка
        // router.php находится в {app}/engine/router/router.php
        $defaultApp = realpath(dirname(__DIR__, 2));       // {app}
        $defaultEngine = realpath(dirname(__DIR__));       // {app}/engine

        // Корень приложения: каталог с engine (WB) или со своим api.json (standalone API/чат и т.п.)
        $hasEngine = $pathApp !== '' && is_dir($pathApp . '/engine');
        $hasApiJson = $pathApp !== '' && is_file($pathApp . '/api.json');
        $looksLikeAppRoot = $pathApp !== '' && is_dir($pathApp) && ($hasEngine || $hasApiJson);

        if (!$looksLikeAppRoot) {
            $scriptDir = isset($_SERVER['SCRIPT_FILENAME']) ? dirname($_SERVER['SCRIPT_FILENAME']) : '';
            $scriptDir = rtrim((string)$scriptDir, '/');
            $scriptHasEngine = $scriptDir !== '' && is_dir($scriptDir . '/engine');
            $scriptHasApiJson = $scriptDir !== '' && is_file($scriptDir . '/api.json');
            if ($scriptDir !== '' && ($scriptHasEngine || $scriptHasApiJson)) {
                $pathApp = $scriptDir;
            } else {
                $pathApp = $defaultApp ?: $pathApp;
            }
            $pathApp = rtrim((string)$pathApp, '/');
        }

        $pathEngine = $pathApp . '/engine';
        if (!is_dir($pathEngine)) {
            $pathEngine = $defaultEngine ?: $pathEngine;
        }

        // Проверка существования файла
        $file = null;
        $fileinfo = null;
        if (!empty($pathApp) && is_file($pathApp . $uri)) {
            $file = $pathApp . $uri;
            $fileinfo = pathinfo($file);
        }

        $result = [
            'method' => $_SERVER['REQUEST_METHOD'] ?? 'GET',
            'scheme' => $scheme,
            'hostname' => $hostname,
            'port' => (int)$port,
            'agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
            'localreq' => $localreq,
            'domain' => $domain,
            'zone' => $zone,
            'subdomain' => $subdomain,
            'host' => $host,
            'uri' => $uri,
            'query_string' => $queryString,
            'url' => $url,
            'full_url' => $fullUrl,
            'path_app' => $pathApp,
            'path_engine' => $pathEngine,
            // Дополнительная информация
            'refferer' => $_SERVER['HTTP_REFERER'] ?? '',
            'server_protocol' => $_SERVER['SERVER_PROTOCOL'] ?? 'HTTP/1.1',
            'referer' => $_SERVER['HTTP_REFERER'] ?? null,
            'connection' => $_SERVER['HTTP_CONNECTION'] ?? null,
        ];

        // Добавляем информацию о файле, если он существует
        if ($file !== null) {
            $result['file'] = $file;
            $result['fileinfo'] = $fileinfo;
        }

        return $result;
    }

    /**
     * Оптимизированный dispatch с использованием прекомпилированных регулярок
     */
    public function dispatch($requestUri = null) {
        if ($requestUri === null) {
            $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        }

        $requestUri = trim($requestUri, '/');

        // Используем прекомпилированные регулярки
        foreach ($this->compiledRoutes as $pattern => $compiled) {
            if (preg_match($compiled['regex'], $requestUri, $matches)) {
                return $this->buildDestination($compiled['destination'], $matches);
            }
        }

        return ['error' => 'Route not found'];
    }

    private function patternToRegex($pattern) {
        $pattern = trim($pattern, '/');
        $regex = preg_quote($pattern, '/');
        // Заменяем escaped версии наших паттернов обратно на регулярки
        // Поддерживаем как :right, так и :end для совместимости
        $regex = str_replace(
            ['\:any', '\:str', '\:num', '\:right', '\:end'],
            ['([^\/]+)', '([a-zA-Z]+)', '([0-9]+)', '(.*)', '(.*)'],
            $regex
        );
        return '/^' . $regex . '$/';
    }

    private function buildDestination($destination, $matches) {
        $result = [];
        $parts = explode('/', trim($destination, '/'));

        foreach ($parts as $part) {
            if (strpos($part, ':') !== false) {
                list($key, $value) = explode(':', $part, 2);

                // Оптимизация: используем strpos вместо preg_match_all там где возможно
                if (strpos($value, '$') !== false) {
                    // Только если есть $ - делаем замену
                    for ($i = 1; $i < count($matches); $i++) {
                        $value = str_replace('$' . ($i - 1), $matches[$i], $value);
                    }
                }
                $result[$key] = $value;
            }
        }
        return $result;
    }

    /**
     * Оптимизированное чтение body с кешированием
     */
    private function getProcessedBodyParams(): array
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        
        // Только для методов с телом запроса
        if (!in_array($method, ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            return [];
        }

        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
        $bodyParams = [];

        if ($method === 'POST' && empty($contentType)) {
            // Для стандартных POST форм используем уже распарсенный $_POST
            return $_POST;
        }

        // Читаем body только один раз и кешируем
        if (self::$bodyCache === null) {
            self::$bodyCache = file_get_contents('php://input');
        }
        $input = self::$bodyCache;

        if (empty($input)) {
            return $method === 'POST' ? $_POST : [];
        }

        // JSON - самый частый случай, проверяем первым
        if (strpos($contentType, 'application/json') !== false) {
            $decoded = json_decode($input, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return $decoded;
            }
            error_log("Router: Invalid JSON in {$method} body.");
            return [];
        }

        // URL-encoded
        if (strpos($contentType, 'application/x-www-form-urlencoded') !== false) {
            parse_str($input, $bodyParams);
            return $bodyParams;
        }

        // Для POST без явного Content-Type пробуем $_POST
        if ($method === 'POST') {
            return $_POST;
        }

        return [];
    }


    /**
     * Оптимизированный parse с минимальным копированием данных
     */
    public function parse($url = null) {
        // Используем ссылки на глобальные массивы вместо копирования
        $this->_get = &$_GET;
        $this->_post = $this->getProcessedBodyParams();

        $token = $this->extractBearerToken();

        $requestUri = $url ?? @$_SERVER['REQUEST_URI'];
        $requestMethod = @$_SERVER['REQUEST_METHOD'] ?? 'GET';

        $parsedUrl = parse_url($requestUri);
        $path = $parsedUrl['path'] ?? '';
        $path = rawurldecode($path);
        $queryString = $parsedUrl['query'] ?? '';

        $route = $this->dispatch($path);
        $route['token'] = $token;
        $route['query'] = $queryString;

        // Используем $_GET напрямую вместо повторного парсинга
        $route['query_params'] = $_GET;

        // Оптимизация: не создаем лишние копии
        $route['_get'] = &$this->_get;
        $route['_post'] = &$this->_post;
        $route['_method'] = $requestMethod;
        $route['_uri'] = $requestUri;

        // Объединение с проверкой на массивы
        if (is_array($this->_post) && !empty($this->_post)) {
            $route['_req'] = array_replace_recursive($this->_get, $this->_post);
        } else {
            $route['_req'] = $this->_get;
        }

        // Проверка на API route
        if (isset($route['error']) && $route['error'] === 'Route not found' && strpos($path, '/api/') === 0) {
            $route['mode'] = 'api';
        }

        // Добавление телеметрии запроса напрямую в массив
        $route = array_merge($route, $this->collectRequestTelemetry());
        
        // Если найден файл, убираем ошибку маршрутизации
        if (isset($route['file']) && isset($route['error'])) {
            unset($route['error']);
        }
        
        return $route;
    }
}
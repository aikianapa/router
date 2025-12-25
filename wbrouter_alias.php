<?php
// Алиас для совместимости
if (!class_exists('WbRouter') && class_exists('Router')) {
    class WbRouter extends Router {
    }
}

<?php
    class Router {
        public function get(string $route, callable $call) {
            if ($_SERVER["REQUEST_METHOD"] === "GET") {
                $uri = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
                if ($uri === $route) {
                    $call();
                }
            }
        }

        public function post(string $route, callable $call) {
            if ($_SERVER["REQUEST_METHOD"] === "POST") {
                $uri = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
                if ($uri === $route) {
                    $call();
                }
            }
        }
    }

    class Middleware {

        public function get(string $route, callable $call) {
            if ($_SERVER["REQUEST_METHOD"] === "GET") {
                $uri = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
                if ($uri === $route) {
                    $call();
                }
            }
        }

        public function post(string $route, callable $call) {
            if ($_SERVER["REQUEST_METHOD"] === "POST") {
                $uri = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
                if ($uri === $route) {
                    $call();
                }
            }
        }

    }
?>
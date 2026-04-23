<?php
require_once __DIR__ . "../helpers/auth.php";

class Router
{
    private array $rotas = [];

    private function adicionar(string $method, string $uri, string $arquivo, bool $protegida)
    {
        $this->rotas[] = [
            'method' => $method,
            'uri' => $uri,
            'arquivo' => $arquivo,
            'protegida' => $protegida
        ];
    }

    public function get(string $uri, string $arquivo, bool $protegida = false)
    {
        $this->adicionar('GET', $uri, $arquivo, $protegida);
    }

    public function post(string $uri, string $arquivo, bool $protegida = false)
    {
        $this->adicionar('POST', $uri, $arquivo, $protegida);
    }

    public function resolver()
    {
        $uri = $this->pegarUri();
        $method = $_SERVER['REQUEST_METHOD'];

        foreach ($this->rotas as $rota) {
            if ($rota['method'] !== $method) continue;

            $params = $this->combinar($uri, $rota['uri']);
            if ($params === false) continue;

            if ($rota['protegida']) {
                VerficarLoginInativo();
            }

            $_REQUEST['params'] = $params;

            require_once ROOT_PATH . "/{$rota['arquivo']}";
            return;
        }
        http_response_code(404);
        require_once ROOT_PATH . '/src/pages/404.php';
    }
    private function pegarUri(): string
    {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $uri = rtrim($uri, '/');
        return $uri ?: '/';
    }

    private function combinar(string $uri, string $pattern): array|false
    {
        $regex = preg_replace('/\{[^}]+\}/', '([^/]+)', $pattern);
        $regex = "@^{$regex}$@";

        if (!preg_match($regex, $uri, $matches)) return false;

        preg_match_all('/\{([^}]+)\}/', $pattern, $names);

        $params = [];
        foreach ($names[1] as $i => $name) {
            $params[$name] = $matches[$i + 1];
        }
        return $params;
    }
}

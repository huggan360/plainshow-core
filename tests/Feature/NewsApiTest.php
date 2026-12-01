<?php

namespace Tests\Feature;

use App\Http\Middleware\AuthenticateBearer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class NewsApiTest extends TestCase
{
    public function test_news_is_in_the_api_behind_a_token_and_the_dashboard_right(): void
    {
        foreach ([
            ['GET', '/api/core/v1/news/preferences'],
            ['PUT', '/api/core/v1/news/preferences'],
            ['GET', '/api/core/v1/news/stories'],
            ['GET', '/api/core/v1/news/article/0123456789abcdef'],
            ['GET', '/api/core/v1/news/image/0123456789abcdef0123456789abcdef'],
        ] as [$method, $uri]) {
            $route = Route::getRoutes()->match(Request::create($uri, $method));
            $middleware = $route->gatherMiddleware();
            $this->assertContains(AuthenticateBearer::class.':core', $middleware, "$method $uri needs a token");
            $this->assertContains('can.do:core.dashboard.use', $middleware, "$method $uri needs the dashboard right");
        }
    }
}

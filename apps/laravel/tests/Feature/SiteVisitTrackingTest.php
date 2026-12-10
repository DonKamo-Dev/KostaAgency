<?php

namespace Tests\Feature;

use App\Http\Middleware\TrackSiteVisit;
use App\Models\SiteVisit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

class SiteVisitTrackingTest extends TestCase
{
    use RefreshDatabase;

    public function test_tracking_preserves_session_attribution_and_defers_geolocation_and_writes(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'http://ip-api.com/json/*' => Http::response([
                'status' => 'success',
                'countryCode' => 'CO',
                'country' => 'Colombia',
                'city' => 'Cartagena',
            ]),
        ]);

        $server = [
            'HTTP_USER_AGENT' => 'Mozilla/5.0 (iPhone; Mobile) Safari/604.1',
            'REMOTE_ADDR' => '1.1.1.1',
        ];
        $session = app('session')->driver();
        $routes = app('router')->getRoutes();
        $middleware = app(TrackSiteVisit::class);
        $next = static fn () => new Response('ok');

        $landing = Request::create('https://kostastudio.com/?utm_source=instagram', server: $server);
        $landing->setLaravelSession($session);
        $landing->setRouteResolver(fn () => $routes->getByName('landing'));
        $response = $middleware->handle($landing, $next);

        $this->assertSame(['instagram', 'Instagram'], $session->get('kosta_traffic_source'));
        $this->assertDatabaseCount(SiteVisit::class, 0);
        Http::assertNothingSent();

        // Laravel resolves a new middleware instance after sending the response.
        app(TrackSiteVisit::class)->terminate($landing, $response);
        $this->assertDatabaseHas(SiteVisit::class, [
            'path' => '/',
            'source_channel' => 'instagram',
            'city_name' => 'Cartagena',
            'device_type' => 'mobile',
        ]);

        $middleware->terminate($landing, $middleware->handle($landing, $next));
        $this->assertDatabaseCount(SiteVisit::class, 1);

        $portfolio = Request::create('https://kostastudio.com/portafolio', server: $server);
        $portfolio->setLaravelSession($session);
        $portfolio->setRouteResolver(fn () => $routes->getByName('portfolio'));
        $middleware->terminate($portfolio, $middleware->handle($portfolio, $next));

        $this->assertDatabaseHas(SiteVisit::class, [
            'path' => '/portafolio',
            'source_channel' => 'instagram',
        ]);
        Http::assertSentCount(1);
    }
}

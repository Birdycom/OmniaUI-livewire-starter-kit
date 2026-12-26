<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class ForceHttpsTest extends TestCase
{
    use RefreshDatabase;

    protected function asProduction(): void
    {
        $this->app->detectEnvironment(fn () => 'production');
    }

    public function test_http_get_redirects_with_301(): void
    {
        $this->asProduction();

        $response = $this->get('http://localhost/login?a=1');

        $response->assertRedirect('https://localhost/login?a=1');
        $this->assertSame(301, $response->getStatusCode());
    }

    public function test_http_post_redirects_with_308(): void
    {
        $this->asProduction();

        $response = $this->post('http://localhost/login');

        $this->assertSame(308, $response->getStatusCode());
    }

    public function test_https_get_is_ok_and_has_hsts_header(): void
    {
        $this->asProduction();

        $response = $this->get('https://localhost/login');

        $response->assertOk();
        $response->assertHeader('Strict-Transport-Security', 'max-age=31536000');
    }

    public function test_http_with_x_forwarded_proto_https_is_not_redirected(): void
    {
        $this->asProduction();

        $response = $this->get('http://localhost/login', ['X-Forwarded-Proto' => 'https']);

        $response->assertOk();
        $response->assertHeader('Strict-Transport-Security', 'max-age=31536000');
    }

    public function test_signed_links_stay_valid_behind_an_untrusted_proxy(): void
    {
        Route::name('signed')->get('/signed', fn (Request $request) => $request->hasValidSignature() ? 'valid' : 'invalid');
        $this->asProduction();
        URL::forceHttps();
        $path = str_replace('https://', 'http://', URL::signedRoute('signed'));

        $this->get($path, ['X-Forwarded-Proto' => 'https'])->assertSee('valid')->assertDontSee('invalid');
    }

    public function test_up_is_passed_on_unchanged(): void
    {
        $this->asProduction();

        $response = $this->get('http://localhost/up');

        $response->assertOk();
    }

    public function test_outside_production_http_get_is_ok_and_has_no_hsts_header(): void
    {
        $response = $this->get('http://localhost/login');

        $response->assertOk();
        $response->assertHeaderMissing('Strict-Transport-Security');
    }
}

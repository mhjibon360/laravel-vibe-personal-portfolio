<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class CustomErrorPagesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config()->set('app.debug', false);
    }

    public function test_unknown_route_renders_themed_not_found_page(): void
    {
        $response = $this->get('/page-that-does-not-exist');

        $response->assertNotFound()
            ->assertSee('404', false)
            ->assertSee('Page Not Found')
            ->assertSee('error-area', false)
            ->assertSee('frontend/css/theme.css', false)
            ->assertSee('Back to Home');
    }

    /**
     * @return array<string, array{int, string, string, string}>
     */
    public static function errorPages(): array
    {
        return [
            '401 unauthorized' => [401, 'Unauthorized', '401', 'assertUnauthorized'],
            '402 payment required' => [402, 'Payment Required', '402', 'assertPaymentRequired'],
            '403 forbidden' => [403, 'Access Denied', '403', 'assertForbidden'],
            '404 not found' => [404, 'Page Not Found', '404', 'assertNotFound'],
            '419 session expired' => [419, 'Session Expired', '419', 'assertStatus'],
            '429 too many requests' => [429, 'Too Many Requests', '429', 'assertTooManyRequests'],
            '500 server error' => [500, 'Server Error', '500', 'assertInternalServerError'],
            '503 service unavailable' => [503, 'Service Unavailable', '503', 'assertServiceUnavailable'],
            '405 uses four-x fallback' => [405, 'Request Not Available', '4xx', 'assertMethodNotAllowed'],
            '502 uses five-x fallback' => [502, 'Server Unavailable', '5xx', 'assertServerError'],
        ];
    }

    #[DataProvider('errorPages')]
    public function test_abort_renders_themed_error_page(
        int $status,
        string $heading,
        string $code,
        string $statusAssertion
    ): void {
        Route::get('/__error-page-'.$status, fn () => abort($status));

        $response = $this->get('/__error-page-'.$status);

        if ($statusAssertion === 'assertStatus') {
            $response->assertStatus($status);
        } else {
            $response->{$statusAssertion}();
        }

        $response->assertSee($code, false)
            ->assertSee($heading)
            ->assertSee('error-area', false)
            ->assertSee('frontend/css/theme.css', false)
            ->assertSee('Back to Home');
    }
}

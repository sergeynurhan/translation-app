<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\TranslateService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Http;
use Laravel\Sanctum\Sanctum;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

class TranslateInfoControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Http::fake();
    }

    public function it_translate_successfully()
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $requestData = [
            'source_text' => 'Hello',
            'source_language' => 'en',
            'target_language' => 'hy'
        ];

        $translateService = $this->mock(TranslateService::class, static function ($mock) use ($requestData, $user): void {
            $mock->shouldReceive()
                ->once()
                ->withArgs(function ($userArg, $dataArg) use ($requestData, $user) {
                    return $userArg->id === $user->id && $dataArg === $requestData;
                })->andReturn('Բարեւ');
        });

        $response = $this->postJson(Response::HTTP_OK)
            ->assertJson(
                ['translated_text' => 'Բարեւ']
            );
    }
}

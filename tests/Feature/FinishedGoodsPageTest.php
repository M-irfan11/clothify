<?php

namespace Tests\Feature;

use App\Models\User;
use Mockery;
use Tests\TestCase;

class FinishedGoodsPageTest extends TestCase
{
    public function test_guest_is_redirected_to_login_from_finished_goods(): void
    {
        $response = $this->get(route('finished_goods.index'));

        $response->assertRedirect(route('login', absolute: false));
    }

    public function test_authenticated_user_is_redirected_to_the_vue_finished_goods_page(): void
    {
        config(['services.vue_frontend.url' => 'http://localhost:8081/']);

        $user = Mockery::mock(User::class)->makePartial();
        $user->shouldReceive('getAuthIdentifier')->andReturn(1);
        $user->shouldReceive('hasRole')->andReturn(false);
        $user->shouldReceive('hasAnyRole')->andReturn(false);

        $response = $this->actingAs($user)
            ->get(route('finished_goods.index'));

        $response->assertRedirect('http://localhost:8081/finished-goods');
    }
}

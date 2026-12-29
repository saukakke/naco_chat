<?php
namespace Tests\Feature;
use App\Models\Member;
use App\Services\SmsSender;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class ActivationEndpointTest extends TestCase
{
    use RefreshDatabase;
    public function test_activation_request_uses_a_non_enumerating_response(): void
    {
        $response=$this->postJson('/api/v1/activation/request-otp',['service_number'=>'NACO/KD/000123','phone'=>'08000000000']);
        $response->assertAccepted()->assertJson(['message'=>'If the supplied details match an eligible record, an activation code will be sent.']);
    }
    public function test_activation_request_does_not_reveal_unknown_membership(): void
    {
        $this->mock(SmsSender::class)->shouldNotReceive('send');
        $response=$this->postJson('/api/v1/activation/request-otp',['service_number'=>'NACO/KD/999999','phone'=>'08000000000']);
        $response->assertAccepted()->assertJson(['message'=>'If the supplied details match an eligible record, an activation code will be sent.']);
    }
}

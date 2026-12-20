<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\LicenseService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class LicenseActivationTest extends TestCase
{
    use RefreshDatabase;

    private string $secretKeyB64;
    private string $publicKeyB64;
    private ?string $originalLicenseBackup = null;
    private string $licenseFilePath;

    protected function setUp(): void
    {
        parent::setUp();

        $kp = sodium_crypto_sign_keypair();
        $this->secretKeyB64 = base64_encode(sodium_crypto_sign_secretkey($kp));
        $this->publicKeyB64 = base64_encode(sodium_crypto_sign_publickey($kp));

        $service = app(LicenseService::class);
        $this->licenseFilePath = $service->getLicenseFilePath();
        if (File::exists($this->licenseFilePath)) {
            $this->originalLicenseBackup = File::get($this->licenseFilePath);
            File::delete($this->licenseFilePath);
        }

        LicenseService::resetRuntimeCache();
        config([
            'paradou.license_public_key' => $this->publicKeyB64,
            'paradou.license_enforced' => true,
        ]);
    }

    protected function tearDown(): void
    {
        if ($this->originalLicenseBackup !== null) {
            File::ensureDirectoryExists(dirname($this->licenseFilePath));
            File::put($this->licenseFilePath, $this->originalLicenseBackup);
        } elseif (File::exists($this->licenseFilePath)) {
            File::delete($this->licenseFilePath);
        }

        LicenseService::resetRuntimeCache();
        parent::tearDown();
    }

    public function test_unlicensed_installation_redirects_web_routes_and_blocks_api_with_machine_id(): void
    {
        $machineId = app(LicenseService::class)->getMachineId();
        $this->assertMatchesRegularExpression('/^PRDO-[A-F0-9]{4}-[A-F0-9]{4}-[A-F0-9]{4}$/', $machineId);

        $this->get('/login')->assertRedirect(route('license.activate'));
        $this->get('/')->assertRedirect(route('license.activate'));

        $this->getJson('/api/pos/bootstrap')
            ->assertStatus(403)
            ->assertJson([
                'error' => 'license_required',
                'reason' => 'missing',
                'machine_id' => $machineId,
            ]);

        $this->get(route('license.activate'))
            ->assertOk()
            ->assertSee($machineId);
    }

    public function test_forged_wrong_machine_or_expired_license_is_rejected(): void
    {
        $service = app(LicenseService::class);
        $currentMachine = $service->getMachineId();

        // 1. Forged token
        $this->post(route('license.store'), ['license_key' => 'PARADOU1.ZmFrZQ.ZmFrZQ'])
            ->assertSessionHasErrors('license_key');

        // 2. Valid signature but bound to a DIFFERENT PC
        $otherMachine = $currentMachine === 'PRDO-AAAA-BBBB-CCCC' ? 'PRDO-1111-2222-3333' : 'PRDO-AAAA-BBBB-CCCC';
        $wrongPcToken = $service->createLicenseToken($this->secretKeyB64, $otherMachine, 'Autre Client');
        $this->post(route('license.store'), ['license_key' => $wrongPcToken])
            ->assertSessionHasErrors('license_key');

        // If someone manually copies license.key from PC1 to PC2, access must still be blocked
        File::ensureDirectoryExists(dirname($this->licenseFilePath));
        File::put($this->licenseFilePath, $wrongPcToken);
        $this->get('/login')->assertRedirect(route('license.activate'));
        $this->get(route('license.activate'))
            ->assertOk()
            ->assertSee($otherMachine);
        File::delete($this->licenseFilePath);

        // 3. Valid signature for this PC, but already expired
        $expiredToken = $service->createLicenseToken(
            $this->secretKeyB64,
            $currentMachine,
            'Client Expire',
            now()->subDay()->toDateString()
        );
        $this->post(route('license.store'), ['license_key' => $expiredToken])
            ->assertSessionHasErrors('license_key');
    }

    public function test_valid_offline_license_activates_machine_and_unlocks_application(): void
    {
        $service = app(LicenseService::class);
        $machineId = $service->getMachineId();
        $user = User::factory()->create(['role' => 'admin']);

        $validToken = $service->createLicenseToken(
            $this->secretKeyB64,
            $machineId,
            'Pressing Paradou PC-1'
        );

        $this->post(route('license.store'), ['license_key' => $validToken])
            ->assertRedirect(route('login'))
            ->assertSessionHas('success');

        $this->assertTrue(File::exists($this->licenseFilePath));
        $this->assertTrue($service->isValid());

        $this->get('/login')->assertOk();
        $this->actingAs($user)->get('/')->assertOk();
        $this->getJson('/api/pos/bootstrap')->assertOk();
    }
}

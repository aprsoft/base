<?php

use App\Models\Central\User as CentralUser;
use App\Models\Tenant\User as TenantUser;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\URL;

test('los guards y brokers siguen el contexto de tenancy', function () {
    expect(Auth::getDefaultDriver())->toBe('tenant')
        ->and(Password::getDefaultDriver())->toBe('tenant_users');

    tenancy()->end();

    expect(Auth::getDefaultDriver())->toBe('central')
        ->and(Password::getDefaultDriver())->toBe('central_users');

    tenancy()->initialize($this->firstTenant);

    expect(Auth::getDefaultDriver())->toBe('tenant')
        ->and(Password::getDefaultDriver())->toBe('tenant_users');
});

test('una identidad autenticada en tenant no autentica el guard central', function () {
    $tenant = TenantUser::factory()->create();
    $first = $this->firstTenant;
    tenancy()->end();
    $central = CentralUser::factory()->create();
    expect($central->id)->toBe($tenant->id);

    tenancy()->initialize($first);
    $this->actingAs($tenant, 'tenant');

    $this->assertAuthenticatedAs($tenant, 'tenant');
    $this->assertGuest('central');
});

test('el login central emplea su propio modelo y guard', function () {
    tenancy()->end();
    URL::forceRootUrl('http://'.config('tenancy.central_domains')[0]);

    $central = CentralUser::factory()->create(['password' => Hash::make('Central-password-12')]);

    $this->post(route('central.authenticate'), [
        'email' => $central->email,
        'password' => 'Central-password-12',
    ])->assertRedirect(route('central.dashboard'));

    $this->assertAuthenticatedAs($central, 'central');
});

test('los tokens no se reutilizan entre tenants o entre central y tenant', function () {
    $first = $this->firstTenant;
    $email = 'shared@example.test';
    $a = TenantUser::factory()->create(['email' => $email]);
    $firstBroker = Password::broker('tenant_users');
    $tokenA = $firstBroker->createToken($a);

    tenancy()->end();
    $central = CentralUser::factory()->create(['email' => $email]);
    $centralBroker = Password::broker('central_users');
    expect($centralBroker->tokenExists($central, $tokenA))->toBeFalse();
    $tokenCentral = $centralBroker->createToken($central);
    expect($centralBroker->tokenExists($central, $tokenCentral))->toBeTrue();

    $second = $this->createTestTenant('second');
    tenancy()->initialize($second);
    $b = TenantUser::factory()->create(['email' => $email]);
    $secondBroker = Password::broker('tenant_users');
    expect($secondBroker)->not->toBe($firstBroker);
    expect($secondBroker->tokenExists($b, $tokenA))->toBeFalse()
        ->and($secondBroker->tokenExists($b, $tokenCentral))->toBeFalse();

    tenancy()->end();
    tenancy()->initialize($first);
    $a = TenantUser::findOrFail($a->id);
    expect(Password::broker('tenant_users')->tokenExists($a, $tokenA))->toBeTrue()
        ->and(Password::broker('tenant_users')->tokenExists($a, $tokenCentral))->toBeFalse();
});

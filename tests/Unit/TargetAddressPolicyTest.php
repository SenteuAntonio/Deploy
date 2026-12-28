<?php

namespace Tests\Unit;

use App\Services\Deployment\Ssh\TargetAddressPolicy;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class TargetAddressPolicyTest extends TestCase
{
    public function test_authorized_private_ipv4_is_allowed(): void
    {
        $policy = new TargetAddressPolicy(['89.117.52.63']);

        $this->assertSame(['10.20.30.40'], $policy->resolve('10.20.30.40'));
    }

    public function test_authorized_private_ipv6_ula_is_allowed(): void
    {
        $policy = new TargetAddressPolicy(['89.117.52.63']);

        $this->assertSame(['fd12:3456::10'], $policy->resolve('fd12:3456::10'));
    }

    public function test_public_ipv4_is_allowed(): void
    {
        $policy = new TargetAddressPolicy(['89.117.52.63']);

        $this->assertSame(['8.8.8.8'], $policy->resolve('8.8.8.8'));
    }

    public function test_global_ipv6_is_allowed(): void
    {
        $policy = new TargetAddressPolicy(['89.117.52.63']);

        $this->assertSame(['2606:4700:4700::1111'], $policy->resolve('2606:4700:4700::1111'));
    }

    public function test_manager_address_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new TargetAddressPolicy(['89.117.52.63']))->resolve('89.117.52.63');
    }

    #[DataProvider('prohibitedAddresses')]
    public function test_prohibited_addresses_are_rejected(string $address): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new TargetAddressPolicy())->resolve($address);
    }

    public static function prohibitedAddresses(): array
    {
        return [
            'loopback IPv4' => ['127.0.0.1'],
            'link-local IPv4' => ['169.254.10.20'],
            'unspecified IPv4' => ['0.0.0.0'],
            'multicast IPv4' => ['224.0.0.1'],
            'documentation IPv4' => ['192.0.2.10'],
            'benchmark IPv4' => ['198.18.0.1'],
            'loopback IPv6' => ['::1'],
            'link-local IPv6' => ['fe80::1'],
            'multicast IPv6' => ['ff02::1'],
            'documentation IPv6' => ['2001:db8::1'],
            'IPv4 mapped loopback' => ['::ffff:127.0.0.1'],
            'IPv6 site-local' => ['fec0::1'],
            'IPv6 discard-only' => ['100::1'],
        ];
    }

    public function test_mixed_dns_answers_are_all_rejected(): void
    {
        $resolver = fn (string $host): array => [
            ['host' => $host, 'type' => 'A', 'ip' => '8.8.8.8'],
            ['host' => $host, 'type' => 'A', 'ip' => '127.0.0.1'],
        ];

        $this->expectException(InvalidArgumentException::class);

        (new TargetAddressPolicy([], $resolver))->resolve('example.test');
    }

    public function test_safe_dns_answers_are_returned(): void
    {
        $resolver = fn (string $host): array => [
            ['host' => $host, 'type' => 'A', 'ip' => '10.20.30.40'],
            ['host' => $host, 'type' => 'AAAA', 'ipv6' => 'fd12:3456::10'],
        ];

        $policy = new TargetAddressPolicy([], $resolver);

        $this->assertSame(
            ['10.20.30.40', 'fd12:3456::10'],
            $policy->resolve('example.test')
        );
    }

    public function test_valid_multilabel_hostname_is_resolved(): void
    {
        $resolver = fn (string $host): array => [
            ['host' => $host, 'type' => 'A', 'ip' => '10.20.30.40'],
        ];

        $this->assertSame(
            ['10.20.30.40'],
            (new TargetAddressPolicy([], $resolver))->resolve('example.com')
        );
    }

    public function test_hostname_with_invalid_label_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new TargetAddressPolicy())->resolve('-invalid.example.com');
    }

    public function test_invalid_hostname_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new TargetAddressPolicy())->resolve('example.com/path');
    }

    public function test_empty_hostname_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new TargetAddressPolicy())->resolve('');
    }
}

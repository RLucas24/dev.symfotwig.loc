<?php


// tests/Service/MyServiceTest.php
namespace App\Tests\Service;

use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use App\Service\MyService;

class MyServiceTest extends KernelTestCase
{
    public function testServiceFromContainer()
    {
        self::bootKernel();
        $service = static::getContainer()->get(MyService::class);

        $this->assertInstanceOf(MyService::class, $service);
    }
}
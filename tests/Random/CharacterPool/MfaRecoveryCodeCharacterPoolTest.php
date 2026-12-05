<?php

declare(strict_types=1);

namespace Cryptography\Tests\Random\CharacterPool;

use Cryptography\Tests\CustomTestCase;
use Cryptography\Random\Type\CharacterPool\AbstractCharacterPool;
use Cryptography\Random\Type\CharacterPool\MfaRecoveryCodeCharacterPool;

class MfaRecoveryCodeCharacterPoolTest extends CustomTestCase
{
    private MfaRecoveryCodeCharacterPool $sut;

    public function setUp(): void
    {
        parent::setUp();
        $this->sut = new MfaRecoveryCodeCharacterPool();
    }

    public function testHasExpectedCharacters(): void
    {
        $actual = $this->sut->getCharacterPoolAsSingleString();
        self::assertEquals('23456789BCDFGHJKLMNPQRSTVWXYZ', $actual);
    }

    public function testExtendsExpectedClass(): void
    {
        /** @noinspection PhpConditionAlreadyCheckedInspection */
        self::assertInstanceOf(AbstractCharacterPool::class, $this->sut);
    }
}

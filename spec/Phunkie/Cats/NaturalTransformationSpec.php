<?php

namespace spec\Phunkie\Cats;

use Md\Unit\TestCase;
use Phunkie\Cats\Show;
use Phunkie\Cats\NaturalTransformation;
use PHPUnit\Framework\Attributes\Test;
use function Phunkie\Functions\show\usesTrait;
use const Phunkie\Functions\option\optionToList;

class NaturalTransformationSpec extends TestCase
{
    #[Test]
    public function it_applies_a_natural_transformation()
    {
        $nt = new NaturalTransformation(optionToList);

        $this->assertIsLike($nt(Some(42)), ImmList(42));
    }

    #[Test]
    public function it_is_showable()
    {
        $nt = new NaturalTransformation(optionToList);

        $this->assertTrue(usesTrait($nt, Show::class));
        $this->assertEquals("~>[Option, ImmList]", $nt->showType());
    }

    #[Test]
    public function it_is_identified_by_its_object_id()
    {
        $nt = new NaturalTransformation(optionToList);

        $this->assertMatchesRegularExpression('/^NaturalTransformation@[0-9a-f]{8}$/', $nt->toString());
    }
}

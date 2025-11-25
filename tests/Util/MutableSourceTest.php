<?php

namespace SilverStripe\Upgrader\Tests\Util;

use PhpParser\Node\Expr\New_;
use PhpParser\Node\Name;
use PHPUnit\Framework\TestCase;
use SilverStripe\Upgrader\Util\MutableSource;

class MutableSourceTest extends TestCase
{
    public function testMutableString()
    {
        $fixture = file_get_contents(__DIR__ . '/fixtures/mutable-source.testfixture');

        list($input, $output) = preg_split("/------+\n/", $fixture, 2);

        $ms = new MutableSource($input);
        $ast = $ms->getAST();

        // Validate that the fixutre hasn't been corrupted
        $node6 = $ast[6];
        if ($node6 instanceof \PhpParser\Node\Stmt\Expression) {
            $node6 = $node6->expr;
        }
        $this->assertInstanceOf('PhpParser\Node\Expr\New_', $node6);

        $node4 = $ast[4];
        if ($node4 instanceof \PhpParser\Node\Stmt\Expression) {
            $node4 = $node4->expr;
        }
        $this->assertInstanceOf('PhpParser\Node\Expr\New_', $node4);

        // Replace with node
        $replacement = new New_(new Name('ReplacedClass'));

        // replaceNode only looks at the attributes of the source node, so this syntax will work
        $node6 = $ast[6];
        if ($node6 instanceof \PhpParser\Node\Stmt\Expression) {
            $node6 = $node6->expr;
        }
        $ms->replaceNode($node6, $replacement);

        $node4 = $ast[4];
        if ($node4 instanceof \PhpParser\Node\Stmt\Expression) {
            $node4 = $node4->expr;
        }
        $ms->replaceNode($node4, "// replaced with a comment - node that the ; is still preseved: ");

        $ms->insertBefore($ast[6], "// inserted before\n");

        $this->assertEquals($output, $ms->getModifiedString());
    }
}

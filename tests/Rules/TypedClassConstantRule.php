<?php

namespace Tests\Rules;

use PhpParser\Node;
use PhpParser\Node\Stmt\ClassConst;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * @implements Rule<ClassConst>
 */
final class TypedClassConstantRule implements Rule
{
    public function getNodeType(): string
    {
        return ClassConst::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        if ($node->type !== null) {
            return [];
        }

        $errors = [];
        foreach ($node->consts as $constant) {
            $errors[] = RuleErrorBuilder::message('Class constant '.$constant->name->toString().' must declare a native type.')
                ->identifier('tmdb.constantType')
                ->line($constant->getStartLine())
                ->build();
        }

        return $errors;
    }
}

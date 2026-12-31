<?php

namespace Tests\Rules;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Contracts\Support\Jsonable;
use Illuminate\Support\Collection;
use JsonSerializable;
use PhpParser\Node;
use PhpParser\Node\Stmt\Class_;
use PhpParser\Node\Stmt\ClassLike;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;
use Saloon\Http\BaseResource;
use Saloon\Http\Request;
use Saloon\PaginationPlugin\Paginator;
use Saloon\Traits\Request\CreatesDtoFromResponse;
use Stringable;

/**
 * @implements Rule<ClassLike>
 */
final class ArchitectureRule implements Rule
{
    public function getNodeType(): string
    {
        return ClassLike::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        $class = $scope->getClassReflection();
        if ($class === null) {
            return [];
        }

        $name = $class->getName();
        $prefix = 'Astrotomic\\Tmdb\\';
        if (! str_starts_with($name, $prefix)) {
            return [];
        }

        $area = explode('\\', substr($name, strlen($prefix)))[0];
        $parents = [
            'Collections' => Collection::class,
            'Paginators' => Paginator::class,
            'Requests' => Request::class,
            'Resources' => BaseResource::class,
        ];
        $errors = [];
        $check = static function (bool $valid, string $requirement) use (&$errors, $name): void {
            if (! $valid) {
                $errors[] = RuleErrorBuilder::message($name.' must '.$requirement)->identifier('tmdb.architecture')->build();
            }
        };

        if ($area === 'Enums') {
            $check($class->isEnum(), 'be an enum');

            return $errors;
        }

        if (! in_array($area, ['Collections', 'Data', 'Images', 'Paginators', 'Requests', 'Resources'], true)) {
            return [];
        }

        $check($node instanceof Class_, 'be a class');
        if (isset($parents[$area])) {
            $check($class->isSubclassOf($parents[$area]), 'extend '.$parents[$area]);
        }
        if (in_array($area, ['Collections', 'Data'], true)) {
            $check($class->hasMethod('fromArray'), 'have a fromArray method');
        }
        if ($area === 'Data') {
            $check($node instanceof Class_ && $node->isReadonly(), 'be readonly');
            $check($class->getParentClass() === null, 'not extend another class');
        }
        if ($area === 'Images') {
            foreach ([Arrayable::class, Jsonable::class, JsonSerializable::class, Stringable::class, Htmlable::class] as $interface) {
                $check($class->implementsInterface($interface), 'implement '.$interface);
            }
        }
        if ($area === 'Requests') {
            $check(isset($class->getTraits()[CreatesDtoFromResponse::class]), 'use CreatesDtoFromResponse');
        }

        return $errors;
    }
}

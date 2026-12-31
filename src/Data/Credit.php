<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Enums\CreditType;
use Astrotomic\Tmdb\Enums\Department;
use Astrotomic\Tmdb\Enums\Job;
use Astrotomic\Tmdb\Enums\MediaType;
use Astrotomic\Tmdb\Support\Type;

readonly class Credit
{
    final public function __construct(
        public CreditType $creditType,
        public Department $department,
        public Job $job,
        public array $media, // ToDo
        public MediaType $mediaType,
        public string $id,
        public Person $person,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            creditType: CreditType::from(Type::enumValue($data['credit_type'])),
            department: Department::from(Type::enumValue($data['department'])),
            job: Job::from(Type::enumValue($data['job'])),
            media: Type::arrayValue($data['media']),
            mediaType: MediaType::from(Type::enumValue($data['media_type'])),
            id: Type::string($data['id']),
            person: Person::fromArray(Type::arrayValue($data['person'])),
        );
    }
}

<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Enums\CreditType;
use Astrotomic\Tmdb\Enums\Department;
use Astrotomic\Tmdb\Enums\Job;
use Astrotomic\Tmdb\Enums\MediaType;
use Astrotomic\Tmdb\Support\Payload;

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
            creditType: CreditType::from(Payload::enumValue($data['credit_type'])),
            department: Department::from(Payload::enumValue($data['department'])),
            job: Job::from(Payload::enumValue($data['job'])),
            media: Payload::arrayValue($data['media']),
            mediaType: MediaType::from(Payload::enumValue($data['media_type'])),
            id: Payload::string($data['id']),
            person: Person::fromArray(Payload::arrayValue($data['person'])),
        );
    }
}

<?php

declare(strict_types=1);

namespace Crab\OpenApi\Tests\Fixtures;

use Crab\Tide\Model;
use Crab\Tide\Table;

#[Table('books')]
final class TideBook extends Model
{
    public int $id;

    public string $title;

    public ?TideAuthor $author;

    public \DateTimeImmutable $published_at;

    protected function serializeDate(\DateTimeInterface $date): string
    {
        return $date->format('Y-m-d');
    }
}

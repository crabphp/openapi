<?php

declare(strict_types=1);

namespace Crab\OpenApi\Tests\Fixtures;

use Crab\Tide\Count;
use Crab\Tide\HasMany;
use Crab\Tide\Hidden;
use Crab\Tide\Model;
use Crab\Tide\Table;

#[Table('authors')]
final class TideAuthor extends Model
{
    public int $id;

    public string $name;

    #[Hidden]
    public string $password;

    public ?\DateTimeImmutable $created_at = null;

    public static int $made = 0;

    public string $shout {
        get => strtoupper($this->name);
    }

    #[HasMany(TideBook::class, 'author_id')]
    public array $books;

    #[Count('books')]
    public int $books_count;
}

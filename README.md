# eugeneerg/preparer-assert

Rows of [eugeneerg/preparer](https://github.com/EugeneErg/Preparer), run by [eugeneerg/preparer-pdo](https://github.com/EugeneErg/preparer-pdo), as objects, built and checked by [eugene-erg/assert](https://github.com/EugeneErg/Assert).

```bash
composer require eugeneerg/preparer-assert
```

PHP 8.3+ (Assert's requirement; Preparer itself runs on 8.2).

```php
use EugeneErg\Assert\Attributes as A;
use EugeneErg\PreparerPdo\Connection;
use EugeneErg\PreparerAssert\AssertRowMapper;

final readonly class Account
{
    public function __construct(
        public int $id,
        #[A\Length(min: 1)] public string $name,
        public bool $active,
        public string $balance,                         // numeric comes as a string: no float rounding
        #[A\From('joined_at')] public DateTimeImmutable $joined,
    ) {
    }
}

$db = new Connection($pdo, mapper: new AssertRowMapper());
$accounts = $db->fetchAll($query, class: Account::class);  // list<Account>, or ValidationException
```

- The keys are the column aliases of the query; `#[From]` and `#[Keys]` of Assert rename them.
- Values already have their PHP types (Preparer types rows by the columns of the query), so a row that does not fit the class means the query and the class disagree: Assert reports it as violations, not a `TypeError`.
- Your own exception: `new AssertRowMapper(fn (array $violations) => new AccountRejected($violations))`, as `Assert::hydrate()` takes it.

## Development

```bash
composer install
vendor/bin/phpunit
# with real databases:
PREPARER_PG_DSN="pgsql:host=localhost;dbname=test;user=test;password=test" \
PREPARER_MYSQL_DSN="mysql:host=localhost;dbname=test;user=test;password=test" \
vendor/bin/phpunit
```

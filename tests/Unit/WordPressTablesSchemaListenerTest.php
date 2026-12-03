<?php

declare(strict_types=1);

namespace SymPress\DoctrineBundle\Tests\Unit;

use Doctrine\DBAL\DriverManager;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\Event\GenerateSchemaEventArgs;
use PHPUnit\Framework\TestCase;
use SymPress\DoctrineBundle\Dbal\WordPressTablesSchemaFilter;
use SymPress\DoctrineBundle\Orm\WordPressTablesSchemaListener;
use SymPress\Kernel\EnvConfig;

final class WordPressTablesSchemaListenerTest extends TestCase
{
    public function testRemovesMappedWordPressTablesButKeepsApplicationTables(): void
    {
        $connection = DriverManager::getConnection(['driver' => 'pdo_sqlite', 'memory' => true]);
        $connection->executeStatement('CREATE TABLE wp_users (id INTEGER NOT NULL)');
        $connection->executeStatement('CREATE TABLE wp_2_posts (id INTEGER NOT NULL)');
        $connection->executeStatement('CREATE TABLE enterprise_invoice (id INTEGER NOT NULL)');
        $schema = $connection->createSchemaManager()->introspectSchema();

        $listener = new WordPressTablesSchemaListener(new WordPressTablesSchemaFilter(new EnvConfig()));
        $listener->postGenerateSchema(new GenerateSchemaEventArgs($this->createStub(EntityManagerInterface::class), $schema));

        self::assertFalse($schema->hasTable('wp_users'));
        self::assertFalse($schema->hasTable('wp_2_posts'));
        self::assertTrue($schema->hasTable('enterprise_invoice'));
    }
}

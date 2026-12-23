<?php

declare(strict_types=1);

namespace Tests\Integration;

use Classes\AttemptLimit;
use Classes\Database;
use PHPUnit\Framework\TestCase;

/**
 * Runs the real queries against the database that ops/gate.sh starts for the tests
 */
class DatabaseQueriesTest extends TestCase
{
    private Database $db;
    private \PDO $pdo;

    public function setUp(): void
    {
        // These tests write and delete rows, so any other database is refused
        if (($_ENV['DB_HOST'] ?? '') !== 'mysql_test') {
            $this->markTestSkipped('Needs the test database, run ops/gate.sh');
        }

        $this->db = new Database();
        $this->pdo = new \PDO(
            'mysql:host=mysql_test;charset=utf8mb4;dbname=' . $_ENV['DB_DATABASE'],
            $_ENV['DB_USER'],
            $_ENV['DB_PASSWORD'],
        );
        $this->pdo->exec("DELETE FROM users WHERE email LIKE '%@example.test'");
        $this->pdo->exec('DELETE FROM login_attempts');
    }

    /**
     * @return array<mixed>
     */
    private function member(string $firstName, string $email): array
    {
        $this->assertSame(1, $this->db->insertUserDatabase($firstName, 'Test', $email, 'hash'));

        return $this->db->selectUserFromDatabase($email);
    }

    private function votes(int $id): int
    {
        return (int) $this->db->selectUserById($id)['likes'];
    }

    public function testNameInAnyAlphabetIsStored(): void
    {
        $member = $this->member('Борис', 'boris@example.test');

        $this->assertSame('Борис', $this->db->selectUserById($member['id'])['firstName']);
    }

    public function testAnEmailRegistersOnlyOnce(): void
    {
        $this->member('Anna', 'anna@example.test');

        $this->assertTrue($this->db->emailExist('anna@example.test'));
        $this->expectException(\PDOException::class);
        $this->db->insertUserDatabase('Other', 'Test', 'ANNA@example.test', 'hash');
    }

    public function testMembersWithTheSameNameDontShareVotes(): void
    {
        $first = $this->member('Jenna', 'first@example.test');
        $second = $this->member('Jenna', 'second@example.test');

        $this->db->likeUser($second['id'], $first['id']);

        $this->assertSame(0, $this->votes($first['id']));
        $this->assertSame(1, $this->votes($second['id']));
    }

    public function testASecondVoteMovesTheFirst(): void
    {
        $voter = $this->member('Voter', 'voter@example.test');
        $one = $this->member('One', 'one@example.test');
        $two = $this->member('Two', 'two@example.test');

        $this->db->likeUser($one['id'], $voter['id']);
        $this->db->likeUser($two['id'], $voter['id']);

        $this->assertSame(0, $this->votes($one['id']));
        $this->assertSame(1, $this->votes($two['id']));
        $this->assertSame($two['id'], $this->db->checkUserReaction($voter['id'])['id']);

        $this->assertSame(1, $this->db->unLikeUser($two['id'], $voter['id']));
        $this->assertSame([], $this->db->checkUserReaction($voter['id']));
    }

    public function testDeletingAMemberRemovesTheirVotes(): void
    {
        $voter = $this->member('Voter', 'voter@example.test');
        $liked = $this->member('Liked', 'liked@example.test');
        $this->db->likeUser($liked['id'], $voter['id']);
        $this->db->likeUser($voter['id'], $liked['id']);

        $this->assertSame(1, $this->db->deleteUserDatabase('liked@example.test'));

        $this->assertSame([], $this->db->checkUserReaction($voter['id']));
        $this->assertSame(0, $this->votes($voter['id']));
    }

    public function testSearchFindsNamesAndEmails(): void
    {
        $member = $this->member('Борис', 'boris_1@example.test');
        $this->member('Boris', 'borisx1@example.test');

        $found = fn (string $text): array => array_column($this->db->searchUsers($text), 'email');

        $this->assertSame(['boris_1@example.test'], $found('борис test'));
        // The underscore is a character here, not a wildcard
        $this->assertSame(['boris_1@example.test'], $found('boris_1@'));
        $this->assertSame([], $found('no such member'));
        $this->assertGreaterThan(2, count($found('')));
        $this->assertSame(0, $this->db->searchUsers('boris_1@')[0]['is_admin']);

        $this->db->setAdmin($member['id'], true);
        $this->assertSame(1, $this->db->selectUserById($member['id'])['is_admin']);
    }

    public function testMembersAreSortedAndPaged(): void
    {
        for ($i = 1; $i <= Database::PAGE_SIZE + 2; $i++) {
            $this->member(sprintf('Paged%02d', $i), sprintf('paged%02d@example.test', $i));
        }
        $last = $this->db->selectUserFromDatabase('paged12@example.test');
        $this->db->likeUser($last['id'], $last['id']);

        $names = fn (string $sort, int $page): array =>
            array_column($this->db->searchUsers('paged', $sort, $page), 'firstName');

        $this->assertSame(12, $this->db->countUsers('paged'));
        $this->assertSame(0, $this->db->countUsers('no such member'));
        $this->assertCount(Database::PAGE_SIZE, $names('name', 1));
        $this->assertSame(['Paged11', 'Paged12'], $names('name', 2));
        $this->assertSame(['Paged02', 'Paged01'], $names('name-desc', 2));
        $this->assertSame('Paged12', $names('votes-desc', 1)[0]);
        $this->assertSame([], $names('name', 3));
        // An order that isn't on the list falls back to the name instead of reaching the SQL
        $this->assertSame('Paged01', $names('id; SELECT 1', 1)[0]);
        foreach (array_keys(Database::SORTS) as $sort) {
            $this->assertCount(Database::PAGE_SIZE, $names($sort, 1));
        }
    }

    public function testAMemberIsPublicOnlyAfterConfirmingTheEmail(): void
    {
        $member = $this->member('Anna', 'anna@example.test');
        $public = fn (): bool => in_array($member['id'], array_column($this->db->selectUsersAll(), 'id'), true);

        $this->db->setUserConfirmString('old', 'anna@example.test');
        $this->db->setUserConfirmString('token', 'anna@example.test');

        $this->assertFalse($public());
        $this->assertSame([], $this->db->selectUserConfirmString(''));
        $this->assertSame([], $this->db->selectUserConfirmString('old'));
        $this->assertSame($member['id'], $this->db->selectUserConfirmString('token')['id']);

        $this->db->confirmUserEmail($member['id']);

        $this->assertTrue($public());
        $this->assertSame([], $this->db->selectUserConfirmString('token'));
        // A confirmed member gets no new link
        $this->assertSame(0, $this->db->setUserConfirmString('again', 'anna@example.test'));
    }

    public function testConfirmationLinkExpires(): void
    {
        $this->member('Anna', 'anna@example.test');
        $this->db->setUserConfirmString('token', 'anna@example.test');
        $this->pdo->exec("UPDATE users SET confirm_expires_at = now() - INTERVAL 1 SECOND
            WHERE email = 'anna@example.test'");

        $this->assertSame([], $this->db->selectUserConfirmString('token'));
    }

    public function testResettingThePasswordConfirmsTheEmail(): void
    {
        $member = $this->member('Anna', 'anna@example.test');
        $this->db->updateUserPassword('new-hash', $member['id']);

        $this->assertNotNull($this->db->selectUserById($member['id'])['email_confirmed_at']);
    }

    public function testResetLinkWorksOnceAndLogsOut(): void
    {
        $member = $this->member('Anna', 'anna@example.test');
        $this->db->setUserLogged('anna@example.test', 'session');
        $this->db->setUserResetString('token', 'anna@example.test');

        $this->assertSame($member['id'], $this->db->selectUserResetstring('token')['id']);
        $this->db->updateUserPassword('new-hash', $member['id']);

        $this->assertSame([], $this->db->selectUserResetstring('token'));
        $this->assertNull($this->db->selectUserFromDatabase('anna@example.test')['logged']);
    }

    public function testResetLinkExpires(): void
    {
        $this->member('Anna', 'anna@example.test');
        $this->db->setUserResetString('token', 'anna@example.test');
        $this->pdo->exec("UPDATE users SET reset_expires_at = now() - INTERVAL 1 SECOND
            WHERE email = 'anna@example.test'");

        $this->assertSame([], $this->db->selectUserResetstring('token'));
    }

    public function testFiveAttemptsAreAllowed(): void
    {
        $limit = new AttemptLimit($this->db, 'login', 'anna@example.test');

        for ($i = 0; $i < 5; $i++) {
            $this->assertFalse($limit->isReached());
            $limit->record();
        }

        $this->assertTrue($limit->isReached());
        $this->assertFalse((new AttemptLimit($this->db, 'login', 'other@example.test'))->isReached());

        $this->pdo->exec('UPDATE login_attempts SET created_at = now() - INTERVAL 16 MINUTE');
        $this->assertFalse($limit->isReached());
    }
}

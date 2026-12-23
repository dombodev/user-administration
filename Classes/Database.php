<?php

namespace Classes;

class Database
{
    public const PAGE_SIZE = 10;

    /** The orders searchUsers() accepts. They go into the SQL as they are, so only these are allowed */
    public const SORTS = [
        'name'       => 'firstName, lastName',
        'name-desc'  => 'firstName DESC, lastName DESC',
        'email'      => 'email',
        'email-desc' => 'email DESC',
        'votes'      => 'likes, firstName, lastName',
        'votes-desc' => 'likes DESC, firstName, lastName',
        'role'       => 'is_admin, firstName, lastName',
        'role-desc'  => 'is_admin DESC, firstName, lastName',
    ];

    private string $driver;
    private string $host;
    private string $database_name;
    private string $port;
    private string $user;
    private string $password;
    private string $dsn;

    /** @var array<mixed> */
    private array $pdo_options;
    private string $users_table = 'users';
    private string $counter_table = 'user_counter';
    private string $attempts_table = 'login_attempts';
    private \PDO $connection;

    public function __construct()
    {
        $this->driver = $_ENV['DB_CONNECTION_DRIVER']; // mysql
        $this->host = $_ENV['DB_HOST'];
        $this->database_name = $_ENV['DB_DATABASE'];
        $this->user = $_ENV['DB_USER'];
        $this->password = $_ENV['DB_PASSWORD'];
        $this->port = $_ENV['DB_PORT'];

        $this->dsn = $this->driver . ':dbname=' . $this->database_name .
            ';host=' . $this->host . ';port=' . $this->port . ';charset=utf8mb4';

        $this->pdo_options = [
            \PDO::ATTR_ERRMODE            => \PDO::ERRMODE_EXCEPTION,
            \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
            \PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        // Set the DB connection
        $this->setConnection();
    }

    /**
     * Set PDO connection
     */
    public function setConnection(): void
    {
        try {
            $this->connection = new \PDO($this->dsn, $this->user, $this->password, $this->pdo_options);
        } catch (\PDOException $e) {
            error_log('Database connection error: ' . $e->getMessage());
            http_response_code(503);
            die('Sorry, the database is unavailable right now.');
        }
    }

    /**
     * Select user from the database, using an email as parameter. Returns user as AssocArray
     * @param string $email
     * @return array<mixed> array
    */
    public function selectUserFromDatabase(string $email): array
    {
        $sql = "SELECT * FROM $this->users_table WHERE email=:email";
        $result_sql = $this->connection->prepare($sql);
        $result_sql->execute([':email' => $email]);

        if ($result_sql->rowCount() <= 0) {
            return [];
        }
        return $result_sql->fetch(\PDO::FETCH_ASSOC);
    }

    /**
     * Select user from the database, using the id as parameter. Returns user as AssocArray
     * @param int $id
     * @return array<mixed> array
    */
    public function selectUserById(int $id): array
    {
        $sql = "SELECT id, firstName, lastName, email, email_confirmed_at, image, is_admin, created_at,
                (
                    SELECT COUNT(*)
                    FROM $this->counter_table
                    WHERE $this->users_table.id = $this->counter_table.liked_user_id
                ) AS likes
                FROM $this->users_table WHERE id=:id";
        $result_sql = $this->connection->prepare($sql);
        $result_sql->execute([':id' => $id]);

        return $result_sql->fetch(\PDO::FETCH_ASSOC) ?: [];
    }

    /**
     * Select User data from tbl-users and count likes from tbl-counter_table per user.
     * Members who haven't confirmed their email are left out. Returns user data as AssocArray
     * @param bool $topUser
     * @return array<mixed> array
     *
    */
    public function selectUsersAll(?bool $topUser = false): array
    {
        // Joined result from the 2 db-tables
        if ($topUser === true) {
            $sql = "SELECT $this->users_table.id, $this->users_table.firstName, $this->users_table.lastName,
                $this->users_table.image, $this->counter_table.user_id,
				(
                    SELECT COUNT(*)
                    FROM $this->counter_table
                    WHERE $this->users_table.id = $this->counter_table.liked_user_id
                ) AS likes
				FROM $this->users_table
				LEFT JOIN $this->counter_table
				ON $this->users_table.id = $this->counter_table.user_id
				WHERE $this->users_table.email_confirmed_at IS NOT NULL
				ORDER BY likes DESC, $this->users_table.id
				LIMIT 1";

            $result_sql = $this->connection->query($sql, \PDO::FETCH_ASSOC);

            $users = [];
            foreach ($result_sql as $user) {
                $users[] = $user;
            }

            return $users;
        } else {
            $sql = "SELECT $this->users_table.id, $this->users_table.firstName, $this->users_table.lastName,
                $this->users_table.image, $this->counter_table.user_id,
				(
                    SELECT COUNT(*)
                    FROM $this->counter_table
                    WHERE $this->users_table.id = $this->counter_table.liked_user_id
                ) AS likes
				FROM $this->users_table
				LEFT JOIN $this->counter_table
				ON $this->users_table.id = $this->counter_table.user_id
				WHERE $this->users_table.email_confirmed_at IS NOT NULL
				ORDER BY $this->users_table.id";

            $result_sql = $this->connection->query($sql, \PDO::FETCH_ASSOC);

            $users = [];
            foreach ($result_sql as $user) {
                $users[] = $user;
            }
            return $users;
        }
    }

    /**
     * One page of the members whose name or email contains the text, with their votes.
     * Empty text finds everyone
     * @param string $search
     * @param string $sort one of the keys of SORTS
     * @param int $page the first page is 1
     * @return array<mixed> array
    */
    public function searchUsers(string $search, string $sort = 'name', int $page = 1): array
    {
        $like = $this->likePattern($search);
        $order = self::SORTS[$sort] ?? self::SORTS['name'];
        $offset = (max(1, $page) - 1) * self::PAGE_SIZE;

        $sql = "SELECT id, firstName, lastName, email, email_confirmed_at, image, is_admin,
                (
                    SELECT COUNT(*)
                    FROM $this->counter_table
                    WHERE $this->counter_table.liked_user_id = $this->users_table.id
                ) AS likes
                FROM $this->users_table
                WHERE CONCAT(firstName, ' ', lastName) LIKE :name OR email LIKE :email
                ORDER BY $order, id
                LIMIT " . self::PAGE_SIZE . " OFFSET $offset";

        $pdo_request = $this->connection->prepare($sql);
        $pdo_request->execute([':name' => $like, ':email' => $like]);

        return $pdo_request->fetchAll();
    }

    /**
     * How many members searchUsers() finds on all pages together
     * @param string $search
    */
    public function countUsers(string $search): int
    {
        $like = $this->likePattern($search);

        $pdo_request = $this->connection->prepare("SELECT COUNT(*) FROM $this->users_table
            WHERE CONCAT(firstName, ' ', lastName) LIKE :name OR email LIKE :email");
        $pdo_request->execute([':name' => $like, ':email' => $like]);

        return (int) $pdo_request->fetchColumn();
    }

    private function likePattern(string $search): string
    {
        // % and _ mean "anything" to LIKE; here they are just characters
        return '%' . addcslashes($search, '%_\\') . '%';
    }

    /**
     * Make a member an administrator, or an ordinary member again
     * @param int $id
     * @param bool $is_admin
    */
    public function setAdmin(int $id, bool $is_admin): int
    {
        $pdo_request = $this->connection->prepare("UPDATE $this->users_table SET is_admin=:is_admin WHERE id=:id");
        $pdo_request->execute([':is_admin' => (int) $is_admin, ':id' => $id]);

        return $pdo_request->rowCount();
    }

    /**
     * Check the user session in the DB
     * @param string $email
     * @param string $logged
     * @return array<mixed> array
    */
    public function checkUserLogged(string $email, string $logged): array
    {
        $sql = "SELECT id, firstName, email, logged FROM $this->users_table WHERE email=:email AND logged=:logged";
        $result_sql = $this->connection->prepare($sql);
        $result_sql->execute([':email' => $email, ':logged' => $logged]);

        return $result_sql->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Select the user a password reset link belongs to, while the link is still valid
     * @param string $reset_string
     * @return array<mixed> array
    */
    public function selectUserResetstring(string $reset_string): array
    {
        // An empty token must never match the users that have no reset pending
        if ($reset_string === '') {
            return [];
        }

        $pdo_query = "SELECT * FROM $this->users_table WHERE reset_string=:reset_string AND reset_expires_at > now()";
        $pdo_request = $this->connection->prepare($pdo_query);
        $pdo_request->execute([':reset_string' => hash('sha256', $reset_string)]);

        return $pdo_request->fetch(\PDO::FETCH_ASSOC) ?: [];
    }

    /**
     * Check if user exists in the database, using an email param. Return true/false
     * @param string $email
    */
    public function emailExist(string $email): bool
    {
        $exist = false;
        $pdo_query = "SELECT * FROM $this->users_table WHERE email=:email";
        $pdo_request = $this->connection->prepare($pdo_query);
        $pdo_request->execute([':email' => $email]);

        $q_res = $pdo_request->fetch(\PDO::FETCH_ASSOC);

        if ($q_res) {
            $exist = true;
        }

        return $exist;
    }

    /**
     * Insert user into the database
     * @param string $firstName
     * @param string $lastName
     * @param string $email
     * @param string $password
     * @return int affected rows
    */
    public function insertUserDatabase(string $firstName, string $lastName, string $email, string $password): int
    {
        $pdo_query = "INSERT INTO $this->users_table (firstName, lastName, email, password, created_at, updated_at)
        VALUES(:firstName, :lastName, :email, :password, now(), now())";

        $pdo_request = $this->connection->prepare($pdo_query);
        $pdo_request->execute([
            ':firstName' => $firstName,
            ':lastName' => $lastName,
            ':email' => $email,
            ':password' => $password
        ]);

        return $pdo_request->rowCount();
    }

    /**
     * Delete the user. The votes that user cast and received go with it (ON DELETE CASCADE)
     * @param string $email
    */
    public function deleteUserDatabase(string $email): int
    {
        $pdo_request = $this->connection->prepare("DELETE FROM $this->users_table WHERE email=:email_p");
        $pdo_request->execute([':email_p' => $email]);

        return $pdo_request->rowCount();
    }

    /**
     * Update user into the database. The names arrive already cleaned by Validator::trim();
     * cleaning them twice would escape them twice.
     * @param string $firstName
     * @param string $lastName
     * @param string $email
    */
    public function updateUserDatabase(string $firstName, string $lastName, string $updated_at, string $email): int
    {
        $pdo_query = "UPDATE $this->users_table
                    SET firstName=:firstName, lastName=:lastName, updated_at=:updated_at
                    WHERE email=:email";

        $pdo_request = $this->connection->prepare($pdo_query);
        $pdo_request->execute([
            ':firstName' => $firstName,
            ':lastName' => $lastName,
            ':updated_at' => $updated_at,
            ':email' => $email
        ]);

        $q_res = $pdo_request->rowCount();

        return $q_res;
    }

    /**
     * Update user password into the database. Uses up the reset link and logs the user out everywhere
     * The link arrived by email, so using it also confirms the address
     * @param string $pass
     * @param int $id
    */
    public function updateUserPassword(string $pass, int $id): int
    {
        $pdo_query = "UPDATE $this->users_table
            SET password=:pass, reset_string=NULL, reset_expires_at=NULL, logged=NULL,
                email_confirmed_at=COALESCE(email_confirmed_at, now()), confirm_string=NULL, confirm_expires_at=NULL
            WHERE id=:id";
        $pdo_request = $this->connection->prepare($pdo_query);
        $pdo_request->execute([':pass' => $pass, ':id' => $id]);

        $q_res = $pdo_request->rowCount();

        return $q_res;
    }

    /**
     * Update record into the database
     * @param string $email
     * @param string $logged_param
    */
    public function setUserLogged(string $email, string $logged_param): int
    {
        $pdo_query = "UPDATE $this->users_table SET logged=:logged_param WHERE email=:email_p";
        $pdo_request = $this->connection->prepare($pdo_query);
        $pdo_request->execute([':logged_param' => $logged_param, ':email_p' => $email]);

        $q_res = $pdo_request->rowCount();

        return $q_res;
    }

    /**
     * Start a password reset: valid for one hour, and only a hash of the token is stored,
     * so reading the database is not enough to use someone's link
     * @param string $reset_string
     * @param string $email
    */
    public function setUserResetString(string $reset_string, string $email): int
    {
        $pdo_query = "UPDATE $this->users_table SET reset_string=:reset_string, reset_expires_at=now() + INTERVAL 1 HOUR
            WHERE email=:email";
        $pdo_request = $this->connection->prepare($pdo_query);
        $pdo_request->execute([':reset_string' => hash('sha256', $reset_string), ':email' => $email]);

        $q_res = $pdo_request->rowCount();

        return $q_res;
    }

    /**
     * Start an email confirmation: valid for 24 hours and stored as a hash, like a password reset
     * @param string $confirm_string
     * @param string $email
    */
    public function setUserConfirmString(string $confirm_string, string $email): int
    {
        $pdo_request = $this->connection->prepare("UPDATE $this->users_table
            SET confirm_string=:confirm_string, confirm_expires_at=now() + INTERVAL 24 HOUR
            WHERE email=:email AND email_confirmed_at IS NULL");
        $pdo_request->execute([':confirm_string' => hash('sha256', $confirm_string), ':email' => $email]);

        return $pdo_request->rowCount();
    }

    /**
     * Select the user a confirmation link belongs to, while the link is still valid
     * @param string $confirm_string
     * @return array<mixed> array
    */
    public function selectUserConfirmString(string $confirm_string): array
    {
        $pdo_request = $this->connection->prepare("SELECT id, email FROM $this->users_table
            WHERE confirm_string=:confirm_string AND confirm_expires_at > now()");
        $pdo_request->execute([':confirm_string' => hash('sha256', $confirm_string)]);

        return $pdo_request->fetch() ?: [];
    }

    /**
     * The address belongs to the member. Uses up the confirmation link
     * @param int $id
    */
    public function confirmUserEmail(int $id): int
    {
        $pdo_request = $this->connection->prepare("UPDATE $this->users_table
            SET email_confirmed_at=now(), confirm_string=NULL, confirm_expires_at=NULL
            WHERE id=:id");
        $pdo_request->execute([':id' => $id]);

        return $pdo_request->rowCount();
    }

      /**
     * Save uploaded img to the database
     * @param string $img
     * @param string $email
    */
    public function saveImg(string $img, string $email): int
    {
        $pdo_query = "UPDATE $this->users_table SET image=:img WHERE email=:email";
        $pdo_request = $this->connection->prepare($pdo_query);
        $pdo_request->execute([':img' => $img, ':email' => $email]);

        $q_res = $pdo_request->rowCount();

        return $q_res;
    }

    /**
     * Give the visitor's one vote to a user, or move it there from someone else
     * @param int $liked_user_id
     * @param int $visitor_id
    */
    public function likeUser(int $liked_user_id, int $visitor_id): int
    {
        // user_id is unique, so a second vote updates the first one instead of adding a row
        $pdo_query = "INSERT INTO $this->counter_table (liked_user_id, user_id, created_at)
            VALUES(:liked_user_id, :visitor_id, now())
            ON DUPLICATE KEY UPDATE liked_user_id=:moved_to, created_at=now()";
        $pdo_request = $this->connection->prepare($pdo_query);
        $pdo_request->execute([
            ':liked_user_id' => $liked_user_id,
            ':visitor_id' => $visitor_id,
            ':moved_to' => $liked_user_id
        ]);

        return $pdo_request->rowCount();
    }

    /**
     * Take the visitor's vote back
     * @param int $liked_user_id
     * @param int $visitor_id
    */
    public function unLikeUser(int $liked_user_id, int $visitor_id): int
    {
        $pdo_query = "DELETE FROM $this->counter_table WHERE liked_user_id=:liked_user_id AND user_id=:visitor_id";
        $pdo_request = $this->connection->prepare($pdo_query);
        $pdo_request->execute([':liked_user_id' => $liked_user_id, ':visitor_id' => $visitor_id]);

        return $pdo_request->rowCount();
    }

    /**
     * The user the visitor voted for (id and names), or an empty array
     * @param int $logged_user_id
     * @return array<mixed> array
     */
    public function checkUserReaction(int $logged_user_id): array
    {
        $pdo_query = "SELECT $this->users_table.id, $this->users_table.firstName, $this->users_table.lastName
            FROM $this->counter_table
            JOIN $this->users_table ON $this->users_table.id = $this->counter_table.liked_user_id
            WHERE $this->counter_table.user_id=:logged_user_id";
        $pdo_request = $this->connection->prepare($pdo_query);
        $pdo_request->execute([':logged_user_id' => $logged_user_id ]);

        return $pdo_request->fetch(\PDO::FETCH_ASSOC) ?: [];
    }

    /**
     * Update user name
     * @param string $name
     * @param string $email
     * @return int
    */
    public function updateName(string $name, string $email): int
    {
        $pdo_query = "UPDATE $this->users_table SET firstName=:name WHERE email=:email";

        $pdo_request = $this->connection->prepare($pdo_query);
        $pdo_request->execute([':name' => $name, ':email' => $email]);

        return $pdo_request->rowCount();
    }

    /**
     * Attempts recorded under a key in the last 15 minutes, see Classes\AttemptLimit
     */
    public function countAttempts(string $attempt_key): int
    {
        $pdo_request = $this->connection->prepare(
            "SELECT COUNT(*) FROM $this->attempts_table
            WHERE attempt_key=:attempt_key AND created_at > now() - INTERVAL 15 MINUTE"
        );
        $pdo_request->execute([':attempt_key' => $attempt_key]);

        return (int) $pdo_request->fetchColumn();
    }

    public function addAttempt(string $attempt_key): void
    {
        $this->connection->exec("DELETE FROM $this->attempts_table WHERE created_at < now() - INTERVAL 1 DAY");

        $pdo_request = $this->connection->prepare(
            "INSERT INTO $this->attempts_table (attempt_key, created_at) VALUES(:attempt_key, now())"
        );
        $pdo_request->execute([':attempt_key' => $attempt_key]);
    }

    public function clearAttempts(string $attempt_key): void
    {
        $pdo_request = $this->connection->prepare(
            "DELETE FROM $this->attempts_table WHERE attempt_key=:attempt_key"
        );
        $pdo_request->execute([':attempt_key' => $attempt_key]);
    }
}

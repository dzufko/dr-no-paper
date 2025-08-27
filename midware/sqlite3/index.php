<?php

class Sqlite
{
    private $dbFile;
    private $conn;

    // Constructor (only requires database file path)
    public function __construct($databaseFile)
    {
        $this->dbFile = $databaseFile;
    }

    // Connect to the database
    public function connect()
    {
        try {
            $this->conn = new SQLite3($this->dbFile);
            $this->conn->exec('PRAGMA encoding = "UTF-8";');

            if (!$this->conn) {
                throw new Exception("Connection failed to SQLite database.");
            }

            return $this;
        } catch (Exception $e) {
            die("Database connection error: " . $e->getMessage());
        }
    }

    // Execute a query and return results as an array
    public function executeToArray($query, $parameters = [])
    {
        try {
            $stmt = $this->prepareAndBind($query, $parameters);
            $result = $stmt->execute();

            $return = [];
            while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
                $return[] = $row;
            }

            $stmt->close();
            return $return;
        } catch (Exception $e) {
            die("Query error: " . $e->getMessage());
        }
    }

    // Execute a query and return the last inserted ID
    public function insertToID($query, $parameters = [])
    {
        try {
            $stmt = $this->prepareAndBind($query, $parameters);
            $stmt->execute();

            $lastInsertedId = $this->conn->lastInsertRowID();

            $stmt->close();
            return $lastInsertedId;
        } catch (Exception $e) {
            return false;
        }
    }

    // Execute a query without returning data
    public function executeOnly($query, $parameters = [])
    {
        try {
            $stmt = $this->prepareAndBind($query, $parameters);
            $stmt->execute();
            $stmt->close();

            return true;
        } catch (Exception $e) {
            die("Execution error: " . $e->getMessage());
        }
    }

    // Prepare and bind a query
    private function prepareAndBind($query, $parameters)
    {
        try {
            if (!$this->conn) {
                $this->connect();
            }

            $stmt = $this->conn->prepare($query);

            if (!$stmt) {
                throw new Exception("Statement preparation failed.");
            }

            if ($parameters) {
                foreach ($parameters as $index => $param) {
                    $stmt->bindValue($index + 1, $param, $this->getParamType($param));
                }
            }

            return $stmt;
        } catch (Exception $e) {
            die("Preparation error: " . $e->getMessage());
        }
    }

    // Determine parameter types
    private function getParamType($param)
    {
        if (is_int($param)) {
            return SQLITE3_INTEGER;
        } elseif (is_float($param)) {
            return SQLITE3_FLOAT;
        } elseif (is_null($param)) {
            return SQLITE3_NULL;
        } else {
            return SQLITE3_TEXT;
        }
    }

    // Close the connection
    public function close()
    {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}

?>
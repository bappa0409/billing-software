<?php

namespace App\Services;

use App\Helpers\OracleHelper;
use Illuminate\Support\Facades\DB;
use PDO;

class OracleProcedureService
{
    // For INSERT, UPDATE, DELETE
    public function callProcedure(string $package, string $procedure, array $bindings = []): void
    {
        $paramKeys = array_keys($bindings);
        $paramPlaceholders = implode(', ', array_map(fn($key) => ":$key", $paramKeys));
        $sql = "BEGIN {$package}.{$procedure}($paramPlaceholders); END;";
        DB::statement($sql, $bindings);
    }

    /**
     * Execute a stored procedure that returns a REF CURSOR from Oracle.
     *
     * @param string $package   Oracle package name
     * @param string $procedure Oracle procedure name
     * @param array  $bindings  Input parameters as key => value
     *
     * @return array Result set as an array of associative arrays
     */
    public function fetchProcedure(string $package, string $procedure, array $bindings = []): array
    {
        // Get Oracle connection (make sure your OracleHelper::connect uses persistent connection if possible)
        $conn = OracleHelper::connect();

        // Create a new cursor resource for the REF CURSOR output
        $cursor = oci_new_cursor($conn);

        // Prepare the procedure call placeholders
        $placeholders = implode(', ', array_map(fn($k) => ":$k", array_keys($bindings)));

        if (!empty($placeholders)) {
            $placeholders = ":cursor, $placeholders"; // Cursor param must come first
        } else {
            $placeholders = ":cursor";
        }

        $sql = "BEGIN {$package}.{$procedure}($placeholders); END;";
        $stmt = oci_parse($conn, $sql);

        // Bind the REF CURSOR parameter first
        oci_bind_by_name($stmt, ":cursor", $cursor, -1, OCI_B_CURSOR);

        // Bind each input parameter by reference (important)
        foreach ($bindings as $key => &$value) {
            oci_bind_by_name($stmt, ":$key", $value);
        }

        // Execute the PL/SQL statement (no auto commit needed for SELECT)
        oci_execute($stmt, OCI_NO_AUTO_COMMIT);

        // Execute the cursor to get the result set
        oci_execute($cursor, OCI_DEFAULT);

        // Optimize fetching by prefetching rows in batches of 1000
        oci_set_prefetch($cursor, 1000);

        // Fetch all rows as associative arrays including NULL values
        $results = [];
        while ($row = oci_fetch_array($cursor, OCI_ASSOC + OCI_RETURN_NULLS)) {
            $results[] = $row;
        }

        // Clean up resources
        oci_free_statement($stmt);
        oci_free_cursor($cursor);

        return $results;
    }
    
    public function fetchProcedureWithCursor(string $package, string $procedure, array $bindings = []): array
    {
        $conn = OracleHelper::connect();

        $stmt = null;
        $cursorVars = [];
        $outputVars = [];
        $inVars = [];

        $bindSqlParts = [];

        // First pass: prepare variables for binding
        foreach ($bindings as $key => $value) {
            $placeholder = ":$key";

            if (is_array($value) && $value[0] === 'cursor' && $value[1] === 'out') {
                // Handle OUT ref cursors
                $cursorVars[$key] = oci_new_cursor($conn);
                $bindSqlParts[] = $placeholder;
            } elseif (!is_array($value) && is_string($value) && str_starts_with($key, 'p_')) {
                // Treat as IN value (or OUT string)
                $inVars[$key] = $value;
                $bindSqlParts[] = $placeholder;
            } else {
                // Assume OUT strings
                $outputVars[$key] = '';
                $bindSqlParts[] = $placeholder;
            }
        }

        $placeholders = implode(', ', $bindSqlParts);
        $sql = "BEGIN {$package}.{$procedure}($placeholders); END;";
        $stmt = oci_parse($conn, $sql);

        // Bind cursors
        foreach ($cursorVars as $key => $cursor) {
            oci_bind_by_name($stmt, ":$key", $cursor, -1, OCI_B_CURSOR);
        }

        // Bind input vars
        foreach ($inVars as $key => &$val) {
            oci_bind_by_name($stmt, ":$key", $val);
        }

        // Bind output string vars (length: adjust as needed)
        foreach ($outputVars as $key => &$val) {
            oci_bind_by_name($stmt, ":$key", $val, 100); // 100-char buffer
        }

        // Execute procedure
        oci_execute($stmt, OCI_NO_AUTO_COMMIT);

        // Execute cursors
        $results = [];
        foreach ($cursorVars as $key => $cursor) {
            oci_execute($cursor, OCI_DEFAULT);
            $rows = [];
            while ($row = oci_fetch_array($cursor, OCI_ASSOC + OCI_RETURN_NULLS)) {
                $rows[] = $row;
            }
            $results[$key] = $rows;
            oci_free_statement($cursor);
        }

        // Add output variables to results
        foreach ($outputVars as $key => $val) {
            $results[$key] = $val;
        }

        oci_free_statement($stmt);

        return $results;
    }
    
}

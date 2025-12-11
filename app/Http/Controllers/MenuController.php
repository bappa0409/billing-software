<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class MenuController extends Controller
{
    public static function getDynamicMenu()
    {
        $userName = Session::get('USER_NAME');

        $dbUser = config('database.connections.oracle.username');
        $dbPass = config('database.connections.oracle.password');
        $dbTns = config('database.connections.oracle.tns');

        $conn = oci_connect($dbUser, $dbPass, $dbTns, 'AL32UTF8');

        if (!$conn)
            return [];

        $sql = "
        BEGIN
            PKG_SELECT_USER.APP_DYNAMIC_MENU(:cur_data, :p_user_name);
        END;
        ";

        $stid = oci_parse($conn, $sql);
        $cursor = oci_new_cursor($conn);

        oci_bind_by_name($stid, ":p_user_name", $userName);
        oci_bind_by_name($stid, ":cur_data", $cursor, -1, OCI_B_CURSOR);

        if (!oci_execute($stid) || !oci_execute($cursor))
            return [];

        $rawMenus = [];
        while ($row = oci_fetch_array($cursor, OCI_ASSOC + OCI_RETURN_NULLS)) {
            $rawMenus[] = $row;
        }

        oci_free_statement($stid);
        oci_free_statement($cursor);
        oci_close($conn);

        $menus = [];

        foreach ($rawMenus as $row) {
            $mainId = $row['MAIN_ID'];
            $subId = $row['SUB_ID'];
            $subSubId = $row['SUB_SUB_ID'];

            if (!isset($menus[$mainId])) {
                $menus[$mainId] = [
                    'MOD_ID' => $mainId,
                    'MOD_NAME' => $row['MAIN_NAME'],
                    'MOD_APP' => $row['MAIN_APP'],
                    'MOD_CODE' => $row['MAIN_CODE'],
                    'submenus' => []
                ];
            }

            if ($subId) {
                if (!isset($menus[$mainId]['submenus'][$subId])) {
                    $menus[$mainId]['submenus'][$subId] = [
                        'MOD_ID' => $subId,
                        'MOD_NAME' => $row['SUB_NAME'],
                        'MOD_APP' => $row['SUB_APP'],
                        'MOD_CODE' => $row['SUB_CODE'],
                        'submenus' => []
                    ];
                }

                if ($subSubId) {
                    $menus[$mainId]['submenus'][$subId]['submenus'][] = [
                        'MOD_ID' => $subSubId,
                        'MOD_NAME' => $row['SUB_SUB_NAME'],
                        'MOD_APP' => $row['SUB_SUB_APP'],
                        'MOD_CODE' => $row['SUB_SUB_CODE']
                    ];
                }
            }
        }

        return array_values($menus);
    }

    public static function getSubMenus($modId)
    {
        $userId = Session::get('USER_NAME');

        $dbUser = config('database.connections.oracle.username');
        $dbPass = config('database.connections.oracle.password');
        $dbTns = config('database.connections.oracle.tns');

        $conn = oci_connect($dbUser, $dbPass, $dbTns, 'AL32UTF8');

        if (!$conn)
            return [];

        $sql = "
        BEGIN
            PKG_SELECT_USER.DPD_DYNAMIC_SUB_MENU_LIST(:cur_data, :p_mod_id, :p_user_name);
        END;";

        $stid = oci_parse($conn, $sql);
        $cursor = oci_new_cursor($conn);

        oci_bind_by_name($stid, ":p_mod_id", $modId);
        oci_bind_by_name($stid, ":p_user_name", $userId);
        oci_bind_by_name($stid, ":cur_data", $cursor, -1, OCI_B_CURSOR);

        if (!oci_execute($stid) || !oci_execute($cursor))
            return [];

        $submenus = [];
        while ($row = oci_fetch_array($cursor, OCI_ASSOC + OCI_RETURN_NULLS)) {
            $submenus[] = $row;
        }

        oci_free_statement($stid);
        oci_free_statement($cursor);
        oci_close($conn);

        return $submenus;
    }

    public static function getSubSubMenus($modId)
    {
        $userId = Session::get('USER_NAME');

        $dbUser = config('database.connections.oracle.username');
        $dbPass = config('database.connections.oracle.password');
        $dbTns = config('database.connections.oracle.tns');

        $conn = oci_connect($dbUser, $dbPass, $dbTns, 'AL32UTF8');

        if (!$conn)
            return [];

        $sql = "
        BEGIN
            PKG_SELECT_USER.SELECT_DYNAMIC_MENU_L3(:cur_data, :p_MOD_ID, :p_user_name);
        END;";

        $stid = oci_parse($conn, $sql);
        $cursor = oci_new_cursor($conn);

        oci_bind_by_name($stid, ":p_MOD_ID", $modId);
        oci_bind_by_name($stid, ":p_user_name", $userId);
        oci_bind_by_name($stid, ":cur_data", $cursor, -1, OCI_B_CURSOR);

        if (!oci_execute($stid) || !oci_execute($cursor))
            return [];

        $subsubmenus = [];
        while ($row = oci_fetch_array($cursor, OCI_ASSOC + OCI_RETURN_NULLS)) {
            $subsubmenus[] = $row;
        }

        oci_free_statement($stid);
        oci_free_statement($cursor);
        oci_close($conn);

        return $subsubmenus;
    }
}

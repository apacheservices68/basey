<?php
/**
 * Created by PhpStorm.
 * User: Alfred
 * Date: 20.10.2017
 * Time: 17:03
 */

return [
    [
        "parent" => "user",
        "child" => "editOwnModel"
    ],
    [
        "parent" => "manager",
        "child" => "loginToBackend"
    ],
    [
        "parent" => "administrator",
        "child" => "manager"
    ],
    [
        "parent" => "manager",
        "child" => "user"
    ],
    # 12062026 Grants administrators every backend route.
    ["parent" => "administrator", "child" => "SuperAdminPermission"],
    ["parent" => "SuperAdminPermission", "child" => "/*"],
];

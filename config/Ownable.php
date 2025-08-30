<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default Owner Column
    |--------------------------------------------------------------------------
    |
    | The default column name used to determine ownership of a model.
    | This can be overridden per model by defining $ownableColumns property.
    |
    */
    'default_owner_column' => 'user_id',

    /*
    |--------------------------------------------------------------------------
    | Admin Bypass Configuration
    |--------------------------------------------------------------------------
    |
    | Global configuration for admin bypass functionality.
    | When enabled, users with admin privileges can access any resource.
    |
    */
    'admin_bypass' => [
        'enabled' => true,
        'column' => 'role', // or 'role_id'
        'admin_values' => ['admin', 'super_admin'], // for role column
        // 'admin_ids' => [1, 2], // for role_id column (uncomment if using role_id)
    ],

    /*
    |--------------------------------------------------------------------------
    | User Model
    |--------------------------------------------------------------------------
    |
    | The User model class used for admin checks and ownership validation.
    |
    */
    'user_model' => App\Models\User::class,

    /*
    |--------------------------------------------------------------------------
    | Exception Handling
    |--------------------------------------------------------------------------
    |
    | How unauthorized access should be handled when using authorize() method.
    |
    */
    'throw_exceptions' => true,
    'exception_message' => 'You are not authorized to access this resource.',
];

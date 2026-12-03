<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Authentication Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines are used during authentication for various
    | messages that we need to display to the user. You are free to modify
    | these language lines according to your application's requirements.
    |
    */

    'failed' => 'These credentials do not match our records.',
    'password' => 'The provided password is incorrect.',
    'throttle' => 'Too many login attempts. Please try again in :seconds seconds.',
    'forbidden' => 'You do not have access to this page',
    'unauthorized' => 'Authorization required',

    /*
    |--------------------------------------------------------------------------
    | JWT Authentication
    |--------------------------------------------------------------------------
    |
    | The following language lines are used for JWT authentication in API.
    |
    */

    'jwt' => [
        'token_created' => 'Token created successfully',
        'token_invalid' => 'Token is invalid',
        'token_expired' => 'Token has expired',
        'token_not_found' => 'Token not found',
        'token_blacklisted' => 'Token is blacklisted',
        'token_cannot_create' => 'Could not create token',
        'token_cannot_invalidate' => 'Could not invalidate token',
    ],

    'register' => [
        'success' => 'User registered successfully',
        'error' => 'Could not register user',
    ],

    'login' => [
        'success' => 'Login successful',
        'invalid_credentials' => 'Invalid email or password',
        'error' => 'Could not log in',
    ],

    'logout' => [
        'success' => 'Logout successful',
        'error' => 'Could not log out',
    ],

    'user' => [
        'not_found' => 'User not found',
        'profile_error' => 'Could not get user profile',
        'update_success' => 'User data updated',
        'update_error' => 'Could not update user data',
    ],

    'validation' => [
        'required' => 'The :attribute field is required',
        'email' => 'The :attribute must be a valid email address',
        'unique' => 'The :attribute has already been taken',
        'min' => 'The :attribute must be at least :min characters',
        'confirmed' => 'The :attribute confirmation does not match',
    ],
];

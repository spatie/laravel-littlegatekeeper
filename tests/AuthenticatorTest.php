<?php

it('denies access without a username and password provided', function () {
    $this->session->forget('littlegatekeeper.loggedin');
    $this->get('/')->assertRedirect('/login');
});

it('succeeds authorization attempt with correct user and password', function () {
    $this->session->put('littlegatekeeper.loggedin', 'true');
    $result = $this->authenticator->attempt(['username' => 'user', 'password' => 'pass']);
    expect($result)->toBeTrue();
});

it('allows access with a username and password provided', function () {
    $this->session->put('littlegatekeeper.loggedin', 'true');
    $this->get('/')->assertOk();
});

it('sets the session key after authorizing', function () {
    $this->authenticator->attempt(['username' => 'user', 'password' => 'pass']);
    $this->get('/')->assertOk();
});

it('does not set the session key after authorizing with incorrect credentials', function () {
    $this->authenticator->attempt(['username' => 'baduser', 'password' => 'badpass']);
    $this->get('/')->assertRedirect('/login');
});

it('requires an exact match for both credentials', function (array $credentials) {
    expect($this->authenticator->attempt($credentials))->toBeFalse();
    expect($this->authenticator->isAuthenticated())->toBeFalse();
})->with([
    'incorrect username' => [['username' => 'wrong', 'password' => 'pass']],
    'incorrect password' => [['username' => 'user', 'password' => 'wrong']],
    'different username case' => [['username' => 'USER', 'password' => 'pass']],
    'different password case' => [['username' => 'user', 'password' => 'PASS']],
    'empty username' => [['username' => '', 'password' => 'pass']],
    'empty password' => [['username' => 'user', 'password' => '']],
]);

it('authenticates string credentials against numeric configuration', function ($username, $password) {
    $this->withConfig([
        'littlegatekeeper.username' => $username,
        'littlegatekeeper.password' => $password,
    ]);

    expect($this->authenticator->attempt(['username' => 'wrong', 'password' => (string) $password]))->toBeFalse();
    expect($this->authenticator->attempt(['username' => (string) $username, 'password' => 'wrong']))->toBeFalse();
    expect($this->authenticator->isAuthenticated())->toBeFalse();

    expect($this->authenticator->attempt(['username' => (string) $username, 'password' => (string) $password]))->toBeTrue();
    $this->get('/')->assertOk();
})->with([
    'integer username' => [123, 'pass'],
    'integer password' => ['user', 456],
    'zero credentials' => [0, 0],
    'decimal credentials' => [12.5, 34.75],
]);

it('does not coerce submitted credentials to match numeric configuration', function (array $credentials) {
    $this->withConfig([
        'littlegatekeeper.username' => 123,
        'littlegatekeeper.password' => 456,
    ]);

    expect($this->authenticator->attempt($credentials))->toBeFalse();
    expect($this->authenticator->isAuthenticated())->toBeFalse();
})->with([
    'matching integer username' => [['username' => 123, 'password' => '456']],
    'matching integer password' => [['username' => '123', 'password' => 456]],
    'matching float username' => [['username' => 123.0, 'password' => '456']],
    'matching float password' => [['username' => '123', 'password' => 456.0]],
    'different numeric username' => [['username' => '0123', 'password' => '456']],
    'different numeric password' => [['username' => '123', 'password' => '0456']],
]);

it('returns false when credentials contain non-string values', function (array $credentials) {
    $result = $this->authenticator->attempt($credentials);

    expect($result)->toBeFalse();
    expect($this->authenticator->isAuthenticated())->toBeFalse();
})->with([
    'array username' => [['username' => ['user'], 'password' => 'pass']],
    'array password' => [['username' => 'user', 'password' => ['pass']]],
    'int username' => [['username' => 123, 'password' => 'pass']],
    'int password' => [['username' => 'user', 'password' => 123]],
    'boolean username' => [['username' => true, 'password' => 'pass']],
    'boolean password' => [['username' => 'user', 'password' => true]],
    'float username' => [['username' => 1.5, 'password' => 'pass']],
    'float password' => [['username' => 'user', 'password' => 1.5]],
    'null username' => [['username' => null, 'password' => 'pass']],
    'null password' => [['username' => 'user', 'password' => null]],
    'missing username' => [['password' => 'pass']],
    'missing password' => [['username' => 'user']],
]);

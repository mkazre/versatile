<?php

namespace App\Libraries;

use App\Models\UserModel;

/** Session authentication for customers and staff. */
class Auth
{
    private static ?array $user = null;
    private static bool $loaded = false;

    public static function id(): ?int
    {
        $id = session()->get('user_id');
        return $id ? (int) $id : null;
    }

    public static function user(): ?array
    {
        if (! self::$loaded) {
            self::$loaded = true;
            if ($id = self::id()) {
                $u = model(UserModel::class)->find($id);
                self::$user = ($u && $u['is_active']) ? $u : null;
                if (! self::$user) {
                    session()->remove('user_id');
                }
            }
        }
        return self::$user;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function isStaff(): bool
    {
        $u = self::user();
        return $u && in_array($u['role'], ['admin', 'manager'], true);
    }

    public static function isAdmin(): bool
    {
        $u = self::user();
        return $u && $u['role'] === 'admin';
    }

    /** Validate credentials with brute-force throttling. Returns user or error string. */
    public static function attempt(string $email, string $password)
    {
        $throttler = service('throttler');
        $key       = 'login-' . md5(service('request')->getIPAddress());
        if ($throttler->check($key, 8, MINUTE * 5) === false) {
            return 'Too many login attempts. Please wait a few minutes and try again.';
        }

        $user = model(UserModel::class)->where('email', strtolower(trim($email)))->first();
        if (! $user || ! password_verify($password, $user['password_hash'])) {
            return 'The email or password you entered is incorrect.';
        }
        if (! $user['is_active']) {
            return 'This account has been disabled. Please contact us.';
        }
        return $user;
    }

    public static function login(array $user): void
    {
        session()->regenerate(true);
        session()->set('user_id', (int) $user['id']);
        model(UserModel::class)->update($user['id'], ['last_login_at' => now_dt()]);
        self::$loaded = false;
        // Merge a guest cart with the user's saved cart
        (new Cart())->mergeSavedCart((int) $user['id']);
        (new Wishlist())->mergeGuest((int) $user['id']);
    }

    public static function logout(): void
    {
        session()->remove(['user_id', 'cart', 'cart_coupon']);
        session()->regenerate(true);
        self::$user   = null;
        self::$loaded = true;
    }
}

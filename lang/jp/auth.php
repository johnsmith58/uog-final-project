<?php

$messages = require __DIR__ . '/../en/auth.php';

return array_replace($messages, [
    'failed' => '入力された認証情報が記録と一致しません。',
    'password' => '入力されたパスワードが正しくありません。',
    'throttle' => 'ログイン試行回数が多すぎます。:seconds秒後に再試行してください。',
    'login_success' => 'ログインしました。',
    'login_fail' => '認証情報が正しくありません。',
    'logout_success' => 'ログアウトしました。',
    'not_verified' => 'アカウントは未認証です。',
    'unactivate_account' => 'アカウントは無効です。',
    'USER_NOT_FOUND' => 'ユーザーが見つかりません。',
    'SERVER_ERROR' => '問題が発生しました。',
]);

<?php

$messages = require __DIR__ . '/../en/validation.php';

return array_replace_recursive($messages, [
    'accepted' => ':attributeを承認してください。',
    'after' => ':attributeには:dateより後の日付を指定してください。',
    'before' => ':attributeには:dateより前の日付を指定してください。',
    'confirmed' => ':attributeの確認が一致しません。',
    'current_password' => 'パスワードが正しくありません。',
    'date' => ':attributeには有効な日付を指定してください。',
    'email' => ':attributeには有効なメールアドレスを指定してください。',
    'exists' => '選択された:attributeは無効です。',
    'file' => ':attributeにはファイルを指定してください。',
    'image' => ':attributeには画像を指定してください。',
    'in' => '選択された:attributeは無効です。',
    'integer' => ':attributeには整数を指定してください。',
    'max' => [
        'array' => ':attributeの項目数は:max個以下にしてください。',
        'file' => ':attributeは:maxキロバイト以下にしてください。',
        'numeric' => ':attributeは:max以下にしてください。',
        'string' => ':attributeは:max文字以下にしてください。',
    ],
    'min' => [
        'array' => ':attributeには:min個以上の項目が必要です。',
        'file' => ':attributeは:minキロバイト以上にしてください。',
        'numeric' => ':attributeは:min以上にしてください。',
        'string' => ':attributeは:min文字以上にしてください。',
    ],
    'numeric' => ':attributeには数値を指定してください。',
    'required' => ':attributeは必須です。',
    'same' => ':attributeと:otherが一致している必要があります。',
    'string' => ':attributeには文字列を指定してください。',
    'unique' => ':attributeはすでに使用されています。',
    'uploaded' => ':attributeのアップロードに失敗しました。',
    'url' => ':attributeには有効なURLを指定してください。',
]);

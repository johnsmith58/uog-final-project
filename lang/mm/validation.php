<?php

$messages = require __DIR__ . '/../en/validation.php';

return array_replace_recursive($messages, [
    'accepted' => ':attribute ကို လက်ခံရပါမည်။',
    'after' => ':attribute သည် :date နောက်ပိုင်း ရက်စွဲဖြစ်ရပါမည်။',
    'before' => ':attribute သည် :date မတိုင်မီ ရက်စွဲဖြစ်ရပါမည်။',
    'confirmed' => ':attribute အတည်ပြုချက် မကိုက်ညီပါ။',
    'current_password' => 'စကားဝှက် မမှန်ကန်ပါ။',
    'date' => ':attribute သည် မှန်ကန်သော ရက်စွဲဖြစ်ရပါမည်။',
    'email' => ':attribute သည် မှန်ကန်သော အီးမေးလ်လိပ်စာဖြစ်ရပါမည်။',
    'exists' => 'ရွေးချယ်ထားသော :attribute မမှန်ကန်ပါ။',
    'file' => ':attribute သည် ဖိုင်ဖြစ်ရပါမည်။',
    'image' => ':attribute သည် ပုံဖြစ်ရပါမည်။',
    'in' => 'ရွေးချယ်ထားသော :attribute မမှန်ကန်ပါ။',
    'integer' => ':attribute သည် ကိန်းပြည့်ဖြစ်ရပါမည်။',
    'max' => [
        'array' => ':attribute တွင် :max ခုထက် မပိုရပါ။',
        'file' => ':attribute သည် :max ကီလိုဘိုက်ထက် မကြီးရပါ။',
        'numeric' => ':attribute သည် :max ထက် မကြီးရပါ။',
        'string' => ':attribute သည် စာလုံး :max လုံးထက် မပိုရပါ။',
    ],
    'min' => [
        'array' => ':attribute တွင် အနည်းဆုံး :min ခု ရှိရပါမည်။',
        'file' => ':attribute သည် အနည်းဆုံး :min ကီလိုဘိုက် ရှိရပါမည်။',
        'numeric' => ':attribute သည် အနည်းဆုံး :min ဖြစ်ရပါမည်။',
        'string' => ':attribute သည် အနည်းဆုံး စာလုံး :min လုံး ရှိရပါမည်။',
    ],
    'numeric' => ':attribute သည် ဂဏန်းဖြစ်ရပါမည်။',
    'required' => ':attribute ကို ဖြည့်ရန်လိုအပ်ပါသည်။',
    'same' => ':attribute နှင့် :other ကိုက်ညီရပါမည်။',
    'string' => ':attribute သည် စာသားဖြစ်ရပါမည်။',
    'unique' => ':attribute ကို အသုံးပြုပြီးသားဖြစ်ပါသည်။',
    'uploaded' => ':attribute ကို အပ်လုဒ်လုပ်၍ မရပါ။',
    'url' => ':attribute သည် မှန်ကန်သော URL ဖြစ်ရပါမည်။',
]);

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

    'failed' => '憑證與系統紀錄不相符', //These credentials do not match our records.
    'password' => '提供的密碼不正確', //The provided password is incorrect.
    'throttle' => '登入嘗試次數過多。請在 :seconds 秒後再試', //Too many login attempts. Please try again in :seconds seconds.

    'EXPRIED_VERIFICATION_CODE' => '驗證碼已過期', // Expired Verification Code
    'INVALID_CODE' => '驗證碼無效', // Invalid Code
    'VALID_CODE' => '驗證碼有效', // Valid Code
    'NOT_FOUND_VERIFICATION_CODE' => '驗證失敗', // Invalid Verifcation

    'login_success' => '登入成功', // Login Successfully
    'login_fail' => '帳號或密碼錯誤', // Wrong Credentials
    'register_success' => '註冊成功', // Register Successfully
    'verify_request_success' => '驗證請求成功', // Verify Request Successfully
    'password_request_code_success' => '密碼重設碼發送成功', // Password Request Code Successfully
    'password_update_success' => '密碼更新成功', // Password Update Successfully
    'password_request_code_fail' => '密碼重設碼發送失敗', // Password Request Code fail
    'not_verified' => '帳號尚未驗證', // Account not verified
    'unactivate_account' => '帳號未啟用', // Unactivate Account
    'user_login_not_verified' => '用戶登入尚未驗證', // User Login not verified
    'update_profile_success' => '用戶資料更新成功', // User Profile Update Successfully
    'logout_success' => '登出成功', // Logout Successfully
    'delete_success' => '帳號刪除成功', // Delete Account Successfully
    'refresh_token_success' => '刷新權杖產生成功', // Generate Refresh Token Successfully

    'GET_DATA_SUCCESSFULLY' => '資料獲取成功', // Get Data Successfully
    'NOT_MATCH_OLD_PASSWORD' => '與舊密碼不符', // Not match old password
    'VERIFY_UPDATE_SUCCESS' => '驗證更新成功', // Verify Update Successfully

    'SERVER_ERROR' => '發生錯誤', // Something Wrong



    //verify request
    'email_has_already_taken' => '電子郵件已被使用',  // The email has already been taken.
    'email_no_exists' => '所選電子郵件無效。', //The selected email is invalid.
    'user_login_must_be_email' => '用戶登入必須是有效的電子郵件地址', // The user login must be a valid email address.
    'user_login_must_be_phone' => '用戶登入必須是有效的電話號碼', // The user login must be a valid phone number.
    'phone_number_has_already_taken' => '電話號碼已被使用', // The phone number has already been taken.
    'phone_number_no_exist' => '所選電話號碼無效。', //The selected phone number is invalid.
    'selectd_verify_type_is_invalid' => '所選驗證類型無效', // The selected verify type is invalid.
    'patient_member_already_added' => '該成員已新增。', //This member is already added.
    'cannot_add_yourself_as_member' => '您不能將自己新增為會員。', // You cannot add yourself as a member.
    'patient_member.cannot_delete_myself' => '您不能刪除自己的會員資格。', //You cannot delete yourself as a member.
    'patient_member.cannot_update_myself' => '您無法以會員身分更新自己。', //You cannot update yourself as a member.

    //regsiter
    'email_or_phone_required' => '必須填寫電子郵件或電話號碼其中之一', // Either email or phone number is required.
    'phone_or_email_required' => '必須填寫電話號碼或電子郵件其中之一', // Either phone number or email is required.
    'email_required_if_phone' => '若未提供電話號碼，則必須填寫電子郵件', // Email is required if phone number is not provided.
    'phone_required_if_email' => '若未提供電子郵件，則必須填寫電話號碼', // Phone number is required if email is not provided.

    'USER_NOT_FOUND' => '找不到用戶', // User not found
    'REQUEST_VERIFY_CODE_SUCCESS' => '驗證碼請求成功', // Request Verify Code Successfully

    'pending' => '待處理',
    'confirmed' => '已確認',
    'unconfirmed' => '尚未確認',
    'running_late' => '已延遲',
    'cancelled' => '已取消',
    'no_show' => '尚未出現',

    //notification
    'booking.noti.title.pending' => '預約編號 #:bookingSequence 尚在等待中',
    'booking.noti.title.confirmed' => '預約編號 #:bookingSequence 已確認',
    'booking.noti.title.unconfirmed' => '預約編號 #:bookingSequence 尚未確認',
    'booking.noti.title.running_late' => '預約編號 #:bookingSequence 已延遲',
    'booking.noti.title.cancelled' => '預約編號 #:bookingSequence 已取消',
    'booking.noti.title.no_show' => '預約編號 #:bookingSequence 尚未出現',

    'booking.noti.content.pending' => ':name, 您好。您安排於 :date 的預約尚在等待中。',
    'booking.noti.content.confirmed' => ':name, 您好。您安排於 :date 的預約已確認。',
    'booking.noti.content.unconfirmed' => ':name, 您好。您安排於 :date 的預約尚未確認。',
    'booking.noti.content.running_late' => ':name, 您原 :date 的預約已逾期。',
    'booking.noti.content.cancelled' => ':name, 您原 :date 的預約已取消。',
    'booking.noti.content.no_show' => ':name。您預約的 :date 但無人出席。',

    //booking reminder
    'booking.noti.reminder.title' => '預約編號 #:bookingSequence 提醒',
    'booking.noti.reminder.content' => '這是一則提醒：您在 :date 有一筆與 :practitionerName 醫生的預約（#:bookingSequence)。',

    //booking follow up
    'booking.noti.followup.title' => '後續診症預約提醒',
    'booking.noti.followup.content' => '您好 :name, 這是一則溫馨提醒：您即將於 :date :practitionerName 醫生進行複診。',

    //booking prescription collect
    'booking.noti.prescription.collect.title' => '領取您的處方箋',
    'booking.noti.prescription.collect.content' => '請領取您預約編號為 #:bookingSequence 的處方箋。',
    'booking.noti.prescription.collect.body' => '<p>您在 :date 的預約<strong>（編號 #:bookingSequence</strong>）之處方箋已可領取。<br />地址：香港中環皇后大道中 59-65 號 亞士厘大廈 11 樓 1101-3 室<br />電話：+852 2365 3138<br />營業時間：星期一至五：上午 9:00 至 下午 6:00<br />星期六：上午 6:00 至 下午 5:00<br />星期日：休息</p>',

    //booking prescription already collect
    'booking.noti.prescription.collected.title' => '您編號為 #:bookingSequence 的處方箋已被領取',
    'booking.noti.prescription.collected.content' => '溫馨提醒：您的處方已成功領取。',
    'booking.noti.prescription.collected.body' => '<p>Your prescription for <strong>Booking ID #:bookingSequence on :date </strong> is ready to be collected.<br /><br />Address: Unit 1101-3, 11th Floor, Asia Standard Tower, 59-65 Queen&rsquo;s Road Central, Central, Hong Kong.<br /><br /><strong>Phone:</strong> &nbsp;+852 2365 3138&nbsp;<br /><br /><strong>Operating Hours:</strong><br />Monday - Friday: 9:00am - 6:00 PM<br />Saturday: 6:00am - 5:00 PM<br />Sunday: Closed</p>',

    //patient member relationship type enum
    "patient_member.parent" => "家長",
    "patient_member.spouse" => "配偶",
    "patient_member.son" => "兒子",
    "patient_member.daughter" => "女兒",
    "patient_member.sibling" => "兄弟",
    "patient_member.myself" => "我",
    "patient_member.request_verify_email_title" => "驗證新增會員代碼",
    "patient_member.update_message" => "會員詳細資料已成功更新。",
    "patient_member.destroy_message" => "成員已被移除。",
    "patient_member.sms_text" => "您好 :fromUserName, :toUserName 已將您新增為家庭成員。\n請使用驗證碼確認: :verifyCode。\n若非您本人操作，請忽略此簡訊。",

    //verification code
    "verification.request_verify" => "您的驗證碼是：:code。感謝您加入 :appName!",
];

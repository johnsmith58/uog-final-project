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

    'EXPRIED_VERIFICATION_CODE' => 'Expired Verifcation Code',
    'INVALID_CODE' => 'Invalid Code',
    'VALID_CODE' => 'Valid Code',
    'NOT_FOUND_VERIFICATION_CODE' => 'Invalid Verifcation',

    'login_success' => 'Login Successfully',
    'login_fail' => 'Wrong Credentials',
    'register_success' => 'Register Successfully',
    'verify_request_success' => 'Verify Request Successfully',
    'password_request_code_success' => 'Password Request Code Successfully',
    'password_update_success' => 'Password Update Successfully',
    'password_request_code_fail' => 'Password Request Code fail',
    'not_verified' => 'Account not verified',
    'unactivate_account' => 'Unactivate Account',
    'user_login_not_verified' => 'User Login not verified',
    'update_profile_success' => 'User Profile Update Successfully',
    'logout_success' => 'Logout Successfully',
    'delete_success' => 'Delete Account Successfully',
    'refresh_token_success' => 'Generate Refresh Token Successfully',

    'USER_NOT_FOUND' => 'User not found',
    'GET_DATA_SUCCESSFULLY' => 'Get Data Successfully',
    'NOT_MATCH_OLD_PASSWORD' => 'Not match old password',
    'VERIFY_UPDATE_SUCCESS' => 'Verify Update Successfully',

    'SERVER_ERROR' => 'Something Wrong',

    'email_has_already_taken' => 'The email has already been taken.',
    'email_no_exists' => 'The selected email is invalid.',
    'user_login_must_be_email' => 'The user login must be a valid email address.',
    'user_login_must_be_phone' => 'The user login must be a valid phone number.',
    'phone_number_has_already_taken' => 'The phone number has already been taken.',
    'phone_number_no_exist' => 'The selected phone number is invalid.',
    'selectd_verify_type_is_invalid' => 'The selected verify type is invalid.',
    'patient_member_already_added' => 'This member is already added.',
    'cannot_add_yourself_as_member' => 'You cannot add yourself as a member.',
    'patient_member.cannot_delete_myself' => 'You cannot delete yourself as a member.',
    'patient_member.cannot_update_myself' => 'You cannot update yourself as a member.',

    //regsiter
    'email_or_phone_required' => 'Either email or phone number is required.',
    'phone_or_email_required' => 'Either phone number or email is required.',
    'email_required_if_phone' => 'Email is required if phone number is not provided.',
    'phone_required_if_email' => 'Phone number is required if email is not provided.',

    'USER_NOT_FOUND' => 'User not found',
    'REQUEST_VERIFY_CODE_SUCCESS' => 'Request Verify Code Successfully',


    'pending' => 'Pending',
    'confirmed' => 'Confirmed',
    'unconfirmed' => 'Unconfirmed',
    'running_late' => 'Running Late',
    'cancelled' => 'Cancelled',
    'no_show' => 'No Show',

    //notification
    //booking status change
    'booking.noti.title.pending' => 'Booking #:bookingSequence have been pending',
    'booking.noti.title.confirmed' => 'Booking #:bookingSequence have been confirmed',
    'booking.noti.title.unconfirmed' => 'Booking #:bookingSequence have been unconfirmed',
    'booking.noti.title.running_late' => 'Booking #:bookingSequence have been running late',
    'booking.noti.title.cancelled' => 'Booking #:bookingSequence have been cancelled',
    'booking.noti.title.no_show' => 'Booking #:bookingSequence have been no show',

    'booking.noti.content.pending' => 'Hi :name. Your appointment scheduled on :date has been pending.',
    'booking.noti.content.confirmed' => 'Hi :name. Your appointment scheduled on :date has been confirmed.',
    'booking.noti.content.unconfirmed' => 'Hi :name. Your appointment scheduled on :date has been unconfirmed.',
    'booking.noti.content.running_late' => 'Hi :name. Your appointment scheduled on :date has been running late.',
    'booking.noti.content.cancelled' => 'Hi :name. Your appointment scheduled on :date has been cancelled.',
    'booking.noti.content.no_show' => 'Hi :name. Your appointment scheduled on :date has been no show.',

    //booking reminder
    'booking.noti.reminder.title' => 'Booking #:bookingSequence Reminder',
    'booking.noti.reminder.content' => 'This is a reminder for your booking on :date with Dr :practitionerName for Booking #:bookingSequence.',

    //booking follow up
    'booking.noti.followup.title' => 'Follow up Appointment Reminder',
    'booking.noti.followup.content' => 'Hi :name, This is a freindly reminder for your upcoming follow up appointment with Dr :practitionerName on :date.',

    //booking prescription collect
    'booking.noti.prescription.collect.title' => 'Collect Your Prescription',
    'booking.noti.prescription.collect.content' => 'Please collect your prescription for your booking #:bookingSequence.',
    'booking.noti.prescription.collect.body' => '<p>Your prescription for <strong>Booking ID #:bookingSequence on :date </strong> is ready to be collected.<br /><br />Address: Unit 1101-3, 11th Floor, Asia Standard Tower, 59-65 Queen&rsquo;s Road Central, Central, Hong Kong.<br /><br /><strong>Phone:</strong> &nbsp;+852 2365 3138&nbsp;<br /><br /><strong>Operating Hours:</strong><br />Monday - Friday: 9:00am - 6:00 PM<br />Saturday: 6:00am - 5:00 PM<br />Sunday: Closed</p>',

    //booking prescription already collect
    'booking.noti.prescription.collected.title' => 'Your Prescription has been collected for Booking #:bookingSequence',
    'booking.noti.prescription.collected.content' => 'This is a friendly reminder to inform that your prescription has been collected.',
    'booking.noti.prescription.collected.body' => '<p>Your prescription for <strong>Booking ID #:bookingSequence on :date </strong> is ready to be collected.<br /><br />Address: Unit 1101-3, 11th Floor, Asia Standard Tower, 59-65 Queen&rsquo;s Road Central, Central, Hong Kong.<br /><br /><strong>Phone:</strong> &nbsp;+852 2365 3138&nbsp;<br /><br /><strong>Operating Hours:</strong><br />Monday - Friday: 9:00am - 6:00 PM<br />Saturday: 6:00am - 5:00 PM<br />Sunday: Closed</p>',

    //patient member relationship type enum
    "patient_member.parent" => "Parent",
    "patient_member.spouse" => "Spouse",
    "patient_member.son" => "Son",
    "patient_member.daughter" => "Daughter",
    "patient_member.sibling" => "Sibling",
    "patient_member.myself" => "Myself",
    "patient_member.request_verify_email_title" => "Verification Add New Member Code",
    "patient_member.update_message" => "Member details have been updated successfully.",
    "patient_member.destroy_message" => "Member have been removed.",
    "patient_member.sms_text" => "Hi :fromUserName, :toUserName has added you as a family member. \nUse this code to confirm: :verifyCode. \nIf this wasn't you, please ignore this message.",

    //verification code
    "verification.request_verify" => "Your verification code: :code. Thank you for registering with :appName.",
];

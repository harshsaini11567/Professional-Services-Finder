<?php

return [

    'crud'=>[
        'add_record'    => 'Successfully Added !',
        'update_record' => 'Successfully Updated !',
        'delete_record' => 'This record has been succesfully deleted!',
        'restore_record'=> 'This record has been succesfully Restored!',
        'merge_record'  => 'This record has been succesfully Merged!',
        'approve_record'=> 'Record Successfully Approved !',
        'status_update' => 'Status successfully updated!',

        // subscription package delete but package is taken by user
        'subscription_plan_taken' => 'Subscription Plan cannot be deleted because it is already taken by users.',

        // remove profile image:
        'profile' => [
            'remove_image' => 'Profile image removed Successfully',
            'remove_image_not_found' => 'Profile image not found',
            'onceClickedRecordDeleted' => 'Do you want to remove profile image ?'
        ],
        'delete_review' => 'The reported review has been removed successfully from the professional\'s profile.',
        'restore_review' => 'The reported request has been declined successfully.',

        'cannot_delete_attached' => 'Cannot delete this record because it is associated with other records.',
    ],

    'account_deactivate' => 'Your account has been deactivated.',
    'access_denied'      => 'Access denied. You are not allowed to login here.',
    'account_ban'      => 'Your account has been banned. Please contact admin',
    'account_approval'      => 'Your account is not approved. Please wait for administrator approval',
    // 'register_success_with_otp_verification' => "Register successfully from "

    'unable_to_add_blank_field' => 'Sorry, Unable to add a blank field in',
    'data_already_exists' => 'Sorry, You cannot create new with the same name so use existing.',
    'socail_user_not_found' => 'Socail User Account not found. Please register',

    'areYouSure'=>'Are you sure you want to delete this record?',
    'areYouSureapprove'=>'Are you sure you want to Approve this record?',
    'areYouSurerestore'=>'Are you sure you want to Restore this Database? It will delete your current database.',
    'deletetitle'=>'Delete Confirmation',
    'restoretitle'=>'Restore Confirmation',
    'approvaltitle'=>'Approval Confirmation',
    'areYouSureRestore'=>'Are you sure you want to restore this record?',
    'error_message'   => 'Something went wrong....please try again later!',
    'has_service_error' => 'Cannot delete this service category because it has associated service.',
    'no_record_found' => 'No Records Found!',
    'suspened'=> "Your account has been suspened!",
    'invalid_email'=>'Invalid Email',
    'invalid_otp'=>'Invalid OTP',
    'invalid_pin'=>'Invalid PIN',
    'wrong_credentials'=>'These credentials do not match our records!',
    'not_activate'=>'Your account is not activated.',
    'otp_sent_email'=>'We have successfully sent OTP on your Registered Email',
    'expire_otp'=> 'OTP has been Expired',
    'verified_otp'=> 'OTP successfully Verified.',
    'invalid_token_email'=> 'Invalid Token or Email!',
    'success'=>'Success',
    'register_success' => 'Your account has been created successfully! Please wait for approval!',
    'login_success'=>'You have logged in successfully!',
    'logout_confirmation' => 'Are you sure you want to logout?',
    'logout_success'=>'Logged out successfully!',
    'logout_fail'=>'Failed to logout, please try again!',
    'warning_select_record'=> 'Please select at least one record',
    'required_role'=> "User with the specified email doesn't have the required role.",
    
    'invalid_token'                 => 'Your access token has been expired. Please login again.',
    'not_authorized'                => 'Not Authorized to access this resource',
    'not_found'                     => 'Not Found!',
    'endpoint_not_found'            => 'Endpoint not found',
    'resource_not_found'            => 'Resource not found',
    'token_invalid'                 => 'Token is invalid',
    'unexpected'                    => 'Unexpected Exception. Try later',
    
    'data_retrieved_successfully'   => 'Data retrieved successfully',
    'record_retrieved_successfully' => 'Record retrieved successfully',
    'record_created_successfully'   => 'Record created successfully',
    'record_updated_successfully'   => 'Record updated successfully',
    'record_deleted_successfully'   => 'Record deleted successfully',
    'password_updated_successfully' => 'Password updated successfully',
    'old_password_incorrect'        => 'Old Password is incorrect',
    'profile_updated_successfully'  => 'Profile updated successfully',
    'account_deactivate'            => 'Your account has been deactivated. Please contact the admin.',
    'user_account_deactivate'      => 'Your account has been deactivated.',

    'contact' => [
        'store' => [
            'success' => "Your message has been sent successfully. We will get back to you as soon as possible"
        ]
        ],
    'rating' => [
        'store' => [
            'success' => "Your feedback has been submitted successfully. We appreciate your time and effort in helping us improve our service."
        ]
        ],

    'notification'=>[
        'not_found' => 'Notification not found',
        'mark_as_read' => 'Notification marked as read',
        'no_notification'=>'No notifications to clear!',
        'clear_notification' => 'All notifications have been cleared',
        'delete'             => 'Notification has been deleted successfully!',
    ],

    'warning_messages' => [
        'milestone_not_selected' => "Please select Milestone"
    ],

    'register_messages' => [
        'send_otp' => "Otp send to verify phone number. Otp will expire after 5 minutes",
        'otp_expired' => "Otp Has been expired",
        'otp_invalid' => "Invalid OTP",
        'success' => "User registered successfully",
        'otp_verified' => "otp verified successfully",
        'otp_verified' => "otp verified successfully",
        'otp_verified' => "otp verified successfully",
        'otp_verified' => "otp verified successfully",
    ],
    'gender'=> [
         'male' => 'Male',
        'female' => 'Female',
        'other' => 'Other'
    ],
    'price_type' => [
        'hourly' => 'Hourly',
        'daily' => 'Daily',
    ],  
    'professional_have_portfolio' => 'Only professionals have portfolios.',
    'portfolio_updated' => 'Portfolio Updated Successfully.',
    'portfolio_match_des' => 'The number of portfolio files must match the number of descriptions.',
    'language_update' => 'Language Updated Successfully.',
    'unautherized_role' => 'Role unautherized',
    'unauthorized_role' => 'Role unauthorized',

    // Add this to all 3 langiages also
    'availability_saved_successfully' => 'Availability saved successfully.',
    'only_professionals_can_see_availability' => 'Only professionals can see their availability in the profile.',
    'availability_not_found' => 'Availability not found.',
    "only_professionals_can_see_availability"=> "Only professionals can see their availability in the profile.",

    'invalid_booking_id' => 'Invalid booking ID.',
    'booking_not_found' => 'Booking not found.',
    'no_role_assigned' => 'User has no role assigned.',
    'booking_not_found' => 'Booking not found.',
    'booking_already_canceled' => 'Booking is already canceled. Status change is not allowed.',
    'invalid_status' => 'Invalid status provided.',
    'customer_cancel_only' => 'Customers are only allowed to cancel bookings.',
    'booking_status_updated' => "Booking status updated to ':status' successfully.",
    'unexpected_error' => 'An unexpected error occurred.',
    'only_professional_access' => 'Only professionals are allowed to access this resource.',
    'professional_not_found' => 'Professional not found.',
    "not_allow_login_wrong"=> "The selected account type does not match your credentials. Please check and try again.",
    'subscription_payment_added' => 'Subscription & Payment Added Successfully',
    'fav_professional' => 'Favorited successfully',
    'unfav_professional' => 'Unfavorited successfully',
    'notifications' => [
        'notification_all_read' => 'All notifications marked as read.',
        'notification_read' => 'Notification marked as read.',
        'notification_already_read' => 'Notification is already read.',
        'all_notifications_already_read' => 'All notifications are already read.',
        'all_notifications_marked_read' => 'All notifications are marked read.',
        'message_notification_title' => 'Message',
        'message_notification_body' => 'You have a new message from :sender',

        'review_notification_title' => 'New Review Received!',
        'review_notification_body' => 'You have received a new review! Tap to see what your customer said about your service.',

        'favorite_notification_title' => 'Added to Favorites',
        'favorite_notification_body' => 'Customer :customer has added you to their favorites list.',

        'profile_view_notification_title' => 'Profile Viewed',
        'profile_view_notification_body' => 'Someone has viewed your profile.',

        'request_notification_title' => 'New Request Received',
        'request_notification_body' => 'You have a new request from :sender.',

        'specialty_notification_title' => 'New Specialty Added',
        'specialty_notification_body' => 'A new specialty :name has been added to the system.',

        'specialty_request_accepted_title' => 'Specialty Request Accepted',
        'specialty_request_accepted_body' => 'The specialty ":name" has been accepted and added to the system.',

        'specialty_added_by_master_notification_title' => 'Specialty Added by Master',
        'specialty_added_by_master_notification_body' => 'A master has added the specialty ":name" you requested.',

        'professional_notification_title' => 'New Professional Subscription',
        'professional_notification_body'  => 'Professional :customer has just subscribed to a new plan.',

        'professional_new_booking_request_notification_title' => 'New Booking Request Received!',
        'professional_new_booking_request_notification_body' => 'You have a new service request from :customer_name for :service on :date at :time. Please review the details and respond promptly to confirm or decline the booking.',
        // notify to cutomer for booking canceled by professional
        'customer_booking_canceled_by_pro_title' => 'Service Cancelled',
        'customer_booking_canceled_by_pro_body' => 'Your service with :professional_name has been cancelled. You can rebook anytime from your dashboard.',
        // notify to professional for booking canceled by customer
        'professional_booking_canceled_by_customer_title' => 'Service Cancelled',
        'professional_booking_canceled_by_customer_body' => 'Your service with :customer_name has been cancelled. ',
        // notify to cutomer for booking confirmation by professional
        'customer_booking_confirmed_by_pro_title' => 'Booking Confirmed!',
        'customer_booking_confirmed_by_pro_body' => 'Your booking with :professional_name is confirmed for :date at :time. Sit back and relax—we have got you covered!',
        'review_reminder_title' => 'Share your feedback!',
        'review_reminder_1_hour' => 'Please take a moment to review your recent booking completed about an hour ago.',
        'review_reminder_24_hours' => 'Please take a moment to review your booking completed about a day ago.',
        'review_reminder_3_days' => 'Please take a moment to review your booking completed three days ago.',
        'review_reminder_7_days' => 'Please take a moment to review your booking completed a week ago.',

        'ticket_notification_title' => 'You have a new reply on your ticket',
        'ticket_notification_body' => 'You have a new reply from support on ticket :ticket_number.',
    ],
    'receiver_not_found' => 'Receiver user not found.',
    'message_send' => 'Message sent successfully',
    'message_delete' => 'Message deleted successfully',
    'message_already_deleted' => 'Message already deleted by you.',
    'block_conversation' => 'Conversation blocked',
    'unblock_conversation' => 'Conversation unblocked',
    'delete_conversation' => 'Conversation deleted successfully',
    'conversation_not_found'  => 'Conversation not found.',
    'report_created'    => 'Report created.',
    'customer_can_report' => 'Only customers can report professionals.',
    'customer_can_block' => 'Only customers can block professionals.',
    'customer_can_view_professional' => 'Only customers can view professional details.',
    'you_can_only_review_professionals' => 'You can only review users with a professional role.',
    'you_have_already_reviewed_this_professional' => 'You have already reviewed this professional.',
    'invalid_registration_step' => 'Invalid registration step.',
    'no_valid_participant' => 'No valid participant found in this conversation.',
    'professional_availability_see' => 'Only professionals can see their availability in the profile.',
    'review_not_found' => 'Review not found.',
    'not_authorized_update_review' => 'You are not authorized to update this review.',
    'not_authorized_delete_review' => 'You are not authorized to delete this review.',
    'professional_can_report' => 'Only professionals can report reviews.',
    'review_report_success' => 'Review reported successfully.',
    'review_delete_success' => 'Review deleted successfully.',
    'review_update_success' => 'Review updated successfully.',
    'professional_can_buy_plan' => 'Only professionals can buy subscription plans.',
    'no_subscription_history' => 'No subscription history found',
    'login_to_upgrade_subscription' => 'You must be logged in to upgrade a subscription.',
    'login_to_renew_subscription' => 'You must be logged in to renew a subscription.',
    'not_subscribed' => 'Subscription not found.',
    'subscription_auto_renew'=> 'Subscription is already set to auto-renew.',
    'subscription_already_cancelled' => 'Subscription already cancelled.',
    'subscription_cancelled' => 'Subscription cancelled successfully.',
    'already_subscribed_plan' => 'You have already subscribed to this plan.',
    'payment_method_updated' => 'Default payment method updated',
    'payment_not_found' => 'Payment Method Not Found',
    'payment_removed_success' => 'Payment method removed',
    'has_user_error' => 'Cannot delete this role because it has associated users.',
    'account_delete'    => 'Account deleted successfully',
    'account_not_found' => 'Account not found',
    'messageSubmitted' => 'Message Submitted successfully.', 
    'ticket_closed' => 'This ticket is closed and cannot be reopened.',
    'ticket_not_found' => 'Ticket not found.',
    'basic_plan_name' => 'Basic Plan',
    'basic_plan_des' => '<p>Listing in service directory<br>Limited customer responses</p>',

    'scrapped_professional_removed' => 'You have successfully declined the invitation.',
    'scrapped_professional_not_found' => 'This invitation is no longer available or has already been handled.',
    'redirect_invitation_message' => 'You will be redirected shortly. Please do not refresh this page.',

    'contact_us_submitted_successfully' => 'Your Request has been sent successfully. We will get back to you as soon as possible',

];

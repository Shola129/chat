<?php
namespace Chat\app;
//let apis request go to apis controller
//let app request go to app controller
//let src request go to src controler
$url = $_SERVER["REQUEST_URI"];
if($url==='/register_api'){
    require_once 'app/Account/Controller/registerController.php';
}
elseif($url==='/login_api'){
    require_once 'app/Account/Controller/loginController.php';
}
elseif($url==='/getContact_api'){
    require_once 'app/Account/Controller/getContactController.php';
}
elseif($url==='/message_api'){
    require_once 'app/Account/Controller/MessageController.php';
}
elseif($url==='/uploadStatus_api'){
    require_once 'app/Account/Controller/UploadStatusController.php';
}
elseif($url==='/editProfile_api'){
    require_once 'app/Account/Controller/EditProfileController.php';
}
elseif($url==='/updateAccount_api'){
    require_once 'app/Account/Controller/UpdateAccountController.php';
}
elseif($url==='/deleteProfile_api'){
    require_once 'app/Account/Controller/DeleteProfileController.php';
}
elseif($url==='/friends_api'){
    require_once 'app/Account/Controller/FriendController.php';
}
elseif($url==='/edit_user_name_api'){
    require_once 'app/Account/Controller/editUsNameController.php';
}
elseif($url==='/get_all_info_api'){
    require_once 'app/Account/Controller/inFoController.php';
}
?>
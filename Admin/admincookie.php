<?php
function rememberAdmin($username){
  setcookie("admin_name", $username, time() + 86400 * 30, "/");
}
function forgetAdmin(){
  setcookie("admin_name", "", time() - 3600, "/");
}
?>